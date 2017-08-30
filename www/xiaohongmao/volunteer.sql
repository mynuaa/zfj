-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: 2016-04-27 14:42:12
-- 服务器版本： 5.6.17
-- PHP Version: 5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `volunteer`
--
CREATE DATABASE IF NOT EXISTS `volunteer` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `volunteer`;

-- --------------------------------------------------------

--
-- 表的结构 `activite_group`
--

CREATE TABLE IF NOT EXISTS `activite_group` (
  `act_group_id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `group_name` char(20) NOT NULL,
  PRIMARY KEY (`act_group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `activities`
--

CREATE TABLE IF NOT EXISTS `activities` (
  `aid` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `hoster` mediumint(8) unsigned NOT NULL,
  `act_group_id` mediumint(8) DEFAULT NULL,
  `type` char(20) NOT NULL,
  `place` char(60) NOT NULL,
  `time_beg` int(10) unsigned NOT NULL,
  `time_end` int(10) unsigned NOT NULL,
  `time_apply_end` int(10) NOT NULL COMMENT '报名截止日期',
  `time_last` smallint(4) unsigned NOT NULL,
  `title` char(60) NOT NULL,
  `content` text NOT NULL,
  `status` tinyint(3) unsigned NOT NULL DEFAULT '0',
  `update` int(10) unsigned NOT NULL,
  PRIMARY KEY (`aid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `advises`
--

CREATE TABLE IF NOT EXISTS `advises` (
  `vid` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `uid` mediumint(8) unsigned NOT NULL,
  `title` char(60) NOT NULL,
  `content` text NOT NULL,
  `time` int(10) unsigned NOT NULL,
  `reply` text,
  `rtime` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`vid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `apply`
--

CREATE TABLE IF NOT EXISTS `apply` (
  `apply_id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `uid` mediumint(10) unsigned NOT NULL,
  `aid` mediumint(10) unsigned NOT NULL,
  `time` int(10) unsigned NOT NULL,
  `status` tinyint(3) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`apply_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `friend_link`
--

CREATE TABLE IF NOT EXISTS `friend_link` (
  `fid` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `name` char(40) NOT NULL,
  `url` char(60) NOT NULL,
  PRIMARY KEY (`fid`)
) ENGINE=InnoDBDEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `fulldata`
--

CREATE TABLE IF NOT EXISTS `fulldata` (
  `xh` varchar(15) DEFAULT NULL,
  `xm` varchar(24) DEFAULT NULL,
  `yxh` varchar(3) DEFAULT NULL,
  `bh` varchar(10) DEFAULT NULL,
  `nj` varchar(4) DEFAULT NULL,
  `sfzh` varchar(18) DEFAULT NULL,
  `xb` varchar(2) DEFAULT NULL,
  `rxnf` varchar(4) DEFAULT NULL,
  `xl` varchar(4) DEFAULT NULL,
  `xz` varchar(1) DEFAULT NULL,
  `xq` varchar(10) DEFAULT NULL
) ENGINE=InnoDBDEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `hoster`
--

CREATE TABLE IF NOT EXISTS `hoster` (
  `hoster_id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `uid` mediumint(8) unsigned DEFAULT NULL,
  `hoster_name` char(50) NOT NULL,
  `status` tinyint(3) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`hoster_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `join`
--

CREATE TABLE IF NOT EXISTS `join` (
  `join_id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `uid` mediumint(8) unsigned NOT NULL,
  `aid` mediumint(8) NOT NULL,
  `title` varchar(60) NOT NULL,
  `hoster` mediumint(8) NOT NULL,
  `hoster_name` char(50) NOT NULL,
  `type` tinyint(3) unsigned NOT NULL,
  `time_last` int(10) unsigned NOT NULL,
  `sub_time` int(10) unsigned NOT NULL,
  `status` tinyint(3) unsigned DEFAULT '0',
  PRIMARY KEY (`join_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `message`
--

CREATE TABLE IF NOT EXISTS `message` (
  `msg_id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `record_id` varchar(10) NOT NULL,
  `manage_uid` mediumint(8) unsigned NOT NULL,
  `content` text NOT NULL,
  PRIMARY KEY (`msg_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `notice`
--

CREATE TABLE IF NOT EXISTS `notice` (
  `nid` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `uid` mediumint(8) unsigned NOT NULL,
  `priority` tinyint(4) DEFAULT '0' COMMENT '优先级（置顶',
  `title` char(60) NOT NULL,
  `time` int(10) unsigned NOT NULL,
  `content` text NOT NULL,
  `status` tinyint(3) unsigned NOT NULL DEFAULT '0',
  `type` tinyint(2) unsigned NOT NULL DEFAULT '0' COMMENT '消息类型',
  PRIMARY KEY (`nid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- 表的结构 `user`
--

CREATE TABLE IF NOT EXISTS `user` (
  `uid` mediumint(8) unsigned NOT NULL,
  `stu_num` char(20) NOT NULL,
  `name` char(20) NOT NULL,
  `sex` tinyint(1) unsigned DEFAULT NULL,
  `birthday` int(10) unsigned DEFAULT NULL,
  `phone_num` char(20) DEFAULT NULL,
  `nation` tinyint(4) DEFAULT NULL,
  `height` tinyint(4) unsigned DEFAULT NULL,
  `college` tinyint(4) DEFAULT NULL,
  `grade` smallint(4) unsigned DEFAULT NULL,
  `major` char(40) DEFAULT NULL,
  `intention` mediumint(4) unsigned DEFAULT NULL,
  `intention_more` varchar(255) DEFAULT NULL,
  `free_time` mediumint(4) unsigned DEFAULT NULL,
  `free_time_more` varchar(255) DEFAULT NULL,
  `hobby` varchar(255) DEFAULT NULL,
  `experience` varchar(255) DEFAULT NULL,
  `award` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `act_time` mediumint(8) unsigned NOT NULL DEFAULT '0',
  `adminid` tinyint(3) unsigned NOT NULL DEFAULT '1',
  `update` int(10) unsigned NOT NULL,
  PRIMARY KEY (`uid`)
) ENGINE=InnoDBDEFAULT CHARSET=utf8mb4;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
