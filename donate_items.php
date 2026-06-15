<?php
session_start();
include 'db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $item_category = trim($_POST['item_category']);
    $item_name = trim($_POST['item_name']);
    $quantity = trim($_POST['quantity']);
    $condition = trim($_POST['condition']);
    $description = trim($_POST['description']);
    $address = trim($_POST['address']);

    if ($name == "" || $email == "" || $phone == "" || $item_category == "" || $item_name == "" || $quantity == "") {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO item_donations (name, email, phone, item_category, item_name, quantity, `condition`, description, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $name, $email, $phone, $item_category, $item_name, $quantity, $condition, $description, $address);

        if ($stmt->execute()) {
            $success = "Thank you! Your item donation request has been submitted successfully. We will contact you soon.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate Items - Donation.com</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .donate-items-hero {
            background: linear-gradient(135deg, #0b6b57 0%, #1d9970 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .donate-items-hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .donate-items-hero p {
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto;
        }
        .items-container {
            max-width: 900px;
            margin: 60px auto;
            padding: 0 20px;
        }
        .items-card {
            background: white;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .items-card h2 {
            color: #0b6b57;
            margin-bottom: 30px;
            font-size: 28px;
            text-align: center;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-row.full {
            grid-template-columns: 1fr;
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
        .form-group label .required {
            color: #d32f2f;
            margin-left: 2px;
        }
        .form-group input,
        .form-group select,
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
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #0b6b57;
            box-shadow: 0 0 8px rgba(11, 107, 87, 0.2);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .form-group select {
            cursor: pointer;
        }
        .submit-btn {
            background: #0b6b57;
            color: white;
            padding: 14px 40px;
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
            color: #2e7d32;
            padding: 15px;
            background: #e8f5e9;
            margin-bottom: 25px;
            border-radius: 6px;
            border-left: 4px solid #4caf50;
            font-weight: 500;
        }
        .error-message {
            color: #d32f2f;
            padding: 15px;
            background: #ffebee;
            margin-bottom: 25px;
            border-radius: 6px;
            border-left: 4px solid #d32f2f;
            font-weight: 500;
        }
        .info-section {
            background: #f0f9f7;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 5px solid #0b6b57;
        }
        .info-section h3 {
            color: #0b6b57;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .info-section ul {
            margin: 0;
            padding-left: 20px;
            color: #555;
        }
        .info-section li {
            margin-bottom: 8px;
            line-height: 1.6;
        }
        @media (max-width: 768px) {
            .donate-items-hero h1 {
                font-size: 32px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .items-card {
                padding: 30px;
            }
            .items-container {
                margin: 40px auto;
            }
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="donate-items-hero">
    <h1>Donate Items & Goods</h1>
    <p>Help others by donating clothes, books, toys, food items, and other essentials they need.</p>
</div>

<div class="items-container">
    <div class="items-card">
        <h2>Register Your Item Donation</h2>
        
        <div class="info-section">
            <h3>📦 What You Can Donate:</h3>
            <ul>
                <li><strong>Clothes:</strong> New or gently used clothes in good condition</li>
                <li><strong>Books:</strong> Educational books, novels, and reference materials</li>
                <li><strong>Toys:</strong> Safe, clean toys for children</li>
                <li><strong>Stationery:</strong> Books, pens, pencils, notebooks</li>
                <li><strong>Food Items:</strong> Non-perishable food items (Rice, pulses, oil, etc.)</li>
                <li><strong>Electronics:</strong> Working laptops, phones, tablets</li>
                <li><strong>Furniture:</strong> Tables, chairs, shelves in good condition</li>
                <li><strong>Other Items:</strong> Any other useful items you want to donate</li>
            </ul>
        </div>

        <?php 
        if($success != "") {
            echo "<div class='success-message'>$success</div>";
        }
        if($error != "") {
            echo "<div class='error-message'>$error</div>";
        }
        ?>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="name" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Phone Number <span class="required">*</span></label>
                    <input type="tel" name="phone" placeholder="Enter your contact number" required>
                </div>
                <div class="form-group">
                    <label>Item Category <span class="required">*</span></label>
                    <select name="item_category" required>
                        <option value="">Select a category</option>
                        <option value="Clothes">Clothes</option>
                        <option value="Books">Books</option>
                        <option value="Toys">Toys</option>
                        <option value="Stationery">Stationery</option>
                        <option value="Food Items">Food Items</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Furniture">Furniture</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Item Name <span class="required">*</span></label>
                    <input type="text" name="item_name" placeholder="What item do you want to donate?" required>
                </div>
                <div class="form-group">
                    <label>Quantity <span class="required">*</span></label>
                    <input type="text" name="quantity" placeholder="e.g., 5 shirts, 10 books, 1 table" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Condition <span class="required">*</span></label>
                    <select name="condition" required>
                        <option value="">Select condition</option>
                        <option value="Like New">Like New</option>
                        <option value="Good">Good</option>
                        <option value="Fair">Fair</option>
                        <option value="Needs Repair">Needs Repair</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Address <span class="required">*</span></label>
                    <input type="text" name="address" placeholder="Your location/address" required>
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label>Item Description (Optional)</label>
                    <textarea name="description" placeholder="Describe the items in detail (size, color, quantity, any damages, etc.)"></textarea>
                </div>
            </div>

            <button type="submit" class="submit-btn">Submit Item Donation</button>
        </form>

        <div class="info-section" style="margin-top: 40px;">
            <h3>ℹ️ Next Steps:</h3>
            <ul>
                <li>Our team will review your donation request</li>
                <li>We will contact you within 24-48 hours</li>
                <li>We can arrange pickup or you can drop off the items</li>
                <li>Items will be distributed to those in need</li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>
