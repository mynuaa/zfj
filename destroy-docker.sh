#!/bin/bash

# =============================================================================
# Destroy zfj development runtime
# Author: Rex Zeng
# Notice: BEFORE MODIFYING THIS FILE, PLZ **FULLY** UNDERSTAND
#         WHAT YOU ARE DOING AND HOW THE SCRIPT WILL PERFORM.
# =============================================================================

# no need to `set -e``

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

function show_input() {
    echo -e -n "$1\n> "
}

clear

# =============================================================================

echo "销毁纸飞机线上项目"
echo ""
echo "该脚本将会依次执行如下操作:"
echo "  1. 停止并销毁 mynuaa_nginx 容器"
echo "  2. 停止并销毁 mynuaa_php 容器"
echo "  3. 停止并销毁 mynuaa_db 容器"
echo "  4. 停止并销毁 mynuaa_mc 容器"
echo "  5. 询问是否删除 $MARIADB_IMAGE:$MARIADB_TAG, $PHP_IMAGE:$PHP_TAG, $NGINX_IMAGE:$NGINX_TAG, $MC_IMAGE:$MC_TAG, $NODE_IMAGE:$NODE_TAG, $COMPOSER_IMAGE:$COMPOSER_TAG 几个镜像"
echo "此脚本并非完全销毁: 存在于本机的代码与配置文件依旧会保留, 可以通过 create-docker.sh 重新创建运行环境."
echo ""

show_input "若确认无误, 请输入小写的 'destroy' 并按下回车, 其余输入将放弃脚本的执行."
read cmd
echo ""

if [[ "$cmd" != "destroy" ]]
then
    echo "你放弃了脚本的执行."
    exit
fi

# =============================================================================

function stop_and_destroy() {
    echo -n "正在停止 $1..."
    docker stop $1 > /dev/null
    echo -n "已停止, 正在销毁..."
    docker rm $1 > /dev/null
    echo -e "已销毁.\n"
}

stop_and_destroy mynuaa_nginx
stop_and_destroy mynuaa_php
stop_and_destroy mynuaa_db
stop_and_destroy mynuaa_mc

# =============================================================================

echo -n "删除虚拟网络..."
docker network rm test.my.nuaa.edu.cn
echo -e "成功.\n"

# =============================================================================

echo "是否要删除 $MARIADB_IMAGE:$MARIADB_TAG, $PHP_IMAGE:$PHP_TAG, $NGINX_IMAGE:$NGINX_TAG, $MC_IMAGE:$MC_TAG 几个镜像?"
echo "注意: 在纸飞机的项目以外，你的所有基于这几个镜像的项目都会受影响!"
echo ""

show_input "如果要删除，请输入小写的 'clearall' 并按下回车, 其余输入将放弃删除操作."
read cmd
echo ""

if [[ "$cmd" != "clearall" ]]
then
    echo -e "你放弃了删除操作.\n"
else
    echo "正在删除镜像..."
    docker rmi $MARIADB_IMAGE:$MARIADB_TAG
    docker rmi $PHP_IMAGE:$PHP_TAG
    docker rmi $NGINX_IMAGE:$NGINX_TAG
    docker rmi $MC_IMAGE:$MC_TAG
    echo -e "删除完成.\n"
fi

# =============================================================================

echo -e "所有操作均执行成功.\n"
