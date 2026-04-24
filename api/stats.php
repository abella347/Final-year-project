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
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $userId = $_SESSION['user_id'];
    $database = new Database();
    $db = $database->getConnection();

    // Total Scans
    $query = "SELECT COUNT(*) FROM (SELECT id FROM url_scans WHERE user_id = :u1 UNION ALL SELECT id FROM email_scans WHERE user_id = :u2) AS total";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':u1', $userId);
    $stmt->bindParam(':u2', $userId);
    $stmt->execute();
    $totalScans = $stmt->fetchColumn();

    // High Risk Scans
    $query = "SELECT COUNT(*) FROM (SELECT id FROM url_scans WHERE user_id = :u1 AND risk_level = 'High' UNION ALL SELECT id FROM email_scans WHERE user_id = :u2 AND risk_level = 'High') AS high";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':u1', $userId);
    $stmt->bindParam(':u2', $userId);
    $stmt->execute();
    $highRiskScans = $stmt->fetchColumn();

    // Scans Today
    $query = "SELECT COUNT(*) FROM (SELECT id FROM url_scans WHERE user_id = :u1 AND DATE(created_at) = CURDATE() UNION ALL SELECT id FROM email_scans WHERE user_id = :u2 AND DATE(created_at) = CURDATE()) AS today";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':u1', $userId);
    $stmt->bindParam(':u2', $userId);
    $stmt->execute();
    $scansToday = $stmt->fetchColumn();

    // Best Quiz Score
    $query = "SELECT MAX(score) FROM quiz_results WHERE user_id = :userId";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':userId', $userId);
    $stmt->execute();
    $bestScore = $stmt->fetchColumn() ?: 0;

    // Risk Distribution
    $query = "SELECT risk_level, COUNT(*) as count FROM (SELECT risk_level FROM url_scans WHERE user_id = :u1 UNION ALL SELECT risk_level FROM email_scans WHERE user_id = :u2) AS combined GROUP BY risk_level";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':u1', $userId);
    $stmt->bindParam(':u2', $userId);
    $stmt->execute();
    $distribution = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Recent Scans
    $query = "(SELECT 'URL' as type, url as input, risk_level, risk_score, created_at FROM url_scans WHERE user_id = :u1) 
              UNION ALL 
              (SELECT 'Email' as type, LEFT(content, 50) as input, risk_level, risk_score, created_at FROM email_scans WHERE user_id = :u2) 
              ORDER BY created_at DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':u1', $userId);
    $stmt->bindParam(':u2', $userId);
    $stmt->execute();
    $recentScans = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Activity for last 14 days
    $activity = [];
    for ($i = 13; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $query = "SELECT COUNT(*) FROM (SELECT id FROM url_scans WHERE user_id = :u1 AND DATE(created_at) = :d1 UNION ALL SELECT id FROM email_scans WHERE user_id = :u2 AND DATE(created_at) = :d2) AS daily";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':u1', $userId);
        $stmt->bindParam(':u2', $userId);
        $stmt->bindParam(':d1', $date);
        $stmt->bindParam(':d2', $date);
        $stmt->execute();
        $activity[] = [
            'date' => date('M d', strtotime($date)),
            'count' => $stmt->fetchColumn()
        ];
    }

    echo json_encode([
        'success' => true,
        'stats' => [
            'total' => $totalScans,
            'high_risk' => $highRiskScans,
            'today' => $scansToday,
            'best_score' => $bestScore,
            'trend' => '+5%' // Simulated trend
        ],
        'distribution' => $distribution,
        'recent' => $recentScans,
        'activity' => $activity
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
