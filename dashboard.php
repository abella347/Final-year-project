<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

require_once 'includes/auth.php';
require_once 'includes/security.php';
require_once 'config/database.php';

requireLogin();

$page = $_GET['page'] ?? 'home';
$user_name = $_SESSION['user_name'];
$user_id = $_SESSION['user_id'];

// Get display_name and profile_picture
$_db = new Database();
$_conn = $_db->getConnection();
$stmt_profile = $_conn->prepare("SELECT display_name, profile_picture FROM users WHERE id = :id");
$stmt_profile->bindParam(':id', $user_id);
$stmt_profile->execute();
$profile = $stmt_profile->fetch(PDO::FETCH_ASSOC);
$display_name = !empty($profile['display_name']) ? $profile['display_name'] : $user_name;
$profile_picture = !empty($profile['profile_picture']) 
    ? rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/' . $profile['profile_picture']
    : 'https://i.pravatar.cc/150?u=' . $user_id;
$role = $_SESSION['role'];

// Ensure CSRF token exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get user email from DB if not in session
if (!isset($_SESSION['user_email'])) {
    $database = new Database();
    $db = $database->getConnection();
    $stmt = $db->prepare("SELECT email FROM users WHERE id = :id");
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    $_SESSION['user_email'] = $stmt->fetchColumn();
}
$user_email = $_SESSION['user_email'];

$page_titles = [
    'home' => 'Dashboard Overview',
    'scan-url' => 'URL Scanner',
    'scan-email' => 'Email Content Scanner',
    'quiz' => 'Awareness Quiz',
    'history' => 'Scan History',
    'settings' => 'Account Settings'
];

$current_title = $page_titles[$page] ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_title; ?> - PhishGuard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.BASE_URL = '<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') ?>';
        window.CSRF_TOKEN = '<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES) ?>';
    </script>
</head>
<body class="dashboard-page">
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="logo">
                    <i class="fas fa-shield-halved"></i>
                    <span>PhishGuard</span>
                </a>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="<?php echo $page === 'home' ? 'active' : ''; ?>">
                        <a href="dashboard.php">
                            <i class="fas fa-th-large"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="<?php echo $page === 'scan-url' ? 'active' : ''; ?>">
                        <a href="dashboard.php?page=scan-url">
                            <i class="fas fa-link"></i>
                            <span>Scan URL</span>
                        </a>
                    </li>
                    <li class="<?php echo $page === 'scan-email' ? 'active' : ''; ?>">
                        <a href="dashboard.php?page=scan-email">
                            <i class="fas fa-envelope-open-text"></i>
                            <span>Scan Email</span>
                        </a>
                    </li>
                    <li class="<?php echo $page === 'quiz' ? 'active' : ''; ?>">
                        <a href="dashboard.php?page=quiz">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Awareness Quiz</span>
                        </a>
                    </li>
                    <li class="<?php echo $page === 'history' ? 'active' : ''; ?>">
                        <a href="dashboard.php?page=history">
                            <i class="fas fa-history"></i>
                            <span>History</span>
                        </a>
                    </li>
                    <li class="<?php echo $page === 'settings' ? 'active' : ''; ?>">
                        <a href="dashboard.php?page=settings">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                    <?php if ($role === 'admin'): ?>
                    <li>
                        <a href="admin.php">
                            <i class="fas fa-user-shield"></i>
                            <span>Admin Panel</span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <img src="<?php echo htmlspecialchars($profile_picture); ?>" alt="User" id="sidebar-avatar">
                    <div class="user-details">
                        <h4 id="sidebar-display-name"><?php echo htmlspecialchars($display_name); ?></h4>
                        <p><?php echo htmlspecialchars($user_email); ?></p>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-left">
                    <button id="sidebar-toggle" class="mobile-only theme-btn">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 class="page-title"><?php echo $current_title; ?></h2>
                </div>
                <div class="top-bar-right">
                    <button id="theme-toggle" class="theme-btn">
                        <i class="fas fa-moon"></i>
                    </button>
                    <div class="notifications">
                        <i class="fas fa-bell"></i>
                        <span class="badge"></span>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <?php
                $view_path = "views/{$page}.php";
                if ($page === 'home') $view_path = "views/dashboard_home.php";
                
                if (file_exists($view_path)) {
                    include $view_path;
                } else {
                    echo "<div class='alert alert-danger'>Page not found.</div>";
                }
                ?>
            </div>
        </main>
    </div>

    <!-- Toast Notifications Container -->
    <div id="toast-container"></div>

    <script src="assets/js/app.js"></script>
    <script src="assets/js/dashboard_logic.js"></script>
</body>
</html>
