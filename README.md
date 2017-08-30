# 纸飞机项目运行/开发环境

> 请认真阅读本文。

本项目跑在 Docker 上，使用 Git 做代码托管，请提前安装好这两个软件。

为了自身和组织的资料安全，千万要只从官方和可信网站下载软件，且尽可能下载最新版本。反面案例请参考：

* [爷爷奶奶都能看懂的 iOS 恶意代码事件科普](http://weibo.com/p/1001603888803550000430)
* [Xshell 多版本存在后门，或上传用户服务器账号密码](https://www.oschina.net/news/87722/xshell-has-security-vulnerability)
* [Git、SVN 和 Mercurial 控制系统爆出重大漏洞：可任意执行代码](http://www.sohu.com/a/164134046_465914)

## Docker 安装

### Windows、Mac 用户

> 下载链接及更详细的说明请点击 [这里](http://get.daocloud.io/#install-docker-for-mac-windows)。

Windows 版本必须满足 Windows 10 64 位，且开启 Hyper-V。

Hyper-V 是微软原生的虚拟化技术，占用资源更少，而且所有 VMWare 和 VirtualBox 支持的系统 Hyper-V 均可以完美支持，**但请注意 Hyper-V 与 VMWare 和 VirtualBox 均不兼容，因此如果老师强制要求使用后两款软件，或者你的系统不是 Windows 10 64 位，请不要开启 Hyper-V，可以使用 Docker Toolbox 来代替，或者不使用 Docker。**

Mac 版本必须满足 OS X 10.10.3 及以上，如果原本装有 4.3.30 以下版本的 VirtualBox，请升级，否则会出现兼容性问题。

### Linux 用户

直接执行如下命令即可。要求内核版本至少为 3.10，主流的 Linux 系统（Ubuntu、Debian、Centos 等）的最新稳定版均已支持。

```bash
curl -sSL https://get.daocloud.io/docker | sh
```

### 注意事项

由于 Docker 容器一旦创建好便无法修改映射的端口和挂载的目录，因此如果非必要，请勿移动此文件夹位置。如果必须要移动，请重新创建并运行容器。

## Git 安装

### Windows 用户

访问 [这里](https://git-scm.com/downloads) 下载。因为众所周知的原因速度会很慢，请备好梯子，或者使用迅雷等加速工具下载。

### Mac、Linux 用户

使用自带的包管理器安装，最好先换国内源，否则下载速度会很慢。

```bash
brew install git          # Mac，需要提前装好 HomeBrew
sudo apt-get install git  # Ubuntu、Debian
sudo yum install git      # CentOS
sudo pacman -S git        # ArchLinux
```

## 代码提交规范

本项目的 master 分支已被保护，无法直接 push 代码。开发者需要自行新建分支，写完之后推上去，提交合并请求。

Commit message 的格式暂定为 `项目名: 做了哪些修改`，推荐的 Commit message 示例：

* main: 修复了 create-docker 中 memcached 环境的 bug
* nginx: 修改了 gzip 的文件类型
* office: 添加了签到界面
* [checklist] bottle: 更新了 npm 的依赖，请执行 `yarn upgrade`
* [checklist] sso: 修改了用户数据表结构，请执行如下语句：

```sql
ALTER TABLE `users` ...
```

如果需要对线上的代码以外的地方做修改，请在标题起始处加上 `[checklist]` 字样。详情见示例。

## 安装指南

首先执行下面的命令：

```bash
# 克隆项目
git clone git@git.coding.net:Click_04/zfj.git

# 创建运行环境，如无特殊情况，全部使用默认选项即可
# 如果安装了 SQL Server、IIS 等软件，请改变端口选项
./create-docker.sh
```

然后连接数据库（Windows 用户推荐使用 [MySQL Workbench](https://dev.mysql.com/downloads/workbench/)，对于 MySQL 功能支持更全，其它操作系统可以使用 NaviCat 等工具），导入根目录中的 `database/schema.sql` 文件。

然后复制并修改根目录下的 `www/config_all.php.sample`，主要修改内容为数据库密码。

最后在浏览器中访问 `http://localhost` 即可看到论坛主页。如果之前修改过端口，请访问 `http://localhost:{nginx_port}`。

## 特殊项目

Bottle、五四评优等项目，由于使用了构建工具，因此需要额外构建之后才可以运行。构建脚本均位于根目录下的 `build-script` 文件夹中。

虽然线上环境中已经包含了 Node.js，但如果要在本地开发 Node.js 相关项目（例如 Vue 项目、Webhook 等），请再次独立安装 Node.js。安装步骤十分简单，请点击 [这里](http://nodejs.cn/download/) 下载。推荐安装完成之后换成国内源。

> 强烈推荐使用 `yarn` 作为包管理器。具体可以看 [这里](https://yarn.bootcss.com/docs/install.html)。

根目录下的 `node-exec.sh` 可以进入 Docker 中的 Node.js 环境并执行代码，例如：

```bash
./node-exec.sh "cd /www/bottle && yarn install"
```

## 目录结构

```text
zfj
├─build-scripts     # 特殊项目的构建脚本
├─config
│ └─nginx           # Nginx 配置文件
├─database          # 数据库文件
├─npm-cache         # Node.js 缓存目录
├─www               # 线上项目的代码
├─create-docker.sh  # 初始化运行环境
├─destroy-docker.sh # 销毁运行环境
└─node-exec.sh      # 进入 Node.js 环境中运行
└─restart-docker.sh # 重启运行环境
```
