-- LearnBridge database (structure + demo data)
-- Import into an empty database named `learnbridge` (utf8mb4_unicode_ci).
-- Admin login: admin@learnbridge.com / admin123

/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Academic','academic','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(2,'Language','language','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(3,'Technology','technology','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(4,'Skills','skills','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(5,'Handwriting','handwriting','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(6,'Religious','religious','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(7,'Arts','arts','2026-11-28 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES
(1,'Habibur Rahman','01700112233',NULL,'Do you have any offline branch in Mirpur?',0,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(2,'Farzana Yasmin','01822334455','farzana@example.com','Can the handwriting practice be used by a whole class in school?',1,'2026-11-28 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `course_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_submissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `teacher_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `course_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `duration` varchar(60) NOT NULL,
  `classes_count` smallint(5) unsigned NOT NULL,
  `fee` int(10) unsigned DEFAULT NULL,
  `teaching_method` varchar(20) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `additional_info` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending_review',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `course_submissions_teacher_id_foreign` (`teacher_id`),
  KEY `course_submissions_category_id_foreign` (`category_id`),
  KEY `course_submissions_course_id_foreign` (`course_id`),
  CONSTRAINT `course_submissions_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `course_submissions_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `course_submissions_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `course_submissions` WRITE;
/*!40000 ALTER TABLE `course_submissions` DISABLE KEYS */;
INSERT INTO `course_submissions` VALUES
(1,1,3,9,'Web Development with HTML, CSS & JavaScript','Learn to build real websites from scratch.\n\nWhat you will learn:\n• HTML5 page structure\n• CSS layouts with Flexbox and Grid\n• JavaScript basics and DOM\n• Building and hosting a portfolio site\n\nEvery class has a small project. Suitable for beginners.','4 Months',36,6000,'hybrid','uploads/courses/web-development.jpg',NULL,'published','2026-11-08 14:04:44','2026-11-28 14:04:44'),
(2,2,6,10,'Quran Recitation with Tajweed','Correct Makhraj, Tajweed rules and fluent recitation. Separate batches for children and adults. Female teacher available for sisters.','3 Months',36,2000,'live','uploads/courses/quran-tajweed.jpg',NULL,'published','2026-11-13 14:04:44','2026-11-28 14:04:44'),
(3,3,4,11,'Graphic Design with Canva','Design social media posts, posters and thumbnails using Canva. Learn colour, typography and layout basics, then start selling designs.','1 Month',10,1200,'recorded','uploads/courses/canva-design.jpg',NULL,'published','2026-11-19 14:04:44','2026-11-28 14:04:44'),
(4,4,1,NULL,'HSC Chemistry 1st Paper','Full syllabus of HSC Chemistry 1st paper with board question analysis and weekly exams. Classes on Zoom with recorded backup.','5 Months',40,4000,'live',NULL,NULL,'pending_review','2026-11-27 14:04:44','2026-11-28 14:04:44'),
(5,5,2,NULL,'Phonics for Little Learners','Jolly-phonics style lessons for ages 4–6. Letter sounds, blending and first reading words with songs and games.','2 Months',16,1500,'live',NULL,NULL,'under_discussion','2026-11-25 14:04:44','2026-11-28 14:04:44'),
(6,4,1,NULL,'Organic Chemistry Crash Course','Short revision course before admission tests covering reactions and mechanisms.','3 Weeks',9,1500,'live',NULL,NULL,'contacted','2026-11-26 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `course_submissions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `teacher_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `short_description` varchar(300) NOT NULL,
  `description` longtext DEFAULT NULL,
  `duration` varchar(60) DEFAULT NULL,
  `classes_count` smallint(5) unsigned DEFAULT NULL,
  `schedule` varchar(255) DEFAULT NULL,
  `fee` int(10) unsigned DEFAULT NULL,
  `instructor_name` varchar(255) NOT NULL,
  `mode` varchar(20) NOT NULL DEFAULT 'live',
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_slug_unique` (`slug`),
  KEY `courses_category_id_foreign` (`category_id`),
  KEY `courses_teacher_id_foreign` (`teacher_id`),
  CONSTRAINT `courses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `courses_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES
(1,2,NULL,'Spoken English for Beginners','spoken-english-for-beginners','uploads/courses/spoken-english.jpg','Start speaking English with confidence. Daily-life conversation, pronunciation and simple grammar in small live batches.','Start speaking English with confidence. Daily-life conversation, pronunciation and simple grammar in small live batches.\n\nWho is this course for?\nStudents and learners who want a guided, step-by-step program with a real teacher.\n\nWhat you get:\n• Live or recorded classes as mentioned above\n• Class notes and practice materials\n• Regular feedback from the instructor\n• Support from the LearnBridge team','3 Months',24,'Sat, Mon, Wed · 8:00 PM',2500,'Farhana Akter','live','published',1,'2026-10-17 14:04:44','2026-11-28 14:04:44'),
(2,1,NULL,'Class 6–8 Math Foundation','class-6-8-math-foundation','uploads/courses/math-foundation.jpg','Build a strong base in fractions, algebra and geometry following the national curriculum, with weekly practice tests.','Build a strong base in fractions, algebra and geometry following the national curriculum, with weekly practice tests.\n\nWho is this course for?\nStudents and learners who want a guided, step-by-step program with a real teacher.\n\nWhat you get:\n• Live or recorded classes as mentioned above\n• Class notes and practice materials\n• Regular feedback from the instructor\n• Support from the LearnBridge team','4 Months',32,'Sun, Tue · 5:00 PM',3000,'Md. Rakibul Hasan','hybrid','published',1,'2026-10-24 14:04:44','2026-11-28 14:04:44'),
(3,1,NULL,'SSC Physics Complete Preparation','ssc-physics-complete-preparation','uploads/courses/ssc-physics.jpg','Chapter-wise concepts, creative questions (CQ) and MCQ practice for SSC candidates. Board question solving every week.','Chapter-wise concepts, creative questions (CQ) and MCQ practice for SSC candidates. Board question solving every week.\n\nWho is this course for?\nStudents and learners who want a guided, step-by-step program with a real teacher.\n\nWhat you get:\n• Live or recorded classes as mentioned above\n• Class notes and practice materials\n• Regular feedback from the instructor\n• Support from the LearnBridge team','6 Months',48,'Fri · 10:00 AM',4500,'Tanvir Ahmed','live','published',1,'2026-10-15 14:04:44','2026-11-28 14:04:44'),
(4,5,NULL,'Beautiful Handwriting for Kids','beautiful-handwriting-for-kids','uploads/courses/bangla-handwriting.jpg','A guided course for ages 4–9 that pairs live classes with the LearnBridge digital practice sheets. Bangla and English letters, words and sentences.','A guided course for ages 4–9 that pairs live classes with the LearnBridge digital practice sheets. Bangla and English letters, words and sentences.\n\nWho is this course for?\nStudents and learners who want a guided, step-by-step program with a real teacher.\n\nWhat you get:\n• Live or recorded classes as mentioned above\n• Class notes and practice materials\n• Regular feedback from the instructor\n• Support from the LearnBridge team','2 Months',16,'Sat, Thu · 4:00 PM',1500,'Sharmin Sultana','live','published',1,'2026-11-08 14:04:44','2026-11-28 14:04:44'),
(5,4,NULL,'Basic Computer & Microsoft Office','basic-computer-microsoft-office','uploads/courses/computer-office.jpg','Learn computer basics, typing, Word, Excel and PowerPoint at your own pace with recorded lessons and assignments.','Learn computer basics, typing, Word, Excel and PowerPoint at your own pace with recorded lessons and assignments.\n\nWho is this course for?\nStudents and learners who want a guided, step-by-step program with a real teacher.\n\nWhat you get:\n• Live or recorded classes as mentioned above\n• Class notes and practice materials\n• Regular feedback from the instructor\n• Support from the LearnBridge team','6 Weeks',18,NULL,1800,'Imran Kabir','recorded','published',0,'2026-10-08 14:04:44','2026-11-28 14:04:44'),
(6,2,NULL,'IELTS Preparation (Band 7+)','ielts-preparation-band-7','uploads/courses/ielts.jpg','All four modules with mock tests and personal feedback on writing and speaking.','All four modules with mock tests and personal feedback on writing and speaking.\n\nWho is this course for?\nStudents and learners who want a guided, step-by-step program with a real teacher.\n\nWhat you get:\n• Live or recorded classes as mentioned above\n• Class notes and practice materials\n• Regular feedback from the instructor\n• Support from the LearnBridge team','2 Months',20,'Mon, Wed, Fri · 9:00 PM',7000,'Shahriar Kabir','live','published',0,'2026-10-17 14:04:44','2026-11-28 14:04:44'),
(7,7,NULL,'Drawing & Art for Kids','drawing-art-for-kids','uploads/courses/drawing-kids.jpg','Fun drawing classes for children. (Draft – not visible yet.)','Fun drawing classes for children. (Draft – not visible yet.)\n\nWho is this course for?\nStudents and learners who want a guided, step-by-step program with a real teacher.\n\nWhat you get:\n• Live or recorded classes as mentioned above\n• Class notes and practice materials\n• Regular feedback from the instructor\n• Support from the LearnBridge team','2 Months',12,NULL,1200,'Tania Rahman','live','draft',0,'2026-10-01 14:04:44','2026-11-28 14:04:44'),
(8,1,NULL,'Primary English Grammar','primary-english-grammar','uploads/courses/english-grammar.jpg','Parts of speech, tense and sentences for Class 3–5.','Parts of speech, tense and sentences for Class 3–5.\n\nWho is this course for?\nStudents and learners who want a guided, step-by-step program with a real teacher.\n\nWhat you get:\n• Live or recorded classes as mentioned above\n• Class notes and practice materials\n• Regular feedback from the instructor\n• Support from the LearnBridge team','1 Month',10,NULL,800,'Rumana Afroz','recorded','unpublished',0,'2026-10-18 14:04:44','2026-11-28 14:04:44'),
(9,3,1,'Web Development with HTML, CSS & JavaScript','web-development-with-html-css-javascript','uploads/courses/web-development.jpg','Learn to build real websites from scratch.','Learn to build real websites from scratch.\n\nWhat you will learn:\n• HTML5 page structure\n• CSS layouts with Flexbox and Grid\n• JavaScript basics and DOM\n• Building and hosting a portfolio site\n\nEvery class has a small project. Suitable for beginners.','4 Months',36,NULL,6000,'Arif Hossain','hybrid','published',1,'2026-11-10 14:04:44','2026-11-28 14:04:44'),
(10,6,2,'Quran Recitation with Tajweed','quran-recitation-with-tajweed','uploads/courses/quran-tajweed.jpg','Correct Makhraj, Tajweed rules and fluent recitation. Separate batches for children and adults. Female teacher available for sisters.','Correct Makhraj, Tajweed rules and fluent recitation. Separate batches for children and adults. Female teacher available for sisters.','3 Months',36,NULL,2000,'Hafez Abdullah Al Mamun','live','published',1,'2026-11-15 14:04:44','2026-11-28 14:04:44'),
(11,4,3,'Graphic Design with Canva','graphic-design-with-canva','uploads/courses/canva-design.jpg','Design social media posts, posters and thumbnails using Canva. Learn colour, typography and layout basics, then start selling designs.','Design social media posts, posters and thumbnails using Canva. Learn colour, typography and layout basics, then start selling designs.','1 Month',10,NULL,1200,'Nusrat Jahan','recorded','published',0,'2026-11-21 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `enrollments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `enrollments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `guardian_name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `age_or_class` varchar(60) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'new_lead',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `enrollments_course_id_foreign` (`course_id`),
  CONSTRAINT `enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `enrollments` WRITE;
/*!40000 ALTER TABLE `enrollments` DISABLE KEYS */;
INSERT INTO `enrollments` VALUES
(1,2,'Tasnim Ahmed','Rezaul Ahmed','01798227936','Class 7',NULL,'new_lead','103.4.175.244','2026-11-15 13:13:00','2026-11-15 13:13:00'),
(2,1,'Rafi Hasan',NULL,'01885318804','22 years','Is there any weekend batch?','new_lead','103.4.16.73','2026-11-15 20:44:00','2026-11-15 20:44:00'),
(3,4,'Mim Akter','Shirin Akter','01937154972','Class 4','My daughter is very weak in handwriting.','new_lead','103.4.159.214','2026-11-16 18:37:00','2026-11-16 18:37:00'),
(4,3,'Sakib Al Hasan','Abdul Hasan','01518443554','Class 10',NULL,'contacted','103.4.182.223','2026-11-17 22:54:00','2026-11-17 22:54:00'),
(5,6,'Nabila Chowdhury',NULL,'01611258113','HSC candidate','Please call after 7pm.','interested','103.4.140.241','2026-11-17 10:06:00','2026-11-17 10:06:00'),
(6,4,'Ayaan Rahman','Mizanur Rahman','01312600260','6 years',NULL,'confirmed','103.4.23.179','2026-11-18 19:28:00','2026-11-18 19:28:00'),
(7,9,'Fahim Shahriar',NULL,'01784176963','University 2nd year','I am a complete beginner, is that ok?','enrolled','103.4.4.230','2026-11-19 22:19:00','2026-11-19 22:19:00'),
(8,2,'Jannatul Ferdous','Rokeya Begum','01864950933','Class 6',NULL,'enrolled','103.4.214.106','2026-11-20 22:12:00','2026-11-20 22:12:00'),
(9,11,'Tanjim Islam',NULL,'01991428960','19 years',NULL,'cancelled','103.4.21.233','2026-11-20 14:58:00','2026-11-20 14:58:00'),
(10,3,'Arpita Das','Sumon Das','01519119117','Class 9','What is the class time?','new_lead','103.4.165.204','2026-11-21 12:42:00','2026-11-21 12:42:00'),
(11,10,'Mahir Faisal','Faisal Ahmed','01631695129','8 years',NULL,'new_lead','103.4.44.32','2026-11-22 18:27:00','2026-11-22 18:27:00'),
(12,1,'Sumaiya Khan',NULL,'01331931459','Job holder','Can I pay in two parts?','new_lead','103.4.62.163','2026-11-22 18:46:00','2026-11-22 18:46:00'),
(13,2,'Ridwan Kabir','Humayun Kabir','01781211106','Class 8',NULL,'contacted','103.4.19.3','2026-11-23 20:47:00','2026-11-23 20:47:00'),
(14,4,'Lamia Haque','Enamul Haque','01840165008','Class 3','Is there any weekend batch?','interested','103.4.50.223','2026-11-24 14:43:00','2026-11-24 14:43:00'),
(15,9,'Shuvo Paul',NULL,'01918766024','25 years','My daughter is very weak in handwriting.','new_lead','103.4.83.169','2026-11-25 09:25:00','2026-11-25 09:25:00'),
(16,3,'Nafisa Tabassum','Golam Mostafa','01598101318','Class 10',NULL,'new_lead','103.4.51.63','2026-11-25 21:37:00','2026-11-25 21:37:00'),
(17,5,'Ishrak Hossain',NULL,'01681089807','Class 11','Please call after 7pm.','new_lead','103.4.162.103','2026-11-26 11:27:00','2026-11-26 11:27:00'),
(18,10,'Raisa Binte Alam','Shahidul Alam','01330581217','5 years',NULL,'new_lead','103.4.1.38','2026-11-27 17:30:00','2026-11-27 17:30:00');
/*!40000 ALTER TABLE `enrollments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_11_20_000001_create_learnbridge_tables',1),
(5,'2026_11_20_000009_create_notifications_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `notable_type` varchar(255) NOT NULL,
  `notable_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `body` text NOT NULL,
  `follow_up_on` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notes_notable_type_notable_id_index` (`notable_type`,`notable_id`),
  KEY `notes_user_id_foreign` (`user_id`),
  CONSTRAINT `notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notes` WRITE;
/*!40000 ALTER TABLE `notes` DISABLE KEYS */;
INSERT INTO `notes` VALUES
(1,'App\\Models\\Enrollment',4,1,'Called once, guardian asked to call back in the evening.','2026-11-30','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(2,'App\\Models\\Enrollment',5,1,'Interested. Wants to see class schedule first — sent on WhatsApp.','2026-11-28','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(3,'App\\Models\\Enrollment',6,1,'Confirmed admission. Payment via bKash expected tomorrow.','2026-11-29','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(4,'App\\Models\\Enrollment',13,1,'Called once, guardian asked to call back in the evening.','2026-11-28','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(5,'App\\Models\\Enrollment',14,1,'Interested. Wants to see class schedule first — sent on WhatsApp.','2026-11-28','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(6,'App\\Models\\PromotionRequest',1,1,'Shared 2 Facebook ad packages. Teacher will decide by Sunday.','2026-11-29','2026-11-28 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `notes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `practice_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `practice_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `language` varchar(10) NOT NULL DEFAULT 'bn',
  `badge` varchar(10) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `practice_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `practice_categories` WRITE;
/*!40000 ALTER TABLE `practice_categories` DISABLE KEYS */;
INSERT INTO `practice_categories` VALUES
(1,'Basic Writing','basic-writing','en','〰','Straight lines, curves and loops to warm up small hands before letters.',0,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(2,'বাংলা বর্ণমালা (Bangla Alphabet)','bangla-alphabet','bn','অ','স্বরবর্ণ ও ব্যঞ্জনবর্ণ ধাপে ধাপে লেখা শিখি।',1,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(3,'বাংলা সংখ্যা (Bangla Numbers)','bangla-numbers','bn','১','বাংলা অঙ্ক ০ থেকে ২০ পর্যন্ত লেখা।',2,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(4,'বাংলা শব্দ (Bangla Words)','bangla-words','bn','কা','কারচিহ্ন, যুক্তবর্ণ, মাস, দিন ও ফুলের নাম দিয়ে শব্দ লেখা।',3,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(5,'বাংলা বাক্য (Bangla Sentences)','bangla-sentences','bn','বা','ছোট ছোট বাক্য সুন্দর করে লেখা।',4,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(6,'English Alphabet','english-alphabet','en','Aa','Capital and small letters on a four-line notebook.',5,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(7,'English Numbers','english-numbers','en','123','Digits and number names.',6,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(8,'English Words','english-words','en','W','Everyday words, months and days.',7,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(9,'English Sentences','english-sentences','en','Ss','Short sentences for neat, joined-up practice.',8,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(10,'Copywriting Practice','copywriting','en','✎','Copy beautiful lines to build speed and neatness (best in Copy mode).',9,'2026-11-28 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `practice_categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `practice_sheets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `practice_sheets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `practice_category_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `language` varchar(10) NOT NULL DEFAULT 'bn',
  `content_type` varchar(20) NOT NULL DEFAULT 'letter',
  `practice_text` text NOT NULL,
  `tracing_text` text DEFAULT NULL,
  `instructions` varchar(255) DEFAULT NULL,
  `age_group` varchar(30) DEFAULT NULL,
  `class_level` varchar(30) DEFAULT NULL,
  `difficulty` varchar(10) NOT NULL DEFAULT 'easy',
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `practice_count` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `practice_sheets_slug_unique` (`slug`),
  KEY `practice_sheets_practice_category_id_foreign` (`practice_category_id`),
  CONSTRAINT `practice_sheets_practice_category_id_foreign` FOREIGN KEY (`practice_category_id`) REFERENCES `practice_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `practice_sheets` WRITE;
/*!40000 ALTER TABLE `practice_sheets` DISABLE KEYS */;
INSERT INTO `practice_sheets` VALUES
(1,1,'Straight Lines','basic-writing-1','en','stroke','|\n—\n/\n\\',NULL,'Draw each line from top to bottom or left to right without lifting your pencil.','3-5 years','Play','easy',1,0,190,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(2,1,'Curves & Circles','basic-writing-2','en','stroke','O\nC\nU\n∩',NULL,'Go round slowly. Start at the top for circles.','3-5 years','Play','easy',1,1,208,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(3,1,'Zigzag & Waves','basic-writing-3','en','stroke','VVV\nWW\n~~~\nZZ',NULL,'Keep the pencil on the paper and move like a wave.','4-6 years','Nursery','medium',1,2,38,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(4,2,'স্বরবর্ণ (অ – ঔ)','bangla-alphabet-1','bn','letter','অ\nআ\nই\nঈ\nউ\nঊ\nঋ\nএ\nঐ\nও\nঔ',NULL,'মাত্রা রেখার নিচে অক্ষর লেখো। প্রথম ঘরের অক্ষরটি দেখে বাকিগুলো ট্রেস করো।','4-6 years','Play','easy',1,0,173,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(5,2,'ব্যঞ্জনবর্ণ ১ (ক – ঞ)','bangla-alphabet-2','bn','letter','ক\nখ\nগ\nঘ\nঙ\nচ\nছ\nজ\nঝ\nঞ',NULL,'আগে মাত্রা টানো, তারপর অক্ষরের বাকি অংশ লেখো।','4-6 years','Nursery','easy',1,1,218,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(6,2,'ব্যঞ্জনবর্ণ ২ (ট – ন)','bangla-alphabet-3','bn','letter','ট\nঠ\nড\nঢ\nণ\nত\nথ\nদ\nধ\nন',NULL,'অক্ষরগুলো সমান আকারে লেখার চেষ্টা করো।','5-7 years','Nursery','easy',1,2,129,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(7,2,'ব্যঞ্জনবর্ণ ৩ (প – হ)','bangla-alphabet-4','bn','letter','প\nফ\nব\nভ\nম\nয\nর\nল\nশ\nষ\nস\nহ',NULL,'ধীরে ধীরে, সুন্দর করে লেখো।','5-7 years','KG','medium',1,3,200,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(8,2,'ব্যঞ্জনবর্ণ ৪ (ড় – ঁ)','bangla-alphabet-5','bn','letter','ড়\nঢ়\nয়\nৎ\nং\nঃ\nঁ',NULL,'ছোট চিহ্নগুলোর জায়গা খেয়াল করো।','5-7 years','KG','medium',1,4,230,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(9,3,'বাংলা অঙ্ক (০ – ৯)','bangla-numbers-1','bn','number','০\n১\n২\n৩\n৪\n৫\n৬\n৭\n৮\n৯',NULL,'প্রতিটি সংখ্যা উপরের দিক থেকে শুরু করো।','4-6 years','Play','easy',1,0,84,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(10,3,'বাংলা সংখ্যা (১০ – ২০)','bangla-numbers-2','bn','number','১০\n১১\n১২\n১৩\n১৪\n১৫\n১৬\n১৭\n১৮\n১৯\n২০',NULL,'দুই অঙ্কের সংখ্যা পাশাপাশি সমান করে লেখো।','5-7 years','KG','medium',1,1,132,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(11,4,'আ-কার ও ই-কার','bangla-words-1','bn','word','খাতা\nপাতা\nছাতা\nতিন\nরবি\nশিশির',NULL,'কারচিহ্ন কোথায় বসে খেয়াল করো।','6-8 years','Class 1','easy',1,0,199,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(12,4,'উ-কার, এ-কার ও ও-কার','bangla-words-2','bn','word','খুকু\nমধু\nপুকুর\nমেঘ\nলেখক\nচোখ\nনৌকা',NULL,'শব্দটি একবারে, মাত্রা টেনে লেখো।','6-8 years','Class 1','medium',1,1,63,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(13,4,'যুক্তবর্ণের শব্দ','bangla-words-3','bn','word','ক্ষমা\nস্কুল\nগল্প\nশব্দ\nঅঙ্ক\nকষ্ট\nউচ্চ\nসম্মান',NULL,'যুক্তবর্ণ দুই অক্ষর মিলে তৈরি — ধীরে লেখো।','7-9 years','Class 2','hard',1,2,33,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(14,4,'বাংলা বারো মাস','bangla-words-4','bn','word','বৈশাখ\nজ্যৈষ্ঠ\nআষাঢ়\nশ্রাবণ\nভাদ্র\nআশ্বিন\nকার্তিক\nঅগ্রহায়ণ\nপৌষ\nমাঘ\nফাল্গুন\nচৈত্র',NULL,'মাসের নামগুলো ক্রমানুসারে লেখো।','7-9 years','Class 2','medium',1,3,57,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(15,4,'সাত দিন ও ফুলের নাম','bangla-words-5','bn','word','শনিবার\nরবিবার\nসোমবার\nমঙ্গলবার\nবুধবার\nবৃহস্পতিবার\nশুক্রবার\nশাপলা\nগোলাপ\nশিউলি',NULL,'বড় শব্দগুলো দুই ভাগে ভেবে লেখো।','7-9 years','Class 2','medium',1,4,85,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(16,5,'সহজ বাক্য','bangla-sentences-1','bn','sentence','আমাদের দেশের নাম বাংলাদেশ।\nসদা সত্য কথা বলা উচিত।\nআমি রোজ বই পড়ি।',NULL,'শব্দের মাঝে সমান ফাঁকা রাখো।','7-9 years','Class 2','medium',1,0,170,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(17,5,'প্রবাদ ও উক্তি','bangla-sentences-2','bn','sentence','বিদ্যা সকল ধনের মধ্যে শ্রেষ্ঠ ধন।\nপরিশ্রম সৌভাগ্যের প্রসূতি।\nশিক্ষা মানুষকে আলোকিত করে।',NULL,'প্রথমে কপি মোডে চেষ্টা করো, তারপর ফ্রি রাইটিং।','9-11 years','Class 4','hard',1,1,55,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(18,6,'Capital Letters A – M','english-alphabet-1','en','letter','A\nB\nC\nD\nE\nF\nG\nH\nI\nJ\nK\nL\nM',NULL,'Capital letters touch the top red line and sit on the third line.','4-6 years','Play','easy',1,0,171,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(19,6,'Capital Letters N – Z','english-alphabet-2','en','letter','N\nO\nP\nQ\nR\nS\nT\nU\nV\nW\nX\nY\nZ',NULL,'Keep every letter the same height.','4-6 years','Play','easy',1,1,203,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(20,6,'Small Letters a – m','english-alphabet-3','en','letter','a\nb\nc\nd\ne\nf\ng\nh\ni\nj\nk\nl\nm',NULL,'Small letters live between the two blue lines. Tall ones go up, g and j go down.','5-7 years','Nursery','easy',1,2,57,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(21,6,'Small Letters n – z','english-alphabet-4','en','letter','n\no\np\nq\nr\ns\nt\nu\nv\nw\nx\ny\nz',NULL,'p, q and y have tails that go below the line.','5-7 years','Nursery','medium',1,3,223,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(22,6,'Capital & Small Pairs','english-alphabet-5','en','letter','Aa\nBb\nCc\nDd\nEe\nGg\nHh\nRr',NULL,'Write the capital and small letter side by side.','5-7 years','KG','medium',1,4,77,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(23,7,'Digits 0 – 9','english-numbers-1','en','number','0\n1\n2\n3\n4\n5\n6\n7\n8\n9',NULL,'Start every digit from the top.','4-6 years','Play','easy',1,0,38,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(24,7,'Number Names','english-numbers-2','en','word','one\ntwo\nthree\nfour\nfive\nsix\nseven\neight\nnine\nten',NULL,'Spell each number name carefully.','6-8 years','Class 1','medium',1,1,164,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(25,8,'My First Words','english-words-1','en','word','apple\nball\ncat\ndog\negg\nfish\ngoat\nhat',NULL,'Leave a little space between letters.','5-7 years','KG','easy',1,0,15,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(26,8,'Days of the Week','english-words-2','en','word','Saturday\nSunday\nMonday\nTuesday\nWednesday\nThursday\nFriday',NULL,'Days always start with a capital letter.','7-9 years','Class 2','medium',1,1,228,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(27,8,'Months of the Year','english-words-3','en','word','January\nFebruary\nMarch\nApril\nMay\nJune\nJuly\nAugust\nSeptember\nOctober\nNovember\nDecember',NULL,'Watch the spelling of February and Wednesday!','7-9 years','Class 3','medium',1,2,18,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(28,9,'Simple Sentences','english-sentences-1','en','sentence','I love my country.\nThe sun is hot.\nWe go to school.',NULL,'Start with a capital letter and end with a full stop.','7-9 years','Class 2','medium',1,0,150,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(29,9,'Pangram Practice','english-sentences-2','en','sentence','The quick brown fox jumps over the lazy dog.\nPractice makes a man perfect.\nEducation is the key to success.',NULL,'This sentence has every letter of the alphabet!','10-12 years','Class 5','hard',1,1,187,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(30,10,'Good Habits','copywriting-1','en','sentence','Knowledge is power.\nHonesty is the best policy.\nTime and tide wait for none.',NULL,'Read the line, then copy it without looking again.','10-12 years','Class 5','hard',1,0,166,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(31,10,'সুন্দর লেখার অভ্যাস','copywriting-2','bn','sentence','হাতের লেখা সুন্দর করা একটি সাধনা।\nঅনুশীলনই সাফল্যের চাবিকাঠি।',NULL,'একটি লাইন পড়ে মনে রেখে লেখো।','10-12 years','Class 5','hard',1,1,227,'2026-11-28 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `practice_sheets` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `promotion_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotion_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned NOT NULL,
  `teacher_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `objective` varchar(255) DEFAULT NULL,
  `budget` varchar(60) DEFAULT NULL,
  `target_audience` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'new_request',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `promotion_requests_course_id_foreign` (`course_id`),
  CONSTRAINT `promotion_requests_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `promotion_requests` WRITE;
/*!40000 ALTER TABLE `promotion_requests` DISABLE KEYS */;
INSERT INTO `promotion_requests` VALUES
(1,9,'Arif Hossain','01712345678','Launch a new batch','8,000 – 10,000 BDT','University students and fresh graduates in Dhaka','New batch starts on the 15th. Need at least 20 students.','in_discussion','2026-11-23 14:04:44','2026-11-28 14:04:44'),
(2,11,'Nusrat Jahan','01911223344','Get more enrollments','3,000 BDT','Housewives and students who want to freelance',NULL,'new_request','2026-11-28 08:04:44','2026-11-28 14:04:44'),
(3,10,'Hafez Abdullah Al Mamun','01819876543','Fill remaining seats','5,000 BDT',NULL,'Ramadan batch','completed','2026-11-16 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `promotion_requests` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'hero_title','Bridging the Gap Between Learning and Success','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(2,'hero_text','Discover online learning opportunities, develop new skills, and learn from dedicated instructors—all through Learn Bridge.','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(3,'about_text','LearnBridge started with a simple idea: good teachers and eager students should be able to find each other easily. We list courses from qualified teachers, help families choose the right one over the phone, and give young learners a free place to practise handwriting.','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(4,'handwriting_text','Children can practise Bangla and English handwriting right on the screen — with a finger on a phone, a stylus on a tablet, or a mouse on a computer. No account, no app to install.','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(5,'teach_text','Teachers, tutors and skilled professionals can submit their courses. Our team reviews every submission, publishes it, and can help you promote it to the right students.','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(6,'contact_phone','+880 1711-234567','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(7,'contact_email','hello@learnbridge.com.bd','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(8,'contact_address','House 12, Road 3, Shantinagar, Dhaka-1217','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(9,'facebook_url','https://facebook.com/learnbridgebd','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(10,'office_hours','Sat – Thu, 10:00 AM – 8:00 PM','2026-11-28 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `teachers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `background` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `teachers_phone_index` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `teachers` WRITE;
/*!40000 ALTER TABLE `teachers` DISABLE KEYS */;
INSERT INTO `teachers` VALUES
(1,'Arif Hossain','01712345678','arif.dev@gmail.com','Full-stack developer with 6 years of experience. Has trained more than 300 students in web development at a Dhaka IT institute.','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(2,'Hafez Abdullah Al Mamun','01819876543',NULL,'Hafez and Qari, teaching Quran recitation with Tajweed for 10 years.','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(3,'Nusrat Jahan','01911223344','nusrat.designs@gmail.com','Freelance graphic designer on Fiverr, Level 2 seller.','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(4,'Kamrul Islam','01555667788','kamrul.chem@yahoo.com','Lecturer of Chemistry at a private college in Mirpur.','2026-11-28 14:04:44','2026-11-28 14:04:44'),
(5,'Rumana Afroz','01622113355',NULL,'Primary school teacher, 8 years. Loves teaching phonics.','2026-11-28 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `teachers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `body` text NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES
(1,'Shirin Akter','Guardian, Class 4 student','My daughter practises on the handwriting page every evening on my phone. The stars make her want to do one more letter. Her Bangla writing has really improved.',1,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(2,'Rafi Hasan','Spoken English student','I filled the form at night and they called me the next morning. The batch is small, so the teacher actually listens to everyone.',1,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(3,'Arif Hossain','Instructor, Web Development','Submitting my course was simple. The team suggested a few changes to the description and published it within two days.',1,'2026-11-28 14:04:44','2026-11-28 14:04:44');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Nayem Rahman','admin@learnbridge.com',NULL,'$2y$12$nHPqE.vV7okVfL.XvPZ4h.xEtSLwAmZlqL4Kv4swn2YkqQRxjao42','admin',1,NULL,'2026-11-28 14:04:44','2026-11-28 14:04:44'),
(2,'Sadia Islam','staff@learnbridge.com',NULL,'$2y$12$u7PxzYnicUKrKeSAlJAwD.CaLsSPesHeeNH.Yb5u/ceEYsCwsW3Fe','staff',1,NULL,'2026-11-28 14:04:44','2026-11-28 14:04:44');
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

