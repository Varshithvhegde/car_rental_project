<?php
session_start();
if (empty($_SESSION['admin'])) {
    header('Location: adminlogin.php');
    exit;
}
