<?php
include 'auth_check.php';
include 'db_connect.php';

$message = '';

// Delete message
if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE message_id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "<div class='success'>Message deleted successfully!</div>";
    } else {
        $message = "<div class='error'>Error deleting message.</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Management</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success { color: green; padding: 10px; background-color: #e8f5e9; border-radius: 4px; margin-bottom: 15px; }
        .error { color: red; padding: 10px; background-color: #ffebee; border-radius: 4px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f5f5f5; font-weight: bold; }
        tr:hover { background-color: #f9f9f9; }
        .email-link { color: #007bff; text-decoration: none; }
        .email-link:hover { text-decoration: underline; }
        .delete-btn { padding: 6px 12px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .delete-btn:hover { background-color: #c82333; }
        .view-btn { padding: 6px 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; margin-right: 5px; }
        .view-btn:hover { background-color: #0056b3; }
        .empty-message { text-align: center; color: #999; padding: 40px; }
        .message-detail {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .message-header {
            border-bottom: 2px solid #ddd;
            margin-bottom: 15px;
            padding-bottom: 10px;
        }
        .message-header h3 {
            margin: 0;
            color: #333;
        }
        .message-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .message-content {
            color: #333;
            line-height: 1.6;
            white-space: pre-wrap;
            word-wrap: break-word;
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
<div class="container" style="max-width: 1000px; margin: 0 auto; padding: 20px;">

<a href="index.php" class="back-link">← Back to Dashboard</a>

<?php if (!empty($message)) echo $message; ?>

<h2>Contact Messages</h2>

<?php
$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");

if ($result->num_rows > 0) {
    echo "<p style='color: #666; margin-bottom: 20px;'>Total Messages: " . $result->num_rows . "</p>";
    
    while ($row = $result->fetch_assoc()) {
        $messageId = $row['message_id'];
        $senderName = htmlspecialchars($row['sender_name']);
        $senderEmail = htmlspecialchars($row['sender_email']);
        $senderPhone = htmlspecialchars($row['sender_phone']);
        $messageText = htmlspecialchars($row['message_text']);
        $createdAt = date('F d, Y - H:i', strtotime($row['created_at']));
        
        echo "
        <div class='message-detail'>
            <div class='message-header'>
                <h3>📧 {$senderName}</h3>
                <div class='message-meta'>
                    <span><strong>Email:</strong> <a href='mailto:{$senderEmail}' class='email-link'>{$senderEmail}</a></span>
                    <span><strong>Date:</strong> {$createdAt}</span>
                </div>";
        
        if (!empty($senderPhone)) {
            echo "<div style='margin-top: 5px;'><strong>Phone:</strong> {$senderPhone}</div>";
        }
        
        echo "
            </div>
            <div class='message-content'>
                {$messageText}
            </div>
            <div style='margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee;'>
                <form method='POST' style='display:inline;' onsubmit=\"return confirm('Are you sure you want to delete this message?');\">
                    <input type='hidden' name='delete_id' value='{$messageId}'>
                    <button type='submit' class='delete-btn'>Delete Message</button>
                </form>
                <a href='mailto:{$senderEmail}' class='view-btn'>Reply via Email</a>
            </div>
        </div>
        ";
    }
} else {
    echo "<div class='empty-message'><p>No messages received yet.</p></div>";
}
?>

</div>
</body>
</html>
