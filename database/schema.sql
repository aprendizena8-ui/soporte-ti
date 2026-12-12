CREATE DATABASE IF NOT EXISTS soporte_ti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE soporte_ti;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS ticket_historial;
DROP TABLE IF EXISTS tickets;
DROP TABLE IF EXISTS consecutivos_ticket;
DROP TABLE IF EXISTS tecnicos;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS categorias;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE categorias (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(20) NOT NULL UNIQUE,
  nombre VARCHAR(100) NOT NULL,
  cargo VARCHAR(100) NOT NULL,
  area VARCHAR(100) NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE tecnicos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE consecutivos_ticket (
  anio SMALLINT UNSIGNED PRIMARY KEY,
  ultimo INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  numero CHAR(14) NOT NULL UNIQUE,
  usuario_id INT NOT NULL,
  categoria_id TINYINT UNSIGNED NOT NULL,
  tecnico_id INT NOT NULL,
  descripcion VARCHAR(1000) NOT NULL,
  prioridad ENUM('Alta','Media','Baja') NOT NULL,
  estado ENUM('ABIERTO','EN CURSO','CERRADO') NOT NULL DEFAULT 'ABIERTO',
  solucion TEXT NULL,
  creado_en DATETIME NOT NULL,
  vence_en DATETIME NOT NULL,
  cerrado_en DATETIME NULL,
  CONSTRAINT fk_t_usuario   FOREIGN KEY (usuario_id)   REFERENCES usuarios(id),
  CONSTRAINT fk_t_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id),
  CONSTRAINT fk_t_tecnico   FOREIGN KEY (tecnico_id)   REFERENCES tecnicos(id),
  INDEX idx_estado (estado),
  INDEX idx_prioridad (prioridad),
  INDEX idx_tecnico_estado (tecnico_id, estado),
  INDEX idx_creado (creado_en),
  INDEX idx_vence (vence_en)
) ENGINE=InnoDB;

CREATE TABLE ticket_historial (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  estado_anterior ENUM('ABIERTO','EN CURSO','CERRADO') NULL,
  estado_nuevo ENUM('ABIERTO','EN CURSO','CERRADO') NOT NULL,
  tecnico_anterior_id INT NULL,
  tecnico_nuevo_id INT NULL,
  observacion VARCHAR(500) NULL,
  creado_en DATETIME NOT NULL,
  CONSTRAINT fk_h_ticket  FOREIGN KEY (ticket_id)           REFERENCES tickets(id),
  CONSTRAINT fk_h_tec_ant FOREIGN KEY (tecnico_anterior_id) REFERENCES tecnicos(id),
  CONSTRAINT fk_h_tec_nue FOREIGN KEY (tecnico_nuevo_id)    REFERENCES tecnicos(id),
  INDEX idx_hist_ticket (ticket_id, creado_en)
) ENGINE=InnoDB;