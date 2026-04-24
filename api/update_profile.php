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

$userId = $_SESSION['user_id'];
$database = new Database();
$db = $database->getConnection();

try {
    $updates = [];
    $params = [':id' => $userId];

    // Handle display name update
    $display_name = trim($_POST['display_name'] ?? '');
    if (!empty($display_name)) {
        if (strlen($display_name) < 2 || strlen($display_name) > 50) {
            echo json_encode(['success' => false, 'message' => 'Name must be between 2 and 50 characters']); exit;
        }
        $updates[] = 'display_name = :display_name';
        $params[':display_name'] = $display_name;
        $_SESSION['user_name'] = $display_name;
    }

    // Handle profile picture upload
    $picture_path = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_picture'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed_types)) {
            echo json_encode(['success' => false, 'message' => 'Only JPG, PNG, GIF and WebP images are allowed']); exit;
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'Image must be under 2MB']); exit;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'avatar_' . $userId . '_' . time() . '.' . strtolower($ext);
        $upload_dir = __DIR__ . '/../uploads/avatars/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        // Delete old avatar if exists
        $stmt = $db->prepare("SELECT profile_picture FROM users WHERE id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $old = $stmt->fetchColumn();
        if ($old && file_exists(__DIR__ . '/../' . $old)) {
            @unlink(__DIR__ . '/../' . $old);
        }

        if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
            $picture_path = 'uploads/avatars/' . $filename;
            $updates[] = 'profile_picture = :profile_picture';
            $params[':profile_picture'] = $picture_path;
            $_SESSION['profile_picture'] = $picture_path;
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to upload image']); exit;
        }
    }

    if (empty($updates)) {
        echo json_encode(['success' => false, 'message' => 'No changes to save']); exit;
    }

    $sql = 'UPDATE users SET ' . implode(', ', $updates) . ' WHERE id = :id';
    $stmt = $db->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->execute();

    echo json_encode([
        'success' => true,
        'message' => 'Profile updated successfully',
        'display_name' => $display_name ?: null,
        'profile_picture' => $picture_path ? (rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/' . $picture_path) : null
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
