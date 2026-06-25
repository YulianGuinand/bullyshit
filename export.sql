-- --------------------------------------------------------
-- Hôte:                         127.0.0.1
-- Version du serveur:           8.0.30 - MySQL Community Server - GPL
-- SE du serveur:                Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Listage de la structure de la base pour bullyshit
DROP DATABASE IF EXISTS `bullyshit`;
CREATE DATABASE IF NOT EXISTS `bullyshit` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `bullyshit`;

-- Listage de la structure de table bullyshit. badges
DROP TABLE IF EXISTS `badges`;
CREATE TABLE IF NOT EXISTS `badges` (
  `badge_id` varchar(36) NOT NULL DEFAULT (uuid()),
  `name` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `icon_emoji` varchar(10) NOT NULL,
  `badge_type` varchar(10) NOT NULL,
  PRIMARY KEY (`badge_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table bullyshit. clashes
DROP TABLE IF EXISTS `clashes`;
CREATE TABLE IF NOT EXISTS `clashes` (
  `clash_id` varchar(36) NOT NULL DEFAULT (uuid()),
  `roaster_id` varchar(36) NOT NULL,
  `victim_id` varchar(36) NOT NULL,
  `punchline` text NOT NULL,
  `count` int NOT NULL DEFAULT '0',
  `status` varchar(20) NOT NULL DEFAULT 'approved',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`clash_id`),
  KEY `fk_clash_roaster` (`roaster_id`),
  KEY `fk_clash_victim` (`victim_id`),
  KEY `idx_clashes_created_at` (`created_at` DESC),
  CONSTRAINT `fk_clash_roaster` FOREIGN KEY (`roaster_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_clash_victim` FOREIGN KEY (`victim_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `chk_no_self_roast` CHECK ((`roaster_id` <> `victim_id`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table bullyshit. damage_meters
DROP TABLE IF EXISTS `damage_meters`;
CREATE TABLE IF NOT EXISTS `damage_meters` (
  `vote_id` varchar(36) NOT NULL DEFAULT (uuid()),
  `clash_id` varchar(36) NOT NULL,
  `user_id` varchar(36) NOT NULL,
  `vote_type` varchar(5) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`vote_id`),
  UNIQUE KEY `uq_user_clash_vote` (`user_id`,`clash_id`),
  KEY `idx_damage_meters_clash_type` (`clash_id`,`vote_type`),
  CONSTRAINT `fk_vote_clash` FOREIGN KEY (`clash_id`) REFERENCES `clashes` (`clash_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vote_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `chk_vote_type` CHECK ((`vote_type` in (_utf8mb4'BURN',_utf8mb4'BAND')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table bullyshit. users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` varchar(36) NOT NULL DEFAULT (uuid()),
  `pseudo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(255) NOT NULL,
  `roast_score` int NOT NULL DEFAULT '0',
  `fragility_score` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `pseudo` (`pseudo`) USING BTREE,
  KEY `idx_users_leaderboard_glory` (`roast_score` DESC),
  KEY `idx_users_leaderboard_shame` (`fragility_score` DESC),
  CONSTRAINT `chk_pseudo_length` CHECK ((char_length(`pseudo`) >= 3))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table bullyshit. user_badges
DROP TABLE IF EXISTS `user_badges`;
CREATE TABLE IF NOT EXISTS `user_badges` (
  `user_id` varchar(36) NOT NULL,
  `badge_id` varchar(36) NOT NULL,
  `unlocked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`badge_id`),
  KEY `fk_ub_badge` (`badge_id`),
  CONSTRAINT `fk_ub_badge` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`badge_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ub_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de déclencheur bullyshit. after_clash_delete
DROP TRIGGER IF EXISTS `after_clash_delete`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `after_clash_delete` AFTER DELETE ON `clashes` FOR EACH ROW BEGIN
    -- Retirer le point d'attaque du roaster
    UPDATE users SET roast_score = GREATEST(0, roast_score - 1) WHERE user_id = OLD.roaster_id;
    
    -- Retirer le point de degat initial de la victime
    UPDATE users SET fragility_score = GREATEST(0, fragility_score - 1) WHERE user_id = OLD.victim_id;
    
    -- Note : Pas besoin de gerer les votes lies au clash car la contrainte 
    -- "ON DELETE CASCADE" supprimera automatiquement les lignes dans "damage_meters".
    -- Cependant, cela ne declenchera pas le trigger AFTER DELETE de damage_meters, 
    -- donc les points issus des votes sont "perdus" de la base. 
    -- C'est le comportement attendu quand un post est completement censure !
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Listage de la structure de déclencheur bullyshit. after_clash_insert
DROP TRIGGER IF EXISTS `after_clash_insert`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `after_clash_insert` AFTER INSERT ON `clashes` FOR EACH ROW BEGIN
    DECLARE v_clash_count INT;
    DECLARE v_badge_id VARCHAR(36);

    -- 1. Mise à jour des scores initiaux (+1 point d'attaque, +1 point de dégât encaissé)
    UPDATE users SET roast_score = roast_score + 1 WHERE user_id = NEW.roaster_id;
    UPDATE users SET fragility_score = fragility_score + 1 WHERE user_id = NEW.victim_id;

    -- 2. Compter le nombre total de clashes du roaster
    SELECT COUNT(*) INTO v_clash_count FROM clashes WHERE roaster_id = NEW.roaster_id;

    -- 3. BADGE : Premier Sang (1er clash)
    IF v_clash_count = 1 THEN
        SELECT badge_id INTO v_badge_id FROM badges WHERE name = 'Premier Sang' LIMIT 1;
        -- INSERT IGNORE empêche le crash si le badge est déjà possédé
        INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (NEW.roaster_id, v_badge_id);
    END IF;

    -- 4. BADGE : Punchline de Bronze (10 clashes)
    IF v_clash_count = 10 THEN
        SELECT badge_id INTO v_badge_id FROM badges WHERE name = 'Punchline de Bronze' LIMIT 1;
        INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (NEW.roaster_id, v_badge_id);
    END IF;

END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Listage de la structure de déclencheur bullyshit. after_vote_delete
DROP TRIGGER IF EXISTS `after_vote_delete`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `after_vote_delete` AFTER DELETE ON `damage_meters` FOR EACH ROW BEGIN
    DECLARE v_roaster_id VARCHAR(36);
    DECLARE v_victim_id VARCHAR(36);

    -- Recuperer les protagonistes
    SELECT roaster_id, victim_id INTO v_roaster_id, v_victim_id 
    FROM clashes WHERE clash_id = OLD.clash_id;

    -- SI ON ANNULE UN "BURN"
    IF OLD.vote_type = 'BURN' THEN
        -- On retire 1 au compteur du clash
        UPDATE clashes SET `count` = GREATEST(0, `count` - 1) WHERE clash_id = OLD.clash_id;
        
        -- On retire les points de reputation
        UPDATE users SET roast_score = GREATEST(0, roast_score - 1) WHERE user_id = v_roaster_id;
        UPDATE users SET fragility_score = GREATEST(0, fragility_score - 1) WHERE user_id = v_victim_id;

    -- SI ON ANNULE UN "BAND" (Pansement)
    ELSEIF OLD.vote_type = 'BAND' THEN
        -- Retirer un pansement de pitie fait remonter la douleur (fragilite) de la victime
        UPDATE users SET fragility_score = fragility_score + 1 WHERE user_id = v_victim_id;
    END IF;

END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Listage de la structure de déclencheur bullyshit. after_vote_insert
DROP TRIGGER IF EXISTS `after_vote_insert`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `after_vote_insert` AFTER INSERT ON `damage_meters` FOR EACH ROW BEGIN
    DECLARE v_roaster_id VARCHAR(36);
    DECLARE v_victim_id VARCHAR(36);
    DECLARE v_roast_score INT;
    DECLARE v_fragility_score INT;
    DECLARE v_badge_id VARCHAR(36);

    -- Recuperer les protagonistes du clash concerne
    SELECT roaster_id, victim_id INTO v_roaster_id, v_victim_id 
    FROM clashes WHERE clash_id = NEW.clash_id;

    -- ==========================================
    -- SI LE VOTE EST UN "BURN" (Degats confirmes)
    -- ==========================================
    IF NEW.vote_type = 'BURN' THEN
        
        -- Mise a jour du cache 'count' sur le clash
        UPDATE clashes SET `count` = `count` + 1 WHERE clash_id = NEW.clash_id;
        
        -- Augmentation des scores de reputation
        UPDATE users SET roast_score = roast_score + 1 WHERE user_id = v_roaster_id;
        UPDATE users SET fragility_score = fragility_score + 1 WHERE user_id = v_victim_id;

        -- BADGE : Rotisseur Professionnel
        SET v_roast_score = (SELECT roast_score FROM users WHERE user_id = v_roaster_id);
        IF v_roast_score = 500 THEN
            SET v_badge_id = (SELECT badge_id FROM badges WHERE name = 'Rôtisseur Professionnel' LIMIT 1);
            IF v_badge_id IS NOT NULL THEN
                INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (v_roaster_id, v_badge_id);
            END IF;
        END IF;

        -- BADGE : Eponge a Vannes
        SET v_fragility_score = (SELECT fragility_score FROM users WHERE user_id = v_victim_id);
        IF v_fragility_score = 500 THEN
            SET v_badge_id = (SELECT badge_id FROM badges WHERE name = 'Éponge à Vannes' LIMIT 1);
            IF v_badge_id IS NOT NULL THEN
                INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (v_victim_id, v_badge_id);
            END IF;
        END IF;

    -- ==========================================
    -- SI LE VOTE EST UN "BAND" (Pansement)
    -- ==========================================
    ELSEIF NEW.vote_type = 'BAND' THEN
        
        -- On adoucit la douleur : on reduit la fragilite
        UPDATE users SET fragility_score = GREATEST(0, fragility_score - 1) WHERE user_id = v_victim_id;

        -- BADGE : Platre d'Or
        SET v_badge_id = (SELECT badge_id FROM badges WHERE name = 'Plâtre d''Or' LIMIT 1);
        IF v_badge_id IS NOT NULL THEN
            INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (v_victim_id, v_badge_id);
        END IF;
    END IF;

END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Listage de la structure de déclencheur bullyshit. after_vote_update
DROP TRIGGER IF EXISTS `after_vote_update`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `after_vote_update` AFTER UPDATE ON `damage_meters` FOR EACH ROW BEGIN
    DECLARE v_roaster_id VARCHAR(36);
    DECLARE v_victim_id VARCHAR(36);

    -- On n'agit que si le type de vote a reellement change
    IF OLD.vote_type != NEW.vote_type THEN
    
        SELECT roaster_id, victim_id INTO v_roaster_id, v_victim_id 
        FROM clashes WHERE clash_id = NEW.clash_id;

        -- CAS 1 : Il passe de BAND a BURN (La violence l'emporte)
        IF NEW.vote_type = 'BURN' AND OLD.vote_type = 'BAND' THEN
            UPDATE clashes SET `count` = `count` + 1 WHERE clash_id = NEW.clash_id;
            UPDATE users SET roast_score = roast_score + 1 WHERE user_id = v_roaster_id;
            
            -- On annule le bonus du pansement (+1) ET on ajoute le degat du burn (+1) = +2
            UPDATE users SET fragility_score = fragility_score + 2 WHERE user_id = v_victim_id;

        -- CAS 2 : Il passe de BURN a BAND (La pitie l'emporte)
        ELSEIF NEW.vote_type = 'BAND' AND OLD.vote_type = 'BURN' THEN
            UPDATE clashes SET `count` = GREATEST(0, `count` - 1) WHERE clash_id = NEW.clash_id;
            UPDATE users SET roast_score = GREATEST(0, roast_score - 1) WHERE user_id = v_roaster_id;
            
            -- On annule le degat du burn (-1) ET on applique l'effet du pansement (-1) = -2
            UPDATE users SET fragility_score = GREATEST(0, fragility_score - 2) WHERE user_id = v_victim_id;
        END IF;
        
    END IF;

END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
