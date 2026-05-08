USE college_miniproject;

ALTER TABLE teams
ADD COLUMN IF NOT EXISTS department VARCHAR(100) NOT NULL AFTER email;

ALTER TABLE team_members
ADD COLUMN IF NOT EXISTS member_department VARCHAR(100) NOT NULL AFTER member_enrollment;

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
