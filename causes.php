<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Causes - Donation.com</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #222;
        }

        header {
            background: #28a745;
            padding: 18px 50px;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            color: #fff;
            font-size: 32px;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
        }

        .hero {
            background: #dff0ea;
            text-align: center;
            padding: 90px 20px;
        }

        .hero h1 {
            font-size: 52px;
            color: #0f6b57;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 20px;
            color: #444;
        }

        .causes-section {
            padding: 70px 50px;
        }

        .causes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .cause-card {
            background: white;
            padding: 35px 25px;
            border-radius: 16px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.08);
            text-align: center;
            transition: 0.3s ease;
        }

        .cause-card:hover {
            transform: translateY(-8px);
        }

        .cause-card h3 {
            font-size: 28px;
            color: #1d4d38;
            margin-bottom: 15px;
        }

        .cause-card p {
            font-size: 17px;
            color: #555;
            line-height: 1.6;
        }

        footer {
            background: #11775f;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 16px;
        }

        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
            }

            nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            nav ul {
                flex-direction: column;
                width: 100%;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero p {
                font-size: 17px;
            }

            .causes-section {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>

<header>
    <nav>
        <div class="logo">Donation.com</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="causes.php">Causes</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
</header>

<section class="hero">
    <h1>Our Causes</h1>
    <p>Choose a cause and help us make a real difference.</p>
</section>

<section class="causes-section">
    <div class="causes-grid">

        <div class="cause-card">
            <h3>Education Help</h3>
            <p>Support children with school fees, books, and study material.</p>
        </div>

        <div class="cause-card">
            <h3>Food Donation</h3>
            <p>Provide meals and nutrition support to poor families.</p>
        </div>

        <div class="cause-card">
            <h3>Medical Support</h3>
            <p>Help patients get medicines, treatment, and emergency care.</p>
        </div>

        <div class="cause-card">
            <h3>Toys Donation</h3>
            <p>Donate toys to bring happiness and smiles to children in need.</p>
        </div>

        <div class="cause-card">
            <h3>Cloth Donation</h3>
            <p>Provide clothes for poor families and people who need daily essentials.</p>
        </div>

        <div class="cause-card">
            <h3>Books Donation</h3>
            <p>Help students and children by giving books for education and learning.</p>
        </div>

        <div class="cause-card">
            <h3>Shelter Support</h3>
            <p>Support homeless and needy people with safe shelter and care.</p>
        </div>

        <div class="cause-card">
            <h3>Child Care</h3>
            <p>Support child welfare, safety, nutrition, and basic daily care.</p>
        </div>

    </div>
</section>

<footer>
    <p>&copy; 2026 Donation.com | All Rights Reserved</p>
</footer>

</body>
</html>