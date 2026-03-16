<?php
include 'auth_check.php';
include 'db_connect.php';

$message = '';
$editExperience = null;

// Add new experience
if (isset($_POST['save'])) {
    $title = trim($_POST['experience_title']);
    $company = trim($_POST['company_name']);
    $description = trim($_POST['description']);
    $year = trim($_POST['experience_year']);
    
    $stmt = $conn->prepare("INSERT INTO portfolio_experiences (experience_title, company_name, description, experience_year) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $company, $description, $year);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Experience added successfully!</div>";
    } else {
        $message = "<div class='error'>Error adding experience: " . $stmt->error . "</div>";
    }
    $stmt->close();
}

// Delete experience
if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM portfolio_experiences WHERE experience_id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Experience deleted successfully!</div>";
    } else {
        $message = "<div class='error'>Error deleting experience.</div>";
    }
    $stmt->close();
}

// Update experience
if (isset($_POST['update'])) {
    $id = (int) $_POST['update_id'];
    $title = trim($_POST['experience_title']);
    $company = trim($_POST['company_name']);
    $description = trim($_POST['description']);
    $year = trim($_POST['experience_year']);
    
    $stmt = $conn->prepare("UPDATE portfolio_experiences SET experience_title = ?, company_name = ?, description = ?, experience_year = ? WHERE experience_id = ?");
    $stmt->bind_param("ssssi", $title, $company, $description, $year, $id);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Experience updated successfully!</div>";
        $editExperience = null;
    } else {
        $message = "<div class='error'>Error updating experience.</div>";
    }
    $stmt->close();
}

// Edit experience
if (isset($_POST['edit_id'])) {
    $id = (int) $_POST['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM portfolio_experiences WHERE experience_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $editExperience = $result->fetch_assoc();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Experiences</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input[type="text"],
        .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .form-group textarea { min-height: 100px; resize: vertical; }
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

<h2>Add Experience</h2>

<form method="POST">
    <div class="form-group">
        <label for="experience_title">Position/Title:</label>
        <input type="text" id="experience_title" name="experience_title" placeholder="e.g., Senior Web Developer" required>
    </div>
    <div class="form-group">
        <label for="company_name">Company/Organization:</label>
        <input type="text" id="company_name" name="company_name" placeholder="e.g., Tech Company Inc." required>
    </div>
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description" placeholder="Describe your role and responsibilities" required></textarea>
    </div>
    <div class="form-group">
        <label for="experience_year">Year/Period:</label>
        <input type="text" id="experience_year" name="experience_year" placeholder="e.g., 2020-2023 or 2023-Present" required>
    </div>
    <button type="submit" name="save">Add Experience</button>
</form>

<?php if (!empty($editExperience)): ?>
    <hr>
    <h2>Edit Experience</h2>
    <form method="POST">
        <input type="hidden" name="update_id" value="<?= htmlspecialchars($editExperience['experience_id']) ?>">
        <div class="form-group">
            <label for="edit_experience_title">Position/Title:</label>
            <input type="text" id="edit_experience_title" name="experience_title" value="<?= htmlspecialchars($editExperience['experience_title']) ?>" required>
        </div>
        <div class="form-group">
            <label for="edit_company_name">Company/Organization:</label>
            <input type="text" id="edit_company_name" name="company_name" value="<?= htmlspecialchars($editExperience['company_name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="edit_description">Description:</label>
            <textarea id="edit_description" name="description" required><?= htmlspecialchars($editExperience['description']) ?></textarea>
        </div>
        <div class="form-group">
            <label for="edit_experience_year">Year/Period:</label>
            <input type="text" id="edit_experience_year" name="experience_year" value="<?= htmlspecialchars($editExperience['experience_year']) ?>" required>
        </div>
        <button type="submit" name="update">Update Experience</button>
    </form>
<?php endif; ?>

<hr>

<h2>Experiences List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Company</th>
        <th>Period</th>
        <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM portfolio_experiences ORDER BY created_at DESC");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['experience_id']}</td>
                    <td>{$row['experience_title']}</td>
                    <td>{$row['company_name']}</td>
                    <td>{$row['experience_year']}</td>
                    <td>
                        <form method='POST' style='display:inline;' onsubmit=\"return confirm('Are you sure you want to delete this experience?');\">
                            <input type='hidden' name='delete_id' value='{$row['experience_id']}'>
                            <button type='submit' class='delete-btn'>Delete</button>
                        </form>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='edit_id' value='{$row['experience_id']}'>
                            <button type='submit' class='edit-btn'>Edit</button>
                        </form>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No experiences found. Add one to get started!</td></tr>";
    }
    ?>
</table>

</div>
</body>
</html>
