<?php
$currentPage = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Donation.com</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .about-hero {
            background: linear-gradient(135deg, #0b6b57 0%, #1d9970 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .about-hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .about-hero p {
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto;
        }
        .about-content {
            padding: 60px 50px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .about-content h2 {
            font-size: 36px;
            color: #0b6b57;
            margin-bottom: 25px;
            text-align: center;
        }
        .about-text {
            font-size: 18px;
            line-height: 1.8;
            color: #333;
            margin-bottom: 50px;
            text-align: justify;
        }
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 50px 0;
        }
        .value-card {
            background: linear-gradient(135deg, #f0f9f7 0%, #e8f5f1 100%);
            padding: 40px;
            border-radius: 12px;
            border-left: 5px solid #0b6b57;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
        .value-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }
        .value-card h3 {
            font-size: 24px;
            color: #0b6b57;
            margin-bottom: 15px;
        }
        .value-card p {
            font-size: 16px;
            color: #555;
            line-height: 1.6;
        }
        .about-footer {
            background: #f5f5f5;
            padding: 60px 50px;
            text-align: center;
        }
        .about-footer h2 {
            color: #0b6b57;
            margin-bottom: 20px;
        }
        .about-footer p {
            font-size: 18px;
            color: #555;
            line-height: 1.8;
        }
        @media (max-width: 768px) {
            .about-hero h1 {
                font-size: 32px;
            }
            .about-content {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="hero">
    <div class="hero-box">
        <h1>About Our Mission</h1>
        <p>We work to support communities through food assistance, education support, and healthcare outreach for those who need help the most.</p>
    </div>
</div>

<div class="section">
    <div class="about-box">
        <h2 class="section-title">Who We Are</h2>
        <p>Donation.com is a simple charity and donation platform created to connect kind-hearted donors with people and causes that need immediate support. Our goal is to make giving easy, transparent, and impactful.</p>
        <br>
        <p>We believe every contribution matters. Whether it supports a child’s education, emergency medical help, or food distribution, every donation helps create a better future.</p>
    </div>
</div>

<div class="section">
    <div class="card-grid">
        <div class="card">
            <h3>Our Vision</h3>
            <p>To create a supportive society where essential help reaches everyone in need with dignity and speed.</p>
        </div>
        <div class="card">
            <h3>Our Mission</h3>
            <p>To encourage meaningful donations and connect communities with trusted causes through a simple platform.</p>
        </div>
        <div class="card">
            <h3>Our Promise</h3>
            <p>We aim to keep the donation experience clean, secure, and focused on real human impact.</p>
        </div>
    </div>
</div>

<div class="footer">
    <p>© 2026 Donation.com | All Rights Reserved</p>
</div>

</body>
</html>