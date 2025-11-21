CREATE DATABASE IF NOT EXISTS ctf;
USE ctf;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(64) NOT NULL,
  password VARCHAR(128) NOT NULL,
  role VARCHAR(32) NOT NULL
);

INSERT INTO users (username, password, role) VALUES
('alice', 'alice123', 'user'),
('bob', 'bob123', 'user'),
('admin', 'FlikkerWho', 'admin'); -- flag available to admin only
