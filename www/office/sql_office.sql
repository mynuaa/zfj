-- MySQL dump 10.13  Distrib 5.6.17, for Win64 (x86_64)
--
-- Host: localhost    Database: office
-- ------------------------------------------------------
-- Server version	5.5.50-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `act_form_ktv`
--

DROP TABLE IF EXISTS `act_form_ktv`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `act_form_ktv` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `musicname` text,
  `singer` text,
  `description` text,
  `openid` varchar(40) NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `expiretime` int(11) NOT NULL,
  `posttime` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='2017毕业季露天ktv数据统计';
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- 表的结构 `christmas_music_list`
--

CREATE TABLE IF NOT EXISTS `christmas_music_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(35) NOT NULL,
  `author` varchar(35) NOT NULL,
  `url` text NOT NULL,
  `lrc` text NOT NULL,
  `list` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='蛋蛋晚会宣传用扫码页面音乐库';

--
-- Table structure for table `config`
--

DROP TABLE IF EXISTS `config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `config` (
  `name` varchar(50) NOT NULL,
  `value` text NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='配置信息';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `feedback_list`
--

DROP TABLE IF EXISTS `feedback_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedback_list` (
  `fb_id` int(11) NOT NULL AUTO_INCREMENT,
  `fb_user` varchar(100) NOT NULL,
  `fb_time` int(11) NOT NULL,
  PRIMARY KEY (`fb_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `feedback_post`
--

DROP TABLE IF EXISTS `feedback_post`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedback_post` (
  `fb_post_id` int(11) NOT NULL AUTO_INCREMENT,
  `fb_post_content` text NOT NULL,
  `fb_post_time` int(11) NOT NULL,
  `fb_post_belong` int(11) NOT NULL,
  PRIMARY KEY (`fb_post_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `fm_record`
--

DROP TABLE IF EXISTS `fm_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fm_record` (
  `fm_id` int(11) NOT NULL AUTO_INCREMENT,
  `fm_musicname` varchar(100) NOT NULL COMMENT '歌曲名称',
  `fm_author` varchar(50) NOT NULL COMMENT '演唱者',
  `fm_wish` text NOT NULL COMMENT '祝福语',
  `fm_anonymous` tinyint(1) NOT NULL COMMENT '匿名点歌',
  `fm_time` datetime NOT NULL COMMENT '添加时间',
  `fm_add_user` varchar(50) NOT NULL COMMENT '添加者',
  PRIMARY KEY (`fm_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信点歌记录';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `form_ktv`
--

DROP TABLE IF EXISTS `form_ktv`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `form_ktv` (
  `ktv_id` int(11) NOT NULL AUTO_INCREMENT,
  `ktv_stuid` varchar(20) NOT NULL,
  `ktv_stuname` varchar(50) NOT NULL,
  `ktv_contact` varchar(50) NOT NULL,
  `ktv_musicname` varchar(100) NOT NULL,
  `ktv_time` int(11) NOT NULL,
  `ktv_addtime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `ktv_openid` varchar(100) NOT NULL,
  PRIMARY KEY (`ktv_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `form_mc_join`
--

DROP TABLE IF EXISTS `form_mc_join`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `form_mc_join` (
  `join_openid` varchar(50) NOT NULL,
  `join_name` varchar(20) NOT NULL,
  `join_stu_num` varchar(20) NOT NULL,
  `join_qq` varchar(20) NOT NULL,
  `join_mobile` varchar(15) NOT NULL,
  `join_type` int(11) NOT NULL,
  `join_username` varchar(50) NOT NULL,
  UNIQUE KEY `join_openid` (`join_openid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `form_pic_vote`
--

DROP TABLE IF EXISTS `form_pic_vote`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `form_pic_vote` (
  `vote_openid` varchar(100) NOT NULL,
  `vote_items` varchar(190) DEFAULT NULL,
  PRIMARY KEY (`vote_openid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `form_wechat_joinforum`
--

DROP TABLE IF EXISTS `form_wechat_joinforum`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `form_wechat_joinforum` (
  `join_id` int(11) NOT NULL AUTO_INCREMENT,
  `join_openid` varchar(100) NOT NULL,
  `join_name` varchar(45) NOT NULL,
  `join_qq` varchar(45) NOT NULL,
  `join_stu_num` varchar(45) NOT NULL,
  `join_major` varchar(45) NOT NULL,
  `join_username` varchar(45) NOT NULL,
  `join_mobile` varchar(45) NOT NULL,
  `join_departments` varchar(45) NOT NULL,
  `join_why` text,
  `join_dream` text,
  `join_sug` text,
  PRIMARY KEY (`join_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `form_wechat_joinus`
--

DROP TABLE IF EXISTS `form_wechat_joinus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `form_wechat_joinus` (
  `join_id` int(11) NOT NULL AUTO_INCREMENT,
  `join_openid` varchar(100) NOT NULL,
  `join_name` varchar(50) NOT NULL,
  `join_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `join_qq` int(11) NOT NULL,
  `join_stu_num` varchar(20) NOT NULL,
  `join_major` varchar(50) NOT NULL,
  `join_mobile` varchar(20) NOT NULL,
  `join_departments` text NOT NULL,
  `join_why` text NOT NULL,
  `join_duty` text NOT NULL,
  `join_username` varchar(50) NOT NULL,
  `join_hobby` text NOT NULL,
  `join_exp` text NOT NULL,
  `join_status` varchar(100) NOT NULL DEFAULT '0',
  PRIMARY KEY (`join_id`),
  UNIQUE KEY `join_openid` (`join_openid`),
  KEY `join_time` (`join_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `knowledge`
--

DROP TABLE IF EXISTS `knowledge`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `knowledge` (
  `know_id` int(11) NOT NULL AUTO_INCREMENT,
  `know_status` int(11) NOT NULL COMMENT '0为待审核，1为已通过，2为未通过',
  `know_title` varchar(100) NOT NULL,
  `know_uploader` varchar(20) NOT NULL,
  `know_content` text NOT NULL,
  `know_type` int(11) NOT NULL COMMENT '0为问题，1为文章',
  `know_tag` varchar(10) NOT NULL,
  `know_fulltext` text,
  PRIMARY KEY (`know_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='知识库';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `material_allmaterial`
--

DROP TABLE IF EXISTS `material_allmaterial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `material_allmaterial` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `count` int(11) NOT NULL,
  `append` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `rental` int(11) NOT NULL DEFAULT '0',
  `deposit` int(11) NOT NULL DEFAULT '0',
  `note` text NOT NULL COMMENT '添加物品时的备注',
  `consumables` varchar(255) NOT NULL,
  `kind` varchar(255) NOT NULL,
  `can_borrow` tinyint(1) NOT NULL DEFAULT '0',
  `deleteornot` int(11) NOT NULL DEFAULT '0' COMMENT '默认未删除为0删除为1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `material_borrowednotes`
--

DROP TABLE IF EXISTS `material_borrowednotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `material_borrowednotes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `borrowedname` varchar(255) NOT NULL,
  `borrowednumber` varchar(255) NOT NULL,
  `person` varchar(255) NOT NULL,
  `handler` varchar(20) NOT NULL,
  `pawn` varchar(255) NOT NULL,
  `borrowedtime` datetime NOT NULL,
  `returntime` datetime DEFAULT NULL,
  `remarks` longtext,
  `returnornot` int(11) NOT NULL DEFAULT '0' COMMENT '默认为未归还0，归还为1',
  `deleteornot` int(11) NOT NULL DEFAULT '0' COMMENT '默认为0未删除。删除为1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `material_orders`
--

DROP TABLE IF EXISTS `material_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `material_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status` int(11) NOT NULL DEFAULT '0',
  `mid` int(11) NOT NULL,
  `openid` varchar(100) NOT NULL,
  `count` int(11) NOT NULL,
  `time_start` date NOT NULL,
  `time_end` date NOT NULL,
  `department` varchar(255) NOT NULL,
  `person` varchar(255) NOT NULL,
  `pawn` varchar(255) DEFAULT NULL,
  `ordered_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `comment` text,
  `handler` varchar(255) DEFAULT NULL,
  `deleteornot` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `mc_vote_results`
--

DROP TABLE IF EXISTS `mc_vote_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mc_vote_results` (
  `vote_openid` varchar(100) NOT NULL,
  `vote_items` varchar(190) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `mc_vote_works`
--

DROP TABLE IF EXISTS `mc_vote_works`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mc_vote_works` (
  `pic_id` int(11) NOT NULL,
  `pic_url` varchar(100) NOT NULL,
  `pic_author` varchar(45) NOT NULL,
  PRIMARY KEY (`pic_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `message_board`
--

DROP TABLE IF EXISTS `message_board`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `message_board` (
  `msg_id` int(11) NOT NULL AUTO_INCREMENT,
  `msg_openid` varchar(100) NOT NULL,
  `msg_username` varchar(100) NOT NULL,
  `msg_content` text NOT NULL,
  `msg_date` datetime NOT NULL,
  PRIMARY KEY (`msg_id`),
  KEY `msg_openid` (`msg_openid`),
  KEY `msg_date` (`msg_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='客服系统';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `project_list`
--

DROP TABLE IF EXISTS `project_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_list` (
  `project_id` int(11) NOT NULL AUTO_INCREMENT,
  `project_creator` varchar(20) NOT NULL,
  `project_last_modified` varchar(100) NOT NULL,
  `project_title` varchar(100) NOT NULL,
  `project_description` text NOT NULL,
  `project_deleted` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `project_timeline`
--

DROP TABLE IF EXISTS `project_timeline`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_timeline` (
  `timeline_id` int(11) NOT NULL AUTO_INCREMENT,
  `timeline_deadline` datetime NOT NULL,
  `timeline_content` text NOT NULL,
  `timeline_creator` varchar(20) NOT NULL,
  `timeline_department` varchar(100) NOT NULL,
  `timeline_project_id` int(11) NOT NULL,
  PRIMARY KEY (`timeline_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pw_list`
--

DROP TABLE IF EXISTS `pw_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pw_list` (
  `pw_id` int(11) NOT NULL AUTO_INCREMENT,
  `pw_title` varchar(50) NOT NULL COMMENT '飞机墙主题',
  `pw_maxFloor` int(11) NOT NULL,
  PRIMARY KEY (`pw_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='飞机墙版本列表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pw_post`
--

DROP TABLE IF EXISTS `pw_post`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pw_post` (
  `pw_post_id` int(11) NOT NULL AUTO_INCREMENT,
  `pw_unique_id` int(11) NOT NULL COMMENT '供前端使用的ID',
  `pw_id` int(11) NOT NULL,
  `pw_content` text NOT NULL,
  `pw_author` varchar(50) NOT NULL,
  `pw_avatar_url` text,
  `pw_msgid` varchar(100) NOT NULL,
  `pw_color` varchar(10) DEFAULT '#FFF',
  `pw_type` varchar(19) DEFAULT 'right',
  PRIMARY KEY (`pw_post_id`),
  UNIQUE KEY `pw_msgid_UNIQUE` (`pw_msgid`),
  KEY `pw_id` (`pw_id`),
  KEY `pw_author` (`pw_author`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='飞机墙内容列表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `repair_record`
--

DROP TABLE IF EXISTS `repair_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `repair_record` (
  `record_id` int(11) NOT NULL AUTO_INCREMENT,
  `openid` varchar(100) NOT NULL,
  `fwb_name` varchar(50) DEFAULT NULL,
  `stu_num` varchar(20) NOT NULL,
  `user_mobile` varchar(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `oem` varchar(50) NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `prob` varchar(100) NOT NULL,
  `add_time` datetime NOT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `method` varchar(100) DEFAULT NULL,
  `feedback` text,
  `grade` int(11) DEFAULT NULL,
  `manual` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`record_id`),
  KEY `fwb_name` (`fwb_name`),
  KEY `status` (`status`),
  KEY `oem` (`oem`),
  KEY `grade` (`grade`),
  KEY `end_time` (`end_time`),
  KEY `start_time` (`start_time`),
  KEY `manual` (`manual`),
  KEY `openid` (`openid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='服务部电脑维修记录';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `short_link`
--

DROP TABLE IF EXISTS `short_link`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `short_link` (
  `origin_link` varchar(190) NOT NULL,
  `short_link` varchar(10) NOT NULL,
  PRIMARY KEY (`origin_link`,`short_link`),
  UNIQUE KEY `origin_link_UNIQUE` (`origin_link`),
  UNIQUE KEY `short_link_UNIQUE` (`short_link`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sign_data`
--

DROP TABLE IF EXISTS `sign_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sign_data` (
  `sign_id` int(11) NOT NULL AUTO_INCREMENT,
  `sign_date` datetime NOT NULL,
  `sign_member` varchar(50) NOT NULL,
  `sign_retry` int(11) NOT NULL DEFAULT '0',
  `sign_success` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`sign_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='人员签到记录';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `temp_birthwish`
--

DROP TABLE IF EXISTS `temp_birthwish`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `temp_birthwish` (
  `openid` varchar(100) NOT NULL,
  `chosen` int(11) NOT NULL,
  PRIMARY KEY (`openid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `realname` varchar(50) NOT NULL,
  `mobile` varchar(13) NOT NULL,
  `group` int(11) NOT NULL DEFAULT '100',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  KEY `status` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='绑定的用户';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `wechat_pic_url`
--

DROP TABLE IF EXISTS `wechat_pic_url`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wechat_pic_url` (
  `pic_id` int(11) NOT NULL AUTO_INCREMENT,
  `pic_author_openid` varchar(100) NOT NULL,
  `pic_url` text NOT NULL,
  `pic_author` varchar(50) NOT NULL,
  `pic_describe` text,
  `pic_deleted` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`pic_id`),
  UNIQUE KEY `pic_author_openid` (`pic_author_openid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping events for database 'office'
--

--
-- Dumping routines for database 'office'
--

CREATE TABLE IF NOT EXISTS `christmas_music_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(35) NOT NULL,
  `author` varchar(35) NOT NULL,
  `url` text NOT NULL,
  `lrc` text NOT NULL,
  `list` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COMMENT='蛋蛋晚会宣传用扫码页面音乐库' AUTO_INCREMENT=53 ;

# 解决微信获取 openid 接口方式变化的问题
CREATE TABLE `office`.`wechat_code_cache` (
  `cache_id` INT NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(100) NOT NULL,
  `openid` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`cache_id`),
  INDEX `code` (`code` ASC))
COMMENT = '微信这傻逼每次生成同一个 code，但每个 code 只能用一次，因此需要存一下 code 与 openid 的对应关系';

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2016-10-06 12:02:23
