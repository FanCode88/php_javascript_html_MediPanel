<?php
session_start();

define('BASE_URL', '/MediPanel');

if (!isset($_SESSION['admin'])) {
    header("Location: " . BASE_URL . "/admin/Login/login.php");
    exit;
}
