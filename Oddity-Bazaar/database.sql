CREATE DATABASE oddity;

USE oddity;


CREATE TABLE users(

id INT AUTO_INCREMENT PRIMARY KEY,

username VARCHAR(50),

email VARCHAR(100),

password VARCHAR(255),

role VARCHAR(20) DEFAULT 'user'

);



CREATE TABLE products(

id INT AUTO_INCREMENT PRIMARY KEY,

name VARCHAR(100),

category VARCHAR(50),

price FLOAT,

quantity INT

);



INSERT INTO users
(username,email,password,role)

VALUES

('admin',
'admin@gmail.com',
'1234',
'admin');



INSERT INTO products
(name,category,price,quantity)

VALUES

('Bugatti Chiron',
'Car',
3000000,
5),

('Luxury Watch',
'Accessory',
5000,
10);