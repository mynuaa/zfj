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
PHP_IMAGE="daocloud.io/click_04/docker-php-image"
PHP_TAG="latest"
NGINX_IMAGE="nginx"
NGINX_TAG="latest"
MC_IMAGE="memcached"
MC_TAG="latest"
NODE_IMAGE="node"
NODE_TAG="latest"
COMPOSER_IMAGE="composer"
COMPOSER_TAG="latest"

PARSOID_TAG="0.7.1"

function show_input() {
    echo -e -n "$1\n> "
}

clear

# =============================================================================

echo "创建纸飞机线上环境"
echo ""
echo "该脚本将会依次执行如下操作:"
echo "  1. 下载 $MARIADB_IMAGE:$MARIADB_TAG, $PHP_IMAGE:$PHP_TAG, $NGINX_IMAGE:$NGINX_TAG, $MC_IMAGE:$MC_TAG, $NODE_IMAGE:$NODE_TAG, $COMPOSER_IMAGE:$COMPOSER_TAG 几个镜像"
echo "  2. 创建 mariadb 运行环境"
echo "  3. 创建 php-fpm 运行环境"
echo "  4. 创建 nginx 运行环境"
echo "  5. 创建 memcached 运行环境"
echo "  6. 初始化 parsoid 项目"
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
docker_pull $COMPOSER_IMAGE $COMPOSER_TAG

# =============================================================================

show_input "请输入数据库对本机暴露的端口, 留空则默认为 3306."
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
    -v $DIR/database/schema.sql:/tmp/schema.sql \
    -e MYSQL_ROOT_PASSWORD=${db_pass:-root} \
    $MARIADB_IMAGE:$MARIADB_TAG
echo -e "已启动 mariadb 运行环境.\n"

warnings="$warnings\n* 请输入 ./db_import.sh 导入数据库数据."

# =============================================================================

show_input "请输入 php-fpm 对本机暴露的端口, 留空则默认为 9000."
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
    -e MYNUAA_ROOT_PATH=///www \
    --link mynuaa_db:db \
    $PHP_IMAGE:$PHP_TAG
echo -e "已启动 php-fpm 运行环境.\n"

warnings="$warnings\n* 请检查根目录下的 www/config_all.php.sample 文件."
warnings="$warnings\n* 对于需要构建才能运行的特殊项目，请检查 build-scripts 目录下的脚本文件."

# =============================================================================

show_input "请输入 nginx 对本机暴露的端口, 留空则默认为 80."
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

show_input "请输入 memcached 对本机暴露的端口, 留空则默认为 11211."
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

echo "正在初始化 parsoid..."
$DIR/node-exec.sh "cd /www/parsoid-$PARSOID_TAG && yarn install"
docker run -d --restart always \
    --name mynuaa_parsoid \
    --net test.my.nuaa.edu.cn \
    --ip 172.30.121.6 \
    -p 8142:8142 \
    -v $DIR/hosts:/etc/hosts \
    -v $DIR/www:/www \
    -v $DIR/npm-cache:/root/.npm \
    -e YARN_CACHE_FOLDER=///root/.npm \
    $NODE_IMAGE:$NODE_TAG \
    bash -c "cd /www/parsoid-$PARSOID_TAG && yarn start"
echo "初始化成功."

# =============================================================================

echo -e "所有操作均执行成功.\n"
echo -e "=============================================================================\n"
echo -e "注意事项:\n$warnings"
