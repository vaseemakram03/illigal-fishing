<?php require_once '../config.php'; requireRole('government');

$gov_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) as active_cases FROM government_cases WHERE assigned_to = ? AND case_status != 'closed'");
$stmt->execute([$gov_id]); $activeCases = $stmt->fetch()['active_cases'];

$stmt = $pdo->prepare("SELECT r.*, gc.case_id, gc.case_status FROM reports r JOIN government_cases gc ON r.report_id = gc.report_id WHERE gc.assigned_to = ? AND r.status != 'solved' ORDER BY r.priority DESC");
$stmt->execute([$gov_id]); $cases = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Government Dashboard - FishGuard</title>
<link rel="stylesheet" href="../css/style.css"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></head>
<body>
<nav class="navbar"><div class="container"><div class="nav-brand"><i class="fas fa-fish"></i><span>FishGuard Gov</span></div>
<div class="nav-menu"><a href="../index.php">Home</a><a href="dashboard.php" class="active">Dashboard</a>
<a href="active-cases.php">Active Cases</a><a href="solved-cases.php">Solved Cases</a>
<span class="user-name">Gov: <?php echo $_SESSION['name']; ?></span><a href="../logout.php" class="btn-logout">Logout</a></div></div></nav>
<div class="container"><div class="dashboard-header"><h1>Government Dashboard</h1><p>Manage your assigned cases</p></div>
<div class="stats-row"><div class="stat-box"><div class="stat-number"><?php echo $activeCases; ?></div><div class="stat-label">Active Cases</div></div></div>
<div class="card"><h2>Assigned Cases</h2><div class="table-responsive"><table class="data-table"><thead><tr><th>Case ID</th><th>Report ID</th><th>Title</th><th>Priority</th><th>Status</th><th>Action</th></tr></thead>
<tbody><?php foreach ($cases as $case): ?><tr><td><?php echo $case['case_id']; ?></td><td><?php echo $case['report_id']; ?></td>
<td><?php echo htmlspecialchars($case['title']); ?></td><td><span class="badge"><?php echo ucfirst($case['priority']); ?></span></td>
<td><?php echo ucfirst($case['case_status']); ?></td><td><a href="update-case.php?id=<?php echo $case['report_id']; ?>" class="btn-sm">Update</a></td></tr>
<?php endforeach; ?></tbody></table></div></div></div>
<footer><div class="container"><p>&copy; 2025 FishGuard - Government Portal</p></div></footer>
</body></html>