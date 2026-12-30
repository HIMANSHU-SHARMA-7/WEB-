-- Import once (phpMyAdmin > Import, or: mysql -u root -p < database.sql)
CREATE DATABASE IF NOT EXISTS gcet_college CHARACTER SET utf8mb4;
USE gcet_college;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL DEFAULT '',
    branch VARCHAR(50) NOT NULL,
    semester VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS admissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    roll_number VARCHAR(20) NOT NULL UNIQUE,
    dob DATE NOT NULL,
    email VARCHAR(150) NOT NULL,
    mobile VARCHAR(10) NOT NULL,
    course VARCHAR(10) NOT NULL,
    address VARCHAR(500) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Demo accounts (change these passwords before real use)
INSERT IGNORE INTO students (roll_no,name,email,branch,semester,password)
VALUES ('2512030','Himanshu Sharma','','CSE','3rd','$2y$10$UeWqmWWN2iUqRDCRIMUvwOM3aNP0ibuy9U1rq9OkUHuUgq6i0Et4i');
INSERT IGNORE INTO admins (username,password) VALUES ('admin','$2y$10$m19ZpW19OxovZoWCTkP.bOkigqzoig9ac0dH2bkDjxCsZopbsTfqS');
