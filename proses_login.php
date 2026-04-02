<?php
session_start();
include 'database/database.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query(
    $conn, 
    "SELECT * FROM users WHERE username='$username' AND password='$password'"
);

$data = mysqli_fetch_array($query);
$cek = mysqli_num_rows($query);

if ($cek > 0) {
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $data['role'];

    if ($data['role'] == "admin") {
        header("location:dashboard_admin.php");
    } elseif ($data['role'] == "user") {
        header("location:dashboard_user.php");
    } else {
        // Bagian ini tadi yang bikin error, Bro
        echo "<script>
                alert('Login Gagal: Role tidak dikenali.');
                window.location.href='index.php';
              </script>";
    }
} else {
    // Tambahin ini juga biar kalau username/password salah ada notifnya
    echo "<script>
            alert('Login Gagal: Username atau Password salah!');
            window.location.href='index.php';
          </script>";
}
?>