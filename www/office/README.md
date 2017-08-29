# 纸飞机微信/办公系统

## 安装

    1. 复制config.php.sample 为config.php

    2. 针对里面内容进行修改
    主要修改数据库地址，
    以及'CURL_HOST'，改成自己本地对应到discuz的url（比如我访问localhost/zhifeiji/ 是进入论坛，则改成http://localhost/zhifeiji）

    3. 在数据库中新建office数据库，并导入项目中的sql_office.sql

    4. 导入后进入office数据库，选择user数据表，添加一条数据，username：admin，user_id：1，group：1，其余都改成TEST

    5. 测试

    6. dubug

    7. 完成

    8. 执行office文件夹下的initialize.sh

    9.针对微信页面的调试
        在页面中添加参数?debug=true即可调试页面，若要调试微信请求则是用config.php的openid


待续。。。