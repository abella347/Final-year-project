<?php
// Security utility functions

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function logAction($db, $userId, $action, $detail) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $query = "INSERT INTO system_logs (user_id, action, detail, ip_address) VALUES (:user_id, :action, :detail, :ip)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':action', $action);
    $stmt->bindParam(':detail', $detail);
    $stmt->bindParam(':ip', $ip);
    $stmt->execute();
}

function checkRateLimit($db, $ip, $action, $limit = 5, $minutes = 15) {
    $query = "SELECT COUNT(*) FROM system_logs WHERE ip_address = :ip AND action = :action AND created_at > DATE_SUB(NOW(), INTERVAL :minutes MINUTE)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':ip', $ip);
    $stmt->bindParam(':action', $action);
    $stmt->bindParam(':minutes', $minutes, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchColumn() < $limit;
}
?>
