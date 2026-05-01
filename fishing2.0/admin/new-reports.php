<?php require_once '../config.php'; requireRole('admin');

// Get pending reports
$stmt = $pdo->query("SELECT r.*, u.name as reporter_name, u.email as reporter_email FROM reports r JOIN users u ON r.user_id = u.user_id WHERE r.status = 'pending' ORDER BY r.priority DESC, r.created_at ASC");
$pendingReports = $stmt->fetchAll();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $report_id = $_POST['report_id'];
    $new_status = $_POST['new_status'];
    $notes = $_POST['notes'] ?? '';
    
    $stmt = $pdo->prepare("UPDATE reports SET status = ?, updated_at = NOW() WHERE report_id = ?");
    $stmt->execute([$new_status, $report_id]);
    
    // Insert into history
    $stmt = $pdo->prepare("INSERT INTO report_status_history (report_id, new_status, changed_by, notes) VALUES (?, ?, ?, ?)");
    $stmt->execute([$report_id, $new_status, $_SESSION['user_id'], $notes]);
    
    // If verified, assign to government
    if ($new_status == 'verified') {
        // Get available government official
        $stmt = $pdo->query("SELECT user_id FROM users WHERE role = 'government' LIMIT 1");
        $gov = $stmt->fetch();
        if ($gov) {
            $case_id = generateCaseId();
            $stmt = $pdo->prepare("INSERT INTO government_cases (case_id, report_id, assigned_to, assigned_by, case_status) VALUES (?, ?, ?, ?, 'open')");
            $stmt->execute([$case_id, $report_id, $gov['user_id'], $_SESSION['user_id']]);
        }
    }
    
    header("Refresh:0");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Reports - FishGuard</title>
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
                <a href="dashboard.php">Dashboard</a>
                <a href="new-reports.php" class="active">New Reports</a>
                <a href="verified-reports.php">Verified</a>
                <a href="manage-users.php">Users</a>
                <a href="../logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Pending Reports (<?php echo count($pendingReports); ?>)</h2>
            
            <?php foreach ($pendingReports as $report): ?>
            <div class="report-card">
                <h3><?php echo htmlspecialchars($report['title']); ?></h3>
                <p><strong>Report ID:</strong> <?php echo $report['report_id']; ?></p>
                <p><strong>Reporter:</strong> <?php echo htmlspecialchars($report['reporter_name']); ?> (<?php echo $report['reporter_email']; ?>)</p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($report['location']); ?></p>
                <p><strong>Priority:</strong> <span class="badge"><?php echo ucfirst($report['priority']); ?></span></p>
                <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                
                <form method="POST" action="" class="inline-form">
                    <input type="hidden" name="report_id" value="<?php echo $report['report_id']; ?>">
                    <select name="new_status" required>
                        <option value="verified">Verify Report</option>
                        <option value="in-progress">Mark In Progress</option>
                        <option value="rejected">Reject Report</option>
                    </select>
                    <textarea name="notes" placeholder="Add notes..."></textarea>
                    <button type="submit" name="action" class="btn btn-primary">Update Status</button>
                    <a href="view-report.php?id=<?php echo $report['report_id']; ?>" class="btn btn-outline">View Full Details</a>
                </form>
            </div>
            <?php endforeach; ?>
            
            <?php if (empty($pendingReports)): ?>
            <p class="text-center">No pending reports. Great job! 🎉</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 FishGuard - Admin Panel</p>
        </div>
    </footer>
</body>
</html>