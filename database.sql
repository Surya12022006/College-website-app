-- MySQL script for College Website
DROP DATABASE IF EXISTS college_website;
CREATE DATABASE college_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE college_website;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password) VALUES
('admin', 'admin123');

CREATE TABLE notices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO notices (title, content) VALUES
('Admission Open for 2026', 'Registration for 2026 batch is now open. Apply before June 30.'),
('Mid-term Exams', 'Mid-term exams will start from May 10. Check subject-wise rooms and schedule.');

CREATE TABLE admissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  course VARCHAR(100) NOT NULL,
  message TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE faculty (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  department VARCHAR(80) NOT NULL,
  designation VARCHAR(100) NOT NULL,
  image VARCHAR(255) DEFAULT 'assets/images/faculty-placeholder.jpg'
);

INSERT INTO faculty (name, department, designation, image) VALUES
('Dr. Anil Kumar', 'CSE', 'Professor', 'assets/images/faculty1.jpg'),
('Dr. Meera Patil', 'ECE', 'Associate Professor', 'assets/images/faculty2.jpg'),
('Dr. Rajesh Singh', 'MECH', 'Assistant Professor', 'assets/images/faculty3.jpg'),
('Dr. Sangeeta Rao', 'CIVIL', 'Professor', 'assets/images/faculty4.jpg');

-- Sample data for admissions (empty by default)
