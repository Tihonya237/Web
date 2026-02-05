<?php
session_start();
unset($_SESSION['id']);
unset($_SESSION['login']);
unset($_SESSION['password']);
unset($_SESSION['FLName']);
unset($_SESSION['admin']);
header("Location: index.php");
?>