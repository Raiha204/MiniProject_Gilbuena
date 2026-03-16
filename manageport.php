<?php
include 'auth_check.php';
include 'db_connect.php';
$message = '';
$editProject = null;

// Add new project
if (isset($_POST['save'])) {
    $title = trim($_POST['project_title']);
    $description = trim($_POST['project_description']);
    $link = trim($_POST['project_link']);
    
    $stmt = $conn->prepare("INSERT INTO portfolio_projects (project_title, project_description, project_link) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $link);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Project added successfully!</div>";
    } else {
        $message = "<div class='error'>Error adding project: " . $stmt->error . "</div>";
    }
    $stmt->close();
}

// Delete project
if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM portfolio_projects WHERE project_id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Project deleted successfully!</div>";
    } else {
        $message = "<div class='error'>Error deleting project.</div>";
    }
    $stmt->close();
}

// Update project
if (isset($_POST['update'])) {
    $id = (int) $_POST['update_id'];
    $title = trim($_POST['project_title']);
    $description = trim($_POST['project_description']);
    $link = trim($_POST['project_link']);
    
    $stmt = $conn->prepare("UPDATE portfolio_projects SET project_title = ?, project_description = ?, project_link = ? WHERE project_id = ?");
    $stmt->bind_param("sssi", $title, $description, $link, $id);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Project updated successfully!</div>";
        $editProject = null;
    } else {
        $message = "<div class='error'>Error updating project.</div>";
    }
    $stmt->close();
}

// Edit project
if (isset($_POST['edit_id'])) {
    $id = (int) $_POST['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM portfolio_projects WHERE project_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $editProject = $result->fetch_assoc();
    }
    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Portfolio Projects</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input[type="text"],
        .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .form-group textarea { min-height: 120px; resize: vertical; }
        .success { color: green; padding: 10px; background-color: #e8f5e9; border-radius: 4px; margin-bottom: 15px; }
        .error { color: red; padding: 10px; background-color: #ffebee; border-radius: 4px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f5f5f5; font-weight: bold; }
        button { padding: 8px 16px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .delete-btn { background-color: #dc3545; }
        .delete-btn:hover { background-color: #c82333; }
        .edit-btn { background-color: #28a745; }
        .edit-btn:hover { background-color: #218838; }
    </style>
</head>
<body>
<div class="container" style="max-width: 1000px; margin: 0 auto; padding: 20px;">

<a href="index.php">← Back to Dashboard</a>
<hr>

<?php if (!empty($message)) echo $message; ?>

<h2>Add Portfolio Project</h2>

<form method="POST">
    <div class="form-group">
        <label for="project_title">Project Title:</label>
        <input type="text" id="project_title" name="project_title" placeholder="Enter project title" required>
    </div>
    <div class="form-group">
        <label for="project_description">Project Description:</label>
        <textarea id="project_description" name="project_description" placeholder="Enter project description" required></textarea>
    </div>
    <div class="form-group">
        <label for="project_link">Project Link:</label>
        <input type="text" id="project_link" name="project_link" placeholder="Enter project URL (e.g., https://example.com)">
    </div>
    <button type="submit" name="save">Save Project</button>
</form>

<?php if (!empty($editProject)): ?>
    <hr>
    <h2>Edit Portfolio Project</h2>
    <form method="POST">
        <input type="hidden" name="update_id" value="<?= htmlspecialchars($editProject['project_id']) ?>">
        <div class="form-group">
            <label for="edit_project_title">Project Title:</label>
            <input type="text" id="edit_project_title" name="project_title" value="<?= htmlspecialchars($editProject['project_title']) ?>" required>
        </div>
        <div class="form-group">
            <label for="edit_project_description">Project Description:</label>
            <textarea id="edit_project_description" name="project_description" required><?= htmlspecialchars($editProject['project_description']) ?></textarea>
        </div>
        <div class="form-group">
            <label for="edit_project_link">Project Link:</label>
            <input type="text" id="edit_project_link" name="project_link" value="<?= htmlspecialchars($editProject['project_link']) ?>">
        </div>
        <button type="submit" name="update">Update Project</button>
    </form>
<?php endif; ?>

<hr>

<h2>Portfolio Projects List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Link</th>
        <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM portfolio_projects ORDER BY created_at DESC");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $desc = htmlspecialchars(substr($row['project_description'], 0, 50));
            echo "<tr>
                    <td>{$row['project_id']}</td>
                    <td>{$row['project_title']}</td>
                    <td>{$desc}...</td>
                    <td><a href='{$row['project_link']}' target='_blank'>View →</a></td>
                    <td>
                        <form method='POST' style='display:inline;' onsubmit=\"return confirm('Are you sure you want to delete this project?');\">
                            <input type='hidden' name='delete_id' value='{$row['project_id']}'>
                            <button type='submit' class='delete-btn'>Delete</button>
                        </form>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='edit_id' value='{$row['project_id']}'>
                            <button type='submit' class='edit-btn'>Edit</button>
                        </form>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No projects found. Add one to get started!</td></tr>";
    }
    ?>
</table>

</div>
</body>
</html>