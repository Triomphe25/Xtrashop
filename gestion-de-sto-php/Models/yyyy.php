

CREATE DATABASE  IF NOT EXISTS `lls_stock_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `lls_stock_db`;
-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: localhost    Database: lls_stock_db
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `auth_group`
--

DROP TABLE IF EXISTS `auth_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_group` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_group`
--

LOCK TABLES `auth_group` WRITE;
/*!40000 ALTER TABLE `auth_group` DISABLE KEYS */;
/*!40000 ALTER TABLE `auth_group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_group_permissions`
--

DROP TABLE IF EXISTS `auth_group_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_group_permissions` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `group_id` int NOT NULL,
  `permission_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `auth_group_permissions_group_id_permission_id_0cd325b0_uniq` (`group_id`,`permission_id`),
  KEY `auth_group_permissio_permission_id_84c5c92e_fk_auth_perm` (`permission_id`),
  CONSTRAINT `auth_group_permissio_permission_id_84c5c92e_fk_auth_perm` FOREIGN KEY (`permission_id`) REFERENCES `auth_permission` (`id`),
  CONSTRAINT `auth_group_permissions_group_id_b120cbf9_fk_auth_group_id` FOREIGN KEY (`group_id`) REFERENCES `auth_group` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_group_permissions`
--

LOCK TABLES `auth_group_permissions` WRITE;
/*!40000 ALTER TABLE `auth_group_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `auth_group_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_permission`
--

DROP TABLE IF EXISTS `auth_permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_permission` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `content_type_id` int NOT NULL,
  `codename` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `auth_permission_content_type_id_codename_01ab375a_uniq` (`content_type_id`,`codename`),
  CONSTRAINT `auth_permission_content_type_id_2f476e4b_fk_django_co` FOREIGN KEY (`content_type_id`) REFERENCES `django_content_type` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=205 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_permission`
--

LOCK TABLES `auth_permission` WRITE;
/*!40000 ALTER TABLE `auth_permission` DISABLE KEYS */;
INSERT INTO `auth_permission` VALUES (1,'Can add log entry',1,'add_logentry'),(2,'Can change log entry',1,'change_logentry'),(3,'Can delete log entry',1,'delete_logentry'),(4,'Can view log entry',1,'view_logentry'),(5,'Can add permission',2,'add_permission'),(6,'Can change permission',2,'change_permission'),(7,'Can delete permission',2,'delete_permission'),(8,'Can view permission',2,'view_permission'),(9,'Can add group',3,'add_group'),(10,'Can change group',3,'change_group'),(11,'Can delete group',3,'delete_group'),(12,'Can view group',3,'view_group'),(13,'Can add content type',4,'add_contenttype'),(14,'Can change content type',4,'change_contenttype'),(15,'Can delete content type',4,'delete_contenttype'),(16,'Can view content type',4,'view_contenttype'),(17,'Can add session',5,'add_session'),(18,'Can change session',5,'change_session'),(19,'Can delete session',5,'delete_session'),(20,'Can view session',5,'view_session'),(21,'Can add blacklisted token',6,'add_blacklistedtoken'),(22,'Can change blacklisted token',6,'change_blacklistedtoken'),(23,'Can delete blacklisted token',6,'delete_blacklistedtoken'),(24,'Can view blacklisted token',6,'view_blacklistedtoken'),(25,'Can add outstanding token',7,'add_outstandingtoken'),(26,'Can change outstanding token',7,'change_outstandingtoken'),(27,'Can delete outstanding token',7,'delete_outstandingtoken'),(28,'Can view outstanding token',7,'view_outstandingtoken'),(29,'Can add email verification code',8,'add_emailverificationcode'),(30,'Can change email verification code',8,'change_emailverificationcode'),(31,'Can delete email verification code',8,'delete_emailverificationcode'),(32,'Can view email verification code',8,'view_emailverificationcode'),(33,'Can add custom user',9,'add_customuser'),(34,'Can change custom user',9,'change_customuser'),(35,'Can delete custom user',9,'delete_customuser'),(36,'Can view custom user',9,'view_customuser'),(37,'Can add Entreprise',10,'add_entreprise'),(38,'Can change Entreprise',10,'change_entreprise'),(39,'Can delete Entreprise',10,'delete_entreprise'),(40,'Can view Entreprise',10,'view_entreprise'),(41,'Can add entite',11,'add_entite'),(42,'Can change entite',11,'change_entite'),(43,'Can delete entite',11,'delete_entite'),(44,'Can view entite',11,'view_entite'),(45,'Can add Succursale',12,'add_succursale'),(46,'Can change Succursale',12,'change_succursale'),(47,'Can delete Succursale',12,'delete_succursale'),(48,'Can view Succursale',12,'view_succursale'),(49,'Can add chambre',13,'add_chambre'),(50,'Can change chambre',13,'change_chambre'),(51,'Can delete chambre',13,'delete_chambre'),(52,'Can view chambre',13,'view_chambre'),(53,'Can add Image de chambre',14,'add_chambreimage'),(54,'Can change Image de chambre',14,'change_chambreimage'),(55,'Can delete Image de chambre',14,'delete_chambreimage'),(56,'Can view Image de chambre',14,'view_chambreimage'),(57,'Can add checkin',15,'add_checkin'),(58,'Can change checkin',15,'change_checkin'),(59,'Can delete checkin',15,'delete_checkin'),(60,'Can view checkin',15,'view_checkin'),(61,'Can add checkout',16,'add_checkout'),(62,'Can change checkout',16,'change_checkout'),(63,'Can delete checkout',16,'delete_checkout'),(64,'Can view checkout',16,'view_checkout'),(65,'Can add Tarif de chambre',17,'add_prixchambre'),(66,'Can change Tarif de chambre',17,'change_prixchambre'),(67,'Can delete Tarif de chambre',17,'delete_prixchambre'),(68,'Can view Tarif de chambre',17,'view_prixchambre'),(69,'Can add reservation',18,'add_reservation'),(70,'Can change reservation',18,'change_reservation'),(71,'Can delete reservation',18,'delete_reservation'),(72,'Can view reservation',18,'view_reservation'),(73,'Can add Propriété de la chambre',19,'add_proprietechambre'),(74,'Can change Propriété de la chambre',19,'change_proprietechambre'),(75,'Can delete Propriété de la chambre',19,'delete_proprietechambre'),(76,'Can view Propriété de la chambre',19,'view_proprietechambre'),(77,'Can add client',20,'add_client'),(78,'Can change client',20,'change_client'),(79,'Can delete client',20,'delete_client'),(80,'Can view client',20,'view_client'),(81,'Can add facture',21,'add_facture'),(82,'Can change facture',21,'change_facture'),(83,'Can delete facture',21,'delete_facture'),(84,'Can view facture',21,'view_facture'),(85,'Can add ligne facture',22,'add_lignefacture'),(86,'Can change ligne facture',22,'change_lignefacture'),(87,'Can delete ligne facture',22,'delete_lignefacture'),(88,'Can view ligne facture',22,'view_lignefacture'),(89,'Can add credit',23,'add_credit'),(90,'Can change credit',23,'change_credit'),(91,'Can delete credit',23,'delete_credit'),(92,'Can view credit',23,'view_credit'),(93,'Can add paiement facture',24,'add_paiementfacture'),(94,'Can change paiement facture',24,'change_paiementfacture'),(95,'Can delete paiement facture',24,'delete_paiementfacture'),(96,'Can view paiement facture',24,'view_paiementfacture'),(97,'Can add Commande',25,'add_commande'),(98,'Can change Commande',25,'change_commande'),(99,'Can delete Commande',25,'delete_commande'),(100,'Can view Commande',25,'view_commande'),(101,'Can add Ligne de commande',26,'add_lignecommande'),(102,'Can change Ligne de commande',26,'change_lignecommande'),(103,'Can delete Ligne de commande',26,'delete_lignecommande'),(104,'Can view Ligne de commande',26,'view_lignecommande'),(105,'Can add t devise',27,'add_tdevise'),(106,'Can change t devise',27,'change_tdevise'),(107,'Can delete t devise',27,'delete_tdevise'),(108,'Can view t devise',27,'view_tdevise'),(109,'Can add t taux change',28,'add_ttauxchange'),(110,'Can change t taux change',28,'change_ttauxchange'),(111,'Can delete t taux change',28,'delete_ttauxchange'),(112,'Can view t taux change',28,'view_ttauxchange'),(113,'Can add personnel',29,'add_personnel'),(114,'Can change personnel',29,'change_personnel'),(115,'Can delete personnel',29,'delete_personnel'),(116,'Can view personnel',29,'view_personnel'),(117,'Can add immobilisation',30,'add_immobilisation'),(118,'Can change immobilisation',30,'change_immobilisation'),(119,'Can delete immobilisation',30,'delete_immobilisation'),(120,'Can view immobilisation',30,'view_immobilisation'),(121,'Can add inventaire',31,'add_inventaire'),(122,'Can change inventaire',31,'change_inventaire'),(123,'Can delete inventaire',31,'delete_inventaire'),(124,'Can view inventaire',31,'view_inventaire'),(125,'Can add Produit',32,'add_produit'),(126,'Can change Produit',32,'change_produit'),(127,'Can delete Produit',32,'delete_produit'),(128,'Can view Produit',32,'view_produit'),(129,'Can add mouvement stock',33,'add_mouvementstock'),(130,'Can change mouvement stock',33,'change_mouvementstock'),(131,'Can delete mouvement stock',33,'delete_mouvementstock'),(132,'Can view mouvement stock',33,'view_mouvementstock'),(133,'Can add ligne inventaire',34,'add_ligneinventaire'),(134,'Can change ligne inventaire',34,'change_ligneinventaire'),(135,'Can delete ligne inventaire',34,'delete_ligneinventaire'),(136,'Can view ligne inventaire',34,'view_ligneinventaire'),(137,'Can add Conditionnement',35,'add_conditionnement'),(138,'Can change Conditionnement',35,'change_conditionnement'),(139,'Can delete Conditionnement',35,'delete_conditionnement'),(140,'Can view Conditionnement',35,'view_conditionnement'),(141,'Can add Catégorie',36,'add_categories'),(142,'Can change Catégorie',36,'change_categories'),(143,'Can delete Catégorie',36,'delete_categories'),(144,'Can view Catégorie',36,'view_categories'),(145,'Can add Approvisionnement',37,'add_approvisionnement'),(146,'Can change Approvisionnement',37,'change_approvisionnement'),(147,'Can delete Approvisionnement',37,'delete_approvisionnement'),(148,'Can view Approvisionnement',37,'view_approvisionnement'),(149,'Can add Stock Produit',38,'add_stockproduit'),(150,'Can change Stock Produit',38,'change_stockproduit'),(151,'Can delete Stock Produit',38,'delete_stockproduit'),(152,'Can view Stock Produit',38,'view_stockproduit'),(153,'Can add lot approvisionnement',39,'add_lotapprovisionnement'),(154,'Can change lot approvisionnement',39,'change_lotapprovisionnement'),(155,'Can delete lot approvisionnement',39,'delete_lotapprovisionnement'),(156,'Can view lot approvisionnement',39,'view_lotapprovisionnement'),(157,'Can add commande table',40,'add_commandetable'),(158,'Can change commande table',40,'change_commandetable'),(159,'Can delete commande table',40,'delete_commandetable'),(160,'Can view commande table',40,'view_commandetable'),(161,'Can add ligne commande',41,'add_lignecommande'),(162,'Can change ligne commande',41,'change_lignecommande'),(163,'Can delete ligne commande',41,'delete_lignecommande'),(164,'Can view ligne commande',41,'view_lignecommande'),(165,'Can add menu',42,'add_menu'),(166,'Can change menu',42,'change_menu'),(167,'Can delete menu',42,'delete_menu'),(168,'Can view menu',42,'view_menu'),(169,'Can add table cafeteria',43,'add_tablecafeteria'),(170,'Can change table cafeteria',43,'change_tablecafeteria'),(171,'Can delete table cafeteria',43,'delete_tablecafeteria'),(172,'Can view table cafeteria',43,'view_tablecafeteria'),(173,'Can add reservation table',44,'add_reservationtable'),(174,'Can change reservation table',44,'change_reservationtable'),(175,'Can delete reservation table',44,'delete_reservationtable'),(176,'Can view reservation table',44,'view_reservationtable'),(177,'Can add Caisse',45,'add_caisse'),(178,'Can change Caisse',45,'change_caisse'),(179,'Can delete Caisse',45,'delete_caisse'),(180,'Can view Caisse',45,'view_caisse'),(181,'Can add mouvement caisse',46,'add_mouvementcaisse'),(182,'Can change mouvement caisse',46,'change_mouvementcaisse'),(183,'Can delete mouvement caisse',46,'delete_mouvementcaisse'),(184,'Can view mouvement caisse',46,'view_mouvementcaisse'),(185,'Can add transfert caisse',47,'add_transfertcaisse'),(186,'Can change transfert caisse',47,'change_transfertcaisse'),(187,'Can delete transfert caisse',47,'delete_transfertcaisse'),(188,'Can view transfert caisse',47,'view_transfertcaisse'),(189,'Can add Paiement Multi-Devise',48,'add_paiementmultidevise'),(190,'Can change Paiement Multi-Devise',48,'change_paiementmultidevise'),(191,'Can delete Paiement Multi-Devise',48,'delete_paiementmultidevise'),(192,'Can view Paiement Multi-Devise',48,'view_paiementmultidevise'),(193,'Can add commande log',49,'add_commandelog'),(194,'Can change commande log',49,'change_commandelog'),(195,'Can delete commande log',49,'delete_commandelog'),(196,'Can view commande log',49,'view_commandelog'),(197,'Can add transfert',50,'add_transfert'),(198,'Can change transfert',50,'change_transfert'),(199,'Can delete transfert',50,'delete_transfert'),(200,'Can view transfert',50,'view_transfert'),(201,'Can add ligne transfert',51,'add_lignetransfert'),(202,'Can change ligne transfert',51,'change_lignetransfert'),(203,'Can delete ligne transfert',51,'delete_lignetransfert'),(204,'Can view ligne transfert',51,'view_lignetransfert');
/*!40000 ALTER TABLE `auth_permission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authentification_customuser`
--

DROP TABLE IF EXISTS `authentification_customuser`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authentification_customuser` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `password` varchar(128) NOT NULL,
  `last_login` datetime(6) DEFAULT NULL,
  `is_superuser` tinyint(1) NOT NULL,
  `email_user` varchar(254) NOT NULL,
  `nom_user` varchar(255) NOT NULL,
  `post` varchar(255) NOT NULL,
  `role` varchar(100) DEFAULT NULL,
  `device` varchar(255) DEFAULT NULL,
  `autorisation` varchar(255) DEFAULT NULL,
  `admin` tinyint(1) NOT NULL,
  `offline` tinyint(1) NOT NULL,
  `blocked` tinyint(1) NOT NULL,
  `supAdmin` tinyint(1) NOT NULL,
  `photo_profil` varchar(100) DEFAULT NULL,
  `pos` varchar(255) DEFAULT NULL,
  `token` varchar(512) DEFAULT NULL,
  `date` datetime(6) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `is_staff` tinyint(1) NOT NULL,
  `entreprise_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_user` (`email_user`),
  KEY `authentification_cus_entreprise_id_427ecbc3_fk_authentif` (`entreprise_id`),
  CONSTRAINT `authentification_cus_entreprise_id_427ecbc3_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authentification_customuser`
--

LOCK TABLES `authentification_customuser` WRITE;
/*!40000 ALTER TABLE `authentification_customuser` DISABLE KEYS */;
INSERT INTO `authentification_customuser` VALUES (1,'pbkdf2_sha256$1000000$wCudQaoNqIjKwNONqV9A4p$clOxRKgzJK7Q8vAm/p2geX5QxiLoF6MFuWDiwYnCu70=',NULL,0,'mumberewasukundisammy@gmail.com','Kakule tsongo jeremie','Fondateur',NULL,NULL,NULL,0,0,0,1,'',NULL,NULL,'2026-01-11 02:53:28.349023',1,0,1),(2,'pbkdf2_sha256$1000000$G1o3YPG7bd9dg7VTBALlcN$2CF0IShwOo5e0sTGns2CPcFGgPM67AuzyeU8wT4LqaI=',NULL,0,'Tsongojeremie@gmail.com','Kakule tsongo jeremie','Fondateur',NULL,NULL,NULL,0,0,0,1,'',NULL,NULL,'2026-01-11 03:02:14.117527',1,0,2);
/*!40000 ALTER TABLE `authentification_customuser` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authentification_customuser_groups`
--

DROP TABLE IF EXISTS `authentification_customuser_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authentification_customuser_groups` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `customuser_id` bigint NOT NULL,
  `group_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `authentification_customu_customuser_id_group_id_fa4c3862_uniq` (`customuser_id`,`group_id`),
  KEY `authentification_cus_group_id_41243e96_fk_auth_grou` (`group_id`),
  CONSTRAINT `authentification_cus_customuser_id_dc8e4db7_fk_authentif` FOREIGN KEY (`customuser_id`) REFERENCES `authentification_customuser` (`id`),
  CONSTRAINT `authentification_cus_group_id_41243e96_fk_auth_grou` FOREIGN KEY (`group_id`) REFERENCES `auth_group` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authentification_customuser_groups`
--

LOCK TABLES `authentification_customuser_groups` WRITE;
/*!40000 ALTER TABLE `authentification_customuser_groups` DISABLE KEYS */;
/*!40000 ALTER TABLE `authentification_customuser_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authentification_customuser_user_permissions`
--

DROP TABLE IF EXISTS `authentification_customuser_user_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authentification_customuser_user_permissions` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `customuser_id` bigint NOT NULL,
  `permission_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `authentification_customu_customuser_id_permission_3f1cf4c5_uniq` (`customuser_id`,`permission_id`),
  KEY `authentification_cus_permission_id_9961c738_fk_auth_perm` (`permission_id`),
  CONSTRAINT `authentification_cus_customuser_id_5080c6d4_fk_authentif` FOREIGN KEY (`customuser_id`) REFERENCES `authentification_customuser` (`id`),
  CONSTRAINT `authentification_cus_permission_id_9961c738_fk_auth_perm` FOREIGN KEY (`permission_id`) REFERENCES `auth_permission` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authentification_customuser_user_permissions`
--

LOCK TABLES `authentification_customuser_user_permissions` WRITE;
/*!40000 ALTER TABLE `authentification_customuser_user_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `authentification_customuser_user_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authentification_emailverificationcode`
--

DROP TABLE IF EXISTS `authentification_emailverificationcode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authentification_emailverificationcode` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `email_user` varchar(254) NOT NULL,
  `code` varchar(6) NOT NULL,
  `created_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_user` (`email_user`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authentification_emailverificationcode`
--

LOCK TABLES `authentification_emailverificationcode` WRITE;
/*!40000 ALTER TABLE `authentification_emailverificationcode` DISABLE KEYS */;
INSERT INTO `authentification_emailverificationcode` VALUES (1,'mumberewasukundisammy@gmail.com','654906','2026-01-10 23:17:36.294942'),(2,'Tsongojeremie@gmail.com','891043','2026-01-11 03:00:14.745756');
/*!40000 ALTER TABLE `authentification_emailverificationcode` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authentification_entite`
--

DROP TABLE IF EXISTS `authentification_entite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authentification_entite` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `description` longtext,
  `date_ajout` datetime(6) NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `entreprise_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `authentification_ent_utilisateur_id_f6ab57e0_fk_authentif` (`utilisateur_id`),
  KEY `authentification_ent_entreprise_id_9c4c287e_fk_authentif` (`entreprise_id`),
  CONSTRAINT `authentification_ent_entreprise_id_9c4c287e_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `authentification_ent_utilisateur_id_f6ab57e0_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authentification_entite`
--

LOCK TABLES `authentification_entite` WRITE;
/*!40000 ALTER TABLE `authentification_entite` DISABLE KEYS */;
/*!40000 ALTER TABLE `authentification_entite` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authentification_entreprise`
--

DROP TABLE IF EXISTS `authentification_entreprise`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authentification_entreprise` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom_entreprise` varchar(255) NOT NULL,
  `forme` varchar(50) DEFAULT NULL,
  `activite` varchar(255) DEFAULT NULL,
  `immatriculation` varchar(255) DEFAULT NULL,
  `description` longtext,
  `logo` varchar(100) DEFAULT NULL,
  `adresse` longtext,
  `ville` varchar(255) DEFAULT NULL,
  `pays` varchar(255) DEFAULT NULL,
  `code_postal` varchar(50) DEFAULT NULL,
  `email_entreprise` varchar(254) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `website` varchar(200) DEFAULT NULL,
  `blocked` tinyint(1) NOT NULL,
  `licenseAccept` tinyint(1) NOT NULL,
  `date` datetime(6) NOT NULL,
  `updated_at` datetime(6) NOT NULL,
  `fondateur_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fondateur_id` (`fondateur_id`),
  CONSTRAINT `authentification_ent_fondateur_id_bfa0f1b0_fk_authentif` FOREIGN KEY (`fondateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authentification_entreprise`
--

LOCK TABLES `authentification_entreprise` WRITE;
/*!40000 ALTER TABLE `authentification_entreprise` DISABLE KEYS */;
INSERT INTO `authentification_entreprise` VALUES (1,'Ets MQE','AUTRE','Vente des divers de construction','DC/Bbo/RCCM/25-A-2121','Vente des divers de construction','','Rue président de la république gal.sion n° 66 Rdc','Butembo','Rdc','','Tsongojeremie@gmail.com','0997143493','',0,0,'2026-01-11 02:53:28.325218','2026-01-11 02:53:29.782402',1),(2,'Ets MQE','AUTRE','Vente des divers de construction','DC/Bbo/RCCM/25-A-2121','Vente des divers de construction','','Rue président de la république gal.sion n° 66 Rdc','Butembo','Congo (DRC)','','Tsongojeremie@gmail.com','0997143493','',0,0,'2026-01-11 03:02:14.111145','2026-01-11 03:02:15.560471',2);
/*!40000 ALTER TABLE `authentification_entreprise` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authentification_succursale`
--

DROP TABLE IF EXISTS `authentification_succursale`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authentification_succursale` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom_succursale` varchar(255) NOT NULL,
  `ville` varchar(255) NOT NULL,
  `adresse` longtext NOT NULL,
  `date_creation` datetime(6) NOT NULL,
  `date_modification` datetime(6) NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `authentification_succursale_nom_succursale_377fe9f2_uniq` (`nom_succursale`),
  KEY `authentification_suc_entreprise_id_f5f399a1_fk_authentif` (`entreprise_id`),
  KEY `authentification_suc_utilisateur_id_232fb1fe_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `authentification_suc_entreprise_id_f5f399a1_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `authentification_suc_utilisateur_id_232fb1fe_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authentification_succursale`
--

LOCK TABLES `authentification_succursale` WRITE;
/*!40000 ALTER TABLE `authentification_succursale` DISABLE KEYS */;
INSERT INTO `authentification_succursale` VALUES (1,'bbo','bbo','Rue président de la république gal.sion n° 66 Rdc','2026-01-11 02:56:58.323787','2026-01-11 02:56:58.323837',1,1),(2,'dépôt Vungi','Butembo','Quartier vungi','2026-01-11 03:05:12.645349','2026-01-11 03:05:12.645390',2,2),(3,'Galérie sion n° 66','Butembo','Rue président de la république gal.sion n° 66 Rdc','2026-01-11 03:06:55.366029','2026-01-11 03:06:55.366077',2,2);
/*!40000 ALTER TABLE `authentification_succursale` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cafeteria_commandetable`
--

DROP TABLE IF EXISTS `cafeteria_commandetable`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cafeteria_commandetable` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date` datetime(6) NOT NULL,
  `etat` varchar(10) NOT NULL,
  `created_at` datetime(6) NOT NULL,
  `client_id` bigint NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `utilisateur_id` bigint NOT NULL,
  `table_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `cafeteria_commandeta_table_id_223ab241_fk_cafeteria` (`table_id`),
  KEY `cafeteria_commandetable_client_id_b267e715_fk_clients_client_id` (`client_id`),
  KEY `cafeteria_commandeta_entreprise_id_8e61faa8_fk_authentif` (`entreprise_id`),
  KEY `cafeteria_commandeta_utilisateur_id_bc9a5249_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `cafeteria_commandeta_entreprise_id_8e61faa8_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `cafeteria_commandeta_table_id_223ab241_fk_cafeteria` FOREIGN KEY (`table_id`) REFERENCES `cafeteria_tablecafeteria` (`id`),
  CONSTRAINT `cafeteria_commandeta_utilisateur_id_bc9a5249_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`),
  CONSTRAINT `cafeteria_commandetable_client_id_b267e715_fk_clients_client_id` FOREIGN KEY (`client_id`) REFERENCES `clients_client` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cafeteria_commandetable`
--

LOCK TABLES `cafeteria_commandetable` WRITE;
/*!40000 ALTER TABLE `cafeteria_commandetable` DISABLE KEYS */;
/*!40000 ALTER TABLE `cafeteria_commandetable` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cafeteria_lignecommande`
--

DROP TABLE IF EXISTS `cafeteria_lignecommande`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cafeteria_lignecommande` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `object_id` int unsigned NOT NULL,
  `quantite` int unsigned NOT NULL,
  `prix` decimal(8,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `commande_id` bigint NOT NULL,
  `content_type_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `cafeteria_lignecomma_commande_id_d4e7bfc1_fk_cafeteria` (`commande_id`),
  KEY `cafeteria_lignecomma_content_type_id_7875de0e_fk_django_co` (`content_type_id`),
  CONSTRAINT `cafeteria_lignecomma_commande_id_d4e7bfc1_fk_cafeteria` FOREIGN KEY (`commande_id`) REFERENCES `cafeteria_commandetable` (`id`),
  CONSTRAINT `cafeteria_lignecomma_content_type_id_7875de0e_fk_django_co` FOREIGN KEY (`content_type_id`) REFERENCES `django_content_type` (`id`),
  CONSTRAINT `cafeteria_lignecommande_chk_1` CHECK ((`object_id` >= 0)),
  CONSTRAINT `cafeteria_lignecommande_chk_2` CHECK ((`quantite` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cafeteria_lignecommande`
--

LOCK TABLES `cafeteria_lignecommande` WRITE;
/*!40000 ALTER TABLE `cafeteria_lignecommande` DISABLE KEYS */;
/*!40000 ALTER TABLE `cafeteria_lignecommande` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cafeteria_menu`
--

DROP TABLE IF EXISTS `cafeteria_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cafeteria_menu` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `portion` varchar(10) NOT NULL,
  `quantite` decimal(4,2) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `devise` varchar(10) NOT NULL,
  `image` varchar(100) DEFAULT NULL,
  `disponible` tinyint(1) NOT NULL,
  `created_at` datetime(6) NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `utilisateur_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `cafeteria_menu_entreprise_id_8e0dca69_fk_authentif` (`entreprise_id`),
  KEY `cafeteria_menu_utilisateur_id_a51238e5_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `cafeteria_menu_entreprise_id_8e0dca69_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `cafeteria_menu_utilisateur_id_a51238e5_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cafeteria_menu`
--

LOCK TABLES `cafeteria_menu` WRITE;
/*!40000 ALTER TABLE `cafeteria_menu` DISABLE KEYS */;
/*!40000 ALTER TABLE `cafeteria_menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cafeteria_reservationtable`
--

DROP TABLE IF EXISTS `cafeteria_reservationtable`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cafeteria_reservationtable` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date` datetime(6) NOT NULL,
  `nombre` int unsigned NOT NULL,
  `statut` varchar(10) NOT NULL,
  `created_at` datetime(6) NOT NULL,
  `client_id` bigint NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `utilisateur_id` bigint NOT NULL,
  `table_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cafeteria_reservationtable_table_id_date_010b8f36_uniq` (`table_id`,`date`),
  KEY `cafeteria_reservatio_client_id_5cdbb48b_fk_clients_c` (`client_id`),
  KEY `cafeteria_reservatio_entreprise_id_cc33cc9b_fk_authentif` (`entreprise_id`),
  KEY `cafeteria_reservatio_utilisateur_id_50a2ea5b_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `cafeteria_reservatio_client_id_5cdbb48b_fk_clients_c` FOREIGN KEY (`client_id`) REFERENCES `clients_client` (`id`),
  CONSTRAINT `cafeteria_reservatio_entreprise_id_cc33cc9b_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `cafeteria_reservatio_table_id_7661176b_fk_cafeteria` FOREIGN KEY (`table_id`) REFERENCES `cafeteria_tablecafeteria` (`id`),
  CONSTRAINT `cafeteria_reservatio_utilisateur_id_50a2ea5b_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`),
  CONSTRAINT `cafeteria_reservationtable_chk_1` CHECK ((`nombre` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cafeteria_reservationtable`
--

LOCK TABLES `cafeteria_reservationtable` WRITE;
/*!40000 ALTER TABLE `cafeteria_reservationtable` DISABLE KEYS */;
/*!40000 ALTER TABLE `cafeteria_reservationtable` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cafeteria_tablecafeteria`
--

DROP TABLE IF EXISTS `cafeteria_tablecafeteria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cafeteria_tablecafeteria` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `numero` varchar(10) NOT NULL,
  `capacite` int unsigned NOT NULL,
  `localisation` varchar(100) NOT NULL,
  `statut` varchar(10) NOT NULL,
  `created_at` datetime(6) NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `utilisateur_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero` (`numero`),
  KEY `cafeteria_tablecafet_entreprise_id_0dbb5827_fk_authentif` (`entreprise_id`),
  KEY `cafeteria_tablecafet_utilisateur_id_e58b9fff_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `cafeteria_tablecafet_entreprise_id_0dbb5827_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `cafeteria_tablecafet_utilisateur_id_e58b9fff_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`),
  CONSTRAINT `cafeteria_tablecafeteria_chk_1` CHECK ((`capacite` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cafeteria_tablecafeteria`
--

LOCK TABLES `cafeteria_tablecafeteria` WRITE;
/*!40000 ALTER TABLE `cafeteria_tablecafeteria` DISABLE KEYS */;
/*!40000 ALTER TABLE `cafeteria_tablecafeteria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `caisse_caisse`
--

DROP TABLE IF EXISTS `caisse_caisse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `caisse_caisse` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `solde` decimal(15,2) NOT NULL,
  `devise_id` bigint NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `succursale_id` bigint NOT NULL,
  `nom_caisse` longtext NOT NULL,
  `description` longtext NOT NULL,
  `type_caisse` varchar(20) NOT NULL,
  `nom_banque` varchar(255) DEFAULT NULL,
  `numero_compte_banque` varchar(50) DEFAULT NULL,
  `numero_mobile_money` varchar(50) DEFAULT NULL,
  `operateur_mobile` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `caisse_caisse_devise_id_3f739252_fk_services_tdevise_id` (`devise_id`),
  KEY `caisse_caisse_entreprise_id_0945627b_fk_authentif` (`entreprise_id`),
  KEY `caisse_caisse_succursale_id_8b099e5b` (`succursale_id`),
  CONSTRAINT `caisse_caisse_devise_id_3f739252_fk_services_tdevise_id` FOREIGN KEY (`devise_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `caisse_caisse_entreprise_id_0945627b_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `caisse_caisse_succursale_id_8b099e5b_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `caisse_caisse`
--

LOCK TABLES `caisse_caisse` WRITE;
/*!40000 ALTER TABLE `caisse_caisse` DISABLE KEYS */;
INSERT INTO `caisse_caisse` VALUES (1,0.00,1,2,2,'Caisse locale USD','','espece',NULL,NULL,NULL,NULL),(2,0.00,2,2,2,'Caisse locale CDF','','espece',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `caisse_caisse` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `caisse_mouvementcaisse`
--

DROP TABLE IF EXISTS `caisse_mouvementcaisse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `caisse_mouvementcaisse` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `type_mouvement` varchar(10) NOT NULL,
  `montant` decimal(15,2) NOT NULL,
  `solde_avant` decimal(15,2) DEFAULT NULL,
  `solde_apres` decimal(15,2) DEFAULT NULL,
  `date` datetime(6) NOT NULL,
  `description` longtext NOT NULL,
  `caisse_id` bigint NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `succursale_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `caisse_mouvementcaisse_caisse_id_3cec7109_fk_caisse_caisse_id` (`caisse_id`),
  KEY `caisse_mouvementcais_entreprise_id_ac95f83f_fk_authentif` (`entreprise_id`),
  KEY `caisse_mouvementcais_succursale_id_d4bdd1e8_fk_authentif` (`succursale_id`),
  KEY `caisse_mouvementcais_utilisateur_id_a1833ad7_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `caisse_mouvementcais_entreprise_id_ac95f83f_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `caisse_mouvementcais_succursale_id_d4bdd1e8_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `caisse_mouvementcais_utilisateur_id_a1833ad7_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`),
  CONSTRAINT `caisse_mouvementcaisse_caisse_id_3cec7109_fk_caisse_caisse_id` FOREIGN KEY (`caisse_id`) REFERENCES `caisse_caisse` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `caisse_mouvementcaisse`
--

LOCK TABLES `caisse_mouvementcaisse` WRITE;
/*!40000 ALTER TABLE `caisse_mouvementcaisse` DISABLE KEYS */;
/*!40000 ALTER TABLE `caisse_mouvementcaisse` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `caisse_paiementmultidevise`
--

DROP TABLE IF EXISTS `caisse_paiementmultidevise`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `caisse_paiementmultidevise` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `montant_original` decimal(15,2) NOT NULL,
  `montant_converti` decimal(15,2) NOT NULL,
  `taux_change_utilise` decimal(12,6) NOT NULL,
  `date_paiement` datetime(6) NOT NULL,
  `description` longtext NOT NULL,
  `object_id` int unsigned NOT NULL,
  `caisse_id` bigint NOT NULL,
  `content_type_id` int NOT NULL,
  `devise_caisse_id` bigint NOT NULL,
  `devise_originale_id` bigint NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `succursale_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `caisse_paiementmulti_caisse_id_0f50bfbe_fk_caisse_ca` (`caisse_id`),
  KEY `caisse_paiementmulti_content_type_id_b575a3e3_fk_django_co` (`content_type_id`),
  KEY `caisse_paiementmulti_devise_caisse_id_fc2155bb_fk_services_` (`devise_caisse_id`),
  KEY `caisse_paiementmulti_devise_originale_id_e2ea2865_fk_services_` (`devise_originale_id`),
  KEY `caisse_paiementmulti_entreprise_id_022d877f_fk_authentif` (`entreprise_id`),
  KEY `caisse_paiementmulti_succursale_id_f633e6ae_fk_authentif` (`succursale_id`),
  KEY `caisse_paiementmulti_utilisateur_id_700949c6_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `caisse_paiementmulti_caisse_id_0f50bfbe_fk_caisse_ca` FOREIGN KEY (`caisse_id`) REFERENCES `caisse_caisse` (`id`),
  CONSTRAINT `caisse_paiementmulti_content_type_id_b575a3e3_fk_django_co` FOREIGN KEY (`content_type_id`) REFERENCES `django_content_type` (`id`),
  CONSTRAINT `caisse_paiementmulti_devise_caisse_id_fc2155bb_fk_services_` FOREIGN KEY (`devise_caisse_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `caisse_paiementmulti_devise_originale_id_e2ea2865_fk_services_` FOREIGN KEY (`devise_originale_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `caisse_paiementmulti_entreprise_id_022d877f_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `caisse_paiementmulti_succursale_id_f633e6ae_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `caisse_paiementmulti_utilisateur_id_700949c6_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`),
  CONSTRAINT `caisse_paiementmultidevise_chk_1` CHECK ((`object_id` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `caisse_paiementmultidevise`
--

LOCK TABLES `caisse_paiementmultidevise` WRITE;
/*!40000 ALTER TABLE `caisse_paiementmultidevise` DISABLE KEYS */;
/*!40000 ALTER TABLE `caisse_paiementmultidevise` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `caisse_transfertcaisse`
--

DROP TABLE IF EXISTS `caisse_transfertcaisse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `caisse_transfertcaisse` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `montant` decimal(15,2) NOT NULL,
  `date` datetime(6) NOT NULL,
  `description` longtext NOT NULL,
  `caisse_destination_id` bigint NOT NULL,
  `caisse_source_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `caisse_transfertcais_caisse_destination_i_6b42872e_fk_caisse_ca` (`caisse_destination_id`),
  KEY `caisse_transfertcais_caisse_source_id_68cef871_fk_caisse_ca` (`caisse_source_id`),
  KEY `caisse_transfertcais_utilisateur_id_7ad21d87_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `caisse_transfertcais_caisse_destination_i_6b42872e_fk_caisse_ca` FOREIGN KEY (`caisse_destination_id`) REFERENCES `caisse_caisse` (`id`),
  CONSTRAINT `caisse_transfertcais_caisse_source_id_68cef871_fk_caisse_ca` FOREIGN KEY (`caisse_source_id`) REFERENCES `caisse_caisse` (`id`),
  CONSTRAINT `caisse_transfertcais_utilisateur_id_7ad21d87_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `caisse_transfertcaisse`
--

LOCK TABLES `caisse_transfertcaisse` WRITE;
/*!40000 ALTER TABLE `caisse_transfertcaisse` DISABLE KEYS */;
/*!40000 ALTER TABLE `caisse_transfertcaisse` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients_client`
--

DROP TABLE IF EXISTS `clients_client`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients_client` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `noms` varchar(100) NOT NULL,
  `email` varchar(254) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `adresse` longtext,
  `type_piece` varchar(50) DEFAULT NULL,
  `numero_piece` varchar(100) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `genre` varchar(10) DEFAULT NULL,
  `nationalite` varchar(100) DEFAULT NULL,
  `profession` varchar(100) DEFAULT NULL,
  `nom_entreprise` varchar(100) DEFAULT NULL,
  `allergies` longtext,
  `date_inscription` datetime(6) NOT NULL,
  `photo` varchar(100) DEFAULT NULL,
  `entreprise_id` bigint DEFAULT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `succursale_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `clients_client_succursale_id_d1f93cc5_fk_authentif` (`succursale_id`),
  KEY `clients_client_entreprise_id_64e4ea48_fk_authentif` (`entreprise_id`),
  KEY `clients_client_utilisateur_id_b1833513_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `clients_client_entreprise_id_64e4ea48_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `clients_client_succursale_id_d1f93cc5_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `clients_client_utilisateur_id_b1833513_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients_client`
--

LOCK TABLES `clients_client` WRITE;
/*!40000 ALTER TABLE `clients_client` DISABLE KEYS */;
/*!40000 ALTER TABLE `clients_client` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `django_admin_log`
--

DROP TABLE IF EXISTS `django_admin_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `django_admin_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `action_time` datetime(6) NOT NULL,
  `object_id` longtext,
  `object_repr` varchar(200) NOT NULL,
  `action_flag` smallint unsigned NOT NULL,
  `change_message` longtext NOT NULL,
  `content_type_id` int DEFAULT NULL,
  `user_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `django_admin_log_content_type_id_c4bce8eb_fk_django_co` (`content_type_id`),
  KEY `django_admin_log_user_id_c564eba6_fk_authentif` (`user_id`),
  CONSTRAINT `django_admin_log_content_type_id_c4bce8eb_fk_django_co` FOREIGN KEY (`content_type_id`) REFERENCES `django_content_type` (`id`),
  CONSTRAINT `django_admin_log_user_id_c564eba6_fk_authentif` FOREIGN KEY (`user_id`) REFERENCES `authentification_customuser` (`id`),
  CONSTRAINT `django_admin_log_chk_1` CHECK ((`action_flag` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `django_admin_log`
--

LOCK TABLES `django_admin_log` WRITE;
/*!40000 ALTER TABLE `django_admin_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `django_admin_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `django_content_type`
--

DROP TABLE IF EXISTS `django_content_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `django_content_type` (
  `id` int NOT NULL AUTO_INCREMENT,
  `app_label` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `django_content_type_app_label_model_76bd3d3b_uniq` (`app_label`,`model`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `django_content_type`
--

LOCK TABLES `django_content_type` WRITE;
/*!40000 ALTER TABLE `django_content_type` DISABLE KEYS */;
INSERT INTO `django_content_type` VALUES (1,'admin','logentry'),(3,'auth','group'),(2,'auth','permission'),(9,'authentification','customuser'),(8,'authentification','emailverificationcode'),(11,'authentification','entite'),(10,'authentification','entreprise'),(12,'authentification','succursale'),(40,'cafeteria','commandetable'),(41,'cafeteria','lignecommande'),(42,'cafeteria','menu'),(44,'cafeteria','reservationtable'),(43,'cafeteria','tablecafeteria'),(45,'caisse','caisse'),(46,'caisse','mouvementcaisse'),(48,'caisse','paiementmultidevise'),(47,'caisse','transfertcaisse'),(20,'clients','client'),(4,'contenttypes','contenttype'),(25,'facturation','commande'),(23,'facturation','credit'),(21,'facturation','facture'),(26,'facturation','lignecommande'),(22,'facturation','lignefacture'),(24,'facturation','paiementfacture'),(30,'gestion_des_ressources_materiels','immobilisation'),(13,'hotel','chambre'),(14,'hotel','chambreimage'),(15,'hotel','checkin'),(16,'hotel','checkout'),(17,'hotel','prixchambre'),(19,'hotel','proprietechambre'),(18,'hotel','reservation'),(49,'Journaux','commandelog'),(29,'personnel','personnel'),(27,'services','tdevise'),(28,'services','ttauxchange'),(5,'sessions','session'),(37,'stock','approvisionnement'),(36,'stock','categories'),(35,'stock','conditionnement'),(31,'stock','inventaire'),(34,'stock','ligneinventaire'),(39,'stock','lotapprovisionnement'),(33,'stock','mouvementstock'),(32,'stock','produit'),(38,'stock','stockproduit'),(6,'token_blacklist','blacklistedtoken'),(7,'token_blacklist','outstandingtoken'),(51,'transfert','lignetransfert'),(50,'transfert','transfert');
/*!40000 ALTER TABLE `django_content_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `django_migrations`
--

DROP TABLE IF EXISTS `django_migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `django_migrations` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `app` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `applied` datetime(6) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `django_migrations`
--

LOCK TABLES `django_migrations` WRITE;
/*!40000 ALTER TABLE `django_migrations` DISABLE KEYS */;
INSERT INTO `django_migrations` VALUES (1,'contenttypes','0001_initial','2026-01-10 23:02:47.234796'),(2,'contenttypes','0002_remove_content_type_name','2026-01-10 23:02:47.372041'),(3,'auth','0001_initial','2026-01-10 23:02:47.798691'),(4,'auth','0002_alter_permission_name_max_length','2026-01-10 23:02:47.894054'),(5,'auth','0003_alter_user_email_max_length','2026-01-10 23:02:47.905624'),(6,'auth','0004_alter_user_username_opts','2026-01-10 23:02:47.914105'),(7,'auth','0005_alter_user_last_login_null','2026-01-10 23:02:47.921371'),(8,'auth','0006_require_contenttypes_0002','2026-01-10 23:02:47.923609'),(9,'auth','0007_alter_validators_add_error_messages','2026-01-10 23:02:47.935586'),(10,'auth','0008_alter_user_username_max_length','2026-01-10 23:02:47.942997'),(11,'auth','0009_alter_user_last_name_max_length','2026-01-10 23:02:47.955069'),(12,'auth','0010_alter_group_name_max_length','2026-01-10 23:02:47.981188'),(13,'auth','0011_update_proxy_permissions','2026-01-10 23:02:47.993069'),(14,'auth','0012_alter_user_first_name_max_length','2026-01-10 23:02:48.004053'),(15,'authentification','0001_initial','2026-01-10 23:02:49.041369'),(16,'personnel','0001_initial','2026-01-10 23:02:49.298280'),(17,'stock','0001_initial','2026-01-10 23:02:50.293527'),(18,'authentification','0002_succursale','2026-01-10 23:02:50.493915'),(19,'authentification','0003_alter_succursale_nom_succursale','2026-01-10 23:02:50.539301'),(20,'stock','0002_alter_produit_options_remove_produit_entreprise_and_more','2026-01-10 23:02:51.037309'),(21,'stock','0003_categories_utilisateur','2026-01-10 23:02:51.147713'),(22,'stock','0004_alter_conditionnement_code','2026-01-10 23:02:51.209616'),(23,'services','0001_initial','2026-01-10 23:02:51.647269'),(24,'services','0002_ttauxchange_est_actif_ttauxchange_utilisateur','2026-01-10 23:02:51.848567'),(25,'services','0003_tdevise_succursale_ttauxchange_succursale','2026-01-10 23:02:52.100864'),(26,'services','0004_alter_tdevise_unique_together','2026-01-10 23:02:52.190401'),(27,'stock','0005_approvisionnement','2026-01-10 23:02:52.700102'),(28,'stock','0006_rename_date_mouvementstock_date_mouvement_and_more','2026-01-10 23:02:54.279788'),(29,'stock','0007_mouvementstock_cout_unitaire_stockproduit_cout_moyen','2026-01-10 23:02:54.479646'),(30,'stock','0008_mouvementstock_cout_moyen_pondere_and_more','2026-01-10 23:02:54.821393'),(31,'stock','0009_mouvementstock_conditionnement_origine_and_more','2026-01-10 23:02:55.612626'),(32,'stock','0010_alter_approvisionnement_quantite_and_more','2026-01-10 23:02:55.961750'),(33,'stock','0011_lotapprovisionnement','2026-01-10 23:02:56.178690'),(34,'stock','0012_approvisionnement_lot','2026-01-10 23:02:56.395502'),(35,'stock','0013_alter_categories_nom_categorie_and_more','2026-01-10 23:02:56.561481'),(36,'clients','0001_initial','2026-01-10 23:02:56.911350'),(37,'facturation','0001_initial','2026-01-10 23:02:57.745400'),(38,'clients','0002_rename_nom_client_noms_remove_client_prenom_and_more','2026-01-10 23:02:59.109129'),(39,'facturation','0002_alter_facture_options_remove_facture_date_emission_and_more','2026-01-10 23:03:01.439071'),(40,'facturation','0003_alter_facture_montant_paye_alter_lignefacture_total','2026-01-10 23:03:01.526161'),(41,'caisse','0001_initial','2026-01-10 23:03:02.205774'),(42,'caisse','0002_caisse_nom_caisse','2026-01-10 23:03:02.353557'),(43,'caisse','0003_caisse_description_caisse_type_caisse','2026-01-10 23:03:02.572831'),(44,'caisse','0004_caisse_nom_banque_caisse_numero_compte_banque_and_more','2026-01-10 23:03:02.970324'),(45,'caisse','0005_alter_caisse_unique_together','2026-01-10 23:03:03.097663'),(46,'caisse','0006_alter_mouvementcaisse_options_and_more','2026-01-10 23:03:04.115061'),(47,'facturation','0004_facture_devise_facture_statut_and_more','2026-01-10 23:03:04.961724'),(48,'caisse','0007_mouvementcaisse_entreprise_and_more','2026-01-10 23:03:05.359204'),(49,'caisse','0008_paiementmultidevise','2026-01-10 23:03:06.033459'),(50,'facturation','0005_paiementfacture_paiement_multi_devise','2026-01-10 23:03:06.181673'),(51,'facturation','0006_alter_lignefacture_produit_alter_lignefacture_unite','2026-01-10 23:03:06.669886'),(52,'facturation','0007_alter_lignefacture_produit_alter_lignefacture_unite','2026-01-10 23:03:07.282532'),(53,'facturation','0008_commande_lignecommande','2026-01-10 23:03:08.050865'),(54,'facturation','0009_commande_date_servie_commande_destocke','2026-01-10 23:03:08.345506'),(55,'facturation','0010_commande_confirmation_file','2026-01-10 23:03:08.491989'),(56,'Journaux','0001_initial','2026-01-10 23:03:08.739859'),(57,'admin','0001_initial','2026-01-10 23:03:08.994938'),(58,'admin','0002_logentry_remove_auto_add','2026-01-10 23:03:09.056156'),(59,'admin','0003_logentry_add_action_flag_choices','2026-01-10 23:03:09.123941'),(60,'cafeteria','0001_initial','2026-01-10 23:03:10.719546'),(61,'cafeteria','0002_alter_commandetable_client','2026-01-10 23:03:10.792821'),(62,'facturation','0011_paiementfacture_date_annulation_and_more','2026-01-10 23:03:11.084465'),(63,'facturation','0012_alter_lignecommande_quantite_origine','2026-01-10 23:03:11.126965'),(64,'facturation','0013_rename_destocke_commande_stock_reserve_and_more','2026-01-10 23:03:11.451379'),(65,'facturation','0014_rename_stock_reserve_commande_destocke_and_more','2026-01-10 23:03:11.730876'),(66,'gestion_des_ressources_materiels','0001_initial','2026-01-10 23:03:12.063597'),(67,'hotel','0001_initial','2026-01-10 23:03:13.699700'),(68,'sessions','0001_initial','2026-01-10 23:03:13.756132'),(69,'token_blacklist','0001_initial','2026-01-10 23:03:14.119498'),(70,'token_blacklist','0002_outstandingtoken_jti_hex','2026-01-10 23:03:14.256015'),(71,'token_blacklist','0003_auto_20171017_2007','2026-01-10 23:03:14.359881'),(72,'token_blacklist','0004_auto_20171017_2013','2026-01-10 23:03:14.521451'),(73,'token_blacklist','0005_remove_outstandingtoken_jti','2026-01-10 23:03:14.669518'),(74,'token_blacklist','0006_auto_20171017_2113','2026-01-10 23:03:14.766355'),(75,'token_blacklist','0007_auto_20171017_2214','2026-01-10 23:03:15.194738'),(76,'token_blacklist','0008_migrate_to_bigautofield','2026-01-10 23:03:15.582492'),(77,'token_blacklist','0010_fix_migrate_to_bigautofield','2026-01-10 23:03:15.693228'),(78,'token_blacklist','0011_linearizes_history','2026-01-10 23:03:15.695816'),(79,'token_blacklist','0012_alter_outstandingtoken_user','2026-01-10 23:03:15.790380'),(80,'transfert','0001_initial','2026-01-10 23:03:16.401766'),(81,'transfert','0002_rename_date_transfert_transfert_date_creation_and_more','2026-01-10 23:03:16.824537');
/*!40000 ALTER TABLE `django_migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `django_session`
--

DROP TABLE IF EXISTS `django_session`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `django_session` (
  `session_key` varchar(40) NOT NULL,
  `session_data` longtext NOT NULL,
  `expire_date` datetime(6) NOT NULL,
  PRIMARY KEY (`session_key`),
  KEY `django_session_expire_date_a5c62663` (`expire_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `django_session`
--

LOCK TABLES `django_session` WRITE;
/*!40000 ALTER TABLE `django_session` DISABLE KEYS */;
/*!40000 ALTER TABLE `django_session` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturation_commande`
--

DROP TABLE IF EXISTS `facturation_commande`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturation_commande` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date_commande` datetime(6) NOT NULL,
  `statut` varchar(20) NOT NULL,
  `montant_total` decimal(12,2) NOT NULL,
  `etat_paiement` varchar(20) NOT NULL,
  `client_id` bigint DEFAULT NULL,
  `devise_id` bigint DEFAULT NULL,
  `facture_id` bigint DEFAULT NULL,
  `succursale_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `date_servie` datetime(6) DEFAULT NULL,
  `destocke` tinyint(1) NOT NULL,
  `confirmation_file` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `facture_id` (`facture_id`),
  KEY `facturation_commande_client_id_f44c7bd0_fk_clients_client_id` (`client_id`),
  KEY `facturation_commande_devise_id_f67baa34_fk_services_tdevise_id` (`devise_id`),
  KEY `facturation_commande_succursale_id_aa426899_fk_authentif` (`succursale_id`),
  KEY `facturation_commande_utilisateur_id_7853724d_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `facturation_commande_client_id_f44c7bd0_fk_clients_client_id` FOREIGN KEY (`client_id`) REFERENCES `clients_client` (`id`),
  CONSTRAINT `facturation_commande_devise_id_f67baa34_fk_services_tdevise_id` FOREIGN KEY (`devise_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `facturation_commande_facture_id_f5f4427e_fk_facturati` FOREIGN KEY (`facture_id`) REFERENCES `facturation_facture` (`id`),
  CONSTRAINT `facturation_commande_succursale_id_aa426899_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `facturation_commande_utilisateur_id_7853724d_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturation_commande`
--

LOCK TABLES `facturation_commande` WRITE;
/*!40000 ALTER TABLE `facturation_commande` DISABLE KEYS */;
/*!40000 ALTER TABLE `facturation_commande` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturation_credit`
--

DROP TABLE IF EXISTS `facturation_credit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturation_credit` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date_limite` date DEFAULT NULL,
  `statut` varchar(50) NOT NULL,
  `facture_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `facture_id` (`facture_id`),
  CONSTRAINT `facturation_credit_facture_id_68f38398_fk_facturation_facture_id` FOREIGN KEY (`facture_id`) REFERENCES `facturation_facture` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturation_credit`
--

LOCK TABLES `facturation_credit` WRITE;
/*!40000 ALTER TABLE `facturation_credit` DISABLE KEYS */;
/*!40000 ALTER TABLE `facturation_credit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturation_facture`
--

DROP TABLE IF EXISTS `facturation_facture`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturation_facture` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `client_id` bigint DEFAULT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `date` date NOT NULL,
  `mode_paiement` varchar(50) NOT NULL,
  `montant_paye` decimal(12,2) NOT NULL,
  `montant_total` decimal(12,2) NOT NULL,
  `succursale_id` bigint NOT NULL,
  `devise_id` bigint NOT NULL,
  `statut` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `facturation_facture_utilisateur_id_83e90ed0_fk_authentif` (`utilisateur_id`),
  KEY `facturation_facture_succursale_id_a6ef3889_fk_authentif` (`succursale_id`),
  KEY `facturation_facture_client_id_4a4b4e2e_fk_clients_client_id` (`client_id`),
  KEY `facturation_facture_devise_id_cbb8dc2f_fk_services_tdevise_id` (`devise_id`),
  CONSTRAINT `facturation_facture_client_id_4a4b4e2e_fk_clients_client_id` FOREIGN KEY (`client_id`) REFERENCES `clients_client` (`id`),
  CONSTRAINT `facturation_facture_devise_id_cbb8dc2f_fk_services_tdevise_id` FOREIGN KEY (`devise_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `facturation_facture_succursale_id_a6ef3889_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `facturation_facture_utilisateur_id_83e90ed0_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturation_facture`
--

LOCK TABLES `facturation_facture` WRITE;
/*!40000 ALTER TABLE `facturation_facture` DISABLE KEYS */;
/*!40000 ALTER TABLE `facturation_facture` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturation_lignecommande`
--

DROP TABLE IF EXISTS `facturation_lignecommande`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturation_lignecommande` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `quantite` double NOT NULL,
  `prix_unitaire` decimal(12,2) NOT NULL,
  `total_ligne` decimal(12,2) NOT NULL,
  `quantite_origine` double DEFAULT NULL,
  `commande_id` bigint NOT NULL,
  `conditionnement_id` bigint DEFAULT NULL,
  `produit_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `facturation_lignecom_commande_id_f6dbdf06_fk_facturati` (`commande_id`),
  KEY `facturation_lignecom_conditionnement_id_d51702cf_fk_stock_con` (`conditionnement_id`),
  KEY `facturation_lignecom_produit_id_6ff68978_fk_stock_pro` (`produit_id`),
  CONSTRAINT `facturation_lignecom_commande_id_f6dbdf06_fk_facturati` FOREIGN KEY (`commande_id`) REFERENCES `facturation_commande` (`id`),
  CONSTRAINT `facturation_lignecom_conditionnement_id_d51702cf_fk_stock_con` FOREIGN KEY (`conditionnement_id`) REFERENCES `stock_conditionnement` (`id`),
  CONSTRAINT `facturation_lignecom_produit_id_6ff68978_fk_stock_pro` FOREIGN KEY (`produit_id`) REFERENCES `stock_produit` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturation_lignecommande`
--

LOCK TABLES `facturation_lignecommande` WRITE;
/*!40000 ALTER TABLE `facturation_lignecommande` DISABLE KEYS */;
/*!40000 ALTER TABLE `facturation_lignecommande` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturation_lignefacture`
--

DROP TABLE IF EXISTS `facturation_lignefacture`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturation_lignefacture` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `quantite` double NOT NULL,
  `prix_unitaire` decimal(12,2) NOT NULL,
  `facture_id` bigint NOT NULL,
  `produit_id` bigint DEFAULT NULL,
  `total` decimal(12,2) NOT NULL,
  `unite_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `facturation_lignefacture_facture_id_5ece6444_fk` (`facture_id`),
  KEY `facturation_lignefacture_produit_id_7acd5e26_fk_stock_produit_id` (`produit_id`),
  KEY `facturation_lignefac_unite_id_d26d123d_fk_stock_con` (`unite_id`),
  CONSTRAINT `facturation_lignefac_unite_id_d26d123d_fk_stock_con` FOREIGN KEY (`unite_id`) REFERENCES `stock_conditionnement` (`id`),
  CONSTRAINT `facturation_lignefacture_facture_id_5ece6444_fk` FOREIGN KEY (`facture_id`) REFERENCES `facturation_facture` (`id`),
  CONSTRAINT `facturation_lignefacture_produit_id_7acd5e26_fk_stock_produit_id` FOREIGN KEY (`produit_id`) REFERENCES `stock_produit` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturation_lignefacture`
--

LOCK TABLES `facturation_lignefacture` WRITE;
/*!40000 ALTER TABLE `facturation_lignefacture` DISABLE KEYS */;
/*!40000 ALTER TABLE `facturation_lignefacture` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturation_paiementfacture`
--

DROP TABLE IF EXISTS `facturation_paiementfacture`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturation_paiementfacture` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `mode_paiement` varchar(50) NOT NULL,
  `montant` decimal(12,2) NOT NULL,
  `date_paiement` datetime(6) NOT NULL,
  `description` longtext NOT NULL,
  `caisse_id` bigint NOT NULL,
  `devise_id` bigint NOT NULL,
  `facture_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `paiement_multi_devise_id` bigint DEFAULT NULL,
  `date_annulation` datetime(6) DEFAULT NULL,
  `est_annule` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `paiement_multi_devise_id` (`paiement_multi_devise_id`),
  KEY `facturation_paiement_caisse_id_0cb6b251_fk_caisse_ca` (`caisse_id`),
  KEY `facturation_paiement_devise_id_b7728111_fk_services_` (`devise_id`),
  KEY `facturation_paiement_facture_id_5e2746cc_fk_facturati` (`facture_id`),
  KEY `facturation_paiement_utilisateur_id_3a66f9f9_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `facturation_paiement_caisse_id_0cb6b251_fk_caisse_ca` FOREIGN KEY (`caisse_id`) REFERENCES `caisse_caisse` (`id`),
  CONSTRAINT `facturation_paiement_devise_id_b7728111_fk_services_` FOREIGN KEY (`devise_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `facturation_paiement_facture_id_5e2746cc_fk_facturati` FOREIGN KEY (`facture_id`) REFERENCES `facturation_facture` (`id`),
  CONSTRAINT `facturation_paiement_paiement_multi_devis_ca168135_fk_caisse_pa` FOREIGN KEY (`paiement_multi_devise_id`) REFERENCES `caisse_paiementmultidevise` (`id`),
  CONSTRAINT `facturation_paiement_utilisateur_id_3a66f9f9_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturation_paiementfacture`
--

LOCK TABLES `facturation_paiementfacture` WRITE;
/*!40000 ALTER TABLE `facturation_paiementfacture` DISABLE KEYS */;
/*!40000 ALTER TABLE `facturation_paiementfacture` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gestion_des_ressources_materiels_immobilisation`
--

DROP TABLE IF EXISTS `gestion_des_ressources_materiels_immobilisation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gestion_des_ressources_materiels_immobilisation` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` longtext,
  `date_acquisition` date NOT NULL,
  `prix_acquisition` decimal(12,2) NOT NULL,
  `devise_id` bigint NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `utilisateur_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `gestion_des_ressourc_devise_id_23da1c8c_fk_services_` (`devise_id`),
  KEY `gestion_des_ressourc_entreprise_id_f8645b28_fk_authentif` (`entreprise_id`),
  KEY `gestion_des_ressourc_utilisateur_id_c6b1ad39_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `gestion_des_ressourc_devise_id_23da1c8c_fk_services_` FOREIGN KEY (`devise_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `gestion_des_ressourc_entreprise_id_f8645b28_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `gestion_des_ressourc_utilisateur_id_c6b1ad39_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gestion_des_ressources_materiels_immobilisation`
--

LOCK TABLES `gestion_des_ressources_materiels_immobilisation` WRITE;
/*!40000 ALTER TABLE `gestion_des_ressources_materiels_immobilisation` DISABLE KEYS */;
/*!40000 ALTER TABLE `gestion_des_ressources_materiels_immobilisation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_chambre`
--

DROP TABLE IF EXISTS `hotel_chambre`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotel_chambre` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `numero` varchar(20) NOT NULL,
  `description` longtext NOT NULL,
  `date_creation` datetime(6) NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `utilisateur_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`),
  UNIQUE KEY `numero` (`numero`),
  KEY `hotel_chambre_entreprise_id_fab49c1d_fk_authentif` (`entreprise_id`),
  KEY `hotel_chambre_utilisateur_id_ed2ed222_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `hotel_chambre_entreprise_id_fab49c1d_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `hotel_chambre_utilisateur_id_ed2ed222_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_chambre`
--

LOCK TABLES `hotel_chambre` WRITE;
/*!40000 ALTER TABLE `hotel_chambre` DISABLE KEYS */;
/*!40000 ALTER TABLE `hotel_chambre` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_chambreimage`
--

DROP TABLE IF EXISTS `hotel_chambreimage`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotel_chambreimage` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `image` varchar(100) NOT NULL,
  `alt_text` varchar(150) NOT NULL,
  `is_main` tinyint(1) NOT NULL,
  `chambre_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `hotel_chambreimage_chambre_id_abfae1ea_fk_hotel_chambre_id` (`chambre_id`),
  CONSTRAINT `hotel_chambreimage_chambre_id_abfae1ea_fk_hotel_chambre_id` FOREIGN KEY (`chambre_id`) REFERENCES `hotel_chambre` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_chambreimage`
--

LOCK TABLES `hotel_chambreimage` WRITE;
/*!40000 ALTER TABLE `hotel_chambreimage` DISABLE KEYS */;
/*!40000 ALTER TABLE `hotel_chambreimage` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_checkin`
--

DROP TABLE IF EXISTS `hotel_checkin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotel_checkin` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date` datetime(6) NOT NULL,
  `keycode` varchar(100) NOT NULL,
  `utilisateur_id` bigint NOT NULL,
  `reservation_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservation_id` (`reservation_id`),
  KEY `hotel_checkin_utilisateur_id_697d8d3c_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `hotel_checkin_reservation_id_a3aa1ded_fk_hotel_reservation_id` FOREIGN KEY (`reservation_id`) REFERENCES `hotel_reservation` (`id`),
  CONSTRAINT `hotel_checkin_utilisateur_id_697d8d3c_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_checkin`
--

LOCK TABLES `hotel_checkin` WRITE;
/*!40000 ALTER TABLE `hotel_checkin` DISABLE KEYS */;
/*!40000 ALTER TABLE `hotel_checkin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_checkout`
--

DROP TABLE IF EXISTS `hotel_checkout`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotel_checkout` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` datetime(6) NOT NULL,
  `checkin_id` bigint NOT NULL,
  `utilisateur_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `checkin_id` (`checkin_id`),
  KEY `hotel_checkout_utilisateur_id_04cc4f6b_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `hotel_checkout_checkin_id_fab176bf_fk_hotel_checkin_id` FOREIGN KEY (`checkin_id`) REFERENCES `hotel_checkin` (`id`),
  CONSTRAINT `hotel_checkout_utilisateur_id_04cc4f6b_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_checkout`
--

LOCK TABLES `hotel_checkout` WRITE;
/*!40000 ALTER TABLE `hotel_checkout` DISABLE KEYS */;
/*!40000 ALTER TABLE `hotel_checkout` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_prixchambre`
--

DROP TABLE IF EXISTS `hotel_prixchambre`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotel_prixchambre` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `prix` decimal(10,2) NOT NULL,
  `devise` varchar(10) NOT NULL,
  `date_creation` datetime(6) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `chambre_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `hotel_prixchambre_chambre_id_54aab0eb_fk_hotel_chambre_id` (`chambre_id`),
  CONSTRAINT `hotel_prixchambre_chambre_id_54aab0eb_fk_hotel_chambre_id` FOREIGN KEY (`chambre_id`) REFERENCES `hotel_chambre` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_prixchambre`
--

LOCK TABLES `hotel_prixchambre` WRITE;
/*!40000 ALTER TABLE `hotel_prixchambre` DISABLE KEYS */;
/*!40000 ALTER TABLE `hotel_prixchambre` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_proprietechambre`
--

DROP TABLE IF EXISTS `hotel_proprietechambre`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotel_proprietechambre` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom_propriete` varchar(100) NOT NULL,
  `valeur` varchar(255) NOT NULL,
  `chambre_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hotel_proprietechambre_chambre_id_nom_propriete_81dd9087_uniq` (`chambre_id`,`nom_propriete`),
  CONSTRAINT `hotel_proprietechambre_chambre_id_8808d927_fk_hotel_chambre_id` FOREIGN KEY (`chambre_id`) REFERENCES `hotel_chambre` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_proprietechambre`
--

LOCK TABLES `hotel_proprietechambre` WRITE;
/*!40000 ALTER TABLE `hotel_proprietechambre` DISABLE KEYS */;
/*!40000 ALTER TABLE `hotel_proprietechambre` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_reservation`
--

DROP TABLE IF EXISTS `hotel_reservation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotel_reservation` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `date_reservation` datetime(6) NOT NULL,
  `statut` varchar(20) NOT NULL,
  `chambre_id` bigint NOT NULL,
  `client_id` bigint NOT NULL,
  `entreprise_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `hotel_reservation_chambre_id_f6e16cac_fk_hotel_chambre_id` (`chambre_id`),
  KEY `hotel_reservation_client_id_b0641501_fk_clients_client_id` (`client_id`),
  KEY `hotel_reservation_entreprise_id_1a0d7c3c_fk_authentif` (`entreprise_id`),
  CONSTRAINT `hotel_reservation_chambre_id_f6e16cac_fk_hotel_chambre_id` FOREIGN KEY (`chambre_id`) REFERENCES `hotel_chambre` (`id`),
  CONSTRAINT `hotel_reservation_client_id_b0641501_fk_clients_client_id` FOREIGN KEY (`client_id`) REFERENCES `clients_client` (`id`),
  CONSTRAINT `hotel_reservation_entreprise_id_1a0d7c3c_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_reservation`
--

LOCK TABLES `hotel_reservation` WRITE;
/*!40000 ALTER TABLE `hotel_reservation` DISABLE KEYS */;
/*!40000 ALTER TABLE `hotel_reservation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `journaux_commandelog`
--

DROP TABLE IF EXISTS `journaux_commandelog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `journaux_commandelog` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `action` varchar(30) NOT NULL,
  `message` longtext NOT NULL,
  `created_at` datetime(6) NOT NULL,
  `ip_address` char(39) DEFAULT NULL,
  `commande_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `Journaux_commandelog_commande_id_11bf466b_fk_facturati` (`commande_id`),
  KEY `Journaux_commandelog_utilisateur_id_54a531d7_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `Journaux_commandelog_commande_id_11bf466b_fk_facturati` FOREIGN KEY (`commande_id`) REFERENCES `facturation_commande` (`id`),
  CONSTRAINT `Journaux_commandelog_utilisateur_id_54a531d7_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `journaux_commandelog`
--

LOCK TABLES `journaux_commandelog` WRITE;
/*!40000 ALTER TABLE `journaux_commandelog` DISABLE KEYS */;
/*!40000 ALTER TABLE `journaux_commandelog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personnel_personnel`
--

DROP TABLE IF EXISTS `personnel_personnel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personnel_personnel` (
  `id` int NOT NULL AUTO_INCREMENT,
  `matricule` varchar(20) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `genre` varchar(10) NOT NULL,
  `date_naissance` date NOT NULL,
  `lieu_naissance` varchar(100) NOT NULL,
  `adresse` longtext NOT NULL,
  `email` varchar(254) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `nationalite` varchar(50) NOT NULL,
  `etat_civil` varchar(50) NOT NULL,
  `post` varchar(50) NOT NULL,
  `date_embauche` date NOT NULL,
  `type_contrat` varchar(30) NOT NULL,
  `salaire` decimal(10,2) NOT NULL,
  `statut` varchar(20) NOT NULL,
  `photo` varchar(100) DEFAULT NULL,
  `entreprise_id` bigint NOT NULL,
  `utilisateur_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `matricule` (`matricule`),
  UNIQUE KEY `email` (`email`),
  KEY `personnel_personnel_entreprise_id_3ca144a5_fk_authentif` (`entreprise_id`),
  KEY `personnel_personnel_utilisateur_id_771ae8d1_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `personnel_personnel_entreprise_id_3ca144a5_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `personnel_personnel_utilisateur_id_771ae8d1_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personnel_personnel`
--

LOCK TABLES `personnel_personnel` WRITE;
/*!40000 ALTER TABLE `personnel_personnel` DISABLE KEYS */;
/*!40000 ALTER TABLE `personnel_personnel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services_tdevise`
--

DROP TABLE IF EXISTS `services_tdevise`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services_tdevise` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `sigle` varchar(10) NOT NULL,
  `symbole` varchar(10) NOT NULL,
  `est_principale` tinyint(1) NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `succursale_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_tdevise_sigle_succursale_id_d28c7063_uniq` (`sigle`,`succursale_id`),
  KEY `services_tdevise_entreprise_id_a2d57bf1_fk_authentif` (`entreprise_id`),
  KEY `services_tdevise_succursale_id_59174193_fk_authentif` (`succursale_id`),
  CONSTRAINT `services_tdevise_entreprise_id_a2d57bf1_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `services_tdevise_succursale_id_59174193_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services_tdevise`
--

LOCK TABLES `services_tdevise` WRITE;
/*!40000 ALTER TABLE `services_tdevise` DISABLE KEYS */;
INSERT INTO `services_tdevise` VALUES (1,'Dollar américain','USD','$',1,2,2),(2,'Franc congolais','CDF','Fc',0,2,2);
/*!40000 ALTER TABLE `services_tdevise` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services_ttauxchange`
--

DROP TABLE IF EXISTS `services_ttauxchange`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services_ttauxchange` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `taux` decimal(12,6) NOT NULL,
  `date_taux` datetime(6) NOT NULL,
  `devise_cible_id` bigint NOT NULL,
  `devise_source_id` bigint NOT NULL,
  `entreprise_id` bigint NOT NULL,
  `est_actif` tinyint(1) NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `succursale_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `services_ttauxchange_devise_cible_id_b2dfd304_fk_services_` (`devise_cible_id`),
  KEY `services_ttauxchange_devise_source_id_3bb71f57_fk_services_` (`devise_source_id`),
  KEY `services_ttauxchange_entreprise_id_6da9c04d_fk_authentif` (`entreprise_id`),
  KEY `services_ttauxchange_utilisateur_id_7cadf86f_fk_authentif` (`utilisateur_id`),
  KEY `services_ttauxchange_succursale_id_d8ac56ca_fk_authentif` (`succursale_id`),
  CONSTRAINT `services_ttauxchange_devise_cible_id_b2dfd304_fk_services_` FOREIGN KEY (`devise_cible_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `services_ttauxchange_devise_source_id_3bb71f57_fk_services_` FOREIGN KEY (`devise_source_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `services_ttauxchange_entreprise_id_6da9c04d_fk_authentif` FOREIGN KEY (`entreprise_id`) REFERENCES `authentification_entreprise` (`id`),
  CONSTRAINT `services_ttauxchange_succursale_id_d8ac56ca_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `services_ttauxchange_utilisateur_id_7cadf86f_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services_ttauxchange`
--

LOCK TABLES `services_ttauxchange` WRITE;
/*!40000 ALTER TABLE `services_ttauxchange` DISABLE KEYS */;
INSERT INTO `services_ttauxchange` VALUES (1,2350.000000,'2026-01-11 03:20:28.601195',2,1,2,1,2,2);
/*!40000 ALTER TABLE `services_ttauxchange` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_approvisionnement`
--

DROP TABLE IF EXISTS `stock_approvisionnement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_approvisionnement` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `quantite` double NOT NULL,
  `cout_unitaire` decimal(12,2) NOT NULL,
  `date_expiration` date DEFAULT NULL,
  `date_approvisionnement` datetime(6) NOT NULL,
  `commentaire` longtext,
  `conditionnement_id` bigint DEFAULT NULL,
  `devise_id` bigint DEFAULT NULL,
  `produit_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `succursale_id` bigint NOT NULL,
  `lot_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_approvisionnem_conditionnement_id_c0d4424c_fk_stock_con` (`conditionnement_id`),
  KEY `stock_approvisionnem_devise_id_f3ac6aff_fk_services_` (`devise_id`),
  KEY `stock_approvisionnement_produit_id_aed03823_fk_stock_produit_id` (`produit_id`),
  KEY `stock_approvisionnem_utilisateur_id_0a2ac553_fk_authentif` (`utilisateur_id`),
  KEY `stock_approvisionnem_succursale_id_207c5e21_fk_authentif` (`succursale_id`),
  KEY `stock_approvisionnem_lot_id_11be6068_fk_stock_lot` (`lot_id`),
  CONSTRAINT `stock_approvisionnem_conditionnement_id_c0d4424c_fk_stock_con` FOREIGN KEY (`conditionnement_id`) REFERENCES `stock_conditionnement` (`id`),
  CONSTRAINT `stock_approvisionnem_devise_id_f3ac6aff_fk_services_` FOREIGN KEY (`devise_id`) REFERENCES `services_tdevise` (`id`),
  CONSTRAINT `stock_approvisionnem_lot_id_11be6068_fk_stock_lot` FOREIGN KEY (`lot_id`) REFERENCES `stock_lotapprovisionnement` (`id`),
  CONSTRAINT `stock_approvisionnem_succursale_id_207c5e21_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `stock_approvisionnem_utilisateur_id_0a2ac553_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`),
  CONSTRAINT `stock_approvisionnement_produit_id_aed03823_fk_stock_produit_id` FOREIGN KEY (`produit_id`) REFERENCES `stock_produit` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_approvisionnement`
--

LOCK TABLES `stock_approvisionnement` WRITE;
/*!40000 ALTER TABLE `stock_approvisionnement` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_approvisionnement` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_categories`
--

DROP TABLE IF EXISTS `stock_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_categories` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom_categorie` varchar(255) NOT NULL,
  `description` longtext,
  `succursale_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_nom_categorie_par_succursale` (`nom_categorie`,`succursale_id`),
  KEY `stock_categories_succursale_id_4440009b_fk_authentif` (`succursale_id`),
  KEY `stock_categories_utilisateur_id_e2d0d44c_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `stock_categories_succursale_id_4440009b_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `stock_categories_utilisateur_id_e2d0d44c_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_categories`
--

LOCK TABLES `stock_categories` WRITE;
/*!40000 ALTER TABLE `stock_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_conditionnement`
--

DROP TABLE IF EXISTS `stock_conditionnement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_conditionnement` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `quantite_par_unite` int unsigned NOT NULL,
  `est_unite_de_base` tinyint(1) NOT NULL,
  `parent_id` bigint DEFAULT NULL,
  `produit_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_conditionnement_produit_id_nom_287e7697_uniq` (`produit_id`,`nom`),
  KEY `stock_conditionnemen_parent_id_861e922a_fk_stock_con` (`parent_id`),
  CONSTRAINT `stock_conditionnemen_parent_id_861e922a_fk_stock_con` FOREIGN KEY (`parent_id`) REFERENCES `stock_conditionnement` (`id`),
  CONSTRAINT `stock_conditionnement_produit_id_aca06d9b_fk_stock_produit_id` FOREIGN KEY (`produit_id`) REFERENCES `stock_produit` (`id`),
  CONSTRAINT `stock_conditionnement_chk_1` CHECK ((`quantite_par_unite` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_conditionnement`
--

LOCK TABLES `stock_conditionnement` WRITE;
/*!40000 ALTER TABLE `stock_conditionnement` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_conditionnement` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_inventaire`
--

DROP TABLE IF EXISTS `stock_inventaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_inventaire` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date` datetime(6) NOT NULL,
  `description_inventaire` longtext NOT NULL,
  `commentaire` longtext NOT NULL,
  `statut` varchar(20) NOT NULL,
  `personel_invantaire_phyisique_id` int NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_inventaire_personel_invantaire__1865a5cb_fk_personnel` (`personel_invantaire_phyisique_id`),
  KEY `stock_inventaire_utilisateur_id_b56075b2_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `stock_inventaire_personel_invantaire__1865a5cb_fk_personnel` FOREIGN KEY (`personel_invantaire_phyisique_id`) REFERENCES `personnel_personnel` (`id`),
  CONSTRAINT `stock_inventaire_utilisateur_id_b56075b2_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_inventaire`
--

LOCK TABLES `stock_inventaire` WRITE;
/*!40000 ALTER TABLE `stock_inventaire` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_inventaire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_ligneinventaire`
--

DROP TABLE IF EXISTS `stock_ligneinventaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_ligneinventaire` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `stock_comptable` int NOT NULL,
  `stock_physique` int NOT NULL,
  `inventaire_id` bigint NOT NULL,
  `produit_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_ligneinventair_inventaire_id_024a27ef_fk_stock_inv` (`inventaire_id`),
  KEY `stock_ligneinventaire_produit_id_8c550293_fk_stock_produit_id` (`produit_id`),
  CONSTRAINT `stock_ligneinventair_inventaire_id_024a27ef_fk_stock_inv` FOREIGN KEY (`inventaire_id`) REFERENCES `stock_inventaire` (`id`),
  CONSTRAINT `stock_ligneinventaire_produit_id_8c550293_fk_stock_produit_id` FOREIGN KEY (`produit_id`) REFERENCES `stock_produit` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_ligneinventaire`
--

LOCK TABLES `stock_ligneinventaire` WRITE;
/*!40000 ALTER TABLE `stock_ligneinventaire` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_ligneinventaire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_lotapprovisionnement`
--

DROP TABLE IF EXISTS `stock_lotapprovisionnement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_lotapprovisionnement` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom_lot` varchar(150) NOT NULL,
  `date_arrivee` date NOT NULL,
  `lieu_provenance` varchar(255) NOT NULL,
  `description` longtext,
  `date` datetime(6) NOT NULL,
  `succursale_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_lotapprovision_succursale_id_609e82fc_fk_authentif` (`succursale_id`),
  CONSTRAINT `stock_lotapprovision_succursale_id_609e82fc_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_lotapprovisionnement`
--

LOCK TABLES `stock_lotapprovisionnement` WRITE;
/*!40000 ALTER TABLE `stock_lotapprovisionnement` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_lotapprovisionnement` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_mouvementstock`
--

DROP TABLE IF EXISTS `stock_mouvementstock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_mouvementstock` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date_mouvement` datetime(6) NOT NULL,
  `produit_id` bigint NOT NULL,
  `commentaire` longtext,
  `conditionnement_id` bigint NOT NULL,
  `quantite` double NOT NULL,
  `succursale_id` bigint NOT NULL,
  `type_mouvement` varchar(10) NOT NULL,
  `cout_unitaire` decimal(12,2) DEFAULT NULL,
  `cout_moyen_pondere` decimal(12,2) DEFAULT NULL,
  `stock_cumule` double DEFAULT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `conditionnement_origine_id` bigint DEFAULT NULL,
  `quantite_origine` double DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_mouvementstock_produit_id_01608615_fk_stock_produit_id` (`produit_id`),
  KEY `stock_mouvementstock_conditionnement_id_15d1c743_fk_stock_con` (`conditionnement_id`),
  KEY `stock_mouvementstock_succursale_id_86fc038d_fk_authentif` (`succursale_id`),
  KEY `stock_mouvementstock_utilisateur_id_9341f960_fk_authentif` (`utilisateur_id`),
  KEY `stock_mouvementstock_conditionnement_orig_388894b8_fk_stock_con` (`conditionnement_origine_id`),
  CONSTRAINT `stock_mouvementstock_conditionnement_id_15d1c743_fk_stock_con` FOREIGN KEY (`conditionnement_id`) REFERENCES `stock_conditionnement` (`id`),
  CONSTRAINT `stock_mouvementstock_conditionnement_orig_388894b8_fk_stock_con` FOREIGN KEY (`conditionnement_origine_id`) REFERENCES `stock_conditionnement` (`id`),
  CONSTRAINT `stock_mouvementstock_produit_id_01608615_fk_stock_produit_id` FOREIGN KEY (`produit_id`) REFERENCES `stock_produit` (`id`),
  CONSTRAINT `stock_mouvementstock_succursale_id_86fc038d_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `stock_mouvementstock_utilisateur_id_9341f960_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_mouvementstock`
--

LOCK TABLES `stock_mouvementstock` WRITE;
/*!40000 ALTER TABLE `stock_mouvementstock` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_mouvementstock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_produit`
--

DROP TABLE IF EXISTS `stock_produit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_produit` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `code_barre` varchar(100) DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `categorie_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `stock_produit_utilisateur_id_a53d7cb7_fk_authentif` (`utilisateur_id`),
  KEY `stock_produit_categorie_id_82f13012_fk_stock_categories_id` (`categorie_id`),
  CONSTRAINT `stock_produit_categorie_id_82f13012_fk_stock_categories_id` FOREIGN KEY (`categorie_id`) REFERENCES `stock_categories` (`id`),
  CONSTRAINT `stock_produit_utilisateur_id_a53d7cb7_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_produit`
--

LOCK TABLES `stock_produit` WRITE;
/*!40000 ALTER TABLE `stock_produit` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_produit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_stockproduit`
--

DROP TABLE IF EXISTS `stock_stockproduit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_stockproduit` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `quantite` double NOT NULL,
  `date_dernier_mouvement` datetime(6) NOT NULL,
  `conditionnement_id` bigint DEFAULT NULL,
  `produit_id` bigint NOT NULL,
  `succursale_id` bigint NOT NULL,
  `cout_moyen` decimal(12,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_stockproduit_produit_id_conditionneme_d05f7ab0_uniq` (`produit_id`,`conditionnement_id`,`succursale_id`),
  KEY `stock_stockproduit_conditionnement_id_6018d1e6_fk_stock_con` (`conditionnement_id`),
  KEY `stock_stockproduit_succursale_id_32cf4d99_fk_authentif` (`succursale_id`),
  CONSTRAINT `stock_stockproduit_conditionnement_id_6018d1e6_fk_stock_con` FOREIGN KEY (`conditionnement_id`) REFERENCES `stock_conditionnement` (`id`),
  CONSTRAINT `stock_stockproduit_produit_id_8f68497a_fk_stock_produit_id` FOREIGN KEY (`produit_id`) REFERENCES `stock_produit` (`id`),
  CONSTRAINT `stock_stockproduit_succursale_id_32cf4d99_fk_authentif` FOREIGN KEY (`succursale_id`) REFERENCES `authentification_succursale` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_stockproduit`
--

LOCK TABLES `stock_stockproduit` WRITE;
/*!40000 ALTER TABLE `stock_stockproduit` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_stockproduit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `token_blacklist_blacklistedtoken`
--

DROP TABLE IF EXISTS `token_blacklist_blacklistedtoken`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `token_blacklist_blacklistedtoken` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `blacklisted_at` datetime(6) NOT NULL,
  `token_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_id` (`token_id`),
  CONSTRAINT `token_blacklist_blacklistedtoken_token_id_3cc7fe56_fk` FOREIGN KEY (`token_id`) REFERENCES `token_blacklist_outstandingtoken` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `token_blacklist_blacklistedtoken`
--

LOCK TABLES `token_blacklist_blacklistedtoken` WRITE;
/*!40000 ALTER TABLE `token_blacklist_blacklistedtoken` DISABLE KEYS */;
/*!40000 ALTER TABLE `token_blacklist_blacklistedtoken` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `token_blacklist_outstandingtoken`
--

DROP TABLE IF EXISTS `token_blacklist_outstandingtoken`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `token_blacklist_outstandingtoken` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `token` longtext NOT NULL,
  `created_at` datetime(6) DEFAULT NULL,
  `expires_at` datetime(6) NOT NULL,
  `user_id` bigint DEFAULT NULL,
  `jti` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_blacklist_outstandingtoken_jti_hex_d9bdf6f7_uniq` (`jti`),
  KEY `token_blacklist_outs_user_id_83bc629a_fk_authentif` (`user_id`),
  CONSTRAINT `token_blacklist_outs_user_id_83bc629a_fk_authentif` FOREIGN KEY (`user_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `token_blacklist_outstandingtoken`
--

LOCK TABLES `token_blacklist_outstandingtoken` WRITE;
/*!40000 ALTER TABLE `token_blacklist_outstandingtoken` DISABLE KEYS */;
INSERT INTO `token_blacklist_outstandingtoken` VALUES (1,'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ0b2tlbl90eXBlIjoicmVmcmVzaCIsImV4cCI6MTc2ODc5MTIwOSwiaWF0IjoxNzY4MTAwMDA5LCJqdGkiOiJiYzJjYzVjOGI2N2U0MTg4OTkxNjg5ZTMzZGU3NDM5NSIsInVzZXJfaWQiOjF9._41qiKCuQyVQ8yzBqm9XjQhKMapoA3lrwkFDtKFUBQc','2026-01-11 02:53:29.787641','2026-01-19 02:53:29.000000',1,'bc2cc5c8b67e4188991689e33de74395'),(2,'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ0b2tlbl90eXBlIjoicmVmcmVzaCIsImV4cCI6MTc2ODc5MTM1NCwiaWF0IjoxNzY4MTAwMTU0LCJqdGkiOiIyOWVlNDk1ZmI2ZDM0ZWVjYjhkZGEyZGMyN2Q2MjYyMCIsInVzZXJfaWQiOjF9.nV1GncJeTb3X7BjfmJGmSQYsj2dP67bBziKvWHdWypc','2026-01-11 02:55:54.589707','2026-01-19 02:55:54.000000',1,'29ee495fb6d34eecb8dda2dc27d62620'),(3,'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ0b2tlbl90eXBlIjoicmVmcmVzaCIsImV4cCI6MTc2ODc5MTczNSwiaWF0IjoxNzY4MTAwNTM1LCJqdGkiOiIxNzk1YWYzZjQyZWQ0ZDQ3OTc0OWQ4ZjA2YzczZGE5ZiIsInVzZXJfaWQiOjJ9.udldfRu8LFlepCFAE74Qb1-WMltyUfBMh1xr4BspdBc','2026-01-11 03:02:15.563777','2026-01-19 03:02:15.000000',2,'1795af3f42ed4d479749d8f06c73da9f'),(4,'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ0b2tlbl90eXBlIjoicmVmcmVzaCIsImV4cCI6MTc2ODc5MTc1NiwiaWF0IjoxNzY4MTAwNTU2LCJqdGkiOiJiMmE5NzQyMmZmNWE0NWMyYWJiMmYwZTBmOTIxMmE4ZiIsInVzZXJfaWQiOjJ9.61s29KeU_kMMwozNC8uj7QyIe0dVjSTmzZf1Eb_YHD0','2026-01-11 03:02:36.061759','2026-01-19 03:02:36.000000',2,'b2a97422ff5a45c2abb2f0e0f9212a8f');
/*!40000 ALTER TABLE `token_blacklist_outstandingtoken` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transfert_lignetransfert`
--

DROP TABLE IF EXISTS `transfert_lignetransfert`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transfert_lignetransfert` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `quantite` double NOT NULL,
  `conditionnement_id` bigint DEFAULT NULL,
  `produit_id` bigint NOT NULL,
  `transfert_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `transfert_lignetrans_conditionnement_id_04bbd8bb_fk_stock_con` (`conditionnement_id`),
  KEY `transfert_lignetransfert_produit_id_143e3b41_fk_stock_produit_id` (`produit_id`),
  KEY `transfert_lignetrans_transfert_id_e37a52fa_fk_transfert` (`transfert_id`),
  CONSTRAINT `transfert_lignetrans_conditionnement_id_04bbd8bb_fk_stock_con` FOREIGN KEY (`conditionnement_id`) REFERENCES `stock_conditionnement` (`id`),
  CONSTRAINT `transfert_lignetrans_transfert_id_e37a52fa_fk_transfert` FOREIGN KEY (`transfert_id`) REFERENCES `transfert_transfert` (`id`),
  CONSTRAINT `transfert_lignetransfert_produit_id_143e3b41_fk_stock_produit_id` FOREIGN KEY (`produit_id`) REFERENCES `stock_produit` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transfert_lignetransfert`
--

LOCK TABLES `transfert_lignetransfert` WRITE;
/*!40000 ALTER TABLE `transfert_lignetransfert` DISABLE KEYS */;
/*!40000 ALTER TABLE `transfert_lignetransfert` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transfert_transfert`
--

DROP TABLE IF EXISTS `transfert_transfert`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transfert_transfert` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date_creation` datetime(6) NOT NULL,
  `statut` varchar(20) NOT NULL,
  `succursale_destination_id` bigint NOT NULL,
  `succursale_source_id` bigint NOT NULL,
  `utilisateur_id` bigint DEFAULT NULL,
  `date_validation` datetime(6) DEFAULT NULL,
  `description` longtext,
  PRIMARY KEY (`id`),
  KEY `transfert_transfert_succursale_destinati_51098379_fk_authentif` (`succursale_destination_id`),
  KEY `transfert_transfert_succursale_source_id_b2982b04_fk_authentif` (`succursale_source_id`),
  KEY `transfert_transfert_utilisateur_id_64775745_fk_authentif` (`utilisateur_id`),
  CONSTRAINT `transfert_transfert_succursale_destinati_51098379_fk_authentif` FOREIGN KEY (`succursale_destination_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `transfert_transfert_succursale_source_id_b2982b04_fk_authentif` FOREIGN KEY (`succursale_source_id`) REFERENCES `authentification_succursale` (`id`),
  CONSTRAINT `transfert_transfert_utilisateur_id_64775745_fk_authentif` FOREIGN KEY (`utilisateur_id`) REFERENCES `authentification_customuser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transfert_transfert`
--

LOCK TABLES `transfert_transfert` WRITE;
/*!40000 ALTER TABLE `transfert_transfert` DISABLE KEYS */;
/*!40000 ALTER TABLE `transfert_transfert` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'lls_stock_db'
--

--
-- Dumping routines for database 'lls_stock_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-12 11:03:35

