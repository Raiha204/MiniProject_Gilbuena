<?php
// Database configuration
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "portfolio_db";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// Set charset to utf8
$conn->set_charset("utf8");

// Create tables if they don't exist
$conn->query("CREATE TABLE IF NOT EXISTS portfolio_projects (
    project_id INT AUTO_INCREMENT PRIMARY KEY,
    project_title VARCHAR(100) NOT NULL,
    project_description LONGTEXT NOT NULL,
    project_image VARCHAR(255),
    project_link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS portfolio_skills (
    skill_id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(50) NOT NULL,
    skill_level VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(100) NOT NULL,
    sender_email VARCHAR(100) NOT NULL,
    sender_phone VARCHAR(20),
    message_text LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS portfolio_experiences (
    experience_id INT AUTO_INCREMENT PRIMARY KEY,
    experience_title VARCHAR(100) NOT NULL,
    company_name VARCHAR(100) NOT NULL,
    description LONGTEXT,
    experience_year VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
?>
