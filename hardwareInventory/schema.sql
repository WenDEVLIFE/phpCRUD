CREATE DATABASE IF NOT EXISTS hardware_db;
USE hardware_db;

CREATE TABLE components (
    comp_id INT AUTO_INCREMENT PRIMARY KEY,
    part_name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    total_stock INT NOT NULL DEFAULT 0
);

CREATE TABLE projects (
    project_id INT AUTO_INCREMENT PRIMARY KEY,
    project_name VARCHAR(255) NOT NULL,
    lead_researcher VARCHAR(255) NOT NULL
);

CREATE TABLE allocations (
    alloc_id INT AUTO_INCREMENT PRIMARY KEY,
    comp_id INT,
    project_id INT,
    quantity_used INT NOT NULL,
    FOREIGN KEY (comp_id) REFERENCES components(comp_id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE
);

-- Seed data
INSERT INTO components (part_name, category, total_stock) VALUES 
('ESP32 Microcontroller', 'Microcontroller', 15),
('Ultrasonic Sensor HC-SR04', 'Sensor', 4),
('RFID RC522 Module', 'Sensor', 8),
('9V Battery', 'Power Supply', 2);

INSERT INTO projects (project_name, lead_researcher) VALUES 
('Smart Lock v1', 'Dr. Merwin'),
('Autonomous Rover', 'Engr. Dela Cruz');
