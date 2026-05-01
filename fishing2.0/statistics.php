<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics - FishGuard</title>
    <link rel="stylesheet" href="css/style.css">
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
                <a href="index.php">Home</a>
                <a href="about.php">About</a>
                <a href="statistics.php" class="active">Statistics</a>
                <a href="emergency.php">Emergency</a>
                <?php if (isLoggedIn()): ?>
                    <a href="logout.php" class="btn-logout">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn-register">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Illegal Fishing Statistics</h1>
            <p>Real-time data on illegal fishing activities</p>
        </div>

        <?php
        // Get statistics
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM reports");
        $total = $stmt->fetch()['total'];
        
        $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM reports GROUP BY status");
        $statusStats = $stmt->fetchAll();
        
        $stmt = $pdo->query("SELECT location, COUNT(*) as count FROM reports GROUP BY location ORDER BY count DESC LIMIT 5");
        $topLocations = $stmt->fetchAll();
        
        $stmt = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM reports GROUP BY month ORDER BY month DESC LIMIT 6");
        $monthlyStats = $stmt->fetchAll();
        ?>

        <div class="stats-dashboard">
            <div class="stats-overview">
                <div class="stat-card-large">
                    <i class="fas fa-flag"></i>
                    <div class="stat-value"><?php echo $total; ?></div>
                    <div class="stat-label">Total Reports</div>
                </div>
                <div class="stat-card-large">
                    <i class="fas fa-check-circle"></i>
                    <div class="stat-value">
                        <?php
                        $solved = 0;
                        foreach ($statusStats as $s) {
                            if ($s['status'] == 'solved') $solved = $s['count'];
                        }
                        echo $total > 0 ? round(($solved / $total) * 100) : 0;
                        ?>%
                    </div>
                    <div class="stat-label">Resolution Rate</div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="card">
                    <h3>Reports by Status</h3>
                    <table class="data-table">
                        <?php foreach ($statusStats as $stat): ?>
                        <tr>
                            <td><?php echo ucfirst($stat['status']); ?></td>
                            <td><strong><?php echo $stat['count']; ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>

                <div class="card">
                    <h3>Top Hotspots</h3>
                    <table class="data-table">
                        <?php foreach ($topLocations as $loc): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($loc['location']); ?></td>
                            <td><strong><?php echo $loc['count']; ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>

                <div class="card">
                    <h3>Monthly Trends</h3>
                    <table class="data-table">
                        <?php foreach ($monthlyStats as $month): ?>
                        <tr>
                            <td><?php echo date('F Y', strtotime($month['month'] . '-01')); ?></td>
                            <td><strong><?php echo $month['count']; ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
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