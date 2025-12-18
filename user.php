<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 1) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman User</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="login-box">
    <h2>Halaman User</h2>
    <p>Selamat datang, <b><?= $_SESSION['username']; ?></b></p>
    <br>
    <a href="logout.php"><button>Logout</button></a>
</div>

</body>
</html>