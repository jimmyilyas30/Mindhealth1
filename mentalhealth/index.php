<?php
session_start();
if(!isset($_SESSION['user'])) {
    header('Location: auth/login.php');
    exit;
}
header('Location: views/home.php');
exit;
