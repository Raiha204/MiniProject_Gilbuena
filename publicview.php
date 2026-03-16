<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .portfolio-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .portfolio-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .portfolio-header h1 {
            font-size: 40px;
            color: #333;
            margin-bottom: 20px;
        }
        .portfolio-header p {
            font-size: 18px;
            color: #666;
        }
        .section-title {
            font-size: 28px;
            color: #333;
            margin-top: 40px;
            margin-bottom: 30px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .skill-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .skill-card h4 {
            margin: 0 0 10px 0;
            font-size: 18px;
        }
        .skill-card .level {
            background: rgba(255, 255, 255, 0.3);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .project-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        .project-card:hover {
            transform: translateY(-5px);
        }
        .project-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }
        .project-content {
            padding: 20px;
        }
        .project-content h3 {
            margin: 0 0 10px 0;
            color: #333;
        }
        .project-content p {
            color: #666;
            margin: 0 0 15px 0;
            line-height: 1.6;
        }
        .project-content a {
            display: inline-block;
            background-color: #667eea;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .project-content a:hover {
            background-color: #764ba2;
        }
        .empty-message {
            text-align: center;
            color: #999;
            font-size: 16px;
            padding: 40px 20px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="portfolio-container">

<a href="index.php" class="back-link">← Back to Dashboard</a>

<div class="portfolio-header">
    <h1>My Portfolio</h1>
    <p>Showcasing my projects and skills</p>
</div>

<!-- Skills Section -->
<h3 class="section-title">💡 Skills</h3>
<?php
$skillsResult = $conn->query("SELECT * FROM portfolio_skills ORDER BY skill_level DESC");

if ($skillsResult && $skillsResult->num_rows > 0) {
    echo '<div class="skills-grid">';
    while ($skill = $skillsResult->fetch_assoc()) {
        echo '<div class="skill-card">
                <h4>' . htmlspecialchars($skill['skill_name']) . '</h4>
                <div class="level">' . htmlspecialchars($skill['skill_level']) . '</div>
              </div>';
    }
    echo '</div>';
} else {
    echo '<div class="empty-message">No skills have been added yet.</div>';
}
?>

<!-- Projects Section -->
<h3 class="section-title">📁 Projects</h3>
<?php
$projectsResult = $conn->query("SELECT * FROM portfolio_projects ORDER BY created_at DESC");

if ($projectsResult && $projectsResult->num_rows > 0) {
    echo '<div class="projects-grid">';
    while ($project = $projectsResult->fetch_assoc()) {
        echo '<div class="project-card">
                <div class="project-image">Project</div>
                <div class="project-content">
                    <h3>' . htmlspecialchars($project['project_title']) . '</h3>
                    <p>' . htmlspecialchars(substr($project['project_description'], 0, 100)) . '...</p>';
        if (!empty($project['project_link'])) {
            echo '<a href="' . htmlspecialchars($project['project_link']) . '" target="_blank">View Project →</a>';
        }
        echo '</div></div>';
    }
    echo '</div>';
} else {
    echo '<div class="empty-message">No projects have been added yet.</div>';
}
?>

<!-- Experiences Section -->
<h3 class="section-title">💼 Experience</h3>
<?php
$experienceResult = $conn->query("SELECT * FROM portfolio_experiences ORDER BY created_at DESC");

if ($experienceResult && $experienceResult->num_rows > 0) {
    while ($exp = $experienceResult->fetch_assoc()) {
        echo '<div style="background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h4 style="margin: 0 0 5px 0; color: #333;">' . htmlspecialchars($exp['experience_title']) . '</h4>
                <p style="margin: 0 0 10px 0; color: #667eea; font-weight: bold;">' . htmlspecialchars($exp['company_name']) . ' | ' . htmlspecialchars($exp['experience_year']) . '</p>
                <p style="margin: 0; color: #666; line-height: 1.6;">' . htmlspecialchars($exp['description']) . '</p>
              </div>';
    }
} else {
    echo '<div class="empty-message">No experience added yet.</div>';
}
?>

</div>
</body>
</html>