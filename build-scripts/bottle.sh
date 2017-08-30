#!/bin/bash

BASEPATH=$(cd `dirname $0`; pwd)

$BASEPATH/../node-exec.sh "cd /www/bottle && yarn install && yarn run build"
