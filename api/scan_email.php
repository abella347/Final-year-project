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

$content = trim($_POST['content'] ?? '');
if (empty($content)) {
    echo json_encode(['success' => false, 'message' => 'Email content is required']); exit;
}

$score = 0;
$indicators = [];

try {
    $urgency_words = ['urgent', 'immediately', 'action required', 'suspended', 'limited time', 'unauthorized access'];
    foreach ($urgency_words as $word) {
        if (stripos($content, $word) !== false) {
            $score += 15;
            $indicators[] = "Urgency language detected: '$word'";
        }
    }

    $suspicious_phrases = ['verify your account', 'click here', 'login to your', 'update payment', 'tax refund', 'won a prize'];
    foreach ($suspicious_phrases as $phrase) {
        if (stripos($content, $phrase) !== false) {
            $score += 15;
            $indicators[] = "Suspicious phrase detected: '$phrase'";
        }
    }

    $link_count = substr_count(strtolower($content), 'http');
    if ($link_count > 5) {
        $score += 20;
        $indicators[] = "Excessive number of links found ($link_count)";
    }

    if (preg_match('/\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}/', $content)) {
        $score += 25;
        $indicators[] = "Contains links or references to raw IP addresses";
    }

    if (preg_match_all('/[A-Z]{5,}/', $content, $matches)) {
        if (count($matches[0]) > 3) {
            $score += 10;
            $indicators[] = "Excessive use of capital letters";
        }
    }

    $greetings = ['dear customer', 'dear user', 'valuable member', 'dear sir/madam'];
    foreach ($greetings as $greet) {
        if (stripos($content, $greet) !== false) {
            $score += 10;
            $indicators[] = "Generic greeting used";
        }
    }

    $risk_level = 'Low';
    $recommendation = "This email appears safe.";
    if ($score >= 61) {
        $risk_level = 'High';
        $recommendation = "Warning: This email shows strong signs of a phishing attempt.";
    } elseif ($score >= 31) {
        $risk_level = 'Medium';
        $recommendation = "Caution: This email has some phishing characteristics.";
    }

    $database = new Database();
    $db = $database->getConnection();
    $userId = $_SESSION['user_id'];

    $query = "INSERT INTO email_scans (user_id, content, risk_score, risk_level, analysis_details) VALUES (:user_id, :content, :score, :level, :details)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':content', $content);
    $stmt->bindParam(':score', $score);
    $stmt->bindParam(':level', $risk_level);
    $details = json_encode($indicators);
    $stmt->bindParam(':details', $details);
    $stmt->execute();

    echo json_encode([
        'success' => true,
        'score' => min($score, 100),
        'risk_level' => $risk_level,
        'indicators' => $indicators,
        'recommendation' => $recommendation
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
