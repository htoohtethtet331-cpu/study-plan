-- MySQL dump 10.13  Distrib 9.6.0, for macos26.4 (arm64)
--
-- Host: localhost    Database: math_learning_platform
-- ------------------------------------------------------
-- Server version	9.6.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `lessons`
--

DROP TABLE IF EXISTS `lessons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lessons` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content_html` text NOT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lessons`
--

LOCK TABLES `lessons` WRITE;
/*!40000 ALTER TABLE `lessons` DISABLE KEYS */;
INSERT INTO `lessons` VALUES (2,'$\\lim_{x\\to 1} (5x - 3) = 2$‬‭‬‭‬‭‬‭‬‭‬','<div style=\"font-family: Arial, sans-serif; background-color: #f4f6f8; padding: 25px; border-radius: 10px; border-left: 6px solid #2980b9; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 800px; margin: 20px auto;\">\r\n    \r\n    <h2 style=\"color: #2c3e50; margin-top: 0; border-bottom: 2px solid #bdc3c7; padding-bottom: 10px;\">\r\n        &epsilon;-&delta; Definition ဖြင့် သက်သေပြခြင်း\r\n    </h2>\r\n    \r\n    <p style=\"font-size: 18px; color: #34495e; font-weight: bold;\">\r\n        မေးခွန်း: Show that Lim<sub>x&rarr;1</sub> (5x - 3) = 2\r\n    </p>\r\n\r\n    <div style=\"margin-top: 20px;\">\r\n        <h4 style=\"color: #16a085; margin-bottom: 10px;\">အဆင့် (၁) - ပေးထားချက်များကို ခွဲခြားခြင်း</h4>\r\n        <p style=\"font-size: 16px; color: #333; line-height: 1.6; margin-top: 0;\">\r\n            စံပုံစံ <strong>Lim<sub>x&rarr;c</sub> f(x) = L</strong> နှင့် နှိုင်းယှဉ်ပါက <strong>f(x) = 5x - 3</strong>, <strong>c = 1</strong> နှင့် <strong>L = 2</strong> ဖြစ်ကြောင်း တွေ့ရပါမည်။\r\n        </p>\r\n    </div>\r\n\r\n    <div style=\"margin-top: 20px;\">\r\n        <h4 style=\"color: #16a085; margin-bottom: 10px;\">အဆင့် (၂) - &delta; တန်ဖိုးကို ရှာဖွေခြင်း</h4>\r\n        <p style=\"font-size: 16px; color: #333; line-height: 1.6; margin-top: 0;\">\r\n            ပထမဦးစွာ <strong>|f(x) - L| &lt; &epsilon;</strong> မှ စတင်တွက်ချက်ပါမည်။\r\n        </p>\r\n        \r\n        <div style=\"background-color: #ffffff; padding: 20px; border-radius: 8px; border: 1px dashed #7f8c8d; text-align: center; font-size: 20px; font-family: \'Courier New\', Courier, monospace; margin: 15px 0;\">\r\n            |(5x - 3) - 2| &lt; &epsilon;<br><br>\r\n            |5x - 5| &lt; &epsilon;<br><br>\r\n            5|x - 1| &lt; &epsilon;<br><br>\r\n            <span style=\"color: #c0392b; font-weight: bold; padding: 5px 10px; background-color: #fadbd8; border-radius: 5px;\">\r\n                |x - 1| &lt; &epsilon; / 5\r\n            </span>\r\n        </div>\r\n    </div>\r\n\r\n    <div style=\"margin-top: 20px;\">\r\n        <h4 style=\"color: #16a085; margin-bottom: 10px;\">အဆင့် (၃) - ကောက်ချက်ချခြင်း</h4>\r\n        <p style=\"font-size: 16px; color: #333; line-height: 1.6; margin-top: 0;\">\r\n            ကျွန်ုပ်တို့ လိုချင်သော ပုံစံမှာ <strong>0 &lt; |x - c| &lt; &delta;</strong> ဖြစ်ပြီး၊ ဤပုစ္ဆာတွင် <strong>c = 1</strong> ဖြစ်သောကြောင့် <strong>|x - 1| &lt; &delta;</strong> ပုံစံရရန် လိုအပ်ပါသည်။ အထက်ပါ တွက်ချက်မှုအရ <strong>|x - 1| &lt; &epsilon; / 5</strong> ကို ရရှိသောကြောင့် <strong>&delta; = &epsilon; / 5</strong> ဟု ရွေးချယ်သတ်မှတ်ရပါမည်။\r\n        </p>\r\n    </div>\r\n\r\n</div>','','2026-06-15 15:19:43'),(3,'myo gyi','https://youtu.be/Fk_yc31ysts?list=RDrKoOvCqzSiQ','https://youtu.be/Fk_yc31ysts?list=RDrKoOvCqzSiQ','2026-06-15 15:49:26'),(4,'S.A. 1.1. No.3: Epsilon-Delta Definition','\n<h3>Problem:</h3>\n<p>A function \\( f(x) = \\sqrt{19 - x} \\), and numbers \\( L = 3 \\), \\( c = 10 \\) and \\( \\varepsilon = 1 > 0 \\). Find an open interval about \\( c \\) on which the inequality \\( |f(x) - L| < \\varepsilon \\) holds. Then give a value for \\( \\delta > 0 \\) such that for all \\( x \\) satisfying \\( 0 < |x - c| < \\delta \\), the inequality \\( |f(x) - L| < \\varepsilon \\) holds.</p>\n\n<h3>Solution Explanation:</h3>\n<p>For \\( f(x) = \\sqrt{19 - x} \\), \\( L = 3 \\), \\( c = 10 \\) and \\( \\varepsilon = 1 > 0 \\), we have \\( \\lim_{x \\to 10} \\sqrt{19-x} = 3 \\).</p>\n<p>Therefore, for any given \\( \\varepsilon > 0 \\), we have to find a suitable \\( \\delta > 0 \\), so that \\( x \\neq 10 \\) and \\( x \\) is within the distance \\( \\delta \\) of \\( c = 10 \\), that is \\( 0 < |x - 10| < \\delta \\).</p>\n<p>It is true that \\( f(x) \\) is within the distance \\( \\varepsilon \\) of \\( L = 3 \\), so:</p>\n<div style=\'background: rgba(0,0,0,0.1); padding: 1rem; border-radius: 8px; font-family: monospace; text-align: center; margin-bottom: 1rem;\'>\n|f(x) - L| < &varepsilon;<br>\n-1 < &radic;(19 - x) - 3 < 1<br>\n2 < &radic;(19 - x) < 4<br>\n4 < 19 - x < 16<br>\n-15 < -x < -3<br>\n3 < x < 15\n</div>\n<p>&there4; \\( x \\) is in the open interval \\( (3, 15) \\). (\\( x \\neq 10 \\))</p>\n\n<p>To find a value of \\( \\delta > 0 \\), we center at \\( x = 10 \\) in \\( (3, 15) \\):</p>\n<p>The distance to the left endpoint is \\( 10 - 3 = 7 \\).<br>\nThe distance to the right endpoint is \\( 15 - 10 = 5 \\).<br>\nWe take the smaller distance: \\( \\delta = 5 \\).</p>\n',NULL,'2026-06-15 17:27:41'),(5,'S.A. 1.1. No.3: Epsilon-Delta Definition','\n<h3>Problem:</h3>\n<p>A function \\( f(x) = \\sqrt{19 - x} \\), and numbers \\( L = 3 \\), \\( c = 10 \\) and \\( \\varepsilon = 1 > 0 \\). Find an open interval about \\( c \\) on which the inequality \\( |f(x) - L| < \\varepsilon \\) holds. Then give a value for \\( \\delta > 0 \\) such that for all \\( x \\) satisfying \\( 0 < |x - c| < \\delta \\), the inequality \\( |f(x) - L| < \\varepsilon \\) holds.</p>\n\n<h3>Solution Explanation:</h3>\n<p>For \\( f(x) = \\sqrt{19 - x} \\), \\( L = 3 \\), \\( c = 10 \\) and \\( \\varepsilon = 1 > 0 \\), we have \\( \\lim_{x \\to 10} \\sqrt{19-x} = 3 \\).</p>\n<p>Therefore, for any given \\( \\varepsilon > 0 \\), we have to find a suitable \\( \\delta > 0 \\), so that \\( x \\neq 10 \\) and \\( x \\) is within the distance \\( \\delta \\) of \\( c = 10 \\), that is \\( 0 < |x - 10| < \\delta \\).</p>\n<p>It is true that \\( f(x) \\) is within the distance \\( \\varepsilon \\) of \\( L = 3 \\), so:</p>\n<div style=\'background: rgba(0,0,0,0.1); padding: 1rem; border-radius: 8px; font-family: monospace; text-align: center; margin-bottom: 1rem;\'>\n|f(x) - L| < &varepsilon;<br>\n-1 < &radic;(19 - x) - 3 < 1<br>\n2 < &radic;(19 - x) < 4<br>\n4 < 19 - x < 16<br>\n-15 < -x < -3<br>\n3 < x < 15\n</div>\n<p>&there4; \\( x \\) is in the open interval \\( (3, 15) \\). (\\( x \\neq 10 \\))</p>\n\n<p>To find a value of \\( \\delta > 0 \\), we center at \\( x = 10 \\) in \\( (3, 15) \\):</p>\n<p>The distance to the left endpoint is \\( 10 - 3 = 7 \\).<br>\nThe distance to the right endpoint is \\( 15 - 10 = 5 \\).<br>\nWe take the smaller distance: \\( \\delta = 5 \\).</p>\n',NULL,'2026-06-15 17:28:13');
/*!40000 ALTER TABLE `lessons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quizzes`
--

DROP TABLE IF EXISTS `quizzes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quizzes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lesson_id` int NOT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_answer` enum('a','b','c','d') NOT NULL,
  PRIMARY KEY (`id`),
  KEY `lesson_id` (`lesson_id`),
  CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quizzes`
--

LOCK TABLES `quizzes` WRITE;
/*!40000 ALTER TABLE `quizzes` DISABLE KEYS */;
INSERT INTO `quizzes` VALUES (3,2,'‭$\\epsilon$‬-‭$\\delta$‬ အဓိပ္ပာယ်သတ်မှတ်ချက်ကို အသုံးပြု၍ အထက်ပါ Limit ကို သက်သေပြရာတွင် ‭$\\delta$‬ တန်ဖိုးကို ‭$\\epsilon$‬ ဖြင့် မည်သို့ဖော်ပြရမည်နည်း။','‭$\\delta=\\frac{\\epsilon}{5}$‬‭‬','‭$\\delta=5\\epsilon$‬‭‬‭‬','‭$\\delta=\\frac{\\epsilon}{2}$‬‭‬','‭$\\delta=\\epsilon-5$‬‭‬‭‬','a'),(4,5,'What is the open interval about c=10 on which the inequality holds?','(3, 15)','(5, 10)','(7, 15)','(10, 19)','a'),(5,5,'What is the appropriate value for &delta;?','&delta; = 3','&delta; = 5','&delta; = 7','&delta; = 10','b');
/*!40000 ALTER TABLE `quizzes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sequences`
--

DROP TABLE IF EXISTS `sequences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sequences` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lesson_id` int NOT NULL,
  `question_title` varchar(255) NOT NULL,
  `steps_json` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `lesson_id` (`lesson_id`),
  CONSTRAINT `sequences_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sequences`
--

LOCK TABLES `sequences` WRITE;
/*!40000 ALTER TABLE `sequences` DISABLE KEYS */;
INSERT INTO `sequences` VALUES (2,2,'အထက်ပါ Limit ဖြစ်ကြောင်း ‭$\\epsilon$‬-‭$\\delta$‬ ဖြင့် သက်သေပြရန်အတွက် အောက်ပါ တွက်ချက်မှုအဆင့်များကို အစဉ်လိုက် မှန်ကန်စွာ စီပါ။','[\"\\u202d$|f(x)-L|<\\\\epsilon$\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\",\"\\u202d$|(5x-3)-2|<\\\\epsilon$\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\",\"\\u202d$|5x-5|<\\\\epsilon$\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\",\"\\u202d$5|x-1|<\\\\epsilon$\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\",\"\\u202d$|x-1|<\\\\frac{\\\\epsilon}{5}$\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\\u202d\\u202c\",\"\\u1011\\u102d\\u102f\\u1037\\u1000\\u103c\\u1031\\u102c\\u1004\\u1037\\u103a \\u202d$\\\\delta=\\\\frac{\\\\epsilon}{5}$\\u202c\\u202d\\u202c \\u101f\\u102f \\u101e\\u1010\\u103a\\u1019\\u103e\\u1010\\u103a\\u101b\\u1015\\u102b\\u1019\\u100a\\u103a\\u104b\"]'),(3,4,'Arrange the steps to find the open interval for |f(x) - L| < &varepsilon;','[\"|f(x) - L| < &varepsilon;\",\"-1 < &radic;(19 - x) - 3 < 1\",\"2 < &radic;(19 - x) < 4\",\"4 < 19 - x < 16\",\"-15 < -x < -3\",\"3 < x < 15\"]'),(4,5,'Arrange the steps to find the open interval for |f(x) - L| < &varepsilon;','[\"|f(x) - L| < &varepsilon;\",\"-1 < &radic;(19 - x) - 3 < 1\",\"2 < &radic;(19 - x) < 4\",\"4 < 19 - x < 16\",\"-15 < -x < -3\",\"3 < x < 15\"]');
/*!40000 ALTER TABLE `sequences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','normal','premium','limited') DEFAULT 'normal',
  `device_id` varchar(255) DEFAULT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `reset_requested` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','dev_ngz24v8n5rkmqfee63g',NULL,1),(2,'Htoo Htet Kyaw','$2y$12$N6Ip4AmC06ycUQSi22i9XO6QgBVKvuZ8u0ILVxv5S42mQS2hocL1W','limited',NULL,NULL,0),(3,'Shane Htet','$2y$12$dnxDAIgbpuOfz/W9FxQYIuXO5okehb.itS8HPsWCdRlfJ6AccrX7u','normal',NULL,'Mozilla/5.0 (Linux; Android 13; SM-G981B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36',0),(7,'Thadar','$2y$12$Brr3KTIqmAJlBZ.vupTIH.jnE2jFGIAseUxxaWT34NMfPI2SPNP2u','limited','dev_uznlpkyuromqfef0f8','Mozilla/5.0 (Linux; Android 13; SM-G981B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36',0),(8,'Jaxon','$2y$12$E1Fg9seWnDePoIF/A7WE1.Dmh0swmI3TVbkD0WW2GW8C71t6NaQoC','premium','dev_t03tgtzezxmqg28tds','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36',0),(9,'HPS','$2y$12$RIPqAU2av8kP/ArB/i07IugAirr.mO/zjym.ix5L3kfnE2IaWAFdy','limited','dev_uznlpkyuromqfef0f8','Mozilla/5.0 (Linux; Android 13; SM-G981B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36',0);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-16 11:09:03
