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

$url = trim($_POST['url'] ?? '');
if (empty($url)) {
    echo json_encode(['success' => false, 'message' => 'URL is required']); exit;
}

// Auto-prepend http:// if missing
if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
    $url = "http://" . $url;
}

$score = 0;
$indicators = [];

try {
    $host = parse_url($url, PHP_URL_HOST) ?? '';
    $is_ip = preg_match('/^\d{1,3}(\.\d{1,3}){3}$/', $host);

    // --- Rule 1: IP address instead of domain ---
    if ($is_ip) {
        $score += 30;
        $indicators[] = "URL uses a raw IP address instead of a domain name";
    }

    // --- Rule 2: Domain does not exist (Windows-safe: gethostbyname fallback) ---
    if ($host && !$is_ip) {
        $resolved = false;
        if (function_exists('dns_get_record')) {
            $dns = @dns_get_record($host, DNS_A | DNS_AAAA);
            $resolved = ($dns !== false && count($dns) > 0);
        }
        if (!$resolved) {
            // Fallback: gethostbyname returns the input unchanged if not found
            $ip = @gethostbyname($host);
            $resolved = ($ip !== $host);
        }
        if (!$resolved) {
            $score += 45;
            $indicators[] = "Domain \"$host\" does not exist or cannot be resolved — likely fake";
        }
    }

    // --- Rule 3: Excessively long URL ---
    if (strlen($url) > 75) {
        $score += 20;
        $indicators[] = "Excessively long URL (often used to hide malicious parts)";
    }

    // --- Rule 4: Too many subdomains ---
    if ($host && substr_count($host, '.') > 3) {
        $score += 15;
        $indicators[] = "High number of subdomains detected";
    }

    // --- Rule 5: Suspicious keywords in URL ---
    $keywords = ['login', 'verify', 'secure', 'update', 'bank', 'account', 'signin', 'wp-admin', 'confirm', 'password', 'credential'];
    foreach ($keywords as $kw) {
        if (stripos($url, $kw) !== false) {
            $score += 10;
            $indicators[] = "Contains suspicious keyword: '$kw'";
        }
    }

    // --- Rule 6: HTTP + sensitive keywords (not HTTPS) ---
    $is_https = (stripos($url, 'https://') === 0);
    if (!$is_https) {
        $has_kw = false;
        foreach ($keywords as $kw) { if (stripos($url, $kw) !== false) { $has_kw = true; break; } }
        if ($has_kw) {
            $score += 25;
            $indicators[] = "Non-secure connection (HTTP) with sensitive keywords";
        }
    }

    // --- Rule 7: Suspicious TLDs ---
    $suspicious_tlds = ['.xyz', '.tk', '.ml', '.ga', '.cf', '.top', '.win', '.bid', '.click', '.link', '.gq'];
    foreach ($suspicious_tlds as $tld) {
        if ($host && (substr($host, -strlen($tld)) === $tld || stripos($host, $tld . '.') !== false)) {
            $score += 25;
            $indicators[] = "Uses a suspicious Top-Level Domain ($tld)";
            break;
        }
    }

    // --- Rule 8: Typosquatting / homograph (digits replacing letters) ---
    if ($host && preg_match('/(?<![0-9])[0o][0o](?![0-9])|[1il]{2,}|rn(?=[a-z])/i', $host)) {
        $score += 20;
        $indicators[] = "Possible typosquatting: characters mimicking letters detected in domain";
    }

    // --- Rule 9: URL shorteners ---
    $shorteners = ['bit.ly', 'tinyurl.com', 't.co', 'goo.gl', 'ow.ly', 'is.gd', 'buff.ly', 'rb.gy', 'cutt.ly'];
    foreach ($shorteners as $s) {
        if ($host && stripos($host, $s) !== false) {
            $score += 15;
            $indicators[] = "URL shortener detected — final destination is hidden";
            break;
        }
    }

    // --- Rule 10: Special characters / encoded sequences in URL path ---
    $path = parse_url($url, PHP_URL_PATH) ?? '';
    if (substr_count($url, '%') > 3) {
        $score += 15;
        $indicators[] = "Excessive URL-encoded characters — often used to disguise malicious URLs";
    }

    $risk_level = 'Low';
    $recommendation = "This URL appears to be safe based on our analysis.";
    if ($score >= 50) {
        $risk_level = 'High';
        $recommendation = "Do not visit this URL. It shows strong signs of phishing or fraud.";
    } elseif ($score >= 25) {
        $risk_level = 'Medium';
        $recommendation = "Exercise caution. This URL has suspicious characteristics.";
    }

    $database = new Database();
    $db = $database->getConnection();
    $userId = $_SESSION['user_id'];

    $query = "INSERT INTO url_scans (user_id, url, risk_score, risk_level, analysis_details) VALUES (:user_id, :url, :score, :level, :details)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':url', $url);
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
        'recommendation' => $recommendation,
        'url' => $url
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
