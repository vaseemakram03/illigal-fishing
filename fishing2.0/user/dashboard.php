<?php require_once '../config.php'; requireLogin();
$user_id = $_SESSION['user_id'];

// Get user statistics
$stmt = $pdo->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending, SUM(CASE WHEN status='verified' THEN 1 ELSE 0 END) as verified, SUM(CASE WHEN status='solved' THEN 1 ELSE 0 END) as solved FROM reports WHERE user_id = ?");
$stmt->execute([$user_id]);
$stats = $stmt->fetch();

// Get recent reports
$stmt = $pdo->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FishGuard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <i class="fas fa-fish"></i>
                <span>FishGuard</span>
            </div>
            <div class="nav-menu">
                <a href="../index.php">Home</a>
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="report.php">New Report</a>
                <a href="my-reports.php">My Reports</a>
                <span class="user-name">Hi, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="../logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
            <p>Track your reports and help protect our oceans</p>
        </div>

        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-number"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Total Reports</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $stats['pending']; ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $stats['verified']; ?></div>
                <div class="stat-label">Verified</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $stats['solved']; ?></div>
                <div class="stat-label">Solved</div>
            </div>
        </div>

        <div class="card">
            <h2>Recent Reports</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>Report ID</th><th>Title</th><th>Date</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                        <tr>
                            <td><?php echo $report['report_id']; ?></td>
                            <td><?php echo htmlspecialchars($report['title']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
                            <td><?php echo getStatusBadge($report['status']); ?></td>
                            <td><a href="report-status.php?id=<?php echo $report['report_id']; ?>" class="btn-sm">View</a></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($reports)): ?>
                        <tr><td colspan="5" class="text-center">No reports yet. <a href="report.php">Create your first report</a></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 FishGuard - Protecting Our Oceans Together</p>
        </div>
    </footer>
</body>
</html>