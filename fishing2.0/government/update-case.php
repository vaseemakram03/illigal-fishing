<?php require_once '../config.php'; requireRole('government');

$report_id = $_GET['id'] ?? null;
if (!$report_id) { header('Location: dashboard.php'); exit(); }

$stmt = $pdo->prepare("SELECT r.*, gc.case_id, gc.case_status, gc.investigation_notes FROM reports r LEFT JOIN government_cases gc ON r.report_id = gc.report_id WHERE r.report_id = ? AND gc.assigned_to = ?");
$stmt->execute([$report_id, $_SESSION['user_id']]); $case = $stmt->fetch();
if (!$case) { header('Location: dashboard.php'); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $case_status = $_POST['case_status']; $investigation_notes = $_POST['investigation_notes'];
    $stmt = $pdo->prepare("UPDATE government_cases SET case_status = ?, investigation_notes = ?, updated_at = NOW() WHERE report_id = ? AND assigned_to = ?");
    if ($stmt->execute([$case_status, $investigation_notes, $report_id, $_SESSION['user_id']])) {
        $report_status = ($case_status == 'closed') ? 'solved' : 'in-progress';
        $stmt2 = $pdo->prepare("UPDATE reports SET status = ?, updated_at = NOW() WHERE report_id = ?");
        $stmt2->execute([$report_status, $report_id]);
        header("Refresh:0");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Update Case - FishGuard</title>
<link rel="stylesheet" href="../css/style.css"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></head>
<body>
<nav class="navbar"><div class="container"><div class="nav-brand"><i class="fas fa-fish"></i><span>FishGuard Gov</span></div>
<div class="nav-menu"><a href="../index.php">Home</a><a href="dashboard.php">Dashboard</a><a href="active-cases.php">Active Cases</a>
<a href="../logout.php" class="btn-logout">Logout</a></div></div></nav>
<div class="container"><div class="form-container"><div class="card"><h2>Update Case #<?php echo $case['case_id']; ?></h2>
<div class="report-details"><h3>Report Information</h3><p><strong>Title:</strong> <?php echo htmlspecialchars($case['title']); ?></p>
<p><strong>Location:</strong> <?php echo $case['location']; ?></p><p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($case['description'])); ?></p></div>
<form method="POST"><div class="form-group"><label>Case Status</label>
<select name="case_status"><option value="open" <?php echo $case['case_status']=='open'?'selected':''; ?>>Open</option>
<option value="investigating" <?php echo $case['case_status']=='investigating'?'selected':''; ?>>Investigating</option>
<option value="legal_action" <?php echo $case['case_status']=='legal_action'?'selected':''; ?>>Legal Action</option>
<option value="closed" <?php echo $case['case_status']=='closed'?'selected':''; ?>>Closed</option></select></div>
<div class="form-group"><label>Investigation Notes</label><textarea name="investigation_notes" rows="5"><?php echo htmlspecialchars($case['investigation_notes']??''); ?></textarea></div>
<button type="submit" class="btn btn-primary">Update Case</button><a href="dashboard.php" class="btn btn-outline">Back</a></form></div></div></div>
<footer><div class="container"><p>&copy; 2025 FishGuard - Government Portal</p></div></footer>
</body></html>