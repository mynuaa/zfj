#!/bin/bash

# =============================================================================
# Execute nodejs commands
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

NODE_IMAGE="node"
NODE_TAG="latest"

PREVIOUS_DOCKER_ID=`docker ps -f name=mynuaa_node_exec -q`
if [[ "$PREVIOUS_DOCKER_ID" != "" ]]
then
    echo "Stopping previous docker image "$PREVIOUS_DOCKER_ID
    docker stop mynuaa_node_exec && docker rm mynuaa_node_exec
fi

docker run --rm \
    --name mynuaa_node_exec \
    --net test.my.nuaa.edu.cn \
    --ip 172.30.121.7 \
    -p 8080:8080 \
    -p 8142:8142 \
    -v $DIR/hosts:/etc/hosts \
    -v $DIR/www:/www \
    -v $DIR/npm-cache:/root/.npm \
    -e YARN_CACHE_FOLDER=///root/.npm \
    $NODE_IMAGE:$NODE_TAG \
    bash -c "$@"
