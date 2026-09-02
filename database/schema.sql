-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema chess
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema chess
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `chess` DEFAULT CHARACTER SET utf8 ;
USE `chess` ;

-- -----------------------------------------------------
-- Table `chess`.`joueurs`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess`.`joueurs` (
  `user_id` INT NOT NULL AUTO_INCREMENT COMMENT 'PK',
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `elo` SMALLINT NOT NULL DEFAULT 1200 COMMENT 'ELO rating',
  `date_creation` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE INDEX `uq_username` (`username` ASC) VISIBLE,
  UNIQUE INDEX `uq_email` (`email` ASC) VISIBLE,
  INDEX `idx_elo` (`elo` ASC) VISIBLE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `chess`.`jeux`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess`.`jeux` (
  `game_id` INT NOT NULL AUTO_INCREMENT COMMENT 'PK',
  `fen` TEXT NULL COMMENT 'PGN',
  `started_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ended_at` DATETIME NULL,
  `joueur_noir_id` INT NOT NULL,
  `joueur_blanc_id` INT NOT NULL,
  PRIMARY KEY (`game_id`, `joueur_noir_id`, `joueur_blanc_id`),
  INDEX `fk_games_joueurs_idx` (`joueur_noir_id` ASC) VISIBLE,
  INDEX `fk_games_joueurs1_idx` (`joueur_blanc_id` ASC) VISIBLE,
  CONSTRAINT `fk_games_joueurs`
    FOREIGN KEY (`joueur_noir_id`)
    REFERENCES `chess`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_games_joueurs1`
    FOREIGN KEY (`joueur_blanc_id`)
    REFERENCES `chess`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `chess`.`historique_elo`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess`.`historique_elo` (
  `idhistorique_elo` INT NOT NULL AUTO_INCREMENT,
  `joueur_id` INT NOT NULL COMMENT 'FK joueurs',
  `elo_avant` SMALLINT NOT NULL COMMENT 'ELO avant la partie',
  `elo_apres` SMALLINT NOT NULL COMMENT 'ELO apres la partie',
  `game_id` INT NULL COMMENT 'FK jeux nullable',
  `date_modification` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idhistorique_elo`),
  INDEX `fk_historique_joueur_idx` (`joueur_id` ASC) VISIBLE,
  INDEX `fk_historique_jeux_idx` (`game_id` ASC) VISIBLE,
  CONSTRAINT `fk_historique_joueur`
    FOREIGN KEY (`joueur_id`)
    REFERENCES `chess`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_historique_jeux`
    FOREIGN KEY (`game_id`)
    REFERENCES `chess`.`jeux` (`game_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `chess`.`amis`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess`.`amis` (
  `idamis` INT NOT NULL,
  `joueur_id` INT NOT NULL COMMENT 'initiateur ami',
  `ami_id` INT NOT NULL COMMENT 'destinataire ami',
  `statut` VARCHAR(20) NOT NULL DEFAULT en_attente,
  `date_demande` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idamis`),
  INDEX `fk_amis_joueur_idx` (`joueur_id` ASC) VISIBLE,
  INDEX `fk_amis_ami_idx` (`ami_id` ASC) VISIBLE,
  CONSTRAINT `fk_amis_joueur`
    FOREIGN KEY (`joueur_id`)
    REFERENCES `chess`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_amis_ami`
    FOREIGN KEY (`ami_id`)
    REFERENCES `chess`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `chess`.`favoris`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess`.`favoris` (
  `favori_id` INT NOT NULL AUTO_INCREMENT COMMENT 'PK',
  `joueur_id` INT NOT NULL,
  `game_id` INT NOT NULL,
  `note` TEXT NULL,
  `date_ajout` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`favori_id`),
  INDEX `fk_favoris_joueur_idx` (`joueur_id` ASC) VISIBLE,
  INDEX `fk_favoris_jeux_idx` (`game_id` ASC) VISIBLE,
  CONSTRAINT `fk_favoris_joueur`
    FOREIGN KEY (`joueur_id`)
    REFERENCES `chess`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_favoris_jeux`
    FOREIGN KEY (`game_id`)
    REFERENCES `chess`.`jeux` (`game_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- Population
INSERT INTO `chess`.`joueurs` (`username`, `email`, `password`, `elo`, `date_creation`) VALUES
  ('MagnusFan21', 'magnusfan21@example.com', '123', 2150, '2025-01-15 18:32:00'),
  ('QueenGambit88', 'queengambit88@example.com', '123', 1980, '2025-02-03 09:14:00'),
  ('RookRider', 'rookrider@example.com', '123', 1450, '2025-02-20 21:05:00'),
  ('PawnStormer', 'pawnstormer@example.com', '123',  900, '2025-03-05 12:47:00'),
  ('KnightOwl77', 'knightowl77@example.com', '123', 1620, '2025-03-18 08:22:00'),
  ('BishopBlitz', 'bishopblitz@example.com', '123', 2200, '2025-04-02 19:58:00'),
  ('CaroKannKid', 'carokannkid@example.com', '123', 1100, '2025-04-22 15:36:00'),
  ('SicilianSam', 'siciliansam@example.com', '123', 1750, '2025-05-10 10:11:00'),
  ('EnPassantEva', 'enpassanteva@example.com', '123', 1300, '2025-06-01 22:40:00'),
  ('CastleKing99', 'castleking99@example.com', '123',  800, '2025-06-19 07:53:00'),
  ('StalemateSue', 'stalematesue@example.com', '123', 1850, '2025-07-08 16:27:00'),
  ('ZugzwangZoe', 'zugzwangzoe@example.com', '123', 1550, '2025-07-25 13:09:00');


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
