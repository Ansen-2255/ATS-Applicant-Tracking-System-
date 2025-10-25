CREATE DATABASE IF NOT EXISTS ats_software CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ats_software;

CREATE TABLE applicants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(150) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  resume VARCHAR(255) DEFAULT NULL,
  experience VARCHAR(50) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  requirements TEXT,
  posted_by VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  job_id INT NOT NULL,
  applicant_id INT NOT NULL,
  resume VARCHAR(255),
  status ENUM('Pending','Reviewed','Rejected','Hired') DEFAULT 'Pending',
  applied_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  experience VARCHAR(50) DEFAULT NULL,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
  FOREIGN KEY (applicant_id) REFERENCES applicants(id) ON DELETE CASCADE
);
