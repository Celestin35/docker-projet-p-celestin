CREATE DATABASE IF NOT EXISTS bandnames;
USE bandnames;

CREATE TABLE IF NOT EXISTS adjectives (
  id INT AUTO_INCREMENT PRIMARY KEY,
  word VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS nouns (
  id INT AUTO_INCREMENT PRIMARY KEY,
  word VARCHAR(100) NOT NULL
);

INSERT INTO adjectives (word) VALUES
('Blue'),
('Red'),
('Silver'),
('Golden'),
('Rapid'),
('Silent'),
('Bright'),
('Wild'),
('Royal'),
('Electric');

INSERT INTO nouns (word) VALUES
('Tigers'),
('Eagles'),
('Rivers'),
('Mountains'),
('Voyagers'),
('Soldiers'),
('Kings'),
('Wolves'),
('Giants'),
('Sailors');
