<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login User</title>
    <link rel="shortcut icon" href="asset/Logo remove.png" type="image/x-icon">
    <link rel="stylesheet" href="dist/css/login.css">
</head>
<body>
    <video autoplay muted loop id="myVideo">
        <source src="asset/pemandangan.mp4" type="video/mp4">
    </video>
    <div class="login-box">
        <div class="header-login">
            <img src="asset/KALANA PUTIH.png" alt="Logo Kalana" class="logo-login">
            <h2 class="teks-login">Login</h2>
        </div>
    <form action="proses_login.php" method="POST">
        <div class="user-box">
        <input type="text" name="username" required="">
        <label>Username</label>
        </div>
        <div class="user-box">
        <input type="password" name="password" required="">
        <label>Password</label>
        </div>
        <button type="submit" name="login">Login</button>
    </form>
    </div>
</body>
</html>