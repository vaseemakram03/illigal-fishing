<?php require_once '../config.php'; requireRole('government');

$gov_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT r.*, gc.case_id, gc.investigation_notes, gc.updated_at as closed_date FROM reports r JOIN government_cases gc ON r.report_id = gc.report_id WHERE gc.assigned_to = ? AND gc.case_status = 'closed' ORDER BY gc.updated_at DESC");
$stmt->execute([$gov_id]); $cases = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Solved Cases - FishGuard</title>
<link rel="stylesheet" href="../css/style.css"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></head>
<body>
<nav class="navbar"><div class="container"><div class="nav-brand"><i class="fas fa-fish"></i><span>FishGuard Gov</span></div>
<div class="nav-menu"><a href="../index.php">Home</a><a href="dashboard.php">Dashboard</a>
<a href="active-cases.php">Active Cases</a><a href="solved-cases.php" class="active">Solved Cases</a>
<a href="../logout.php" class="btn-logout">Logout</a></div></div></nav>
<div class="container"><div class="card"><h2>Solved Cases (<?php echo count($cases); ?>)</h2>
<div class="table-responsive"><table class="data-table"><thead><tr><th>Case ID</th><th>Report ID</th><th>Title</th><th>Location</th><th>Closed Date</th><th>Action</th></tr></thead>
<tbody><?php foreach ($cases as $case): ?><tr><td><?php echo $case['case_id']; ?></td><td><?php echo $case['report_id']; ?></td>
<td><?php echo htmlspecialchars($case['title']); ?></td><td><?php echo $case['location']; ?></td>
<td><?php echo date('M d, Y', strtotime($case['closed_date'])); ?></td><td><a href="update-case.php?id=<?php echo $case['report_id']; ?>" class="btn-sm">View</a></td></tr>
<?php endforeach; ?></tbody></table></div></div></div>
<footer><div class="container"><p>&copy; 2025 FishGuard - Government Portal</p></div></footer>
</body></html>