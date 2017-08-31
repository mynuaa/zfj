#!/bin/bash

# =============================================================================
# Execute php commands
# Author: Rex Zeng
# Notice: BEFORE MODIFYING THIS FILE, PLZ **FULLY** UNDERSTAND
#         WHAT YOU ARE DOING AND HOW THE SCRIPT WILL PERFORM.
# =============================================================================

WINDOWS="1"
if [[ `uname -s` == Linux* ]]; then WINDOWS="0"; fi
if [[ `uname -s` == Darwin* ]]; then WINDOWS="0"; fi

# We'd better use absolute path in docker commands
if [[ "$WINDOWS" == "0" ]]
    then DIR=$(cd "$(dirname "$0")" && pwd)
    else DIR=$(cd "$(dirname "$0")" && pwd -W)
fi

PHP_IMAGE="daocloud.io/click_04/docker-php-image"
PHP_TAG="latest"

PREVIOUS_DOCKER_ID=`docker ps -f name=mynuaa_php_exec -q`
if [[ "$PREVIOUS_DOCKER_ID" != "" ]]
then
    echo "Stopping previous docker image "$PREVIOUS_DOCKER_ID
    docker stop mynuaa_php_exec && docker rm mynuaa_php_exec
fi

docker run --rm \
    --name mynuaa_php_exec \
    --net test.my.nuaa.edu.cn \
    -v $DIR/hosts:/etc/hosts \
    -v $DIR/www:/www \
    $PHP_IMAGE:$PHP_TAG \
    bash -c "$@"
