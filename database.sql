CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY, 
name VARCHAR(50), 
email VARCHAR(100) UNIQUE, 
password VARCHAR(255)
);

CREATE TABLE products(
id INT AUTO_INCREMENT PRIMARY KEY, 
name VARCHAR(100), 
price DECIMAL(10,2), 
image VARCHAR(255)
);

CREATE TABLE cart(
id INT AUTO_INCREMENT PRIMARY KEY, 
user_id INT, 
product_id INT, 
qty INT
);

INSERT INTO products VALUES
(1,'T-Shirt',499,'tshirt.jpg'), 
(2,'Jeans',999,'jeans.jpg'),
(3,'Shoes',1299,'shoes.jpg');
