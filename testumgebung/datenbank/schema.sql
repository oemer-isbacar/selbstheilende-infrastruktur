-- Datenbankschema Webshop Schwarzwald Outdoor GmbH (Testumgebung)
CREATE DATABASE IF NOT EXISTS shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop;

CREATE TABLE IF NOT EXISTS produkte (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(100) NOT NULL,
  kategorie VARCHAR(50)  NOT NULL,
  preis     DECIMAL(8,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS bestellungen (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  zeitpunkt   DATETIME(3)  NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  kunde_name  VARCHAR(100) NOT NULL,
  strasse     VARCHAR(100) NOT NULL,
  plz         CHAR(5)      NOT NULL,
  ort         VARCHAR(60)  NOT NULL,
  email       VARCHAR(120) NOT NULL,
  produkt_id  INT          NOT NULL,
  menge       INT          NOT NULL,
  summe       DECIMAL(10,2) NOT NULL,
  quelle      VARCHAR(20)  NOT NULL DEFAULT 'web',
  FOREIGN KEY (produkt_id) REFERENCES produkte(id)
);

INSERT INTO produkte (name, kategorie, preis) VALUES
 ('Trekkingzelt Hornisgrinde 2',  'Camping',    249.00),
 ('Wanderschuh Mummelsee GTX',    'Schuhe',     179.90),
 ('Rucksack Feldberg 28',         'Rucksäcke',  119.00),
 ('Softshelljacke Kaltenbronn',   'Bekleidung', 139.00),
 ('Schlafsack Wildsee -5',        'Camping',     89.90),
 ('Trinkflasche Nagoldtal 1L',    'Zubehör',     19.90),
 ('Stirnlampe Teinachtal 400',    'Zubehör',     34.50),
 ('Wanderstöcke Merkur Carbon',   'Zubehör',     69.00);
