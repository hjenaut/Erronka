-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema pakag_db
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema pakag_db
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `pakag_db` DEFAULT CHARACTER SET utf8 ;
USE `pakag_db` ;

-- -----------------------------------------------------
-- Table `pakag_db`.`Bezeroa`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `pakag_db`.`Bezeroa` ;

CREATE TABLE IF NOT EXISTS `pakag_db`.`Bezeroa` (
  `ID_Be` INT NOT NULL AUTO_INCREMENT,
  `izena` VARCHAR(30) NOT NULL,
  `abizena` VARCHAR(45) NOT NULL,
  `telefonoa` VARCHAR(12) NOT NULL,
  `herria` VARCHAR(45) NOT NULL,
  PRIMARY KEY (`ID_Be`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `pakag_db`.`Banatzailea`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `pakag_db`.`Banatzailea` ;

CREATE TABLE IF NOT EXISTS `pakag_db`.`Banatzailea` (
  `ID_Ba` TINYINT NOT NULL AUTO_INCREMENT,
  `izena` VARCHAR(30) NOT NULL,
  `abizena` VARCHAR(45) NULL,
  `nan` CHAR(9) NOT NULL,
  PRIMARY KEY (`ID_Ba`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `pakag_db`.`Entrega`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `pakag_db`.`Entrega` ;

CREATE TABLE IF NOT EXISTS `pakag_db`.`Entrega` (
  `ID_E` INT NOT NULL AUTO_INCREMENT,
  `entrega_data` DATE NOT NULL,
  `egoera` VARCHAR(30) NOT NULL,
  `mezua` VARCHAR(100) NULL,
  `Banatzailea_ID_Ba` TINYINT NULL,
  PRIMARY KEY (`ID_E`),
  INDEX `fk_Entrega_Banatzailea1_idx` (`Banatzailea_ID_Ba` ASC) VISIBLE,
  CONSTRAINT `fk_Entrega_Banatzailea1`
    FOREIGN KEY (`Banatzailea_ID_Ba`)
    REFERENCES `pakag_db`.`Banatzailea` (`ID_Ba`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `pakag_db`.`Paketea`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `pakag_db`.`Paketea` ;

CREATE TABLE IF NOT EXISTS `pakag_db`.`Paketea` (
  `ID_P` INT NOT NULL AUTO_INCREMENT,
  `pisua` VARCHAR(20) NOT NULL,
  `edukia` VARCHAR(45) NOT NULL,
  `herria` VARCHAR(45) NULL,
  `helbidea` VARCHAR(45) NULL,
  `sarrera_data` DATE NOT NULL,
  `Bezeroa_ID_Be` INT NULL,
  `Entrega_ID_E` INT NULL,
  PRIMARY KEY (`ID_P`),
  INDEX `fk_Paketea_Bezeroa1_idx` (`Bezeroa_ID_Be` ASC) VISIBLE,
  INDEX `fk_Paketea_Entrega1_idx` (`Entrega_ID_E` ASC) VISIBLE,
  UNIQUE INDEX `Entrega_ID_E_UNIQUE` (`Entrega_ID_E` ASC) VISIBLE,
  CONSTRAINT `fk_Paketea_Bezeroa1`
    FOREIGN KEY (`Bezeroa_ID_Be`)
    REFERENCES `pakag_db`.`Bezeroa` (`ID_Be`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Paketea_Entrega1`
    FOREIGN KEY (`Entrega_ID_E`)
    REFERENCES `pakag_db`.`Entrega` (`ID_E`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `pakag_db`.`Kontua`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `pakag_db`.`Kontua` ;

CREATE TABLE IF NOT EXISTS `pakag_db`.`Kontua` (
  `ID_K` TINYINT NOT NULL AUTO_INCREMENT,
  `erabiltzailea` VARCHAR(40) NOT NULL,
  `pasahitza` VARCHAR(20) NOT NULL,
  `Banatzailea_ID_Ba` TINYINT NOT NULL,
  PRIMARY KEY (`ID_K`),
  INDEX `fk_Kontua_Banatzailea1_idx` (`Banatzailea_ID_Ba` ASC) VISIBLE,
  UNIQUE INDEX `Banatzailea_ID_Ba_UNIQUE` (`Banatzailea_ID_Ba` ASC) VISIBLE,
  CONSTRAINT `fk_Kontua_Banatzailea1`
    FOREIGN KEY (`Banatzailea_ID_Ba`)
    REFERENCES `pakag_db`.`Banatzailea` (`ID_Ba`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `pakag_db`.`traza`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `pakag_db`.`traza` ;

CREATE TABLE IF NOT EXISTS `pakag_db`.`traza` (
  `ID_T` INT NOT NULL AUTO_INCREMENT,
  `data_ordua` DATETIME NOT NULL,
  `ekintza` VARCHAR(50) NOT NULL,
  `deskribapena` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`ID_T`))
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
