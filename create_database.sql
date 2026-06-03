-- Create database
CREATE DATABASE IF NOT EXISTS if0_41660249_job_portal
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE if0_41660249_job_portal;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  otp VARCHAR(10) DEFAULT NULL,
  otp_expiry DATETIME DEFAULT NULL,
  views INT NOT NULL DEFAULT 0,
  education VARCHAR(255) DEFAULT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Jobs table (FULL version as per your requirement)
CREATE TABLE IF NOT EXISTS jobs (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(150) NOT NULL,
  company VARCHAR(150) NOT NULL,
  description TEXT,
  location VARCHAR(150),
  salary VARCHAR(50),
  contact_email VARCHAR(150),
  phone VARCHAR(20),
  address VARCHAR(255),
  job_type VARCHAR(50),
  experience VARCHAR(100),
  requirements TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Applications table
CREATE TABLE IF NOT EXISTS applications (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  job_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  name VARCHAR(150),
  email VARCHAR(150),
  status VARCHAR(50) DEFAULT 'pending',
  interview_date DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),

  INDEX (job_id),
  INDEX (user_id),

  CONSTRAINT fk_app_job FOREIGN KEY (job_id)
    REFERENCES jobs(id) ON DELETE CASCADE,

  CONSTRAINT fk_app_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact table
CREATE TABLE IF NOT EXISTS contact (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150),
  email VARCHAR(150),
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed jobs (ONLY this block is valid insert data)
INSERT INTO jobs (title, company, description, location, salary) VALUES
('Software Engineer', 'TechWorks Solutions', 'Develop web applications and backend APIs for clients across industries.', 'India', '₹12,00,000'),
('Frontend Developer', 'BrightBridge Innovations', 'Build responsive user interfaces with HTML, CSS, and JavaScript.', 'India', '₹9,50,000'),
('Backend Developer', 'Nexa Digital', 'Design and maintain server-side systems using PHP and MySQL.', 'India', '₹11,00,000'),
('Full Stack Developer', 'PixelForge Labs', 'Work across frontend and backend to deliver complete web solutions.', 'India', '₹14,00,000');




