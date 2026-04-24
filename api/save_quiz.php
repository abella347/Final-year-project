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

$score = intval($_POST['score'] ?? 0);
$total = intval($_POST['total'] ?? 10);
$userId = $_SESSION['user_id'];

try {
    $database = new Database();
    $db = $database->getConnection();

    $query = "INSERT INTO quiz_results (user_id, score, total) VALUES (:user_id, :score, :total)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':score', $score);
    $stmt->bindParam(':total', $total);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Quiz result saved']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save quiz result']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
