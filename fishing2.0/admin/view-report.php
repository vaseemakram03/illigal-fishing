<?php require_once '../config.php'; requireRole('admin');

$report_id = $_GET['id'] ?? null;
if (!$report_id) { header('Location: dashboard.php'); exit(); }

$stmt = $pdo->prepare("SELECT r.*, u.name as reporter_name, u.email as reporter_email FROM reports r JOIN users u ON r.user_id = u.user_id WHERE r.report_id = ?");
$stmt->execute([$report_id]); $report = $stmt->fetch();
if (!$report) { header('Location: dashboard.php'); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_status = $_POST['new_status']; $notes = $_POST['notes'] ?? '';
    $stmt = $pdo->prepare("UPDATE reports SET status = ?, updated_at = NOW() WHERE report_id = ?");
    $stmt->execute([$new_status, $report_id]);
    $stmt = $pdo->prepare("INSERT INTO report_status_history (report_id, new_status, changed_by, notes) VALUES (?, ?, ?, ?)");
    $stmt->execute([$report_id, $new_status, $_SESSION['user_id'], $notes]);
    header("Location: view-report.php?id=$report_id");
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>View Report - FishGuard</title>
<link rel="stylesheet" href="../css/style.css"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></head>
<body>
<nav class="navbar"><div class="container"><div class="nav-brand"><i class="fas fa-fish"></i><span>FishGuard Admin</span></div>
<div class="nav-menu"><a href="../index.php">Home</a><a href="dashboard.php">Dashboard</a><a href="new-reports.php">New Reports</a>
<a href="../logout.php" class="btn-logout">Logout</a></div></div></nav>
<div class="container"><div class="card"><h2>Report Details: <?php echo $report['report_id']; ?></h2>
<p><strong>Status:</strong> <?php echo getStatusBadge($report['status']); ?></p>
<p><strong>Reporter:</strong> <?php echo $report['reporter_name']; ?> (<?php echo $report['reporter_email']; ?>)</p>
<p><strong>Title:</strong> <?php echo htmlspecialchars($report['title']); ?></p>
<p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
<p><strong>Location:</strong> <?php echo $report['location']; ?></p>
<p><strong>Incident Date:</strong> <?php echo date('F d, Y', strtotime($report['incident_date'])); ?></p>
<p><strong>Priority:</strong> <span class="badge"><?php echo ucfirst($report['priority']); ?></span></p>
<form method="POST"><select name="new_status"><option value="pending">Pending</option><option value="verified">Verified</option>
<option value="in-progress">In Progress</option><option value="solved">Solved</option><option value="rejected">Rejected</option></select>
<textarea name="notes" placeholder="Admin notes..."></textarea><button type="submit" class="btn btn-primary">Update Status</button></form>
<a href="dashboard.php" class="btn btn-outline">Back</a></div></div>
<footer><div class="container"><p>&copy; 2025 FishGuard - Admin Panel</p></div></footer>
</body></html>