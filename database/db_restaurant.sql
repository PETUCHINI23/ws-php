-- ============================================================
-- db_restaurant :: esquema de la base de datos de ComandAS Burger
-- Reconstruido por ingeniería inversa a partir de las consultas SQL
-- de app/services/*.php (el repositorio original no incluía script).
-- Motor: MySQL 8 / MariaDB 10.x
-- ============================================================
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS db_restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_restaurant;

-- Roles: 0 = administrador, 1 = cajero, 2 = cocinero, 3 = cliente, 4 = usuario dado de baja
CREATE TABLE IF NOT EXISTS users (
  idusers       CHAR(36)     NOT NULL PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  password      VARCHAR(255) NOT NULL,
  phone         VARCHAR(20)  NULL,
  rol           TINYINT      NOT NULL DEFAULT 3,
  actual_order  CHAR(36)     NULL
);

CREATE TABLE IF NOT EXISTS category (
  idcategory CHAR(36)    NOT NULL PRIMARY KEY,
  name       VARCHAR(60) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  idproducts          CHAR(36)      NOT NULL PRIMARY KEY,
  name                VARCHAR(100)  NOT NULL,
  price               DECIMAL(10,2) NOT NULL,
  description         VARCHAR(255)  NULL,
  category_idcategory CHAR(36)      NOT NULL,
  active              TINYINT       NOT NULL DEFAULT 1,
  FOREIGN KEY (category_idcategory) REFERENCES category(idcategory)
);

-- extra = 1 se puede agregar como extra (con costo); required = 0 se puede quitar (excepción)
CREATE TABLE IF NOT EXISTS ingredients (
  idingredients CHAR(36)      NOT NULL PRIMARY KEY,
  name          VARCHAR(60)   NOT NULL,
  extra         TINYINT       NOT NULL DEFAULT 0,
  cost          DECIMAL(10,2) NOT NULL DEFAULT 0,
  stock         INT           NOT NULL DEFAULT 0,
  required      TINYINT       NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS products_ingredients (
  id                        CHAR(36) NOT NULL PRIMARY KEY,
  products_idProducts       CHAR(36) NOT NULL,
  ingredients_idingredients CHAR(36) NOT NULL,
  FOREIGN KEY (products_idProducts) REFERENCES products(idproducts),
  FOREIGN KEY (ingredients_idingredients) REFERENCES ingredients(idingredients)
);

-- status: 0 = registrada, 1 = en cocina, 2 = orden lista, 3 = completada, 4 = cancelada
-- origin: 0 = capturada en caja, 1 = creada por el cliente desde su cuenta
CREATE TABLE IF NOT EXISTS `order` (
  idorder       CHAR(36)      NOT NULL PRIMARY KEY,
  date          DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total         DECIMAL(10,2) NOT NULL,
  status        TINYINT       NOT NULL DEFAULT 0,
  origin        TINYINT       NULL,
  comments      VARCHAR(255)  NULL,
  client        VARCHAR(100)  NOT NULL,
  users_idusers CHAR(36)      NOT NULL,
  start_order   DATETIME      NULL,
  finish_order  DATETIME      NULL,
  active        TINYINT       NOT NULL DEFAULT 1,
  FOREIGN KEY (users_idusers) REFERENCES users(idusers)
);

-- order_type: 1 = comer aquí, 0 = para llevar
CREATE TABLE IF NOT EXISTS order_details (
  idorderdetail       CHAR(36)      NOT NULL PRIMARY KEY,
  unit_price          DECIMAL(10,2) NOT NULL,
  order_type          TINYINT       NOT NULL,
  comments            VARCHAR(255)  NULL,
  order_idorder       CHAR(36)      NOT NULL,
  products_idproducts CHAR(36)      NOT NULL,
  FOREIGN KEY (order_idorder) REFERENCES `order`(idorder),
  FOREIGN KEY (products_idproducts) REFERENCES products(idproducts)
);

-- type: 0 = sin el ingrediente (excepción), 1 = ingrediente extra
CREATE TABLE IF NOT EXISTS not_ingredient (
  ingredients_idingredients   CHAR(36) NOT NULL,
  order_details_idorderdetail CHAR(36) NOT NULL,
  type                        TINYINT  NOT NULL,
  FOREIGN KEY (ingredients_idingredients) REFERENCES ingredients(idingredients),
  FOREIGN KEY (order_details_idorderdetail) REFERENCES order_details(idorderdetail)
);
