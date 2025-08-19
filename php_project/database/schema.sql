-- Create database (if not exists)
CREATE DATABASE IF NOT EXISTS placement_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE placement_management;

-- Users
CREATE TABLE IF NOT EXISTS users (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(100) NOT NULL,
	email VARCHAR(150) NOT NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	role ENUM('student','company','admin') NOT NULL DEFAULT 'student',
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Jobs
CREATE TABLE IF NOT EXISTS jobs (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	company_id INT UNSIGNED NOT NULL,
	title VARCHAR(150) NOT NULL,
	description TEXT NOT NULL,
	location VARCHAR(150) DEFAULT NULL,
	salary_range VARCHAR(100) DEFAULT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	FOREIGN KEY (company_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Applications
CREATE TABLE IF NOT EXISTS applications (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	job_id INT UNSIGNED NOT NULL,
	student_id INT UNSIGNED NOT NULL,
	status ENUM('applied','review','accepted','rejected') NOT NULL DEFAULT 'applied',
	cover_letter TEXT DEFAULT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	UNIQUE KEY uniq_application (job_id, student_id),
	FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
	FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
