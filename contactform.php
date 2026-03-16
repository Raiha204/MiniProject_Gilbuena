<?php
include 'db_connect.php';

$message = '';
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    $sender_name = trim($_POST['sender_name']);
    $sender_email = trim($_POST['sender_email']);
    $sender_phone = trim($_POST['sender_phone']);
    $message_text = trim($_POST['message_text']);
    

    if (!filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='error'>Please enter a valid email address.</div>";
    } else if (empty($sender_name) || empty($message_text)) {
        $message = "<div class='error'>Please fill in all required fields.</div>";
    } else {
       
        $stmt = $conn->prepare("INSERT INTO contact_messages (sender_name, sender_email, sender_phone, message_text) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $sender_name, $sender_email, $sender_phone, $message_text);
        
        if ($stmt->execute()) {
            $message = "<div class='success'>Thank you! Your message has been sent successfully. We'll get back to you soon!</div>";
            $success = true;
            $sender_name = $sender_email = $sender_phone = $message_text = '';
        } else {
            $message = "<div class='error'>Error sending message: " . $stmt->error . "</div>";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .contact-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .contact-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .contact-header h1 {
            color: #333;
        }
        .contact-header p {
            color: #666;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            box-sizing: border-box;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        .required {
            color: red;
        }
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
            width: 100%;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
        }
        .submit-btn:active {
            transform: translateY(0);
        }
        .success {
            color: green;
            padding: 15px;
            background-color: #e8f5e9;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .error {
            color: red;
            padding: 15px;
            background-color: #ffebee;
            border-radius: 4px;
            margin-bottom: 20px;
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
<div class="contact-container">

<a href="index.php" class="back-link">← Back to Dashboard</a>

<div class="contact-header">
    <h1>Get in Touch</h1>
    <p>Have a question? We'd love to hear from you. Send us a message!</p>
</div>

<?php if (!empty($message)) echo $message; ?>

<form method="POST">
    <div class="form-group">
        <label for="sender_name">Full Name <span class="required">*</span></label>
        <input 
            type="text" 
            id="sender_name" 
            name="sender_name" 
            placeholder="Your full name"
            value="<?= htmlspecialchars($sender_name ?? '') ?>"
            required>
    </div>

    <div class="form-group">
        <label for="sender_email">Email Address <span class="required">*</span></label>
        <input 
            type="email" 
            id="sender_email" 
            name="sender_email" 
            placeholder="your.email@example.com"
            value="<?= htmlspecialchars($sender_email ?? '') ?>"
            required>
    </div>

    <div class="form-group">
        <label for="sender_phone">Phone Number</label>
        <input 
            type="tel" 
            id="sender_phone" 
            name="sender_phone" 
            placeholder="(optional) Your phone number"
            value="<?= htmlspecialchars($sender_phone ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="message_text">Message <span class="required">*</span></label>
        <textarea 
            id="message_text" 
            name="message_text" 
            placeholder="Write your message here..."
            required><?= htmlspecialchars($message_text ?? '') ?></textarea>
    </div>

    <button type="submit" name="send" class="submit-btn">Send Message</button>
</form>

</div>
</body>
</html>