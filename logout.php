<?php
require_once 'includes/auth.php';
require_once 'includes/security.php';
require_once 'config/database.php';

if (isLoggedIn()) {
    $database = new Database();
    $db = $database->getConnection();
    logAction($db, $_SESSION['user_id'], 'logout', 'User logged out');
}

session_unset();
session_destroy();

header("Location: login.php");
exit();
?>
