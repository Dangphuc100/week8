-- Create tables required by the jokes app
-- Import this into the database used by the app (see includes/DatabaseConnection.php)

CREATE TABLE IF NOT EXISTS author (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS category (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoryName VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS joke (
  id INT AUTO_INCREMENT PRIMARY KEY,
  joketext TEXT NOT NULL,
  jokedate DATE DEFAULT (CURRENT_DATE()),
  authorid INT DEFAULT NULL,
  categoryid INT DEFAULT NULL,
  image VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (authorid) REFERENCES author(id) ON DELETE SET NULL,
  FOREIGN KEY (categoryid) REFERENCES category(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO author (name, email) VALUES
('Admin','admin@example.com');

INSERT INTO category (categoryName) VALUES
('General'), ('Programming');

-- If your database already has a `joke` table without the `image` column, run the ALTER below once:
-- ALTER TABLE joke ADD COLUMN image VARCHAR(255) DEFAULT NULL;

INSERT INTO joke (joketext, jokedate, authorid, categoryid, image) VALUES
('Why do programmers prefer dark mode? Because light attracts bugs.', CURDATE(), 1, 2, 'pic2.png'),
('I told my computer I needed a break, and it said: No problem — it started updating.', CURDATE(), 1, 2, 'pic3.jpg');
