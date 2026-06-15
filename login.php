<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, name, email, role FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = isset($user['role']) && $user['role'] !== '' ? strtolower($user['role']) : 'user';

        if($_SESSION['role'] === 'admin'){
            header("Location: admin_dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();

    } else {

        $message = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="auth-page">

<div class="auth-card">

<h2>Welcome Back</h2>

<p class="auth-subtitle">
Login to continue your donation journey.
</p>

<?php if($message!=""){ ?>

<div class="error-msg">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="POST">

<div class="auth-group">

<label>Email Address</label>

<input type="email"
name="email"
class="auth-input"
placeholder="Enter your email"
required>

</div>

<div class="auth-group">

<label>Password</label>

<input type="password"
name="password"
class="auth-input"
placeholder="Enter your password"
required>

</div>

<button type="submit"
name="login"
class="auth-btn">

Login Now

</button>

</form>

<div class="auth-footer">

Don't have an account?

<a href="register.php">
Register
</a>

</div>

</div>

</div>

</body>
</html>