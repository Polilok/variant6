CREATE DATABASE IF NOT EXISTS variant_06 CHARACTER SET utf8mb4;
USE variant_06;
CREATE TABLE books(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(120) NOT NULL,content TEXT NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,genre VARCHAR(20) NOT NULL);
CREATE TABLE contacts(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(190) NOT NULL,address VARCHAR(255) NOT NULL,working_hours VARCHAR(100) NOT NULL);
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role VARCHAR(20) NOT NULL DEFAULT 'user');
INSERT INTO books(title,content,genre) VALUES
('Капитанская дочка','Произведение Пушкина из учебного каталога библиотеки.','Роман'),
('Отцы и дети','Произведение Тургенева из учебного каталога библиотеки.','Роман'),
('Обломов','Произведение Гончарова из учебного каталога библиотеки.','Роман'),
('Война и мир','Произведение Толстого из учебного каталога библиотеки.','Роман'),
('Преступление и наказание','Произведение Достоевского из учебного каталога библиотеки.','Роман'),
('Муму','Произведение Тургенева из учебного каталога библиотеки.','Рассказ'),
('Хамелеон','Произведение Чехова из учебного каталога библиотеки.','Рассказ'),
('Толстый и тонкий','Произведение Чехова из учебного каталога библиотеки.','Рассказ'),
('После бала','Произведение Толстого из учебного каталога библиотеки.','Рассказ'),
('Медный всадник','Произведение Пушкина из учебного каталога библиотеки.','Поэзия'),
('Мцыри','Произведение Лермонтова из учебного каталога библиотеки.','Поэзия'),
('Василий Тёркин','Произведение Твардовского из учебного каталога библиотеки.','Поэзия');
INSERT INTO contacts(name,email,address,working_hours) VALUES('Оргкомитет','org@example.com','Корпус 1, каб. 101','Пн–Пт 09:00–17:00'),('Техподдержка','help@example.com','Корпус 2, каб. 205','Пн–Пт 10:00–16:00');
