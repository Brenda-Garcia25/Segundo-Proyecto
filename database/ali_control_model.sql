-- MySQL Forward Engineering – ALI_CONTROL 
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema ali_control
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `ali_control` DEFAULT CHARACTER SET utf8;
USE `ali_control`;

-- -----------------------------------------------------
-- Table `usuarios`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `usuario_id`           INT UNSIGNED       NOT NULL AUTO_INCREMENT,
  `nombre_usuario`       VARCHAR(50)        NOT NULL,
  `correo`               VARCHAR(100)       NOT NULL,
  `rol`                  ENUM('Administrador','Owner','Designer') NOT NULL,
  `fecha_registro`       DATE               NOT NULL,
  `longitud_password`    INT UNSIGNED       NOT NULL,
  UNIQUE INDEX `nombre_usuario_UNIQUE` (`nombre_usuario` ASC),
  UNIQUE INDEX `correo_UNIQUE`          (`correo` ASC),
  PRIMARY KEY (`usuario_id`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `productos`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `productos`;
CREATE TABLE IF NOT EXISTS `productos` (
  `producto_id`  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre`       VARCHAR(100) NOT NULL,
  `tipo`         VARCHAR(50)  NOT NULL,
  `stock_minimo` INT UNSIGNED NOT NULL,
  `stock_maximo` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`producto_id`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `lotes`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `lotes`;
CREATE TABLE IF NOT EXISTS `lotes` (
  `lote_id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `producto_id`     INT UNSIGNED NOT NULL,
  `fecha_ingreso`   DATE         NOT NULL,
  `fecha_caducidad` DATE         NOT NULL,
  `cantidad_inicial`INT UNSIGNED NOT NULL,
  `estado`          ENUM('disponible','bloqueado','no_disponible') NOT NULL,
  INDEX `fk_lotes_producto_idx` (`producto_id` ASC),
  CONSTRAINT `fk_lotes_producto`
    FOREIGN KEY (`producto_id`)
    REFERENCES `productos` (`producto_id`)
    ON DELETE RESTRICT
    ON UPDATE NO ACTION,
  PRIMARY KEY (`lote_id`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `movimientos_inventario`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `movimientos_inventario`;
CREATE TABLE IF NOT EXISTS `movimientos_inventario` (
  `mov_id`      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lote_id`     INT UNSIGNED NOT NULL,
  `usuario_id`  INT UNSIGNED NOT NULL,
  `tipo_mov`    ENUM('ingreso','salida','ajuste') NOT NULL,
  `cantidad`    INT UNSIGNED NOT NULL,
  `motivo`      VARCHAR(255) NULL,
  `fecha_mov`   DATETIME     NOT NULL,
  INDEX `fk_movinv_lote_idx`    (`lote_id` ASC),
  INDEX `fk_movinv_usuario_idx` (`usuario_id` ASC),
  CONSTRAINT `fk_movinv_lote`
    FOREIGN KEY (`lote_id`)
    REFERENCES `lotes` (`lote_id`)
    ON DELETE RESTRICT
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_movinv_usuario`
    FOREIGN KEY (`usuario_id`)
    REFERENCES `usuarios` (`usuario_id`)
    ON DELETE RESTRICT
    ON UPDATE NO ACTION,
  PRIMARY KEY (`mov_id`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `registro_temperatura`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `registro_temperatura`;
CREATE TABLE IF NOT EXISTS `registro_temperatura` (
  `temp_id`        INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `lote_id`        INT UNSIGNED  NOT NULL,
  `usuario_id`     INT UNSIGNED  NOT NULL,
  `temperatura`    DECIMAL(4,2)  NOT NULL,
  `tipo_medicion`  ENUM('MANUAL')NOT NULL,
  `fecha_medicion` DATETIME      NOT NULL,
  INDEX `fk_regtemp_lote_idx`    (`lote_id` ASC),
  INDEX `fk_regtemp_usuario_idx` (`usuario_id` ASC),
  CONSTRAINT `fk_regtemp_lote`
    FOREIGN KEY (`lote_id`)
    REFERENCES `lotes` (`lote_id`)
    ON DELETE RESTRICT
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_regtemp_usuario`
    FOREIGN KEY (`usuario_id`)
    REFERENCES `usuarios` (`usuario_id`)
    ON DELETE RESTRICT
    ON UPDATE NO ACTION,
  PRIMARY KEY (`temp_id`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `alertas`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `alertas`;
CREATE TABLE IF NOT EXISTS `alertas` (
  `alerta_id`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo_alerta`   ENUM('stock','caducidad','temperatura') NOT NULL,
  `lote_id`       INT UNSIGNED NULL,
  `producto_id`   INT UNSIGNED NULL,
  `fecha_alerta`  DATETIME NOT NULL,
  `leida`         TINYINT  NOT NULL,
  INDEX `fk_alertas_lote_idx`     (`lote_id` ASC),
  INDEX `fk_alertas_producto_idx` (`producto_id` ASC),
  CONSTRAINT `fk_alertas_lote`
    FOREIGN KEY (`lote_id`)
    REFERENCES `lotes` (`lote_id`)
    ON DELETE RESTRICT
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_alertas_producto`
    FOREIGN KEY (`producto_id`)
    REFERENCES `productos` (`producto_id`)
    ON DELETE RESTRICT
    ON UPDATE NO ACTION,
  PRIMARY KEY (`alerta_id`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `sugerencias_pedido`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `sugerencias_pedido`;
CREATE TABLE IF NOT EXISTS `sugerencias_pedido` (
  `sug_id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `producto_id`       INT UNSIGNED NOT NULL,
  `cantidad_sugerida` INT UNSIGNED NOT NULL,
  `fecha_generada`    DATE         NOT NULL,
  INDEX `fk_sugpedido_producto_idx` (`producto_id` ASC),
  CONSTRAINT `fk_sugpedido_producto`
    FOREIGN KEY (`producto_id`)
    REFERENCES `productos` (`producto_id`)
    ON DELETE RESTRICT
    ON UPDATE NO ACTION,
  PRIMARY KEY (`sug_id`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `ordenes_compra`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `ordenes_compra`;
CREATE TABLE IF NOT EXISTS `ordenes_compra` (
  `orden_id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sug_id`             INT UNSIGNED NOT NULL,
  `usuario_id`         INT UNSIGNED NOT NULL,
  `cantidad_confirmada`INT UNSIGNED NOT NULL,
  `fecha_confirmacion` DATETIME     NULL,
  INDEX `fk_orden_sugerencia_idx` (`sug_id` ASC),
  INDEX `fk_orden_usuario_idx`    (`usuario_id` ASC),
  CONSTRAINT `fk_orden_sugerencia`
    FOREIGN KEY (`sug_id`)
    REFERENCES `sugerencias_pedido` (`sug_id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_orden_usuario`
    FOREIGN KEY (`usuario_id`)
    REFERENCES `usuarios` (`usuario_id`)
    ON DELETE RESTRICT
    ON UPDATE NO ACTION,
  PRIMARY KEY (`orden_id`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Restaurar parámetros originales
-- -----------------------------------------------------
SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;