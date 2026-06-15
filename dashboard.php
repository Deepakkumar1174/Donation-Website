<?php
session_start();

if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f4f7fb;
}

.topbar{

    background:#0f766e;

    color:white;

    padding:18px 40px;

    display:flex;

    justify-content:space-between;

    align-items:center;
}

.topbar h2{
    margin:0;
}

.container{

    width:90%;
    margin:auto;

    padding-top:40px;
}

.dashboard-card{

    background:white;

    padding:40px;

    border-radius:20px;

    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.dashboard-card h1{

    color:#0f766e;

    margin-bottom:10px;
}

.dashboard-card p{

    color:#666;

    margin-bottom:25px;
}

.btn{

    display:inline-block;

    padding:12px 22px;

    background:#16a34a;

    color:white;

    text-decoration:none;

    border-radius:8px;

    margin-right:10px;
}

.btn:hover{

    opacity:0.9;
}

</style>

</head>

<body>

<div class="topbar">

<h2>Donation Dashboard</h2>

<div>
<?php echo $_SESSION['user_name']; ?>
</div>

</div>

<div class="container">

<div class="dashboard-card">

<h1>
Welcome,
<?php echo $_SESSION['user_name']; ?>
👋
</h1>

<p>
You are successfully logged into your account.
</p>

<a href="donate.php" class="btn">
Donate Now
</a>

<a href="logout.php" class="btn">
Logout
</a>

</div>

</div>

</body>
</html>