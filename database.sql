CREATE DATABASE IF NOT EXISTS freelancer_marketplace;
USE freelancer_marketplace;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('client','freelancer','admin') NOT NULL DEFAULT 'freelancer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT NOT NULL,
  budget DECIMAL(10,2) NOT NULL DEFAULT 0,
  skills VARCHAR(255),
  status ENUM('open','in_progress','closed') DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS proposals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  job_id INT NOT NULL,
  freelancer_id INT NOT NULL,
  cover_letter TEXT NOT NULL,
  bid_amount DECIMAL(10,2) NOT NULL,
  delivery_days INT NOT NULL,
  status ENUM('pending','accepted','rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
  FOREIGN KEY (freelancer_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role) VALUES
('Demo Client', 'client@example.com', '$2y$10$abcdefghijklmnopqrstuuQgyZC7dzGJV7mWGFxMLhZr9u9QQf2c6', 'client'),
('Demo Freelancer', 'freelancer@example.com', '$2y$10$abcdefghijklmnopqrstuuQgyZC7dzGJV7mWGFxMLhZr9u9QQf2c6', 'freelancer');

INSERT INTO jobs (client_id, title, description, budget, skills) VALUES
(1, 'Build a WordPress Business Website', 'Need a clean responsive WordPress website for a small business.', 500.00, 'WordPress, PHP, CSS'),
(1, 'Fix PHP Contact Form Error', 'Existing PHP form is not sending email. Need debugging and SMTP setup.', 120.00, 'PHP, SMTP, Debugging');
