<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FishGuard - Stop Illegal Fishing</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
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
                <a href="index.php" class="active">Home</a>
                <a href="about.php">About</a>
                <a href="statistics.php">Statistics</a>
                <a href="emergency.php">Emergency</a>
                <?php if (isLoggedIn()): ?>
                    <?php if ($_SESSION['role'] == 'user'): ?>
                        <a href="user/dashboard.php">Dashboard</a>
                        <a href="user/report.php">Report</a>
                    <?php elseif ($_SESSION['role'] == 'admin'): ?>
                        <a href="admin/dashboard.php">Admin</a>
                    <?php elseif ($_SESSION['role'] == 'government'): ?>
                        <a href="government/dashboard.php">Gov Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn-logout">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn-register">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero">
            <div class="container">
                <h1>Protect Our Oceans</h1>
                <p>Report illegal fishing activities and help preserve marine life for future generations.</p>
                <div class="hero-buttons">
                    <a href="register.php" class="btn btn-primary">Get Started</a>
                    <a href="about.php" class="btn btn-outline">Learn More</a>
                </div>
            </div>
        </section>

        <div class="container">
            <!-- Stats Section -->
            <div class="stats-container">
                <?php
                // Get stats from database
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM reports");
                $totalReports = $stmt->fetch()['total'];
                
                $stmt = $pdo->query("SELECT COUNT(*) as solved FROM reports WHERE status = 'solved'");
                $solvedReports = $stmt->fetch()['solved'];
                
                $stmt = $pdo->query("SELECT COUNT(*) as users FROM users WHERE role = 'user'");
                $totalUsers = $stmt->fetch()['users'];
                ?>
                <div class="stat-card">
                    <i class="fas fa-flag-checkered"></i>
                    <h3><?php echo $totalReports; ?></h3>
                    <p>Reports Filed</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-check-circle"></i>
                    <h3><?php echo $solvedReports; ?></h3>
                    <p>Cases Solved</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $totalUsers; ?></h3>
                    <p>Active Guardians</p>
                </div>
            </div>

            <!-- Features Section -->
            <h2 class="section-title">How It Works</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-camera"></i>
                    <h3>Capture Evidence</h3>
                    <p>Take photos or videos of suspicious fishing activities</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Report Location</h3>
                    <p>Share exact coordinates of the incident</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Track Progress</h3>
                    <p>Monitor your report status in real-time</p>
                </div>
            </div>

            <!-- Recent Reports -->
            <h2 class="section-title">Recent Reports</h2>
            <div class="reports-list">
                <?php
                $stmt = $pdo->query("SELECT r.*, u.name FROM reports r JOIN users u ON r.user_id = u.user_id ORDER BY r.created_at DESC LIMIT 4");
                while($report = $stmt->fetch()):
                ?>
                <div class="report-item">
                    <div class="report-icon">
                        <i class="fas fa-fish"></i>
                    </div>
                    <div class="report-content">
                        <h4><?php echo htmlspecialchars($report['title']); ?></h4>
                        <p><?php echo htmlspecialchars(substr($report['description'], 0, 100)); ?>...</p>
                        <div class="report-meta">
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($report['location']); ?></span>
                            <span><i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($report['created_at'])); ?></span>
                            <?php echo getStatusBadge($report['status']); ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 FishGuard. All rights reserved. | <i class="fas fa-phone"></i> Emergency: 1-800-FISH-GUARD</p>
        </div>
    </footer>
    <script src="js/main.js"></script>
</body>
</html>