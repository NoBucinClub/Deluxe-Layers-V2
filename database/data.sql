-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: dbdeluxe
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
REPLACE INTO `categories` VALUES (2,'Burger','burger',NULL,NULL,0,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(3,'Camilan','camilan',NULL,NULL,1,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(4,'Minuman','minuman',NULL,NULL,2,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(5,'Dessert','dessert',NULL,NULL,3,1,'2026-12-13 04:17:23','2026-12-13 04:17:23');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
REPLACE INTO `products` VALUES (2,2,'Deluxe Beef Burger','deluxe-beef-burger','Burger sapi dengan cheddar, selada, tomat, dan saus spesial. Masih bingung? Ambil yang ini.',45000.00,'images/products/deluxe-beef-burger.jpg',1,1,0,'2026-12-13 04:17:23','2026-12-30 21:42:46'),(3,2,'Crispy Chicken Burger','crispy-chicken-burger','Ayamnya garing, ketemu mayo dan selada segar.',38000.00,'images/products/crispy-chicken-burger.jpg',1,1,1,'2026-12-13 04:17:23','2026-12-30 21:42:46'),(4,2,'Double Cheese Burger','double-cheese-burger','Dagingnya dua, kejunya juga dua. Siapkan tisu.',52000.00,'images/products/double-cheese-burger.jpg',1,0,2,'2026-12-13 04:17:23','2026-12-30 21:42:46'),(5,3,'French Fries','french-fries','Kentang goreng asin gurih, teman wajib burger.',20000.00,'images/products/french-fries.jpg',1,0,0,'2026-12-13 04:17:23','2026-12-30 21:42:46'),(6,3,'Chicken Wings','chicken-wings','Enam potong sayap ayam berbumbu. Bisa dibagi, kalau rela.',32000.00,'images/products/chicken-wings.jpg',1,0,1,'2026-12-13 04:17:23','2026-12-30 21:42:46'),(7,3,'Onion Rings','onion-rings','Bawang bombay dibalut tepung, digoreng sampai kriuk.',22000.00,'images/products/onion-rings.jpg',1,0,2,'2026-12-13 04:17:23','2026-12-30 21:42:46'),(8,4,'Iced Lemon Tea','iced-lemon-tea','Es teh lemon, pas buat siang Jambi yang panas.',15000.00,'images/products/iced-lemon-tea.jpg',1,0,0,'2026-12-13 04:17:23','2026-12-30 21:42:46'),(9,4,'Chocolate Milkshake','chocolate-milkshake','Cokelatnya kental, dingin, pakai krim di atasnya.',28000.00,'images/products/chocolate-milkshake.jpg',1,1,1,'2026-12-13 04:17:23','2026-12-30 21:42:47'),(10,4,'Mineral Water','mineral-water','Air mineral 600 ml. Sederhana, tapi dicari habis makan pedas.',7000.00,'images/products/mineral-water.jpg',1,0,2,'2026-12-13 04:17:23','2026-12-30 21:42:47'),(11,5,'Chocolate Lava Cake','chocolate-lava-cake','Kue cokelat hangat, dibelah cokelatnya meleleh.',30000.00,'images/products/chocolate-lava-cake.jpg',1,0,0,'2026-12-13 04:17:23','2026-12-30 21:42:47'),(12,5,'Vanilla Ice Cream','vanilla-ice-cream','Dua scoop es krim vanila buat penutup.',18000.00,'images/products/vanilla-ice-cream.jpg',1,0,1,'2026-12-13 04:17:23','2026-12-30 21:48:47');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `customization_groups`
--

LOCK TABLES `customization_groups` WRITE;
/*!40000 ALTER TABLE `customization_groups` DISABLE KEYS */;
REPLACE INTO `customization_groups` VALUES (1,'Level Pedas',NULL,'single',1,1,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(2,'Tambahan Topping',NULL,'multiple',0,0,3,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(3,'Pilihan Saus',NULL,'single',1,1,1,2,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(4,'Ukuran',NULL,'single',1,1,1,3,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(5,'Level Gula',NULL,'single',1,1,1,4,'2026-12-13 04:17:23','2026-12-13 04:17:23');
/*!40000 ALTER TABLE `customization_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `customization_options`
--

LOCK TABLES `customization_options` WRITE;
/*!40000 ALTER TABLE `customization_options` DISABLE KEYS */;
REPLACE INTO `customization_options` VALUES (1,1,'Tidak Pedas',0.00,0,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(2,1,'Sedang',0.00,1,1,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(3,1,'Pedas',0.00,0,1,2,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(4,1,'Extra Pedas',2000.00,0,1,3,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(5,2,'Extra Keju',5000.00,0,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(6,2,'Telur',5000.00,0,1,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(7,2,'Bacon',8000.00,0,1,2,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(8,2,'Jalapeno',3000.00,0,1,3,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(9,3,'Saus Tomat',0.00,1,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(10,3,'Saus Sambal',0.00,0,1,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(11,3,'Mayonaise',0.00,0,1,2,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(12,3,'Saus Keju',3000.00,0,1,3,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(13,4,'Regular',0.00,1,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(14,4,'Large',5000.00,0,1,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(15,5,'Normal',0.00,1,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(16,5,'Kurang Manis',0.00,0,1,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(17,5,'Tanpa Gula',0.00,0,1,2,'2026-12-13 04:17:23','2026-12-13 04:17:23');
/*!40000 ALTER TABLE `customization_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `product_customization_groups`
--

LOCK TABLES `product_customization_groups` WRITE;
/*!40000 ALTER TABLE `product_customization_groups` DISABLE KEYS */;
REPLACE INTO `product_customization_groups` VALUES (1,2,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(2,2,2,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(3,3,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(4,3,2,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(5,4,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(6,4,2,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(7,5,3,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(8,5,4,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(9,6,1,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(10,6,3,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(11,7,3,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(12,8,4,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(13,8,5,1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(14,9,4,0,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(15,9,5,1,'2026-12-13 04:17:23','2026-12-13 04:17:23');
/*!40000 ALTER TABLE `product_customization_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
REPLACE INTO `promotions` VALUES (1,'WELCOME10','Diskon Pelanggan Baru 10%','Diskon 10% untuk pesanan minimal Rp50.000 (maksimal potongan Rp20.000).','percentage',10.00,50000.00,20000.00,NULL,1,0,'2026-12-13 04:17:23','2027-03-13 04:17:23',1,'2026-12-13 04:17:23','2026-12-13 04:17:23'),(2,'HEMAT15K','Potongan Rp15.000','Potongan langsung Rp15.000 untuk pesanan minimal Rp100.000.','fixed',15000.00,100000.00,NULL,100,NULL,50,'2026-12-13 04:17:23','2027-01-13 04:17:23',1,'2026-12-13 04:17:23','2026-12-16 00:54:21'),(3,'ONGKIR10K','Potongan Rp10.000','Potongan Rp10.000 untuk pesanan minimal Rp40.000.','fixed',10000.00,40000.00,NULL,NULL,5,30,'2026-12-16 00:54:21','2027-06-16 00:54:21',1,'2026-12-16 00:54:21','2026-12-16 00:54:21'),(4,'DISKON20','Diskon 20%','Diskon 20% untuk pesanan minimal Rp80.000 (maksimal potongan Rp30.000).','percentage',20.00,80000.00,30000.00,NULL,3,150,'2026-12-16 00:54:21','2027-06-16 00:54:21',1,'2026-12-16 00:54:21','2026-12-16 00:54:21'),(5,'GOLD50K','Gold Member Rp50.000','Potongan Rp50.000 untuk pesanan minimal Rp200.000.','fixed',50000.00,200000.00,NULL,NULL,2,400,'2026-12-16 00:54:21','2027-06-16 00:54:21',1,'2026-12-16 00:54:21','2026-12-16 00:54:21');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `store_settings`
--

LOCK TABLES `store_settings` WRITE;
/*!40000 ALTER TABLE `store_settings` DISABLE KEYS */;
REPLACE INTO `store_settings` VALUES (1,'store_name','Deluxe Layers','general','string','2026-12-13 04:17:23','2026-12-13 04:17:23'),(2,'contact_phone','081200000000','general','string','2026-12-13 04:17:23','2026-12-13 04:17:23'),(3,'address','Jambi, Indonesia','general','string','2026-12-13 04:17:23','2026-12-13 04:17:23'),(4,'opening_time','10:00','schedule','string','2026-12-13 04:17:23','2026-12-13 04:17:23'),(5,'closing_time','22:00','schedule','string','2026-12-13 04:17:23','2026-12-13 04:17:23'),(6,'delivery_fee','10000','delivery','number','2026-12-13 04:17:23','2026-12-13 04:17:23'),(7,'tax_percent','11','payment','number','2026-12-13 04:17:23','2026-12-13 04:17:23'),(8,'points_order_bonus','5','points','number','2026-12-16 00:54:20','2026-12-16 00:54:20'),(9,'points_amount_step','1000','points','number','2026-12-16 00:54:20','2026-12-16 00:54:20'),(10,'bank_account','BRI 8080 0101 1234  a.n. iamm','general','string','2026-12-30 03:29:00','2026-12-30 03:31:11');
/*!40000 ALTER TABLE `store_settings` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-31 12:08:14
