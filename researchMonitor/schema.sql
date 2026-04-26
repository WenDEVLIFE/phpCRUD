CREATE DATABASE IF NOT EXISTS research_db;
USE research_db;

CREATE TABLE journals (
    journal_id INT AUTO_INCREMENT PRIMARY KEY,
    journal_name VARCHAR(255) NOT NULL,
    indexing VARCHAR(100) NOT NULL,
    impact_factor DECIMAL(5,2) DEFAULT 0.00
);

CREATE TABLE manuscripts (
    paper_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    abstract TEXT,
    status VARCHAR(50) DEFAULT 'Drafting',
    journal_id INT,
    submission_date DATE,
    FOREIGN KEY (journal_id) REFERENCES journals(journal_id) ON DELETE SET NULL
);

-- Seed data for testing
INSERT INTO journals (journal_name, indexing, impact_factor) VALUES 
('IEEE Transactions on Pattern Analysis', 'Scopus', 24.31),
('Nature Communications', 'Web of Science', 17.69),
('Journal of Network and Computer Applications', 'Scopus', 8.71);
