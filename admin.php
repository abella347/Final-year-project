<?php
require_once 'includes/auth.php';
require_once 'includes/security.php';
require_once 'config/database.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// System Stats
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalScans = $db->query("SELECT (SELECT COUNT(*) FROM url_scans) + (SELECT COUNT(*) FROM email_scans)")->fetchColumn();
$scansToday = $db->query("SELECT (SELECT COUNT(*) FROM url_scans WHERE DATE(created_at) = CURDATE()) + (SELECT COUNT(*) FROM email_scans WHERE DATE(created_at) = CURDATE())")->fetchColumn();
$highRiskTotal = $db->query("SELECT (SELECT COUNT(*) FROM url_scans WHERE risk_level = 'High') + (SELECT COUNT(*) FROM email_scans WHERE risk_level = 'High')")->fetchColumn();

// Users Table
$users = $db->query("SELECT u.*, (SELECT COUNT(*) FROM url_scans WHERE user_id = u.id) + (SELECT COUNT(*) FROM email_scans WHERE user_id = u.id) as scan_count FROM users u ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// System Logs
$logs = $db->query("SELECT l.*, u.email FROM system_logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY created_at DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - PhishGuard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page">
    <div class="dashboard-container">
        <!-- Reusing Sidebar with Admin Context -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="logo">
                    <i class="fas fa-shield-halved"></i>
                    <span>PhishGuard</span>
                </a>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-arrow-left"></i> <span>Back to App</span></a></li>
                    <li class="active"><a href="admin.php"><i class="fas fa-user-shield"></i> <span>Admin Overview</span></a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info">
                    <img src="https://i.pravatar.cc/150?u=admin" alt="Admin">
                    <div class="user-details">
                        <h4>Admin Panel</h4>
                        <p><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h2 class="page-title">System Administration</h2>
            </header>

            <div class="content-wrapper">
                <div class="stats-grid">
                    <div class="stat-card glass">
                        <div class="stat-body">
                            <h3><?php echo $totalUsers; ?></h3>
                            <p>Total Users</p>
                        </div>
                    </div>
                    <div class="stat-card glass">
                        <div class="stat-body">
                            <h3><?php echo $totalScans; ?></h3>
                            <p>Total Scans</p>
                        </div>
                    </div>
                    <div class="stat-card glass">
                        <div class="stat-body">
                            <h3><?php echo $scansToday; ?></h3>
                            <p>Scans Today</p>
                        </div>
                    </div>
                    <div class="stat-card glass">
                        <div class="stat-body">
                            <h3><?php echo $highRiskTotal; ?></h3>
                            <p>High Risk Threats</p>
                        </div>
                    </div>
                </div>

                <div class="card glass mb-4">
                    <div class="card-header">
                        <h3>User Management</h3>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Scans</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                <tr>
                                    <td>#<?php echo $u['id']; ?></td>
                                    <td><?php echo htmlspecialchars($u['name']); ?></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td><span class="badge-type"><?php echo $u['role']; ?></span></td>
                                    <td><?php echo $u['scan_count']; ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($u['created_at'])); ?></td>
                                    <td>
                                        <button class="btn-icon" title="Toggle Role"><i class="fas fa-sync"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card glass">
                    <div class="card-header">
                        <h3>System Logs (Recent 50)</h3>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Detail</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $l): ?>
                                <tr>
                                    <td><?php echo date('H:i:s', strtotime($l['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($l['email'] ?? 'System'); ?></td>
                                    <td><span class="badge-type"><?php echo $l['action']; ?></span></td>
                                    <td><?php echo htmlspecialchars($l['detail']); ?></td>
                                    <td><code><?php echo $l['ip_address']; ?></code></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
