<?php
session_start();
if($_SESSION['role'] != "user"){
    header("location:../index.php?pesan=gagal");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User</title>
    <link rel="stylesheet" href="asset/style.css">
</head>
<body>
<div class="dashboard">
    <h1>Dashboard User</h1>
    <p>Selamat datang, <?php echo $_SESSION['username']; ?></p>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>