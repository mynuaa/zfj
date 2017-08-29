--
-- Table structure for table `cdb_calendar_cont`
--

DROP TABLE IF EXISTS `cdb_calendar_cont`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cdb_calendar_cont` (
  `id` mediumint(8) NOT NULL AUTO_INCREMENT,
  `fid` int(4) NOT NULL,
  `day_beg` int(10) NOT NULL,
  `day_end` int(10) NOT NULL,
  `title` char(80) DEFAULT NULL,
  `url` char(80) DEFAULT NULL,
  `group` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=374 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
