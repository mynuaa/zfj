#xiaohongmao

## 安装

    1. 在自己记得住的地方git clone

    2. 在数据库中新建volunteer数据库，并导入项目中的volunteer.sql
    
    3. 进入小红帽项目文件夹/config/,复制config_ucenter.inc.php.sample 为cconfig_ucenter.inc.php,复制db.inc.php.sample为db.inc.php
        对应的改UC_DBTABLEPRE，为'`ucenter`.uc_'视具体情况定
        
    4. 然后看报错debug直到可以运行为止