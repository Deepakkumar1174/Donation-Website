<?php
session_start();
include 'db.php'; // Ensure database name is correct
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Donation.com</title>
<a href="dashboard.php">Dashboard</a>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            height: 500px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }
        .hero-section h1 { font-size: 50px; margin-bottom: 10px; }
        .hero-section p { font-size: 20px; margin-bottom: 25px; max-width: 700px; }
        .cta-btn {
            background: #28a745;
            color: white;
            padding: 15px 30px;
            font-size: 18px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            padding: 50px;
            background: white;
            gap: 20px;
        }
        .feat-box { text-align: center; padding: 25px; border: 1px solid #eee; border-radius: 10px; transition: 0.3s; background: #f9f9f9; }
        .feat-box:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); transform: translateY(-5px); }
        .footer-bottom { background: #333; color: white; text-align: center; padding: 20px; margin-top: 50px; }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="hero-section">
    <h1>Help Us Change Lives</h1>
    <p>Your small contribution can bring big changes in someone's life. Join our mission to support education, food, and health for everyone.</p>
    <?php if(!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="cta-btn">Join Us Now</a>
    <?php else: ?>
        <a href="donate.php" class="cta-btn">Make a Donation</a>
        <a href="donate_items.php" class="cta-btn" style="margin-left: 15px; background: #17a2b8;">Donate Items</a>
    <?php endif; ?>
</div>

<div class="features">
    <div class="feat-box">
        <h3>Food Aid</h3>
        <p>Providing nutritious meals to families facing hunger across the country.</p>
    </div>
    <div class="feat-box">
        <h3>Education Help</h3>
        <p>Support children with school fees, books, and study material.</p>
    </div>
    <div class="feat-box">
        <h3>Medical Support</h3>
        <p>Help patients get medicines, treatment, and emergency care.</p>
    </div>
    <div class="feat-box">
        <h3>Toys Donation</h3>
        <p>Donate toys to bring happiness and smiles to children in need.</p>
    </div>
    <div class="feat-box">
        <h3>Cloth Donation</h3>
        <p>Provide clothes for poor families and people who need daily essentials.</p>
    </div>
    <div class="feat-box">
        <h3>Books Donation</h3>
        <p>Help students and children by giving books for education and learning.</p>
    </div>
    <div class="feat-box">
        <h3>Shelter Support</h3>
        <p>Support homeless and needy people with safe shelter and care.</p>
    </div>
    <div class="feat-box">
        <h3>Child Care</h3>
        <p>Support child welfare, safety, nutrition, and basic daily care.</p>
    </div>
</div>

<div class="footer-bottom">
    <p>&copy; 2026 Donation.com | Designed for Humanity</p>
</div>

</body>
</html>