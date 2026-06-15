<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background: #f5f7fb;
            color:#222;
        }

        .navbar{
            width:100%;
            background:#ffffff;
            box-shadow:0 4px 15px rgba(0,0,0,0.08);
            padding:16px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:sticky;
            top:0;
            z-index:1000;
        }

        .logo{
            font-size:26px;
            font-weight:bold;
            color:#e74c3c;
        }

        .nav-links{
            display:flex;
            gap:14px;
            flex-wrap:wrap;
        }

        .nav-links a{
            text-decoration:none;
            color:#333;
            font-weight:600;
            padding:10px 14px;
            border-radius:8px;
            transition:0.3s;
        }

        .nav-links a:hover{
            background:#fbe9e7;
            color:#e74c3c;
        }

        .logout-btn{
            background:#e74c3c;
            color:white !important;
        }

        .logout-btn:hover{
            background:#c0392b !important;
            color:white !important;
        }

        .hero{
            max-width:1200px;
            margin:40px auto 20px;
            padding:0 20px;
        }

        .hero-box{
            background:linear-gradient(135deg, #ff6a5b, #ff9472);
            color:white;
            border-radius:22px;
            padding:45px 35px;
            box-shadow:0 12px 35px rgba(231,76,60,0.22);
        }

        .hero-box h1{
            font-size:38px;
            margin-bottom:12px;
        }

        .hero-box p{
            font-size:17px;
            line-height:1.7;
            max-width:750px;
        }

        .stats{
            max-width:1200px;
            margin:25px auto;
            padding:0 20px;
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
            gap:20px;
        }

        .stat-card{
            background:#fff;
            border-radius:18px;
            padding:24px;
            box-shadow:0 8px 20px rgba(0,0,0,0.07);
        }

        .stat-card h3{
            color:#555;
            font-size:16px;
            margin-bottom:10px;
        }

        .stat-card .value{
            font-size:30px;
            font-weight:bold;
            color:#e74c3c;
        }

        .section{
            max-width:1200px;
            margin:25px auto 50px;
            padding:0 20px;
        }

        .section-title{
            font-size:28px;
            margin-bottom:18px;
            color:#222;
        }

        .card-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
            gap:22px;
        }

        .card{
            background:#fff;
            border-radius:18px;
            padding:26px;
            box-shadow:0 10px 24px rgba(0,0,0,0.07);
            transition:0.3s;
            border-top:5px solid #e74c3c;
        }

        .card:hover{
            transform:translateY(-6px);
        }

        .card h3{
            margin-bottom:12px;
            font-size:22px;
        }

        .card p{
            color:#666;
            line-height:1.6;
            margin-bottom:18px;
        }

        .card a{
            display:inline-block;
            text-decoration:none;
            background:#e74c3c;
            color:white;
            padding:11px 18px;
            border-radius:10px;
            font-weight:bold;
        }

        .card a:hover{
            background:#c0392b;
        }

        .info-box{
            background:#fff;
            border-radius:18px;
            padding:28px;
            box-shadow:0 10px 24px rgba(0,0,0,0.07);
            margin-top:22px;
        }

        .info-box p{
            color:#555;
            line-height:1.8;
            font-size:16px;
        }

        @media(max-width:768px){
            .navbar{
                padding:16px 20px;
                flex-direction:column;
                gap:14px;
            }

            .hero-box h1{
                font-size:30px;
            }

            .hero-box{
                padding:32px 22px;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="logo">Donation Site</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="causes.php">Causes</a>
            <a href="contact.php">Contact</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="hero">
        <div class="hero-box">
            <h1>Welcome, <?php echo htmlspecialchars($name); ?></h1>
            <p>You are logged in as a user. From this dashboard you can donate, explore causes, contact the team, and stay connected with the mission of helping others.</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h3>Account Type</h3>
            <div class="value">User</div>
        </div>
        <div class="stat-card">
            <h3>Available Actions</h3>
            <div class="value">3+</div>
        </div>
        <div class="stat-card">
            <h3>Status</h3>
            <div class="value">Active</div>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">Quick Actions</h2>
        <div class="card-grid">
            <div class="card">
                <h3>Donate Now</h3>
                <p>Support food, books, clothes, toys, and other social causes directly from the donation page.</p>
                <a href="donate.php">Open Donate</a>
            </div>

            <div class="card">
                <h3>View Causes</h3>
                <p>Explore the available causes and choose where you want to contribute today.</p>
                <a href="causes.php">See Causes</a>
            </div>

            <div class="card">
                <h3>Contact Team</h3>
                <p>Need help or want to share something important with the team? Use the contact page.</p>
                <a href="contact.php">Contact Us</a>
            </div>
        </div>

        <div class="info-box">
            <p><strong>Note:</strong> This dashboard is your personal access area. You can use it to move quickly between donation pages and the main sections of the website while staying logged in securely.</p>
        </div>
    </div>

</body>
</html>