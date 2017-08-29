#!/bin/bash

# Author: Rex
# For initialize synlogin

function log {
	case $1 in
	'info')
		echo -e '\033[32m[info]\033[0m '$2
		;;
	'warning')
		echo -e '\033[33m[warning]\033[0m '$2
		;;
	'error')
		echo -e '\033[31m[error]\033[0m '$2
		;;
	'input')
		echo -e '\033[35m[input]\033[0m '$2
		echo -n '> '
		;;
	esac
}

function generate_key {
	if [ -d cert ]; then
		rm -rf cert
	fi
	mkdir cert && cd cert
	openssl genrsa -out private_key.pem 2048 2> /dev/null
	openssl rsa -in private_key.pem -pubout -out public_key.pem 2> /dev/null
	openssl rsa -pubin -inform PEM -modulus -noout < public_key.pem > js_public_key.dat 2> /dev/null
	sed 's/Modulus=//g' js_public_key.dat > .tmp_js_public_key.dat
	mv .tmp_js_public_key.dat js_public_key.dat
}

log input '请输入应用名称。'
read app_name
log info '已确定应用名称：'$app_name
log info '生成本应用证书……'
generate_key
log info '证书生成完成。'
log info '与 sso 交换公钥……'
sso_path='/data/www/sso'
while [ ! -f $sso_path/DO_NOT_REMOVE.sso.flag ]; do
	log error $sso_path' 不是正确的 sso 的路径，请手动输入。'
	log input 'Windows 环境下请输入"/盘符/路径/sso"，例如"/e/zfj/sso"。'
	read sso_path
done
log info '确定 sso 路径为：'$sso_path
if [ ! -d $sso_path/cert ]; then
	log error '目录 '$sso_path/cert' 不存在！无法继续执行脚本。'
	exit
fi
log info '将 public_key 复制到 sso 目录下……'
cp public_key.pem $sso_path/cert/"$app_name"_public_key.pem
log info '将 sso 的 public_key 复制到本应用目录下……'
cp $sso_path/cert/public_key.pem sso_public_key.pem
log info '公钥交换完成。'

log info '程序初始化完成，可以正常使用了。'
