CREATE DATABASE IF NOT EXISTS stajtakipdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE stajtakipdb;

DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS companies;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  username VARCHAR(80) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','company','admin') NOT NULL DEFAULT 'student',
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE companies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  company_name VARCHAR(255) NOT NULL,
  field VARCHAR(150) DEFAULT NULL,
  location VARCHAR(150) DEFAULT NULL,
  description TEXT DEFAULT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_companies_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  username VARCHAR(100) DEFAULT NULL,
  fullname VARCHAR(150) DEFAULT NULL,
  email VARCHAR(150) DEFAULT NULL,
  company_id INT NOT NULL,
  company_name VARCHAR(150) DEFAULT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  identity_no VARCHAR(60) DEFAULT NULL,
  city VARCHAR(100) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  university VARCHAR(180) DEFAULT NULL,
  department VARCHAR(180) DEFAULT NULL,
  class_year VARCHAR(40) DEFAULT NULL,
  internship_type VARCHAR(60) DEFAULT NULL,
  internship_start DATE DEFAULT NULL,
  internship_end DATE DEFAULT NULL,
  cv_path VARCHAR(255) DEFAULT NULL,
  notes TEXT DEFAULT NULL,
  status ENUM('Beklemede','Kabul Edildi','Reddedildi') DEFAULT 'Beklemede',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_student_company (user_id, company_id),
  CONSTRAINT fk_app_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_app_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (fullname, email, username, password, role, status) VALUES
('Admin User', 'admin@stajpusulasi.com', 'admin', '$2y$12$mix1J7QxFLtYabFhfU8OU./EwkbZbVJX/ZeqKWlTd2d8i7YBUamTq', 'admin', 'approved');

INSERT INTO companies (company_name, field, location, description, status) VALUES
('Sağlık Bilişim Teknolojileri', 'Sağlık Yazılımı', 'İstanbul', 'Hastane ve klinik yazılımları geliştirir, stajyerler sağlık verisi yönetimini öğrenir.', 'approved'),
('Teknovizyon Yazılım', 'Web ve Mobil Geliştirme', 'Ankara', 'Modern uygulamalar geliştirir, React ve Flutter konusunda staj imkanı sunar.', 'approved'),
('VeriSoft', 'Büyük Veri ve Yapay Zeka', 'İzmir', 'Büyük veri işleme ve makine öğrenmesi alanında staj programları sunar.', 'approved');
