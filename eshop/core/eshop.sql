
CREATE DATABASE IF NOT EXISTS eshop
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE eshop;

CREATE TABLE IF NOT EXISTS catalog (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  title   VARCHAR(255) NOT NULL,
  author  VARCHAR(255) NOT NULL,
  price   DECIMAL(10,2) NOT NULL,
  pubyear INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(50) NOT NULL UNIQUE,
  customer VARCHAR(255) NOT NULL,
  email    VARCHAR(255) NOT NULL,
  phone    VARCHAR(50)  NOT NULL,
  address  VARCHAR(500) NOT NULL,
  created  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ordered_items (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(50) NOT NULL,
  item_id  INT NOT NULL,
  quantity INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  login    VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email    VARCHAR(255) NOT NULL,
  created  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

DELIMITER $$

DROP PROCEDURE IF EXISTS spAddItemToCatalog$$
CREATE PROCEDURE spAddItemToCatalog(
  IN p_title   VARCHAR(255),
  IN p_author  VARCHAR(255),
  IN p_price   DECIMAL(10,2),
  IN p_pubyear INT
)
BEGIN
  INSERT INTO catalog (title, author, price, pubyear)
  VALUES (p_title, p_author, p_price, p_pubyear);
END$$

DROP PROCEDURE IF EXISTS spGetCatalog$$
CREATE PROCEDURE spGetCatalog()
BEGIN
  SELECT id, title, author, price, pubyear FROM catalog;
END$$

DROP PROCEDURE IF EXISTS spGetItemsForBasket$$
CREATE PROCEDURE spGetItemsForBasket(IN p_ids TEXT)
BEGIN
  SELECT id, title, author, price, pubyear
  FROM catalog
  WHERE FIND_IN_SET(id, p_ids) > 0;
END$$

DROP PROCEDURE IF EXISTS spSaveOrder$$
CREATE PROCEDURE spSaveOrder(
  IN p_order_id VARCHAR(50),
  IN p_customer VARCHAR(255),
  IN p_email    VARCHAR(255),
  IN p_phone    VARCHAR(50),
  IN p_address  VARCHAR(500)
)
BEGIN
  INSERT INTO orders (order_id, customer, email, phone, address, created)
  VALUES (p_order_id, p_customer, p_email, p_phone, p_address, NOW());
END$$

DROP PROCEDURE IF EXISTS spSaveOrderedItems$$
CREATE PROCEDURE spSaveOrderedItems(
  IN p_order_id VARCHAR(50),
  IN p_item_id  INT,
  IN p_quantity INT
)
BEGIN
  INSERT INTO ordered_items (order_id, item_id, quantity)
  VALUES (p_order_id, p_item_id, p_quantity);
END$$

DROP PROCEDURE IF EXISTS spGetOrders$$
CREATE PROCEDURE spGetOrders()
BEGIN
  SELECT id, order_id, customer, email, phone, address, created
  FROM orders
  ORDER BY created DESC;
END$$

DROP PROCEDURE IF EXISTS spGetOrderedItems$$
CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(50))
BEGIN
  SELECT c.id, c.title, c.author, c.price, c.pubyear, oi.quantity
  FROM ordered_items oi
  JOIN catalog c ON c.id = oi.item_id
  WHERE oi.order_id = p_order_id;
END$$

DROP PROCEDURE IF EXISTS spSaveAdmin$$
CREATE PROCEDURE spSaveAdmin(
  IN p_login    VARCHAR(100),
  IN p_password VARCHAR(255),
  IN p_email    VARCHAR(255)
)
BEGIN
  INSERT INTO admins (login, password, email, created)
  VALUES (p_login, p_password, p_email, NOW());
END$$

DROP PROCEDURE IF EXISTS spGetAdmin$$
CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(100))
BEGIN
  SELECT id, login, password, email, created
  FROM admins
  WHERE login = p_login;
END$$

DELIMITER ;
