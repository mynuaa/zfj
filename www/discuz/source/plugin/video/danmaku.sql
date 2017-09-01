--
-- Table structure for table `cdb_video_danmaku`
--

DROP TABLE IF EXISTS `cdb_video_danmaku`;
CREATE TABLE `cdb_video_danmaku` (
  `danmaku_id` int(11) NOT NULL AUTO_INCREMENT,
  `danmaku_player` varchar(50) NOT NULL,
  `danmaku_author` int(11) NOT NULL,
  `danmaku_time` float NOT NULL,
  `danmaku_text` varchar(100) NOT NULL,
  `danmaku_color` varchar(10) NOT NULL,
  `danmaku_type` varchar(6) NOT NULL,
  PRIMARY KEY (`danmaku_id`, `danmaku_player`, `danmaku_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='视频区的弹幕数据。';