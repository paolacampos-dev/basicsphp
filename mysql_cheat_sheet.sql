-- LOGIN
mysql -u root -p

-- SHOW USERS
SELECT user, host FROM mysql.user;

-- CREATE USER
CREATE USER 'root(or Xuser)'@'localhost' IDENTIFIED BY 'password';

-- GIVE PRIVILEGES
GRANT ALL PRIVILEGES ON *.* TO 'Xuser'@'localhost';
FLUSH PRIVILEGES;

-- SHOW DATABASES
SHOW DATABASES;

-- CREATE DATABASE
CREATE DATABASE shop;

-- DELETE DATABASE
DROP DATABASE shop;

-- SELECT DATABASE
USE shop;

-- SHOW TABLES
SHOW TABLES;

-- CREATE TABLE
CREATE TABLE users (
    id INT AUTO_INCREMENT,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    location VARCHAR(100),
    dept VARCHAR(100),
    is_admin TINYINT(1),
    register_date DATETIME,
    PRIMARY KEY (id)
);

-- DELETE TABLE
DROP TABLE users;

-- INSERT ONE ROW
INSERT INTO users (first_name, last_name, email, password, location, dept, is_admin)
VALUES ('Paola', 'Campos', 'paola@email.com', '123456', 'Ipswich', 'IT', 1);

-- INSERT MULTIPLE ROWS
INSERT INTO users (first_name, last_name, email, password, location, dept, is_admin)
VALUES
('John', 'Doe', 'john@email.com', '123456', 'London', 'IT', 0),
('Sara', 'Smith', 'sara@email.com', '123456', 'Madrid', 'HR', 0);

-- SELECT ALL
SELECT * FROM users;

-- SELECT SPECIFIC COLUMNS
SELECT first_name, email FROM users;

-- WHERE
SELECT * FROM users WHERE location = 'London';

-- LIKE
SELECT * FROM users WHERE email LIKE '%gmail.com';

-- ORDER BY
SELECT * FROM users ORDER BY last_name ASC;
SELECT * FROM users ORDER BY last_name DESC;

-- UPDATE
UPDATE users
SET location = 'Spain'
WHERE id = 1;

-- DELETE ROW
DELETE FROM users WHERE id = 1;

-- COUNT
SELECT COUNT(*) FROM users;

-- GROUP BY
SELECT location, COUNT(*) 
FROM users
GROUP BY location;

-- CREATE TABLE WITH FOREIGN KEY
CREATE TABLE posts (
    id INT AUTO_INCREMENT,
    user_id INT,
    title VARCHAR(100),
    body TEXT,
    publish_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- INNER JOIN
SELECT users.first_name, users.last_name, posts.title
FROM users
INNER JOIN posts
ON users.id = posts.user_id;

-- LEFT JOIN
SELECT users.first_name, users.last_name, posts.title
FROM users
LEFT JOIN posts
ON users.id = posts.user_id;