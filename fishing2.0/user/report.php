<?php require_once '../config.php'; requireLogin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $report_id = generateReportId();
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $latitude = $_POST['latitude'] ?? null;
    $longitude = $_POST['longitude'] ?? null;
    $incident_date = $_POST['incident_date'] ?? date('Y-m-d');
    $priority = $_POST['priority'] ?? 'medium';
    
    // Handle file upload
    $evidence_file = null;
    if (isset($_FILES['evidence']) && $_FILES['evidence']['error'] == 0) {
        $upload_dir = '../uploads/evidence/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $ext = pathinfo($_FILES['evidence']['name'], PATHINFO_EXTENSION);
        $evidence_file = $report_id . '_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['evidence']['tmp_name'], $upload_dir . $evidence_file);
    }
    
    $stmt = $pdo->prepare("INSERT INTO reports (report_id, user_id, title, description, location, latitude, longitude, incident_date, priority, evidence_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$report_id, $user_id, $title, $description, $location, $latitude, $longitude, $incident_date, $priority, $evidence_file])) {
        $success = 'Report submitted successfully! Your report ID is ' . $report_id;
    } else {
        $error = 'Failed to submit report. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Report - FishGuard</title>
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
                <a href="report.php" class="active">New Report</a>
                <a href="my-reports.php">My Reports</a>
                <a href="../logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <div class="card">
                <h2><i class="fas fa-flag"></i> Report Illegal Fishing</h2>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Title *</label>
                        <input type="text" name="title" required placeholder="Brief description of the incident">
                    </div>
                    
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" required rows="5" placeholder="Provide detailed information about what you observed..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Location *</label>
                        <input type="text" name="location" required placeholder="Name of location or area">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Latitude</label>
                            <input type="text" name="latitude" placeholder="e.g., 15.5000">
                        </div>
                        <div class="form-group">
                            <label>Longitude</label>
                            <input type="text" name="longitude" placeholder="e.g., 88.5000">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Incident Date *</label>
                            <input type="date" name="incident_date" required>
                        </div>
                        <div class="form-group">
                            <label>Priority</label>
                            <select name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="emergency">Emergency</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Evidence (Photo/Video)</label>
                        <input type="file" name="evidence" accept="image/*,video/*">
                        <small>Supported formats: JPG, PNG, MP4 (Max 10MB)</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit Report</button>
                    <a href="dashboard.php" class="btn btn-outline">Cancel</a>
                </form>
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