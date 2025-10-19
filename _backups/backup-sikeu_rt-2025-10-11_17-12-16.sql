-- SIKeu-RT SQL Backup
-- Tanggal: 2025-10-11 17:12:16
-- Database: sikeu_rt
-- --------------------------------------------------------



-- Struktur tabel untuk `iuran`
DROP TABLE IF EXISTS `iuran`;
CREATE TABLE `iuran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_warga` int(11) DEFAULT NULL,
  `id_transaksi` int(11) DEFAULT NULL,
  `bulan` varchar(2) NOT NULL,
  `tahun` varchar(4) NOT NULL,
  `jumlah_bayar` int(11) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_warga` (`id_warga`),
  KEY `id_transaksi` (`id_transaksi`),
  CONSTRAINT `iuran_ibfk_1` FOREIGN KEY (`id_warga`) REFERENCES `warga` (`id`) ON DELETE CASCADE,
  CONSTRAINT `iuran_ibfk_2` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=382 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `iuran`
INSERT INTO `iuran` VALUES("48","62","99","07","2025","20000","2025-07-05");
INSERT INTO `iuran` VALUES("49","44","100","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("50","45","101","01","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("51","62","102","01","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("52","62","103","02","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("53","62","104","03","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("54","62","105","04","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("55","62","106","05","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("56","62","107","06","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("57","62","108","08","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("58","62","109","09","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("59","62","110","10","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("60","80","111","01","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("61","80","112","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("62","80","113","03","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("63","80","114","04","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("64","80","115","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("65","80","116","06","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("66","80","117","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("67","80","118","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("68","64","119","01","2025","65000","2025-01-11");
INSERT INTO `iuran` VALUES("69","73","120","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("70","75","121","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("71","48","122","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("72","68","123","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("73","46","124","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("74","49","125","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("75","50","126","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("88","51","139","01","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("89","51","140","02","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("90","51","141","03","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("91","51","142","04","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("92","51","143","05","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("93","51","144","06","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("94","51","145","07","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("95","51","146","08","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("96","51","147","09","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("97","51","148","10","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("98","51","149","11","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("99","51","150","12","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("100","45","151","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("101","64","152","02","2025","65000","2025-02-15");
INSERT INTO `iuran` VALUES("102","64","153","03","2025","65000","2025-03-15");
INSERT INTO `iuran` VALUES("103","64","154","04","2025","65000","2025-03-15");
INSERT INTO `iuran` VALUES("104","64","155","05","2025","65000","2025-05-17");
INSERT INTO `iuran` VALUES("105","64","156","06","2025","65000","2025-06-14");
INSERT INTO `iuran` VALUES("106","64","157","07","2025","65000","2025-07-05");
INSERT INTO `iuran` VALUES("107","64","158","08","2025","65000","2025-08-09");
INSERT INTO `iuran` VALUES("108","73","159","02","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("109","73","160","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("110","73","161","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("111","73","162","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("112","73","163","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("113","73","164","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("114","73","165","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("115","75","166","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("116","75","167","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("117","75","168","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("118","75","169","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("119","75","170","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("120","75","171","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("121","75","172","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("122","79","173","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("123","79","174","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("124","79","175","01","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("125","79","176","02","2025","50000","2025-02-15");
INSERT INTO `iuran` VALUES("126","79","177","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("127","79","178","04","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("128","79","179","03","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("129","63","180","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("130","63","181","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("131","63","182","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("132","63","183","05","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("133","63","184","01","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("134","63","185","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("135","63","186","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("136","63","187","02","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("137","48","188","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("138","48","189","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("139","48","190","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("140","48","191","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("141","48","192","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("142","48","193","07","2025","20000","2025-07-05");
INSERT INTO `iuran` VALUES("143","48","194","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("144","69","195","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("145","69","196","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("146","69","197","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("147","69","198","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("148","69","199","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("149","69","200","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("150","69","201","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("151","69","202","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("152","55","203","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("153","55","204","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("154","55","205","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("155","55","206","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("156","55","207","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("157","55","208","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("158","55","209","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("159","55","210","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("160","49","211","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("161","49","212","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("162","49","213","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("163","49","214","05","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("164","49","215","06","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("165","49","216","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("166","49","217","08","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("167","71","218","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("168","71","219","02","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("169","71","220","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("170","71","221","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("171","71","222","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("172","71","223","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("173","71","224","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("174","71","225","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("175","45","226","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("176","45","227","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("177","45","228","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("178","45","229","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("179","45","230","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("180","45","231","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("181","68","232","02","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("182","68","233","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("183","68","234","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("184","68","235","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("185","68","236","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("186","68","237","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("187","68","238","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("188","46","239","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("189","46","240","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("190","46","241","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("191","46","242","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("192","46","243","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("193","46","244","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("194","46","245","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("195","72","246","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("196","72","247","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("197","72","248","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("198","72","249","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("199","72","250","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("200","72","251","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("201","72","252","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("202","72","253","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("203","44","254","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("204","44","255","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("205","44","256","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("206","44","257","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("207","44","258","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("208","44","259","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("209","44","260","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("210","54","261","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("211","54","262","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("212","54","263","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("213","54","264","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("214","54","265","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("215","54","266","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("216","54","267","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("217","54","268","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("218","77","269","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("219","77","270","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("220","77","271","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("221","77","272","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("222","77","273","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("223","77","274","06","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("224","77","275","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("225","77","276","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("226","59","277","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("227","59","278","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("228","59","279","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("229","59","280","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("230","59","281","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("231","59","282","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("232","59","283","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("233","70","284","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("234","70","285","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("235","70","286","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("236","70","287","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("237","70","288","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("238","70","289","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("239","70","290","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("240","70","291","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("241","76","292","01","2025","15000","2025-01-11");
INSERT INTO `iuran` VALUES("242","76","293","02","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("243","76","294","03","2025","15000","2025-03-15");
INSERT INTO `iuran` VALUES("244","76","295","04","2025","15000","2025-03-15");
INSERT INTO `iuran` VALUES("245","76","296","05","2025","15000","2025-05-17");
INSERT INTO `iuran` VALUES("246","76","297","06","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("247","76","298","07","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("248","76","299","08","2025","15000","2025-08-09");
INSERT INTO `iuran` VALUES("249","78","300","01","2025","15000","2025-02-15");
INSERT INTO `iuran` VALUES("250","78","301","02","2025","30000","2025-02-15");
INSERT INTO `iuran` VALUES("251","78","302","03","2025","15000","2025-05-17");
INSERT INTO `iuran` VALUES("252","78","303","04","2025","15000","2025-05-17");
INSERT INTO `iuran` VALUES("253","78","304","05","2025","15000","2025-05-17");
INSERT INTO `iuran` VALUES("254","78","305","06","2025","15000","2025-06-14");
INSERT INTO `iuran` VALUES("255","78","306","07","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("256","58","307","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("257","58","308","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("258","58","309","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("259","58","310","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("260","58","311","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("261","58","312","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("262","58","313","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("263","58","314","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("264","74","315","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("265","74","316","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("266","74","317","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("267","74","318","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("268","74","319","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("269","74","320","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("270","74","321","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("271","74","322","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("272","60","323","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("273","60","324","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("274","60","325","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("275","60","326","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("276","60","327","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("277","60","328","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("278","60","329","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("279","60","330","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("280","65","331","01","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("281","65","332","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("282","65","333","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("283","65","334","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("284","65","335","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("285","65","336","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("286","65","337","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("287","65","338","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("288","66","339","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("290","66","341","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("291","66","342","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("292","57","343","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("293","57","344","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("294","57","345","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("295","57","346","04","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("296","57","347","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("297","57","348","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("298","57","349","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("299","57","350","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("300","50","351","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("301","50","352","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("302","50","353","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("303","50","354","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("304","50","355","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("305","50","356","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("306","50","357","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("307","56","358","01","2025","20000","2025-01-11");
INSERT INTO `iuran` VALUES("308","56","359","02","2025","20000","2025-02-15");
INSERT INTO `iuran` VALUES("309","56","360","03","2025","20000","2025-03-15");
INSERT INTO `iuran` VALUES("310","56","361","04","2025","20000","2025-04-12");
INSERT INTO `iuran` VALUES("311","56","362","05","2025","20000","2025-05-17");
INSERT INTO `iuran` VALUES("312","56","363","06","2025","20000","2025-06-14");
INSERT INTO `iuran` VALUES("313","56","364","07","2025","20000","2025-07-05");
INSERT INTO `iuran` VALUES("314","56","365","08","2025","20000","2025-08-09");
INSERT INTO `iuran` VALUES("315","47","366","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("316","47","367","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("317","47","368","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("318","47","369","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("319","47","370","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("320","47","371","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("321","47","372","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("322","47","373","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("323","53","374","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("324","53","375","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("325","53","376","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("326","53","377","04","2025","25000","2025-04-12");
INSERT INTO `iuran` VALUES("327","53","378","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("328","53","379","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("329","53","380","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("330","53","381","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("331","81","382","01","2025","25000","2025-01-11");
INSERT INTO `iuran` VALUES("332","81","383","02","2025","25000","2025-02-15");
INSERT INTO `iuran` VALUES("333","81","384","03","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("334","81","385","04","2025","25000","2025-03-15");
INSERT INTO `iuran` VALUES("335","81","386","05","2025","25000","2025-05-17");
INSERT INTO `iuran` VALUES("336","81","387","06","2025","25000","2025-06-14");
INSERT INTO `iuran` VALUES("337","81","388","07","2025","25000","2025-07-05");
INSERT INTO `iuran` VALUES("338","81","389","08","2025","25000","2025-08-09");
INSERT INTO `iuran` VALUES("339","62","390","11","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("340","62","391","12","2025","15000","2025-07-05");
INSERT INTO `iuran` VALUES("342","62","393","01","2026","15000","2025-07-05");
INSERT INTO `iuran` VALUES("343","66","394","04","2025","0","2025-04-12");
INSERT INTO `iuran` VALUES("344","79","399","08","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("345","79","400","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("346","78","401","08","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("347","78","402","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("349","75","404","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("350","55","405","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("351","59","406","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("352","72","407","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("353","73","408","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("354","50","409","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("355","71","410","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("356","57","411","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("357","56","412","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("358","46","413","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("359","70","414","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("360","69","415","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("361","65","416","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("362","66","417","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("363","74","418","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("364","54","419","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("365","58","420","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("366","60","421","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("367","53","422","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("368","45","423","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("369","64","424","09","2025","45000","2025-09-13");
INSERT INTO `iuran` VALUES("370","47","425","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("371","44","426","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("372","80","427","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("373","77","428","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("374","76","429","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("375","48","430","09","2025","15000","2025-09-13");
INSERT INTO `iuran` VALUES("376","79","462","10","2025","15000","2025-10-11");
INSERT INTO `iuran` VALUES("377","79","463","10","2025","15000","2025-10-11");
INSERT INTO `iuran` VALUES("378","78","464","10","2025","15000","2025-10-11");
INSERT INTO `iuran` VALUES("379","74","465","10","2025","15000","2025-10-11");
INSERT INTO `iuran` VALUES("380","75","466","10","2025","15000","2025-10-11");
INSERT INTO `iuran` VALUES("381","57","467","10","2025","15000","2025-10-11");


-- Struktur tabel untuk `kas`
DROP TABLE IF EXISTS `kas`;
CREATE TABLE `kas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kas` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `saldo_awal` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','arsip') NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `kas`
INSERT INTO `kas` VALUES("1","Kas Utama RT","Kas operasional utama untuk iuran dan pengeluaran rutin.","5699200","aktif");


-- Struktur tabel untuk `kategori`
DROP TABLE IF EXISTS `kategori`;
CREATE TABLE `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(255) NOT NULL,
  `id_kas` int(11) DEFAULT NULL,
  `jenis_kategori` enum('pemasukan','pengeluaran') NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_kategori_kas` (`id_kas`),
  CONSTRAINT `fk_kategori_kas` FOREIGN KEY (`id_kas`) REFERENCES `kas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `kategori`
INSERT INTO `kategori` VALUES("1","Iuran Warga","1","pemasukan");
INSERT INTO `kategori` VALUES("2","Sumbangan","1","pemasukan");
INSERT INTO `kategori` VALUES("3","Kebersihan & Sampah","1","pengeluaran");
INSERT INTO `kategori` VALUES("4","Keamanan","1","pengeluaran");
INSERT INTO `kategori` VALUES("5","Perawatan Fasilitas","1","pengeluaran");
INSERT INTO `kategori` VALUES("6","Kegiatan Sosial","1","pengeluaran");
INSERT INTO `kategori` VALUES("7","Administrasi & ATK","1","pengeluaran");
INSERT INTO `kategori` VALUES("8","Lain-lain","1","pengeluaran");
INSERT INTO `kategori` VALUES("9","Konsumsi Acara Warga","1","pengeluaran");
INSERT INTO `kategori` VALUES("10","Kegiatan RW","1","pengeluaran");
INSERT INTO `kategori` VALUES("11","Lain-lain","1","pemasukan");
INSERT INTO `kategori` VALUES("12","Pembayaran Pajak Negara","1","pengeluaran");


-- Struktur tabel untuk `pembayaran_iuran_khusus`
DROP TABLE IF EXISTS `pembayaran_iuran_khusus`;
CREATE TABLE `pembayaran_iuran_khusus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_program` int(11) NOT NULL,
  `id_warga` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `jumlah_bayar` int(11) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_program` (`id_program`),
  KEY `id_warga` (`id_warga`),
  CONSTRAINT `fk_pembayaran_program` FOREIGN KEY (`id_program`) REFERENCES `program_iuran` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pembayaran_warga` FOREIGN KEY (`id_warga`) REFERENCES `warga` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `pembayaran_iuran_khusus`
INSERT INTO `pembayaran_iuran_khusus` VALUES("4","3","69","434","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("5","3","68","435","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("6","3","53","436","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("7","3","65","437","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("8","3","67","438","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("9","3","78","439","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("10","3","55","440","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("11","3","72","441","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("12","3","57","442","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("13","3","73","443","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("14","3","61","444","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("15","3","71","445","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("16","3","50","446","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("17","3","80","447","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("18","3","46","448","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("19","3","60","449","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("20","3","63","450","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("21","3","48","451","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("22","3","58","452","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("23","3","45","453","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("24","3","64","454","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("25","3","75","455","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("26","3","59","456","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("27","3","51","457","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("28","3","52","458","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("29","3","54","459","10000","2025-09-28");
INSERT INTO `pembayaran_iuran_khusus` VALUES("30","3","74","460","10000","2025-09-28");


-- Struktur tabel untuk `pengaturan`
DROP TABLE IF EXISTS `pengaturan`;
CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pengaturan` varchar(100) NOT NULL,
  `nilai_pengaturan` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_pengaturan` (`nama_pengaturan`)
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `pengaturan`
INSERT INTO `pengaturan` VALUES("1","nama_rt","RT. 02 / RW. 08");
INSERT INTO `pengaturan` VALUES("2","kelurahan","Tlogomulyo");
INSERT INTO `pengaturan` VALUES("3","kecamatan","Pedurungan");
INSERT INTO `pengaturan` VALUES("4","kota","Semarang");
INSERT INTO `pengaturan` VALUES("5","logo_path","uploads/logo_1755675514_SEMARANG.png");
INSERT INTO `pengaturan` VALUES("11","nama_ketua_rt","Legowo");
INSERT INTO `pengaturan` VALUES("17","nama_bendahara","Fajar Puji Nugroho");
INSERT INTO `pengaturan` VALUES("18","kota_saja","Semarang");
INSERT INTO `pengaturan` VALUES("36","nama_sekretaris","Riyanto Beni");
INSERT INTO `pengaturan` VALUES("49","nama_aplikasi","SIKeu RT");


-- Struktur tabel untuk `pertemuan`
DROP TABLE IF EXISTS `pertemuan`;
CREATE TABLE `pertemuan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal_pertemuan` date NOT NULL,
  `waktu_pertemuan` time DEFAULT NULL,
  `id_warga_tuan_rumah` int(11) DEFAULT NULL,
  `lokasi_tambahan` varchar(255) DEFAULT NULL,
  `agenda` text DEFAULT NULL,
  `notulensi` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_pertemuan_warga` (`id_warga_tuan_rumah`),
  CONSTRAINT `fk_pertemuan_warga` FOREIGN KEY (`id_warga_tuan_rumah`) REFERENCES `warga` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `pertemuan`
INSERT INTO `pertemuan` VALUES("2","2025-08-09","19:30:00","59","","","","2025-08-22 08:00:49");
INSERT INTO `pertemuan` VALUES("3","2025-07-05","19:30:00","55","","","","2025-08-22 11:24:09");
INSERT INTO `pertemuan` VALUES("4","2025-01-11","19:30:00","49","","","","2025-08-22 11:27:16");
INSERT INTO `pertemuan` VALUES("5","2025-02-15","19:30:00","50","","","","2025-08-22 11:27:43");
INSERT INTO `pertemuan` VALUES("6","2025-03-15","19:30:00",NULL,"","","","2025-08-22 11:28:59");
INSERT INTO `pertemuan` VALUES("7","2025-04-12","19:30:00","53","","","","2025-08-22 11:29:28");
INSERT INTO `pertemuan` VALUES("8","2025-05-17","19:30:00","54","","","","2025-08-22 11:29:54");
INSERT INTO `pertemuan` VALUES("9","2025-06-14","19:30:00","57","","","","2025-08-22 11:30:11");
INSERT INTO `pertemuan` VALUES("11","2025-09-13","19:30:00","60","","","","2025-09-13 12:04:35");


-- Struktur tabel untuk `program_iuran`
DROP TABLE IF EXISTS `program_iuran`;
CREATE TABLE `program_iuran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_program` varchar(255) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nominal_per_warga` int(11) NOT NULL,
  `tanggal_dibuat` date NOT NULL,
  `status` enum('aktif','selesai') NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (`id`),
  KEY `id_kategori` (`id_kategori`),
  CONSTRAINT `fk_program_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `program_iuran`
INSERT INTO `program_iuran` VALUES("3","Iuran Tambahan Pembelian Tempat Sampah","1","10000","2025-09-28","aktif");


-- Struktur tabel untuk `program_iuran_peserta`
DROP TABLE IF EXISTS `program_iuran_peserta`;
CREATE TABLE `program_iuran_peserta` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_program` int(11) NOT NULL,
  `id_warga` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `program_warga` (`id_program`,`id_warga`),
  KEY `id_program` (`id_program`),
  KEY `id_warga` (`id_warga`),
  CONSTRAINT `fk_peserta_program` FOREIGN KEY (`id_program`) REFERENCES `program_iuran` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_peserta_warga` FOREIGN KEY (`id_warga`) REFERENCES `warga` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `program_iuran_peserta`
INSERT INTO `program_iuran_peserta` VALUES("51","3","44");
INSERT INTO `program_iuran_peserta` VALUES("46","3","45");
INSERT INTO `program_iuran_peserta` VALUES("48","3","46");
INSERT INTO `program_iuran_peserta` VALUES("64","3","47");
INSERT INTO `program_iuran_peserta` VALUES("41","3","48");
INSERT INTO `program_iuran_peserta` VALUES("44","3","49");
INSERT INTO `program_iuran_peserta` VALUES("63","3","50");
INSERT INTO `program_iuran_peserta` VALUES("49","3","51");
INSERT INTO `program_iuran_peserta` VALUES("58","3","52");
INSERT INTO `program_iuran_peserta` VALUES("65","3","53");
INSERT INTO `program_iuran_peserta` VALUES("53","3","54");
INSERT INTO `program_iuran_peserta` VALUES("43","3","55");
INSERT INTO `program_iuran_peserta` VALUES("62","3","57");
INSERT INTO `program_iuran_peserta` VALUES("57","3","58");
INSERT INTO `program_iuran_peserta` VALUES("55","3","59");
INSERT INTO `program_iuran_peserta` VALUES("60","3","60");
INSERT INTO `program_iuran_peserta` VALUES("52","3","61");
INSERT INTO `program_iuran_peserta` VALUES("34","3","62");
INSERT INTO `program_iuran_peserta` VALUES("40","3","63");
INSERT INTO `program_iuran_peserta` VALUES("37","3","64");
INSERT INTO `program_iuran_peserta` VALUES("61","3","65");
INSERT INTO `program_iuran_peserta` VALUES("35","3","67");
INSERT INTO `program_iuran_peserta` VALUES("47","3","68");
INSERT INTO `program_iuran_peserta` VALUES("42","3","69");
INSERT INTO `program_iuran_peserta` VALUES("45","3","71");
INSERT INTO `program_iuran_peserta` VALUES("50","3","72");
INSERT INTO `program_iuran_peserta` VALUES("38","3","73");
INSERT INTO `program_iuran_peserta` VALUES("59","3","74");
INSERT INTO `program_iuran_peserta` VALUES("39","3","75");
INSERT INTO `program_iuran_peserta` VALUES("54","3","77");
INSERT INTO `program_iuran_peserta` VALUES("56","3","78");
INSERT INTO `program_iuran_peserta` VALUES("36","3","80");


-- Struktur tabel untuk `transaksi`
DROP TABLE IF EXISTS `transaksi`;
CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_kas` int(11) NOT NULL DEFAULT 1,
  `id_kategori` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text NOT NULL,
  `pihak_kedua` varchar(255) DEFAULT NULL,
  `jenis` enum('debit','kredit') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `path_bukti` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_transaksi_kas` (`id_kas`),
  KEY `fk_transaksi_kategori` (`id_kategori`),
  CONSTRAINT `fk_transaksi_kas` FOREIGN KEY (`id_kas`) REFERENCES `kas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_transaksi_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=468 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `transaksi`
INSERT INTO `transaksi` VALUES("53","1","8","2025-08-22","Pembelian Air Minum Cleo","","kredit","21000","");
INSERT INTO `transaksi` VALUES("56","1","1","2025-08-22","Iuran Sosial Kematian Warga",NULL,"debit","465000","");
INSERT INTO `transaksi` VALUES("57","1","3","2025-01-11","Pembayaran Sampah Bulan Januari",NULL,"kredit","229500","");
INSERT INTO `transaksi` VALUES("58","1","9","2025-01-11","Uang Meja Bp. Kawit",NULL,"kredit","200000","");
INSERT INTO `transaksi` VALUES("59","1","6","2025-01-11","Santunan Sosial (Sakit) Bp. Bowo",NULL,"kredit","200000","");
INSERT INTO `transaksi` VALUES("60","1","6","2025-01-11","Santunan Sosial (Sakit) Bp. Firdaus",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("61","1","3","2025-02-15","Pembayaran Sampah Bulan Februari",NULL,"kredit","229500",NULL);
INSERT INTO `transaksi` VALUES("62","1","9","2025-02-15","Uang Meja Bp. Wahyu",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("63","1","6","2025-03-15","Iuran Sosial Kematian RW 08",NULL,"kredit","150000",NULL);
INSERT INTO `transaksi` VALUES("64","1","6","2025-03-15","Santunan Sosial (Sakit) Bp. Legowo",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("65","1","3","2025-03-15","Pembayaran Sampah Bulan Maret",NULL,"kredit","229500",NULL);
INSERT INTO `transaksi` VALUES("66","1","10","2025-03-15","Iuran Pertemuan RW 08",NULL,"kredit","50000",NULL);
INSERT INTO `transaksi` VALUES("67","1","1","2025-03-15","Iuran Sosial Kematian RW 08",NULL,"debit","125000",NULL);
INSERT INTO `transaksi` VALUES("68","1","3","2025-04-12","Pembayaran Sampah Bulan April",NULL,"kredit","229500",NULL);
INSERT INTO `transaksi` VALUES("69","1","9","2025-04-12","Kegiatan Halal Bihalal",NULL,"kredit","1400000","");
INSERT INTO `transaksi` VALUES("70","1","6","2025-04-12","Santunan Sosial (Sakit) Bp. Suharsono",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("71","1","3","2025-05-01","Pembayaran Sampah Bulan Mei",NULL,"kredit","229500",NULL);
INSERT INTO `transaksi` VALUES("72","1","6","2025-04-24","Santunan Sosial (Sakit) Bp. Kawit",NULL,"kredit","200000","");
INSERT INTO `transaksi` VALUES("73","1","6","2025-05-01","Santunan Sosial (Sakit) Bp. Mustofa",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("74","1","6","2025-05-01","Santunan Sosial (Sakit) Bp. Fajar Saputra",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("75","1","6","2025-05-01","Santunan Sosial (Kematian) Bp. Sugiman",NULL,"kredit","500000","");
INSERT INTO `transaksi` VALUES("76","1","6","2025-05-07","Iuran Sosial Kematian RW 08","Bendahara RW 08","kredit","150000",NULL);
INSERT INTO `transaksi` VALUES("77","1","1","2025-05-07","Iuran Warga Sosial Kematian Bp. Sugiman",NULL,"debit","555000",NULL);
INSERT INTO `transaksi` VALUES("78","1","10","2025-05-17","Iuran Pertemuan RW 08","Bendahara RW 08","kredit","50000",NULL);
INSERT INTO `transaksi` VALUES("79","1","6","2025-05-17","Santunan Sosial (Kematian) Mertua Bp. Syaban",NULL,"kredit","200000","");
INSERT INTO `transaksi` VALUES("80","1","9","2025-05-17","Uang Meja Bp. Puji Widodo",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("81","1","3","2025-06-08","Pembayaran Sampah Bulan Juni","Bendahara RW 08","kredit","229500",NULL);
INSERT INTO `transaksi` VALUES("82","1","6","2025-06-14","Santunan Sosial (Kematian) Mertua Bp. Firdaus",NULL,"kredit","200000","");
INSERT INTO `transaksi` VALUES("83","1","6","2025-06-14","Santunan Sosial (Sakit) Bp. Fajar Saputra",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("84","1","9","2025-06-14","Uang Meja Bp. Sutardi",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("85","1","3","2025-07-04","Pembayaran Sampah Bulan Juli","Bendahara RW 08","kredit","229500",NULL);
INSERT INTO `transaksi` VALUES("86","1","5","2025-06-15","Biaya Perbaikan Pos Kamling",NULL,"kredit","300000","");
INSERT INTO `transaksi` VALUES("87","1","10","2025-06-30","Iuran Lomba HUT RI Antar RW Kelurahan Tlogomulyo",NULL,"kredit","200000","");
INSERT INTO `transaksi` VALUES("88","1","5","2025-07-01","Pembelian Semen Perbaikan Pos Kamling",NULL,"kredit","50000",NULL);
INSERT INTO `transaksi` VALUES("89","1","9","2025-07-05","Uang Meja Bp. Budi",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("90","1","3","2025-08-09","Pembayaran Sampah Bulan Agustus","Bendahara RW 08","kredit","230000",NULL);
INSERT INTO `transaksi` VALUES("91","1","10","2025-07-05","Iuran Pertemuan RW 08","Bendahara RW 08","kredit","50000","");
INSERT INTO `transaksi` VALUES("92","1","7","2025-07-11","Pembelian Materai",NULL,"kredit","13000",NULL);
INSERT INTO `transaksi` VALUES("93","1","7","2025-07-11","Pembuatan Stempel RT",NULL,"kredit","25000",NULL);
INSERT INTO `transaksi` VALUES("94","1","9","2025-07-19","Uang Meja Pembahasan Bantuan Operasional",NULL,"kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("95","1","6","2025-08-13","Iuran Sosial Kematian RW 08","Bendahara RW 08","kredit","150000",NULL);
INSERT INTO `transaksi` VALUES("96","1","6","2025-08-13","Santunan Sosial (Kematian) Bp. Suharsono",NULL,"kredit","1000000",NULL);
INSERT INTO `transaksi` VALUES("99","1","1","2025-07-05","Iuran Warga - Aisyah - Juli 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("100","1","1","2025-01-11","Iuran Warga - Nur Halim - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("101","1","1","2025-02-15","Iuran Warga - Legowo - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("102","1","1","2025-07-05","Iuran Warga - Aisyah - Januari 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("103","1","1","2025-07-05","Iuran Warga - Aisyah - Februari 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("104","1","1","2025-07-05","Iuran Warga - Aisyah - Maret 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("105","1","1","2025-07-05","Iuran Warga - Aisyah - April 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("106","1","1","2025-07-05","Iuran Warga - Aisyah - Mei 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("107","1","1","2025-07-05","Iuran Warga - Aisyah - Juni 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("108","1","1","2025-07-05","Iuran Warga - Aisyah - Agustus 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("109","1","1","2025-07-05","Iuran Warga - Aisyah - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("110","1","1","2025-07-05","Iuran Warga - Aisyah - Oktober 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("111","1","1","2025-02-15","Iuran Warga - Bangun Hendro - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("112","1","1","2025-02-15","Iuran Warga - Bangun Hendro - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("113","1","1","2025-05-17","Iuran Warga - Bangun Hendro - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("114","1","1","2025-05-17","Iuran Warga - Bangun Hendro - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("115","1","1","2025-05-17","Iuran Warga - Bangun Hendro - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("116","1","1","2025-07-05","Iuran Warga - Bangun Hendro - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("117","1","1","2025-07-05","Iuran Warga - Bangun Hendro - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("118","1","1","2025-08-09","Iuran Warga - Bangun Hendro - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("119","1","1","2025-01-11","Iuran Warga - Bowo - Januari 2025",NULL,"debit","65000",NULL);
INSERT INTO `transaksi` VALUES("120","1","1","2025-01-11","Iuran Warga - Choirul - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("121","1","1","2025-01-11","Iuran Warga - Fajar Puji Nugroho - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("122","1","1","2025-01-11","Iuran Warga - Hardian - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("123","1","1","2025-01-11","Iuran Warga - M Syaban - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("124","1","1","2025-01-11","Iuran Warga - M. Arifin - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("125","1","1","2025-01-11","Iuran Warga - Kawit - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("126","1","1","2025-01-11","Iuran Warga - Wahyu - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("139","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - Januari 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("140","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - Februari 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("141","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - Maret 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("142","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - April 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("143","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - Mei 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("144","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - Juni 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("145","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - Juli 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("146","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - Agustus 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("147","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("148","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - Oktober 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("149","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - November 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("150","1","1","2025-02-15","Iuran Warga - Muhtarom (Ibu) - Desember 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("151","1","1","2025-02-15","Iuran Warga - Legowo - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("152","1","1","2025-02-15","Iuran Warga - Bowo - Februari 2025",NULL,"debit","65000",NULL);
INSERT INTO `transaksi` VALUES("153","1","1","2025-03-15","Iuran Warga - Bowo - Maret 2025",NULL,"debit","65000",NULL);
INSERT INTO `transaksi` VALUES("154","1","1","2025-03-15","Iuran Warga - Bowo - April 2025",NULL,"debit","65000",NULL);
INSERT INTO `transaksi` VALUES("155","1","1","2025-05-17","Iuran Warga - Bowo - Mei 2025",NULL,"debit","65000",NULL);
INSERT INTO `transaksi` VALUES("156","1","1","2025-06-14","Iuran Warga - Bowo - Juni 2025",NULL,"debit","65000",NULL);
INSERT INTO `transaksi` VALUES("157","1","1","2025-07-05","Iuran Warga - Bowo - Juli 2025",NULL,"debit","65000",NULL);
INSERT INTO `transaksi` VALUES("158","1","1","2025-08-09","Iuran Warga - Bowo - Agustus 2025",NULL,"debit","65000",NULL);
INSERT INTO `transaksi` VALUES("159","1","1","2025-03-15","Iuran Warga - Choirul - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("160","1","1","2025-03-15","Iuran Warga - Choirul - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("161","1","1","2025-03-15","Iuran Warga - Choirul - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("162","1","1","2025-05-17","Iuran Warga - Choirul - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("163","1","1","2025-06-14","Iuran Warga - Choirul - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("164","1","1","2025-07-05","Iuran Warga - Choirul - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("165","1","1","2025-08-09","Iuran Warga - Choirul - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("166","1","1","2025-02-15","Iuran Warga - Fajar Puji Nugroho - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("167","1","1","2025-03-15","Iuran Warga - Fajar Puji Nugroho - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("168","1","1","2025-03-15","Iuran Warga - Fajar Puji Nugroho - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("169","1","1","2025-05-17","Iuran Warga - Fajar Puji Nugroho - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("170","1","1","2025-06-14","Iuran Warga - Fajar Puji Nugroho - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("171","1","1","2025-07-05","Iuran Warga - Fajar Puji Nugroho - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("172","1","1","2025-08-09","Iuran Warga - Fajar Puji Nugroho - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("173","1","1","2025-06-14","Iuran Warga - Fajar Saputra - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("174","1","1","2025-07-05","Iuran Warga - Fajar Saputra - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("175","1","1","2025-02-15","Iuran Warga - Fajar Saputra - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("176","1","1","2025-02-15","Iuran Warga - Fajar Saputra - Februari 2025",NULL,"debit","50000",NULL);
INSERT INTO `transaksi` VALUES("177","1","1","2025-05-17","Iuran Warga - Fajar Saputra - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("178","1","1","2025-05-17","Iuran Warga - Fajar Saputra - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("179","1","1","2025-05-17","Iuran Warga - Fajar Saputra - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("180","1","1","2025-08-09","Iuran Warga - Firdaus - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("181","1","1","2025-07-05","Iuran Warga - Firdaus - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("182","1","1","2025-06-14","Iuran Warga - Firdaus - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("183","1","1","2025-06-14","Iuran Warga - Firdaus - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("184","1","1","2025-03-15","Iuran Warga - Firdaus - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("185","1","1","2025-03-15","Iuran Warga - Firdaus - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("186","1","1","2025-04-12","Iuran Warga - Firdaus - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("187","1","1","2025-04-12","Iuran Warga - Firdaus - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("188","1","1","2025-02-15","Iuran Warga - Hardian - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("189","1","1","2025-03-15","Iuran Warga - Hardian - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("190","1","1","2025-03-15","Iuran Warga - Hardian - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("191","1","1","2025-05-17","Iuran Warga - Hardian - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("192","1","1","2025-06-14","Iuran Warga - Hardian - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("193","1","1","2025-07-05","Iuran Warga - Hardian - Juli 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("194","1","1","2025-08-09","Iuran Warga - Hardian - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("195","1","1","2025-01-11","Iuran Warga - Haryadi - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("196","1","1","2025-02-15","Iuran Warga - Haryadi - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("197","1","1","2025-03-15","Iuran Warga - Haryadi - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("198","1","1","2025-03-15","Iuran Warga - Haryadi - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("199","1","1","2025-05-17","Iuran Warga - Haryadi - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("200","1","1","2025-06-14","Iuran Warga - Haryadi - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("201","1","1","2025-07-05","Iuran Warga - Haryadi - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("202","1","1","2025-08-09","Iuran Warga - Haryadi - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("203","1","1","2025-01-11","Iuran Warga - Hendricus Budi - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("204","1","1","2025-02-15","Iuran Warga - Hendricus Budi - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("205","1","1","2025-03-15","Iuran Warga - Hendricus Budi - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("206","1","1","2025-04-12","Iuran Warga - Hendricus Budi - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("207","1","1","2025-05-17","Iuran Warga - Hendricus Budi - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("208","1","1","2025-06-14","Iuran Warga - Hendricus Budi - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("209","1","1","2025-07-05","Iuran Warga - Hendricus Budi - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("210","1","1","2025-08-09","Iuran Warga - Hendricus Budi - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("211","1","1","2025-02-15","Iuran Warga - Kawit - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("212","1","1","2025-03-15","Iuran Warga - Kawit - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("213","1","1","2025-03-15","Iuran Warga - Kawit - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("214","1","1","2025-07-05","Iuran Warga - Kawit - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("215","1","1","2025-07-05","Iuran Warga - Kawit - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("216","1","1","2025-07-05","Iuran Warga - Kawit - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("217","1","1","2025-07-05","Iuran Warga - Kawit - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("218","1","1","2025-01-11","Iuran Warga - Kelik - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("219","1","1","2025-03-15","Iuran Warga - Kelik - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("220","1","1","2025-03-15","Iuran Warga - Kelik - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("221","1","1","2025-04-12","Iuran Warga - Kelik - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("222","1","1","2025-05-17","Iuran Warga - Kelik - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("223","1","1","2025-06-14","Iuran Warga - Kelik - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("224","1","1","2025-07-05","Iuran Warga - Kelik - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("225","1","1","2025-08-09","Iuran Warga - Kelik - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("226","1","1","2025-03-15","Iuran Warga - Legowo - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("227","1","1","2025-04-12","Iuran Warga - Legowo - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("228","1","1","2025-05-17","Iuran Warga - Legowo - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("229","1","1","2025-06-14","Iuran Warga - Legowo - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("230","1","1","2025-07-05","Iuran Warga - Legowo - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("231","1","1","2025-08-09","Iuran Warga - Legowo - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("232","1","1","2025-03-15","Iuran Warga - M Syaban - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("233","1","1","2025-03-15","Iuran Warga - M Syaban - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("234","1","1","2025-04-12","Iuran Warga - M Syaban - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("235","1","1","2025-05-17","Iuran Warga - M Syaban - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("236","1","1","2025-06-14","Iuran Warga - M Syaban - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("237","1","1","2025-07-05","Iuran Warga - M Syaban - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("238","1","1","2025-08-09","Iuran Warga - M Syaban - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("239","1","1","2025-02-15","Iuran Warga - M. Arifin - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("240","1","1","2025-03-15","Iuran Warga - M. Arifin - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("241","1","1","2025-03-15","Iuran Warga - M. Arifin - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("242","1","1","2025-05-17","Iuran Warga - M. Arifin - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("243","1","1","2025-06-14","Iuran Warga - M. Arifin - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("244","1","1","2025-07-05","Iuran Warga - M. Arifin - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("245","1","1","2025-08-09","Iuran Warga - M. Arifin - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("246","1","1","2025-01-11","Iuran Warga - Nugroho - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("247","1","1","2025-02-15","Iuran Warga - Nugroho - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("248","1","1","2025-03-15","Iuran Warga - Nugroho - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("249","1","1","2025-04-12","Iuran Warga - Nugroho - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("250","1","1","2025-05-17","Iuran Warga - Nugroho - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("251","1","1","2025-06-14","Iuran Warga - Nugroho - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("252","1","1","2025-07-05","Iuran Warga - Nugroho - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("253","1","1","2025-08-09","Iuran Warga - Nugroho - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("254","1","1","2025-02-15","Iuran Warga - Nur Halim - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("255","1","1","2025-03-15","Iuran Warga - Nur Halim - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("256","1","1","2025-04-12","Iuran Warga - Nur Halim - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("257","1","1","2025-05-17","Iuran Warga - Nur Halim - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("258","1","1","2025-06-14","Iuran Warga - Nur Halim - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("259","1","1","2025-07-05","Iuran Warga - Nur Halim - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("260","1","1","2025-08-09","Iuran Warga - Nur Halim - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("261","1","1","2025-01-11","Iuran Warga - Puji Widodo - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("262","1","1","2025-02-15","Iuran Warga - Puji Widodo - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("263","1","1","2025-03-15","Iuran Warga - Puji Widodo - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("264","1","1","2025-04-12","Iuran Warga - Puji Widodo - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("265","1","1","2025-05-17","Iuran Warga - Puji Widodo - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("266","1","1","2025-06-14","Iuran Warga - Puji Widodo - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("267","1","1","2025-07-05","Iuran Warga - Puji Widodo - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("268","1","1","2025-08-09","Iuran Warga - Puji Widodo - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("269","1","1","2025-01-11","Iuran Warga - Reza - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("270","1","1","2025-02-15","Iuran Warga - Reza - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("271","1","1","2025-03-15","Iuran Warga - Reza - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("272","1","1","2025-03-15","Iuran Warga - Reza - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("273","1","1","2025-05-17","Iuran Warga - Reza - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("274","1","1","2025-07-05","Iuran Warga - Reza - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("275","1","1","2025-07-05","Iuran Warga - Reza - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("276","1","1","2025-08-09","Iuran Warga - Reza - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("277","1","1","2025-01-11","Iuran Warga - Riyanto Beni - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("278","1","1","2025-02-15","Iuran Warga - Riyanto Beni - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("279","1","1","2025-03-15","Iuran Warga - Riyanto Beni - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("280","1","1","2025-04-12","Iuran Warga - Riyanto Beni - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("281","1","1","2025-05-17","Iuran Warga - Riyanto Beni - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("282","1","1","2025-06-14","Iuran Warga - Riyanto Beni - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("283","1","1","2025-07-05","Iuran Warga - Riyanto Beni - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("284","1","1","2025-01-11","Iuran Warga - Sani - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("285","1","1","2025-02-15","Iuran Warga - Sani - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("286","1","1","2025-03-15","Iuran Warga - Sani - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("287","1","1","2025-03-15","Iuran Warga - Sani - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("288","1","1","2025-05-17","Iuran Warga - Sani - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("289","1","1","2025-06-14","Iuran Warga - Sani - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("290","1","1","2025-07-05","Iuran Warga - Sani - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("291","1","1","2025-08-09","Iuran Warga - Sani - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("292","1","1","2025-01-11","Iuran Warga - Saroedji (ibu) - Januari 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("293","1","1","2025-02-15","Iuran Warga - Saroedji (ibu) - Februari 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("294","1","1","2025-03-15","Iuran Warga - Saroedji (ibu) - Maret 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("295","1","1","2025-03-15","Iuran Warga - Saroedji (ibu) - April 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("296","1","1","2025-05-17","Iuran Warga - Saroedji (ibu) - Mei 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("297","1","1","2025-07-05","Iuran Warga - Saroedji (ibu) - Juni 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("298","1","1","2025-07-05","Iuran Warga - Saroedji (ibu) - Juli 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("299","1","1","2025-08-09","Iuran Warga - Saroedji (ibu) - Agustus 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("300","1","1","2025-02-15","Iuran Warga - Sigit HS (Ibu) - Januari 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("301","1","1","2025-02-15","Iuran Warga - Sigit HS (Ibu) - Februari 2025",NULL,"debit","30000",NULL);
INSERT INTO `transaksi` VALUES("302","1","1","2025-05-17","Iuran Warga - Sigit HS (Ibu) - Maret 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("303","1","1","2025-05-17","Iuran Warga - Sigit HS (Ibu) - April 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("304","1","1","2025-05-17","Iuran Warga - Sigit HS (Ibu) - Mei 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("305","1","1","2025-06-14","Iuran Warga - Sigit HS (Ibu) - Juni 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("306","1","1","2025-07-05","Iuran Warga - Sigit HS (Ibu) - Juli 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("307","1","1","2025-01-11","Iuran Warga - Soejarto - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("308","1","1","2025-02-15","Iuran Warga - Soejarto - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("309","1","1","2025-03-15","Iuran Warga - Soejarto - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("310","1","1","2025-04-12","Iuran Warga - Soejarto - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("311","1","1","2025-05-17","Iuran Warga - Soejarto - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("312","1","1","2025-06-14","Iuran Warga - Soejarto - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("313","1","1","2025-07-05","Iuran Warga - Soejarto - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("314","1","1","2025-08-09","Iuran Warga - Soejarto - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("315","1","1","2025-01-11","Iuran Warga - Suhartono - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("316","1","1","2025-02-15","Iuran Warga - Suhartono - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("317","1","1","2025-03-15","Iuran Warga - Suhartono - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("318","1","1","2025-04-12","Iuran Warga - Suhartono - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("319","1","1","2025-05-17","Iuran Warga - Suhartono - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("320","1","1","2025-06-14","Iuran Warga - Suhartono - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("321","1","1","2025-07-05","Iuran Warga - Suhartono - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("322","1","1","2025-08-09","Iuran Warga - Suhartono - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("323","1","1","2025-01-11","Iuran Warga - Suko Santoso - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("324","1","1","2025-02-15","Iuran Warga - Suko Santoso - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("325","1","1","2025-03-15","Iuran Warga - Suko Santoso - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("326","1","1","2025-04-12","Iuran Warga - Suko Santoso - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("327","1","1","2025-05-17","Iuran Warga - Suko Santoso - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("328","1","1","2025-06-14","Iuran Warga - Suko Santoso - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("329","1","1","2025-07-05","Iuran Warga - Suko Santoso - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("330","1","1","2025-08-09","Iuran Warga - Suko Santoso - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("331","1","1","2025-02-15","Iuran Warga - Sumardiyono - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("332","1","1","2025-02-15","Iuran Warga - Sumardiyono - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("333","1","1","2025-03-15","Iuran Warga - Sumardiyono - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("334","1","1","2025-04-12","Iuran Warga - Sumardiyono - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("335","1","1","2025-05-17","Iuran Warga - Sumardiyono - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("336","1","1","2025-06-14","Iuran Warga - Sumardiyono - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("337","1","1","2025-07-05","Iuran Warga - Sumardiyono - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("338","1","1","2025-08-09","Iuran Warga - Sumardiyono - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("339","1","1","2025-01-11","Iuran Warga - Suryo - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("341","1","1","2025-07-05","Iuran Warga - Suryo - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("342","1","1","2025-08-09","Iuran Warga - Suryo - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("343","1","1","2025-01-11","Iuran Warga - Sutardi - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("344","1","1","2025-02-15","Iuran Warga - Sutardi - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("345","1","1","2025-03-15","Iuran Warga - Sutardi - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("346","1","1","2025-05-17","Iuran Warga - Sutardi - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("347","1","1","2025-05-17","Iuran Warga - Sutardi - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("348","1","1","2025-06-14","Iuran Warga - Sutardi - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("349","1","1","2025-07-05","Iuran Warga - Sutardi - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("350","1","1","2025-08-09","Iuran Warga - Sutardi - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("351","1","1","2025-02-15","Iuran Warga - Wahyu - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("352","1","1","2025-03-15","Iuran Warga - Wahyu - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("353","1","1","2025-03-15","Iuran Warga - Wahyu - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("354","1","1","2025-05-17","Iuran Warga - Wahyu - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("355","1","1","2025-06-14","Iuran Warga - Wahyu - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("356","1","1","2025-07-05","Iuran Warga - Wahyu - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("357","1","1","2025-08-09","Iuran Warga - Wahyu - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("358","1","1","2025-01-11","Iuran Warga - Wawan - Januari 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("359","1","1","2025-02-15","Iuran Warga - Wawan - Februari 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("360","1","1","2025-03-15","Iuran Warga - Wawan - Maret 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("361","1","1","2025-04-12","Iuran Warga - Wawan - April 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("362","1","1","2025-05-17","Iuran Warga - Wawan - Mei 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("363","1","1","2025-06-14","Iuran Warga - Wawan - Juni 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("364","1","1","2025-07-05","Iuran Warga - Wawan - Juli 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("365","1","1","2025-08-09","Iuran Warga - Wawan - Agustus 2025",NULL,"debit","20000",NULL);
INSERT INTO `transaksi` VALUES("366","1","1","2025-01-11","Iuran Warga - Yudi - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("367","1","1","2025-02-15","Iuran Warga - Yudi - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("368","1","1","2025-03-15","Iuran Warga - Yudi - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("369","1","1","2025-03-15","Iuran Warga - Yudi - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("370","1","1","2025-05-17","Iuran Warga - Yudi - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("371","1","1","2025-06-14","Iuran Warga - Yudi - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("372","1","1","2025-07-05","Iuran Warga - Yudi - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("373","1","1","2025-08-09","Iuran Warga - Yudi - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("374","1","1","2025-01-11","Iuran Warga - Yusron - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("375","1","1","2025-02-15","Iuran Warga - Yusron - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("376","1","1","2025-03-15","Iuran Warga - Yusron - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("377","1","1","2025-04-12","Iuran Warga - Yusron - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("378","1","1","2025-05-17","Iuran Warga - Yusron - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("379","1","1","2025-06-14","Iuran Warga - Yusron - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("380","1","1","2025-07-05","Iuran Warga - Yusron - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("381","1","1","2025-08-09","Iuran Warga - Yusron - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("382","1","1","2025-01-11","Iuran Warga - Suharsono - Januari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("383","1","1","2025-02-15","Iuran Warga - Suharsono - Februari 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("384","1","1","2025-03-15","Iuran Warga - Suharsono - Maret 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("385","1","1","2025-03-15","Iuran Warga - Suharsono - April 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("386","1","1","2025-05-17","Iuran Warga - Suharsono - Mei 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("387","1","1","2025-06-14","Iuran Warga - Suharsono - Juni 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("388","1","1","2025-07-05","Iuran Warga - Suharsono - Juli 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("389","1","1","2025-08-09","Iuran Warga - Suharsono - Agustus 2025",NULL,"debit","25000",NULL);
INSERT INTO `transaksi` VALUES("390","1","1","2025-07-05","Iuran Warga - Aisyah - November 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("391","1","1","2025-07-05","Iuran Warga - Aisyah - Desember 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("393","1","1","2025-07-05","Iuran Warga - Aisyah - Januari 2026",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("394","1","1","2025-04-12","Iuran Warga - Suryo - April 2025",NULL,"debit","0",NULL);
INSERT INTO `transaksi` VALUES("395","1","6","2025-08-27","Santunan Sosial (Sakit) Bp. Kawit","Kawit","kredit","200000",NULL);
INSERT INTO `transaksi` VALUES("396","1","7","2025-09-01","Pembelian Nota & Stempel",NULL,"kredit","84000",NULL);
INSERT INTO `transaksi` VALUES("397","1","11","2025-09-02","Pengembalian Pembayaran Uang Sampah Bulan Agustus",NULL,"debit","230000",NULL);
INSERT INTO `transaksi` VALUES("398","1","11","2025-09-11","Pemasukan Kas dari Bp. Kawit",NULL,"debit","200000",NULL);
INSERT INTO `transaksi` VALUES("399","1","1","2025-09-13","Iuran Warga - Fajar Saputra - Agustus 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("400","1","1","2025-09-13","Iuran Warga - Fajar Saputra - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("401","1","1","2025-09-13","Iuran Warga - Sigit HS (Ibu) - Agustus 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("402","1","1","2025-09-13","Iuran Warga - Sigit HS (Ibu) - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("404","1","1","2025-09-13","Iuran Warga - Fajar Puji Nugroho - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("405","1","1","2025-09-13","Iuran Warga - Hendricus Budi - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("406","1","1","2025-09-13","Iuran Warga - Riyanto Beni - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("407","1","1","2025-09-13","Iuran Warga - Nugroho - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("408","1","1","2025-09-13","Iuran Warga - Choirul - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("409","1","1","2025-09-13","Iuran Warga - Wahyu - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("410","1","1","2025-09-13","Iuran Warga - Kelik - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("411","1","1","2025-09-13","Iuran Warga - Sutardi - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("412","1","1","2025-09-13","Iuran Warga - Wawan - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("413","1","1","2025-09-13","Iuran Warga - M. Arifin - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("414","1","1","2025-09-13","Iuran Warga - Sani - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("415","1","1","2025-09-13","Iuran Warga - Haryadi - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("416","1","1","2025-09-13","Iuran Warga - Sumardiyono - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("417","1","1","2025-09-13","Iuran Warga - Suryo - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("418","1","1","2025-09-13","Iuran Warga - Suhartono - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("419","1","1","2025-09-13","Iuran Warga - Puji Widodo - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("420","1","1","2025-09-13","Iuran Warga - Soejarto - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("421","1","1","2025-09-13","Iuran Warga - Suko Santoso - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("422","1","1","2025-09-13","Iuran Warga - Yusron - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("423","1","1","2025-09-13","Iuran Warga - Legowo - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("424","1","1","2025-09-13","Iuran Warga - Bowo - September 2025",NULL,"debit","45000",NULL);
INSERT INTO `transaksi` VALUES("425","1","1","2025-09-13","Iuran Warga - Yudi - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("426","1","1","2025-09-13","Iuran Warga - Nur Halim - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("427","1","1","2025-09-13","Iuran Warga - Bangun Hendro - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("428","1","1","2025-09-13","Iuran Warga - Reza - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("429","1","1","2025-09-13","Iuran Warga - Saroedji (ibu) - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("430","1","1","2025-09-13","Iuran Warga - Hardian - September 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("432","1","5","2025-09-16","Pembelian Terpal",NULL,"kredit","515000",NULL);
INSERT INTO `transaksi` VALUES("433","1","5","2025-09-24","Kekurangan Pembelian Tempat Sampah",NULL,"kredit","330000","");
INSERT INTO `transaksi` VALUES("434","1","1","2025-09-28","Iuran Tempat Sampah - Haryadi",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("435","1","1","2025-09-28","Iuran Tempat Sampah - M Syaban",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("436","1","1","2025-09-28","Iuran Tempat Sampah - Yusron",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("437","1","1","2025-09-28","Iuran Tempat Sampah - Sumardiyono",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("438","1","1","2025-09-28","Iuran Tempat Sampah - Arief",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("439","1","1","2025-09-28","Iuran Tempat Sampah - Sigit HS (Ibu)",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("440","1","1","2025-09-28","Iuran Tempat Sampah - Hendricus Budi",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("441","1","1","2025-09-28","Iuran Tempat Sampah - Nugroho",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("442","1","1","2025-09-28","Iuran Tempat Sampah - Sutardi",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("443","1","1","2025-09-28","Iuran Tempat Sampah - Choirul",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("444","1","1","2025-09-28","Iuran Tempat Sampah - Nur Widya",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("445","1","1","2025-09-28","Iuran Tempat Sampah - Kelik",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("446","1","1","2025-09-28","Iuran Tempat Sampah - Wahyu",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("447","1","1","2025-09-28","Iuran Tempat Sampah - Bangun Hendro",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("448","1","1","2025-09-28","Iuran Tempat Sampah - M. Arifin",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("449","1","1","2025-09-28","Iuran Tempat Sampah - Suko Santoso",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("450","1","1","2025-09-28","Iuran Tempat Sampah - Firdaus",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("451","1","1","2025-09-28","Iuran Tempat Sampah - Hardian",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("452","1","1","2025-09-28","Iuran Tempat Sampah - Soejarto",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("453","1","1","2025-09-28","Iuran Tempat Sampah - Legowo",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("454","1","1","2025-09-28","Iuran Tempat Sampah - Bowo",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("455","1","1","2025-09-28","Iuran Tempat Sampah - Fajar Puji Nugroho",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("456","1","1","2025-09-28","Iuran Tempat Sampah - Riyanto Beni",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("457","1","1","2025-09-28","Iuran Tempat Sampah - Muhtarom (Ibu)",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("458","1","1","2025-09-28","Iuran Tempat Sampah - Sugiman (Ibu)",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("459","1","1","2025-09-28","Iuran Tempat Sampah - Puji Widodo",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("460","1","1","2025-09-28","Iuran Tempat Sampah - Suhartono",NULL,"debit","10000",NULL);
INSERT INTO `transaksi` VALUES("461","1","12","2025-10-01","PPh22 Pembelian Tempat Sampah",NULL,"kredit","74250","");
INSERT INTO `transaksi` VALUES("462","1","1","2025-10-11","Iuran Warga - Fajar Saputra - Oktober 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("463","1","1","2025-10-11","Iuran Warga - Fajar Saputra - Oktober 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("464","1","1","2025-10-11","Iuran Warga - Sigit HS (Ibu) - Oktober 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("465","1","1","2025-10-11","Iuran Warga - Suhartono - Oktober 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("466","1","1","2025-10-11","Iuran Warga - Fajar Puji Nugroho - Oktober 2025",NULL,"debit","15000",NULL);
INSERT INTO `transaksi` VALUES("467","1","1","2025-10-11","Iuran Warga - Sutardi - Oktober 2025",NULL,"debit","15000",NULL);


-- Struktur tabel untuk `transaksi_template`
DROP TABLE IF EXISTS `transaksi_template`;
CREATE TABLE `transaksi_template` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uraian` varchar(255) NOT NULL,
  `pihak_kedua` varchar(255) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `jenis` enum('debit','kredit') NOT NULL,
  `jumlah` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_template_kategori` (`id_kategori`),
  CONSTRAINT `fk_template_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `transaksi_template`
INSERT INTO `transaksi_template` VALUES("1","Pengeluaran Pembayaran Sampah Bulan ","Bendahara RW 08","3","kredit","230000");
INSERT INTO `transaksi_template` VALUES("4","Pengeluaran Santunan Sosial (Sakit) ",NULL,"6","kredit","200000");
INSERT INTO `transaksi_template` VALUES("5","Pengeluaran Uang Meja Bp. ",NULL,"9","kredit","200000");
INSERT INTO `transaksi_template` VALUES("6","Pengeluaran Iuran Pertemuan RW 08","Bendahara RW 08","10","kredit","50000");
INSERT INTO `transaksi_template` VALUES("7","Pengeluaran Iuran Sosial Kematian RW 08","Bendahara RW 08","6","kredit","150000");


-- Struktur tabel untuk `users`
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `users`
INSERT INTO `users` VALUES("1","admin","$2y$10$C3c8MOhP0maCo.ozH2vn/OSYh9wsnzWX/c6RlYnopZodBCDm1vrBG","Fajar Puji Nugroho");
INSERT INTO `users` VALUES("2","ketua","$2y$10$lFj9V7bNgAajnZXS3Z8YsOI5k9zNyYkDrGHWVUGFJvfTlZaqAkJtS","Legowo");


-- Struktur tabel untuk `warga`
DROP TABLE IF EXISTS `warga`;
CREATE TABLE `warga` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_warga` varchar(100) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `nominal_iuran` int(11) NOT NULL DEFAULT 50000,
  `status` enum('aktif','pindah') DEFAULT 'aktif',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data untuk tabel `warga`
INSERT INTO `warga` VALUES("44","Nur Halim","Jl. Selo Mulyo Mukti Timur VII No. 477","15000","aktif");
INSERT INTO `warga` VALUES("45","Legowo","Jl. Selo Mulyo Mukti Timur VII No. 476","15000","aktif");
INSERT INTO `warga` VALUES("46","M. Arifin","Jl. Selo Mulyo Mukti Timur VII No. 475","15000","aktif");
INSERT INTO `warga` VALUES("47","Yudi","Jl. Selo Mulyo Mukti Timur VII No. 474","15000","aktif");
INSERT INTO `warga` VALUES("48","Hardian","Jl. Selo Mulyo Mukti Timur VII No. 473","15000","aktif");
INSERT INTO `warga` VALUES("49","Kawit","Jl. Selo Mulyo Mukti Timur VII No. 472","15000","aktif");
INSERT INTO `warga` VALUES("50","Wahyu","Jl. Selo Mulyo Mukti Timur VII No. 471","15000","aktif");
INSERT INTO `warga` VALUES("51","Muhtarom (Ibu)","Jl. Selo Mulyo Mukti Timur VII No. 470","15000","aktif");
INSERT INTO `warga` VALUES("52","Sugiman (Ibu)","Jl. Selo Mulyo Mukti Timur VII No. 469","15000","aktif");
INSERT INTO `warga` VALUES("53","Yusron","Jl. Selo Mulyo Mukti Timur VII No. 467","15000","aktif");
INSERT INTO `warga` VALUES("54","Puji Widodo","Jl. Selo Mulyo Mukti Timur VII No. 466","15000","aktif");
INSERT INTO `warga` VALUES("55","Hendricus Budi","Jl. Selo Mulyo Mukti Timur VII No. 465","15000","aktif");
INSERT INTO `warga` VALUES("56","Wawan","Jl. Selo Mulyo Mukti Timur VII No. 465","15000","aktif");
INSERT INTO `warga` VALUES("57","Sutardi","Jl. Selo Mulyo Mukti Timur VII No. 464","15000","aktif");
INSERT INTO `warga` VALUES("58","Soejarto","Jl. Selo Mulyo Mukti Timur VII No. 463","15000","aktif");
INSERT INTO `warga` VALUES("59","Riyanto Beni","Jl. Selo Mulyo Mukti Timur VII No. 462","15000","aktif");
INSERT INTO `warga` VALUES("60","Suko Santoso","Jl. Selo Mulyo Mukti Timur VII No. 461","15000","aktif");
INSERT INTO `warga` VALUES("61","Nur Widya","Jl. Selo Mulyo Mukti Timur VII No. 459","15000","aktif");
INSERT INTO `warga` VALUES("62","Aisyah","Jl. Selo Mulyo Mukti Timur VII No. 458","15000","aktif");
INSERT INTO `warga` VALUES("63","Firdaus","Jl. Selo Mulyo Mukti Timur VII No. 456","15000","aktif");
INSERT INTO `warga` VALUES("64","Bowo","Jl. Selo Mulyo Mukti Timur VII No. 455","45000","aktif");
INSERT INTO `warga` VALUES("65","Sumardiyono","Jl. Selo Mulyo Mukti Timur II No. 414","15000","aktif");
INSERT INTO `warga` VALUES("66","Suryo","Jl. Selo Mulyo Mukti Timur II No. 414","15000","aktif");
INSERT INTO `warga` VALUES("67","Arief","Jl. Selo Mulyo Mukti Timur II No. 413","15000","aktif");
INSERT INTO `warga` VALUES("68","M Syaban","Jl. Selo Mulyo Mukti Timur II No. 412","15000","aktif");
INSERT INTO `warga` VALUES("69","Haryadi","Jl. Selo Mulyo Mukti Timur II No. 411","15000","aktif");
INSERT INTO `warga` VALUES("70","Sani","Jl. Selo Mulyo Mukti Timur II No. 411","15000","aktif");
INSERT INTO `warga` VALUES("71","Kelik","Jl. Selo Mulyo Mukti Timur II No. 410","15000","aktif");
INSERT INTO `warga` VALUES("72","Nugroho","Jl. Selo Mulyo Mukti Timur II No. 409","15000","aktif");
INSERT INTO `warga` VALUES("73","Choirul","Jl. Selo Mulyo Mukti Timur II No. 408","15000","aktif");
INSERT INTO `warga` VALUES("74","Suhartono","Jl. Selo Mulyo Mukti Timur II No. 406","15000","aktif");
INSERT INTO `warga` VALUES("75","Fajar Puji Nugroho","Jl. Selo Mulyo Mukti Timur II No. 405","15000","aktif");
INSERT INTO `warga` VALUES("76","Saroedji (Ibu)","Jl. Selo Mulyo Mukti Timur II No. 404","15000","aktif");
INSERT INTO `warga` VALUES("77","Reza","Jl. Selo Mulyo Mukti Timur II No. 404","15000","aktif");
INSERT INTO `warga` VALUES("78","Sigit HS (Ibu)","Jl. Selo Mulyo Mukti Timur II No. 449 450","15000","aktif");
INSERT INTO `warga` VALUES("79","Fajar Saputra","Jl. Selo Mulyo Mukti Timur II No. 449 450","15000","aktif");
INSERT INTO `warga` VALUES("80","Bangun Endra","Jl. Selo Mulyo Mukti Timur II No. 447","15000","aktif");
INSERT INTO `warga` VALUES("81","Suharsono","Jl. Selomulyo Mukti Timur II No. 405","15000","pindah");
INSERT INTO `warga` VALUES("82","Narman","Jl. Selomulyo Mukti Timur II No. 454","15000","aktif");
