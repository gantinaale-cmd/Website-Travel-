<?php
session_start();
if($_SESSION['role'] != "admin"){
    header("location:../index.php?pesan=gagal");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="/style/style.css">
</head>
<body>
<div class="dashboard">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, <?php echo $_SESSION['username']; ?></p>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>
