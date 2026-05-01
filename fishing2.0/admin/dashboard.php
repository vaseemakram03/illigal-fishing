<?php require_once '../config.php'; requireRole('admin');

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total_reports FROM reports");
$totalReports = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as pending FROM reports WHERE status = 'pending'");
$pending = $stmt->fetch()['pending'];

$stmt = $pdo->query("SELECT COUNT(*) as verified FROM reports WHERE status = 'verified'");
$verified = $stmt->fetch()['verified'];

$stmt = $pdo->query("SELECT COUNT(*) as solved FROM reports WHERE status = 'solved'");
$solved = $stmt->fetch()['solved'];

$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE role = 'user'");
$totalUsers = $stmt->fetch()['total_users'];

// Get recent reports
$stmt = $pdo->query("SELECT r.*, u.name as reporter FROM reports r JOIN users u ON r.user_id = u.user_id ORDER BY r.created_at DESC LIMIT 10");
$recentReports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FishGuard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <i class="fas fa-fish"></i>
                <span>FishGuard Admin</span>
            </div>
            <div class="nav-menu">
                <a href="../index.php">Home</a>
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="new-reports.php">New Reports</a>
                <a href="verified-reports.php">Verified</a>
                <a href="manage-users.php">Users</a>
                <a href="reports-history.php">History</a>
                <span class="user-name">Admin: <?php echo $_SESSION['name']; ?></span>
                <a href="../logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <p>Manage reports, users, and oversee operations</p>
        </div>

        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-number"><?php echo $totalReports; ?></div>
                <div class="stat-label">Total Reports</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $pending; ?></div>
                <div class="stat-label">Pending Review</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $verified; ?></div>
                <div class="stat-label">Verified</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $solved; ?></div>
                <div class="stat-label">Solved</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $totalUsers; ?></div>
                <div class="stat-label">Citizens</div>
            </div>
        </div>

        <div class="card">
            <h2>Recent Reports</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Reporter</th><th>Title</th><th>Date</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentReports as $report): ?>
                        <tr>
                            <td><?php echo $report['report_id']; ?></td>
                            <td><?php echo $report['reporter']; ?></td>
                            <td><?php echo htmlspecialchars($report['title']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
                            <td><?php echo getStatusBadge($report['status']); ?></td>
                            <td><a href="view-report.php?id=<?php echo $report['report_id']; ?>" class="btn-sm">Review</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 FishGuard - Admin Panel</p>
        </div>
    </footer>
</body>
</html>