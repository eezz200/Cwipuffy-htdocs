CREATE DATABASE cwipuffy;
USE cwipuffy;

CREATE TABLE cust(
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(50) NOT NULL,
pesanan VARCHAR(100) NOT NULL,
alamat VARCHAR(150) NOT NULL,
req VARCHAR(100) NULL,
jumlah INT NOT NULL
);

ALTER TABLE cust ADD total INT NOT NULL AFTER jumlah;
DROP DATABASE cwipuffy;


INSERT INTO cust (nama, pesanan, alamat, req) VALUES ('nairfy', 'double choco soft cake', 'bandung', 'extra oreo');
UPDATE cust SET nama = 'vani', alamat = 'gubeng' WHERE id = 2;
DELETE FROM cust WHERE id = 3;

SELECT * FROM cust WHERE pesanan = 'strawberry cake';
SELECT * FROM cust ORDER BY nama DESC;
SELECT COUNT(req) FROM cust;
SELECT nama, MIN(jumlah) FROM cust GROUP BY jumlah;

SELECT cust.nama, cust.pesanan, cust.alamat, cust.jumlah, menu.harga, (cust.jumlah * menu.harga) AS total FROM cust 
INNER JOIN menu ON cust.pesanan = menu.dessert;
SELECT cust.nama, cust.pesanan, cust.alamat, cust.jumlah, menu.harga, (cust.jumlah * menu.harga) AS total FROM cust
LEFT JOIN menu ON cust.pesanan = menu.dessert;

SELECT * FROM cust;

CREATE TABLE menu(
id INT AUTO_INCREMENT PRIMARY KEY,
dessert VARCHAR(150) NOT NULL,
harga INT NOT NULL
);

INSERT INTO menu (dessert, harga) VALUES ('soft cookies n cream', '25000');
SELECT * FROM menu;




