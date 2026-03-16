<?php
include 'auth_check.php';
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio Management System - Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    .dashboard-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }
    .dashboard-header {
      text-align: left;
    }
    .dashboard-header h1 {
      color: #333;
      margin-bottom: 5px;
    }
    .dashboard-header p {
      color: #666;
      font-size: 14px;
    }
    .user-info {
      text-align: right;
    }
    .user-info p {
      color: #333;
      margin: 0 0 10px 0;
      font-size: 14px;
    }
    .logout-btn {
      background-color: #dc3545;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 4px;
      text-decoration: none;
      cursor: pointer;
      font-weight: bold;
      font-size: 14px;
      transition: background-color 0.3s;
    }
    .logout-btn:hover {
      background-color: #c82333;
    }
    .nav-menu {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      list-style: none;
      padding: 0;
    }
    .nav-item {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 30px;
      border-radius: 8px;
      transition: transform 0.3s, box-shadow 0.3s;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .nav-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2);
    }
    .nav-item a {
      text-decoration: none;
      color: white;
      font-size: 18px;
      font-weight: bold;
      display: block;
      text-align: center;
    }
    .nav-item:nth-child(1) {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .nav-item:nth-child(2) {
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .nav-item:nth-child(3) {
      background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    .nav-item:nth-child(4) {
      background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    .nav-item:nth-child(5) {
      background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }
    .nav-item:nth-child(6) {
      background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
    }
    .stats-section {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 40px;
    }
    .stat-card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      text-align: center;
    }
    .stat-card h3 {
      color: #667eea;
      margin-bottom: 10px;
      font-size: 24px;
    }
    .stat-card p {
      color: #666;
      margin: 0;
    }
  </style>
</head>
<body>
<div class="dashboard-container">
  <div class="dashboard-top">
    <div class="dashboard-header">
      <h1>Portfolio Management Dashboard</h1>
      <p>Manage your portfolio projects, skills, experiences, and messages</p>
    </div>
    <div class="user-info">
      <p>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </div>

  <!-- Quick Stats -->
  <div class="stats-section">
    <?php
    $projectCount = $conn->query("SELECT COUNT(*) as count FROM portfolio_projects")->fetch_assoc()['count'];
    $skillCount = $conn->query("SELECT COUNT(*) as count FROM portfolio_skills")->fetch_assoc()['count'];
    $experienceCount = $conn->query("SELECT COUNT(*) as count FROM portfolio_experiences")->fetch_assoc()['count'];
    $messageCount = $conn->query("SELECT COUNT(*) as count FROM contact_messages")->fetch_assoc()['count'];
    ?>
    <div class="stat-card">
      <h3><?= $projectCount ?></h3>
      <p>Projects</p>
    </div>
    <div class="stat-card">
      <h3><?= $skillCount ?></h3>
      <p>Skills</p>
    </div>
    <div class="stat-card">
      <h3><?= $experienceCount ?></h3>
      <p>Experiences</p>
    </div>
    <div class="stat-card">
      <h3><?= $messageCount ?></h3>
      <p>Messages</p>
    </div>
  </div>

  <ul class="nav-menu"> 
    <li class="nav-item"> <a href="manageport.php">📁 Manage Projects</a> </li>
    <li class="nav-item"> <a href="manageskills.php">⚙️ Manage Skills</a> </li>
    <li class="nav-item"> <a href="manageexperience.php">💼 Manage Experiences</a> </li>
    <li class="nav-item"> <a href="messagemanagement.php">💬 Messages</a> </li>
    <li class="nav-item"> <a href="publicview.php">👁️ View Portfolio</a> </li>
  </ul>
</div>
</body>
</html>