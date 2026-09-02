-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema chess_tournament
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema chess_tournament
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `chess_tournament` DEFAULT CHARACTER SET utf8 ;
USE `chess_tournament` ;

-- -----------------------------------------------------
-- Table `chess_tournament`.`joueurs`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess_tournament`.`joueurs` (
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
-- Table `chess_tournament`.`jeux`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess_tournament`.`jeux` (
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
    REFERENCES `chess_tournament`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_games_joueurs1`
    FOREIGN KEY (`joueur_blanc_id`)
    REFERENCES `chess_tournament`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `chess_tournament`.`historique_elo`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess_tournament`.`historique_elo` (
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
    REFERENCES `chess_tournament`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_historique_jeux`
    FOREIGN KEY (`game_id`)
    REFERENCES `chess_tournament`.`jeux` (`game_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `chess_tournament`.`amis`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess_tournament`.`amis` (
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
    REFERENCES `chess_tournament`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_amis_ami`
    FOREIGN KEY (`ami_id`)
    REFERENCES `chess_tournament`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `chess_tournament`.`favoris`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `chess_tournament`.`favoris` (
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
    REFERENCES `chess_tournament`.`joueurs` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_favoris_jeux`
    FOREIGN KEY (`game_id`)
    REFERENCES `chess_tournament`.`jeux` (`game_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
