<?php
include 'auth_check.php';
include 'db_connect.php';

$message = '';
$editSkill = null;

// Add new skill
if (isset($_POST['save'])) {
    $skill_name = trim($_POST['skill_name']);
    $skill_level = trim($_POST['skill_level']);
    
    $stmt = $conn->prepare("INSERT INTO portfolio_skills (skill_name, skill_level) VALUES (?, ?)");
    $stmt->bind_param("ss", $skill_name, $skill_level);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Skill added successfully!</div>";
    } else {
        $message = "<div class='error'>Error adding skill: " . $stmt->error . "</div>";
    }
    $stmt->close();
}

// Delete skill
if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM portfolio_skills WHERE skill_id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Skill deleted successfully!</div>";
    } else {
        $message = "<div class='error'>Error deleting skill.</div>";
    }
    $stmt->close();
}

// Update skill
if (isset($_POST['update'])) {
    $id = (int) $_POST['update_id'];
    $skill_name = trim($_POST['skill_name']);
    $skill_level = trim($_POST['skill_level']);
    
    $stmt = $conn->prepare("UPDATE portfolio_skills SET skill_name = ?, skill_level = ? WHERE skill_id = ?");
    $stmt->bind_param("ssi", $skill_name, $skill_level, $id);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Skill updated successfully!</div>";
        $editSkill = null;
    } else {
        $message = "<div class='error'>Error updating skill.</div>";
    }
    $stmt->close();
}

// Edit skill
if (isset($_POST['edit_id'])) {
    $id = (int) $_POST['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM portfolio_skills WHERE skill_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $editSkill = $result->fetch_assoc();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input[type="text"],
        .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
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

<h2>Manage Skills</h2>

<form method="POST">
    <div class="form-group">
        <label for="skill_name">Skill Name:</label>
        <input type="text" id="skill_name" name="skill_name" placeholder="e.g., PHP, JavaScript, MySQL" required>
    </div>
    <div class="form-group">
        <label for="skill_level">Skill Level:</label>
        <select id="skill_level" name="skill_level" required>
            <option value="">-- Select level --</option>
            <option value="Beginner">Beginner</option>
            <option value="Intermediate">Intermediate</option>
            <option value="Advanced">Advanced</option>
            <option value="Expert">Expert</option>
        </select>
    </div>
    <button type="submit" name="save">Add Skill</button>
</form>

<?php if (!empty($editSkill)): ?>
    <hr>
    <h2>Edit Skill</h2>
    <form method="POST">
        <input type="hidden" name="update_id" value="<?= htmlspecialchars($editSkill['skill_id']) ?>">
        <div class="form-group">
            <label for="edit_skill_name">Skill Name:</label>
            <input type="text" id="edit_skill_name" name="skill_name" value="<?= htmlspecialchars($editSkill['skill_name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="edit_skill_level">Skill Level:</label>
            <select id="edit_skill_level" name="skill_level" required>
                <option value="Beginner" <?= $editSkill['skill_level'] == 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                <option value="Intermediate" <?= $editSkill['skill_level'] == 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                <option value="Advanced" <?= $editSkill['skill_level'] == 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                <option value="Expert" <?= $editSkill['skill_level'] == 'Expert' ? 'selected' : '' ?>>Expert</option>
            </select>
        </div>
        <button type="submit" name="update">Update Skill</button>
    </form>
<?php endif; ?>

<hr>

<h2>Skills List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Skill Name</th>
        <th>Skill Level</th>
        <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM portfolio_skills ORDER BY skill_level DESC");
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['skill_id']}</td>
                    <td>{$row['skill_name']}</td>
                    <td>{$row['skill_level']}</td>
                    <td>
                        <form method='POST' style='display:inline;' onsubmit=\"return confirm('Are you sure you want to delete this skill?');\">
                            <input type='hidden' name='delete_id' value='{$row['skill_id']}'>
                            <button type='submit' class='delete-btn'>Delete</button>
                        </form>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='edit_id' value='{$row['skill_id']}'>
                            <button type='submit' class='edit-btn'>Edit</button>
                        </form>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No skills found. Add one to get started!</td></tr>";
    }
    ?>
</table>

</div>
</body>
</html>