<?php
require_once "../class/auth.php";

$auth = new Auth();

$username = $_POST['username'];
$password = $_POST['password'];

$auth->login($username, $password);
?>