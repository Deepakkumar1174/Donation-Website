<?php
session_start();
include 'db.php';

$msg = "";
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contacts (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        $msg = "<div style='color:green; padding:10px; background:#e8f5e9; margin-bottom:20px;'>Message sent successfully!</div>";
    } else {
        $msg = "<div style='color:red;'>Error: Unable to send message.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Donation.com</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .contact-hero {
            background: linear-gradient(135deg, #0b6b57 0%, #1d9970 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .contact-hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .contact-hero p {
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto;
        }
        .contact-container {
            max-width: 900px;
            margin: 60px auto;
            padding: 0 20px;
        }
        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .contact-info {
            background: #f9f9f9;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .contact-info h2 {
            color: #0b6b57;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .info-item {
            margin-bottom: 30px;
        }
        .info-item h3 {
            color: #0b6b57;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .info-item p {
            color: #555;
            font-size: 16px;
            line-height: 1.6;
        }
        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .contact-form h2 {
            color: #0b6b57;
            margin-bottom: 25px;
            font-size: 28px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            transition: 0.3s;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #0b6b57;
            box-shadow: 0 0 8px rgba(11, 107, 87, 0.2);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .submit-btn {
            background: #0b6b57;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }
        .submit-btn:hover {
            background: #084d3f;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(11, 107, 87, 0.3);
        }
        .success-message {
            color: green;
            padding: 12px;
            background: #e8f5e9;
            margin-bottom: 20px;
            border-radius: 6px;
            border-left: 4px solid #4caf50;
        }
        .error-message {
            color: #d32f2f;
            padding: 12px;
            background: #ffebee;
            margin-bottom: 20px;
            border-radius: 6px;
            border-left: 4px solid #d32f2f;
        }
        @media (max-width: 768px) {
            .contact-hero h1 {
                font-size: 32px;
            }
            .contact-wrapper {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .contact-container {
                margin: 40px auto;
            }
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="contact-hero">
    <h1>Get In Touch</h1>
    <p>Have questions or want to collaborate? We'd love to hear from you!</p>
</div>

<div class="contact-container">
    <div class="contact-wrapper">
        <div class="contact-info">
            <h2>Contact Information</h2>
            <div class="info-item">
                <h3>📍 Address</h3>
                <p>Teerthanker Mahaveer University<br>Moradabad, Uttar Pradesh</p>
            </div>
            <div class="info-item">
                <h3>📞 Phone</h3>
                <p>+91 7257800457<br>+91 6202093461</p>
            </div>
            <div class="info-item">
                <h3>✉️ Email</h3>
                <p>dk1829850@gmail.com</p>
            </div>
            <div class="info-item">
                <h3>⏰ Working Hours</h3>
                <p>24/7 Available</p>
            </div>
        </div>

        <div class="contact-form">
            <h2>Send Message</h2>
            <?php echo $msg; ?>
            <form method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" placeholder="Enter subject" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" placeholder="Write your message..." required></textarea>
                </div>
                <button type="submit" name="submit" class="submit-btn">Send Message</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>