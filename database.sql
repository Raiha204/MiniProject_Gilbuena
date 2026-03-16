-- Portfolio Management System Database
-- SQL Script to setup the complete database structure

-- Create Database
CREATE DATABASE IF NOT EXISTS portfolio_db;
USE portfolio_db;

-- Create Projects Table
CREATE TABLE IF NOT EXISTS portfolio_projects (
    project_id INT AUTO_INCREMENT PRIMARY KEY,
    project_title VARCHAR(100) NOT NULL,
    project_description LONGTEXT,
    project_image VARCHAR(255),
    project_link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Skills Table
CREATE TABLE IF NOT EXISTS portfolio_skills (
    skill_id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(50) NOT NULL,
    skill_level VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Experiences Table
CREATE TABLE IF NOT EXISTS portfolio_experiences (
    experience_id INT AUTO_INCREMENT PRIMARY KEY,
    experience_title VARCHAR(100) NOT NULL,
    company_name VARCHAR(100) NOT NULL,
    description LONGTEXT,
    experience_year VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(100) NOT NULL,
    sender_email VARCHAR(100) NOT NULL,
    sender_phone VARCHAR(20),
    message_text LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data (Optional - Remove if not needed)
-- INSERT INTO portfolio_projects (project_title, project_description, project_link) 
-- VALUES ('My First Project', 'A description of my first amazing project', 'https://example.com/project1');

-- INSERT INTO portfolio_skills (skill_name, skill_level) 
-- VALUES ('PHP', 'Advanced');
-- INSERT INTO portfolio_skills (skill_name, skill_level) 
-- VALUES ('MySQL', 'Advanced');
-- INSERT INTO portfolio_skills (skill_name, skill_level) 
-- VALUES ('JavaScript', 'Intermediate');

-- INSERT INTO portfolio_experiences (experience_title, company_name, description, experience_year)
-- VALUES ('Senior Web Developer', 'Tech Company Inc.', 'Developed and maintained web applications', '2020-2023');
