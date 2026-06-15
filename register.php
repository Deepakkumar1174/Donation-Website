<?php
include 'db.php';

$message = "";

if(isset($_POST['register'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = 'user';

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $message = "Email already exists";

    } else {

        $sql = "INSERT INTO users(name,email,password,role)
                VALUES('$name','$email','$password','$role')";

        if(mysqli_query($conn,$sql)){

            header("Location: login.php");
            exit();

        } else {

            $message = "Registration Failed";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

<link rel="stylesheet" href="assets/css/style.css"></head>

<body>

<div class="auth-page">

<div class="auth-card">

<h2>Join Our Mission</h2>

<p class="auth-subtitle">
Create your account and help people in need.
</p>

<?php if($message!=""){ ?>

<div class="error-msg">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="POST">

<div class="auth-group">

<label>Full Name</label>

<input type="text"
name="name"
class="auth-input"
placeholder="Enter your full name"
required>

</div>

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
placeholder="Create password"
required>

</div>

<button type="submit"
name="register"
class="auth-btn">

Create Account

</button>

</form>

<div class="auth-footer">

Already have account?

<a href="login.php">
Login
</a>

</div>

</div>

</div>

</body>
</html>