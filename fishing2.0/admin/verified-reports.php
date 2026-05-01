<?php require_once '../config.php'; requireRole('admin');

$stmt = $pdo->query("SELECT r.*, u.name as reporter_name FROM reports r JOIN users u ON r.user_id = u.user_id WHERE r.status = 'verified' ORDER BY r.created_at DESC");
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verified Reports - FishGuard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand"><i class="fas fa-fish"></i><span>FishGuard Admin</span></div>
            <div class="nav-menu">
                <a href="../index.php">Home</a><a href="dashboard.php">Dashboard</a>
                <a href="new-reports.php">New Reports</a><a href="verified-reports.php" class="active">Verified</a>
                <a href="manage-users.php">Users</a><a href="../logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container"><div class="card"><h2>Verified Reports (<?php echo count($reports); ?>)</h2>
    <div class="table-responsive"><table class="data-table"><thead><tr><th>ID</th><th>Reporter</th><th>Title</th><th>Location</th><th>Date</th><th>Action</th></tr></thead>
    <tbody><?php foreach ($reports as $report): ?><tr><td><?php echo $report['report_id']; ?></td>
    <td><?php echo $report['reporter_name']; ?></td><td><?php echo htmlspecialchars($report['title']); ?></td>
    <td><?php echo $report['location']; ?></td><td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
    <td><a href="view-report.php?id=<?php echo $report['report_id']; ?>" class="btn-sm">View</a></td></tr><?php endforeach; ?>
    </tbody></table></div></div></div>
    <footer><div class="container"><p>&copy; 2025 FishGuard - Admin Panel</p></div></footer>
</body></html>