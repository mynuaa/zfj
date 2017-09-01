#!/bin/bash

BASEPATH=$(cd `dirname $0`; pwd)

WINDOWS="1"
if [[ `uname -s` == Linux* ]]; then WINDOWS="0"; fi
if [[ `uname -s` == Darwin* ]]; then WINDOWS="0"; fi

if [[ "$WINDOWS" == "0" ]]
    then ROOTPATH=$(cd `dirname $0`/..; pwd)
    else ROOTPATH=$(cd `dirname $0`/..; pwd -W)
fi

COMPOSER_IMAGE="composer"
COMPOSER_TAG="latest"

APPPATH=$ROOTPATH/www/evaluation

mkdir $APPPATH/storage
mkdir $APPPATH/storage/app
mkdir $APPPATH/storage/framework
mkdir $APPPATH/storage/framework/cache
mkdir $APPPATH/storage/framework/sessions
mkdir $APPPATH/storage/framework/views
mkdir $APPPATH/storage/logs

docker run --rm \
    --name mynuaa_composer_exec \
    -v $ROOTPATH/www/evaluation:/app \
    -v $ROOTPATH/composer-cache:/tmp \
    $COMPOSER_IMAGE:$COMPOSER_TAG \
    bash -c "composer install --ignore-platform-reqs --no-scripts"

$BASEPATH/../php-exec.sh "cd /www/evaluation && php artisan migrate --no-interaction --force"

# for Laravel old version

FILES=$BASEPATH/evaluation-files
ILLUMINATE=$ROOTPATH/www/evaluation/vendor/laravel/framework/src/Illuminate

cp $FILES/EncryptionServiceProvider.php $ILLUMINATE/Encryption
cp $FILES/Encrypter.php $ILLUMINATE/Encryption
cp $FILES/C-Encrypter.php $ILLUMINATE/Contracts/Encryption/Encrypter.php
