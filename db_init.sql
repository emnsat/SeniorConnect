-- db_init.sql
CREATE DATABASE IF NOT EXISTS seniorconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE seniorconnect;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE medications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  time_of_day TIME NOT NULL,
  dose VARCHAR(100),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  appt_date DATETIME NOT NULL,
  location VARCHAR(255),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- demo user: email: demo@senior.local  password: demo123
INSERT INTO users (name, email, password) VALUES
('Lola Rosa', 'demo@senior.local', '$2y$10$CwTycUXWue0Thq9StjUM0uJ8q9Wq6x0sK6dQ6/0XeCwG6bP7k2o9K'); 
-- That bcrypt hash is for 'demo123' (PHP password_hash default)
