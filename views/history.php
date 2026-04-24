<?php
require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();
$userId = $_SESSION['user_id'];

$filter = $_GET['filter'] ?? 'all';
$sort = $_GET['sort'] ?? 'date_desc';

// Build base query parts separately to avoid subquery column issues
$order_by = "ORDER BY created_at DESC";
if ($sort === 'date_asc') $order_by = "ORDER BY created_at ASC";
elseif ($sort === 'risk_desc') $order_by = "ORDER BY risk_score DESC";
elseif ($sort === 'risk_asc') $order_by = "ORDER BY risk_score ASC";

$params = [];

if ($filter === 'url') {
    $query_str = "SELECT 'URL' as type, url as input, risk_level, risk_score, created_at FROM url_scans WHERE user_id = :u1 $order_by";
    $params = [':u1' => $userId];
} elseif ($filter === 'email') {
    $query_str = "SELECT 'Email' as type, LEFT(content, 100) as input, risk_level, risk_score, created_at FROM email_scans WHERE user_id = :u1 $order_by";
    $params = [':u1' => $userId];
} elseif ($filter === 'high') {
    $query_str = "(SELECT 'URL' as type, url as input, risk_level, risk_score, created_at FROM url_scans WHERE user_id = :u1 AND risk_level = 'High')
                  UNION ALL
                  (SELECT 'Email' as type, LEFT(content, 100) as input, risk_level, risk_score, created_at FROM email_scans WHERE user_id = :u2 AND risk_level = 'High')
                  $order_by";
    $params = [':u1' => $userId, ':u2' => $userId];
} else {
    // all
    $query_str = "(SELECT 'URL' as type, url as input, risk_level, risk_score, created_at FROM url_scans WHERE user_id = :u1)
                  UNION ALL
                  (SELECT 'Email' as type, LEFT(content, 100) as input, risk_level, risk_score, created_at FROM email_scans WHERE user_id = :u2)
                  $order_by";
    $params = [':u1' => $userId, ':u2' => $userId];
}

// Pagination
$limit = 20;
$page_num = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$offset = ($page_num - 1) * $limit;

$stmt = $db->prepare($query_str . " LIMIT $limit OFFSET $offset");
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->execute();
$scans = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total for pagination
$total_query = "SELECT COUNT(*) FROM ($query_str) as total_count";
$stmt_total = $db->prepare($total_query);
foreach ($params as $key => $val) {
    $stmt_total->bindValue($key, $val);
}
$stmt_total->execute();
$total_rows = $stmt_total->fetchColumn();
$total_pages = ceil($total_rows / $limit);
?>

<div class="history-container">
    <div class="card glass reveal">
        <div class="card-header flex-header">
            <h3>Scan History</h3>
            <div class="header-actions">
                <form action="dashboard.php" method="GET" class="filter-form">
                    <input type="hidden" name="page" value="history">
                    <select name="filter" onchange="this.form.submit()" class="select-input">
                        <option value="all" <?php echo $filter === 'all' ? 'selected' : ''; ?>>All Scans</option>
                        <option value="url" <?php echo $filter === 'url' ? 'selected' : ''; ?>>URLs Only</option>
                        <option value="email" <?php echo $filter === 'email' ? 'selected' : ''; ?>>Emails Only</option>
                        <option value="high" <?php echo $filter === 'high' ? 'selected' : ''; ?>>High Risk Only</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>
                            <a href="dashboard.php?page=history&filter=<?php echo $filter; ?>&sort=<?php echo $sort === 'date_desc' ? 'date_asc' : 'date_desc'; ?>">
                                Date <i class="fas fa-sort<?php echo strpos($sort, 'date') === 0 ? ($sort === 'date_desc' ? '-down' : '-up') : ''; ?>"></i>
                            </a>
                        </th>
                        <th>Type</th>
                        <th>Input</th>
                        <th>
                            <a href="dashboard.php?page=history&filter=<?php echo $filter; ?>&sort=<?php echo $sort === 'risk_desc' ? 'risk_asc' : 'risk_desc'; ?>">
                                Risk Level <i class="fas fa-sort<?php echo strpos($sort, 'risk') === 0 ? ($sort === 'risk_desc' ? '-down' : '-up') : ''; ?>"></i>
                            </a>
                        </th>
                        <th>Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($scans)): ?>
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fas fa-history"></i>
                            <p>No scans found. <a href="dashboard.php?page=scan-url">Start scanning now</a>.</p>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($scans as $s): ?>
                        <tr>
                            <td><?php echo date('M d, Y H:i', strtotime($s['created_at'])); ?></td>
                            <td><span class="badge-type"><?php echo $s['type']; ?></span></td>
                            <td class="text-truncate" style="max-width: 300px;"><?php echo htmlspecialchars($s['input']); ?></td>
                            <td><span class="badge-risk badge-<?php echo strtolower($s['risk_level']); ?>"><?php echo $s['risk_level']; ?></span></td>
                            <td><strong><?php echo $s['risk_score']; ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <a href="dashboard.php?page=history&filter=<?php echo $filter; ?>&sort=<?php echo $sort; ?>&p=<?php echo max(1, $page_num - 1); ?>" class="btn-page <?php echo $page_num <= 1 ? 'disabled' : ''; ?>">
                <i class="fas fa-chevron-left"></i> Previous
            </a>
            <span class="page-info">Page <?php echo $page_num; ?> of <?php echo $total_pages; ?></span>
            <a href="dashboard.php?page=history&filter=<?php echo $filter; ?>&sort=<?php echo $sort; ?>&p=<?php echo min($total_pages, $page_num + 1); ?>" class="btn-page <?php echo $page_num >= $total_pages ? 'disabled' : ''; ?>">
                Next <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
