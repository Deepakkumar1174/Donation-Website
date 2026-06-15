<?php
include 'db.php';
$currentPage = 'donate';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $cause_name = trim($_POST['cause_name']);
    $amount = trim($_POST['amount']);
    $message = trim($_POST['message']);

    if ($name == "" || $email == "" || $cause_name == "" || $amount == "") {
        $error = "Name, email, cause, and amount are required.";
    } elseif (!is_numeric($amount) || $amount <= 0) {
        $error = "Please enter a valid donation amount.";
    } else {
        $stmt = $conn->prepare("INSERT INTO donations (name, email, cause_name, amount, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $name, $email, $cause_name, $amount, $message);

        if ($stmt->execute()) {
            $success = "Thank you! Your donation has been submitted successfully.";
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
    <title>Donate - Donation.com</title>
   <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-page">

<div class="auth-card">

<h2>Make a Donation</h2>

<p class="auth-subtitle">
Your small help can change someone's life.
</p>

<form method="POST">

<div class="auth-group">

<label>Full Name</label>

<input type="text"
name="name"
class="auth-input"
placeholder="Enter your name"
value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>"
required>

</div>

<div class="auth-group">

<label>Email Address</label>

<input type="email"
name="email"
class="auth-input"
placeholder="Enter your email"
value="<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>"
required>

</div>

<div class="auth-group">

<label>Select Cause</label>

<select name="cause_name" class="auth-input" required>
    <option value="">Choose a cause</option>
    <option value="Education Help">Education Help</option>
    <option value="Food Donation">Food Donation</option>
    <option value="Medical Support">Medical Support</option>
    <option value="Toys Donation">Toys Donation</option>
    <option value="Cloth Donation">Cloth Donation</option>
    <option value="Books Donation">Books Donation</option>
    <option value="Shelter Support">Shelter Support</option>
    <option value="Child Care">Child Care</option>
</select>

</div>

<div class="auth-group">

<label>Donation Amount</label>

<input type="number"
name="amount"
class="auth-input"
placeholder="Enter amount"
required>

</div>

<div class="auth-group">

<label>Message (Optional)</label>

<textarea name="message" class="auth-input" placeholder="Any message..."></textarea>

</div>

<button type="submit" class="auth-btn">
Donate Now
</button>

</form>

</div>

</div>
</body>
</html>