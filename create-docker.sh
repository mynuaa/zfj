#!/bin/bash

# =============================================================================
# Create zfj development runtime
# Author: Rex Zeng
# Notice: BEFORE MODIFYING THIS FILE, PLZ **FULLY** UNDERSTAND
#         WHAT YOU ARE DOING AND HOW THE SCRIPT WILL PERFORM.
# =============================================================================

set -e

# To mount a docker volume we must provide windows-like path if we are at windows
WINDOWS="1"
if [[ `uname -s` == Linux* ]]; then WINDOWS="0"; fi
if [[ `uname -s` == Darwin* ]]; then WINDOWS="0"; fi

# We'd better use absolute path in docker commands
if [[ "$WINDOWS" == "0" ]]
    then DIR=$(cd "$(dirname "$0")" && pwd)
    else DIR=$(cd "$(dirname "$0")" && pwd -W)
fi

MARIADB_IMAGE="mariadb"
MARIADB_TAG="latest"
PHP_IMAGE="php"
PHP_TAG="7.1.8-fpm"
NGINX_IMAGE="nginx"
NGINX_TAG="latest"
MC_IMAGE="memcached"
MC_TAG="latest"
NODE_IMAGE="node"
NODE_TAG="latest"

function show_input() {
    echo -e -n "$1\n> "
}

clear

# =============================================================================

echo "创建纸飞机线上环境"
echo ""
echo "该脚本将会依次执行如下操作:"
echo "  1. 下载 $MARIADB_IMAGE:$MARIADB_TAG, $PHP_IMAGE:$PHP_TAG, $NGINX_IMAGE:$NGINX_TAG, $MC_IMAGE:$MC_TAG, $NODE_IMAGE:$NODE_TAG 几个镜像"
echo "  2. 创建 mariadb 运行环境"
echo "  3. 创建 php-fpm 运行环境"
echo "  4. 创建 nginx 运行环境"
echo "  5. 创建 memcached 运行环境"
echo "  6. 为 php-fpm 运行环境安装扩展"
echo ""

show_input "若确认无误, 请输入小写的 'create' 并按下回车, 其余输入将放弃脚本的执行."
read cmd
echo ""

if [[ "$cmd" != "create" ]]
then
    echo "你放弃了脚本的执行."
    exit
fi

# =============================================================================

echo -n "创建虚拟网络..."
docker network create --subnet=172.30.121.0/24 test.my.nuaa.edu.cn
echo -e "成功.\n"

# =============================================================================

function docker_pull() {
    local t=(`docker images -f reference=$1:$2 | grep $1`)
    if [[ "${t[0]}" != "" ]]
    then
        echo -e "你已经拥有了这个镜像.\n"
        return
    fi
    echo "你没有这个镜像, 现在开始下载."
    docker pull $1:$2
    echo -e "镜像 $1:$2 下载完成.\n"
}

docker_pull $MARIADB_IMAGE $MARIADB_TAG
docker_pull $PHP_IMAGE $PHP_TAG
docker_pull $NGINX_IMAGE $NGINX_TAG
docker_pull $MC_IMAGE $MC_TAG
docker_pull $NODE_IMAGE $NODE_TAG

# =============================================================================

show_input "请输入数据库的端口, 留空则默认为 3306."
read db_port
echo ""

show_input "请输入数据库 root 用户的密码, 留空则默认为 \"root\"."
read db_pass
echo ""

echo "正在创建 mariadb 运行环境."
docker run -d --restart always \
    --name mynuaa_db \
    --net test.my.nuaa.edu.cn \
    --ip 172.30.121.2 \
    -p ${db_port:-3306}:3306 \
    -v $DIR/hosts:/etc/hosts \
    -e MYSQL_ROOT_PASSWORD=${db_pass:-root} \
    $MARIADB_IMAGE:$MARIADB_TAG
echo -e "已启动 mariadb 运行环境.\n"

warnings="$warnings\n* 请连接数据库, 并导入 database 目录下的数据库文件."

# =============================================================================

show_input "请输入 php-fpm 的端口, 留空则默认为 9000."
read php_port
echo ""

echo "正在创建 php-fpm 运行环境."
docker run -d --restart always \
    --name mynuaa_php \
    --net test.my.nuaa.edu.cn \
    --ip 172.30.121.3 \
    -p ${php_port:-9000}:9000 \
    -v $DIR/hosts:/etc/hosts \
    -v $DIR/www:/www \
    --link mynuaa_db:db \
    $PHP_IMAGE:$PHP_TAG
echo -e "已启动 php-fpm 运行环境.\n"

warnings="$warnings\n* 如果某一项目无法访问, 请检查文件名以 .sample 结尾的配置文件."

# =============================================================================

show_input "请输入 nginx 的端口, 留空则默认为 80."
read nginx_port
echo ""

echo "正在创建 nginx 运行环境."
docker run -d --restart always \
    --name mynuaa_nginx \
    --net test.my.nuaa.edu.cn \
    --ip 172.30.121.4 \
    -p ${nginx_port:-80}:80 \
    -v $DIR/hosts:/etc/hosts \
    -v $DIR/config/nginx:/etc/nginx \
    --volumes-from mynuaa_php \
    $NGINX_IMAGE:$NGINX_TAG
echo -e "已启动 nginx 运行环境.\n"

# =============================================================================

show_input "请输入 memcached 的端口, 留空则默认为 11211."
read mc_port
echo ""

echo "正在创建 memcached 运行环境."
docker run -d --restart always \
    --name mynuaa_mc \
    --net test.my.nuaa.edu.cn \
    --ip 172.30.121.5 \
    -p ${mc_port:-11211}:11211 \
    -v $DIR/hosts:/etc/hosts \
    $MC_IMAGE:$MC_TAG
echo -e "已启动 memcached 运行环境.\n"

# =============================================================================

echo "正在为 php-fpm 运行环境安装扩展."
docker exec mynuaa_php bash -c "echo 'deb http://mirrors.ustc.edu.cn/debian/ jessie main' > /etc/apt/sources.list"
docker exec mynuaa_php bash -c "echo 'deb http://mirrors.ustc.edu.cn/debian/ jessie-updates main' >> /etc/apt/sources.list"
docker exec mynuaa_php bash -c "apt-get update && apt-get install -y libfreetype6-dev libjpeg62-turbo-dev libmcrypt-dev libpng12-dev libicu-dev"
docker exec mynuaa_php bash -c "docker-php-ext-install mysqli pdo_mysql iconv mbstring intl" > /dev/null
docker exec mynuaa_php bash -c "docker-php-ext-configure gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/" > /dev/null
docker exec mynuaa_php bash -c "docker-php-ext-install gd" > /dev/null
docker restart mynuaa_php
echo -e "扩展安装成功.\n"

# =============================================================================

echo -e "所有操作均执行成功.\n"
echo -e "=============================================================================\n"
echo -e "注意事项:\n$warnings"
