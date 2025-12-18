<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 0) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="login-box">
    <h2>Halaman Admin</h2>
    <p>Selamat datang, <b><?= $_SESSION['username']; ?></b></p>
    <br>
    <a href="logout.php"><button>Logout</button></a>
</div>

</body>
</html>