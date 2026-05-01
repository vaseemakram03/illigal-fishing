<?php 
require_once '../config.php'; 
requireLogin();

$report_id = $_GET['id'] ?? null;
if (!$report_id) {
    header('Location: my-reports.php');
    exit();
}

// Get report details - FIXED: Use proper parameter binding
$stmt = $pdo->prepare("SELECT * FROM reports WHERE report_id = ? AND user_id = ?");
$stmt->execute([$report_id, $_SESSION['user_id']]);
$report = $stmt->fetch();

if (!$report) {
    header('Location: my-reports.php');
    exit();
}

// Get status history
$stmt = $pdo->prepare("SELECT * FROM report_status_history WHERE report_id = ? ORDER BY created_at DESC");
$stmt->execute([$report_id]);
$history = $stmt->fetchAll();

// Get case info if exists
$stmt = $pdo->prepare("SELECT * FROM government_cases WHERE report_id = ?");
$stmt->execute([$report_id]);
$case = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Status - FishGuard</title>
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
                <a href="dashboard.php">Dashboard</a>
                <a href="report.php">New Report</a>
                <a href="my-reports.php">My Reports</a>
                <a href="../logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Report #<?php echo htmlspecialchars($report['report_id']); ?></h2>
            
            <div class="status-section">
                <p><strong>Current Status:</strong> <?php echo getStatusBadge($report['status']); ?></p>
                <p><strong>Priority:</strong> <span class="badge"><?php echo ucfirst($report['priority']); ?></span></p>
                <p><strong>Reported On:</strong> <?php echo date('F d, Y g:i A', strtotime($report['created_at'])); ?></p>
            </div>
            
            <div class="report-details">
                <h3>Report Details</h3>
                <p><strong>Title:</strong> <?php echo htmlspecialchars($report['title']); ?></p>
                <p><strong>Description:</strong></p>
                <p><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($report['location']); ?></p>
                <?php if ($report['latitude'] && $report['longitude']): ?>
                    <p><strong>GPS Coordinates:</strong> <?php echo $report['latitude']; ?>, <?php echo $report['longitude']; ?></p>
                <?php endif; ?>
                <p><strong>Incident Date:</strong> <?php echo date('F d, Y', strtotime($report['incident_date'])); ?></p>
                <?php if ($report['evidence_image']): ?>
                    <p><strong>Evidence:</strong> <a href="../uploads/evidence/<?php echo $report['evidence_image']; ?>" target="_blank" class="btn-sm">View Evidence</a></p>
                <?php endif; ?>
            </div>
            
            <?php if ($case): ?>
            <div class="case-info">
                <h3>Government Case Information</h3>
                <p><strong>Case ID:</strong> <?php echo htmlspecialchars($case['case_id']); ?></p>
                <p><strong>Case Status:</strong> <?php echo ucfirst($case['case_status']); ?></p>
                <p><strong>Investigation Notes:</strong></p>
                <p><?php echo nl2br(htmlspecialchars($case['investigation_notes'] ?? 'No notes yet')); ?></p>
                <?php if ($case['legal_reference']): ?>
                    <p><strong>Legal Reference:</strong> <?php echo htmlspecialchars($case['legal_reference']); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($history)): ?>
            <div class="status-history">
                <h3>Status History</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status Change</th>
                                <th>Changed By</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $item): ?>
                            <tr>
                                <td><?php echo date('M d, Y g:i A', strtotime($item['created_at'])); ?></td>
                                <td><?php echo ucfirst($item['old_status'] ?? 'New') . ' → ' . ucfirst($item['new_status']); ?></td>
                                <td><?php echo htmlspecialchars($item['changed_by']); ?></td>
                                <td><?php echo htmlspecialchars($item['notes'] ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
            
            <div style="margin-top: 20px;">
                <a href="my-reports.php" class="btn btn-outline">← Back to My Reports</a>
                <a href="report.php" class="btn btn-primary">Submit New Report</a>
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