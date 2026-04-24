<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime' => 7200, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']); exit;
}

if (!verifyCSRFToken($_POST['_csrf'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Session expired. Refresh and try again.']); exit;
}

$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($new !== $confirm) {
    echo json_encode(['success' => false, 'message' => 'New passwords do not match']); exit;
}

if (strlen($new) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']); exit;
}

try {
    $userId = $_SESSION['user_id'];
    $database = new Database();
    $db = $database->getConnection();

    $stmt = $db->prepare("SELECT password FROM users WHERE id = :id");
    $stmt->bindParam(':id', $userId);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (password_verify($current, $user['password'])) {
        $hashed = password_hash($new, PASSWORD_BCRYPT);
        $update = $db->prepare("UPDATE users SET password = :pass WHERE id = :id");
        $update->bindParam(':pass', $hashed);
        $update->bindParam(':id', $userId);
        
        if ($update->execute()) {
            echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update password']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
