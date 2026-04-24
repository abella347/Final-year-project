<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime' => 7200, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCSRFToken($_POST['_csrf'] ?? '')) {
        try {
            $userId = $_SESSION['user_id'];
            $database = new Database();
            $db = $database->getConnection();

            // Delete user and cascade deletes will handle related records if FKs are set, 
            // otherwise delete manually.
            $db->prepare("DELETE FROM url_scans WHERE user_id = :id")->execute([':id' => $userId]);
            $db->prepare("DELETE FROM email_scans WHERE user_id = :id")->execute([':id' => $userId]);
            $db->prepare("DELETE FROM quiz_results WHERE user_id = :id")->execute([':id' => $userId]);
            $db->prepare("DELETE FROM system_logs WHERE user_id = :id")->execute([':id' => $userId]);
            
            $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => $userId]);

            session_destroy();
            header('Location: ../index.php?message=account_deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ../dashboard.php?page=settings&error=delete_failed');
            exit;
        }
    } else {
        header('Location: ../dashboard.php?page=settings&error=invalid_csrf');
        exit;
    }
} else {
    header('Location: ../dashboard.php?page=settings');
    exit;
}
?>
