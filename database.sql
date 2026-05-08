CREATE DATABASE IF NOT EXISTS college_miniproject;
USE college_miniproject;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS teams (
  id INT AUTO_INCREMENT PRIMARY KEY,
  leader_name VARCHAR(100) NOT NULL,
  enrollment_no VARCHAR(50) NOT NULL,
  email VARCHAR(120) NOT NULL,
  department VARCHAR(100) NOT NULL,
  subject_name VARCHAR(100) NOT NULL,
  project_title VARCHAR(200) NOT NULL,
  description TEXT,
  status ENUM('Pending','Approved','Needs Changes') DEFAULT 'Pending',
  remarks TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS team_members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  team_id INT NOT NULL,
  member_name VARCHAR(100) NOT NULL,
  member_enrollment VARCHAR(50) NOT NULL,
  member_department VARCHAR(100) NOT NULL,
  FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS project_files (
  id INT AUTO_INCREMENT PRIMARY KEY,
  team_id INT NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  file_type VARCHAR(120),
  file_size INT,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE
);

INSERT INTO admins (name, email, password) VALUES
('Faculty Admin', 'admin@college.com', 'admin123')
ON DUPLICATE KEY UPDATE email=email;
