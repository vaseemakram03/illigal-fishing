<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency - FishGuard</title>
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
                <a href="statistics.php">Statistics</a>
                <a href="emergency.php" class="active">Emergency</a>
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
        <div class="emergency-header">
            <h1><i class="fas fa-phone-alt"></i> Emergency Response</h1>
            <p>If you witness illegal fishing in progress, contact authorities immediately</p>
        </div>

        <div class="emergency-grid">
            <div class="emergency-card">
                <i class="fas fa-phone-alt"></i>
                <h2>Emergency Hotlines</h2>
                <div class="hotline-list">
                    <div><strong>Coast Guard:</strong> 1-800-COAST-GUARD</div>
                    <div><strong>Marine Police:</strong> 1-800-MARINE-PD</div>
                    <div><strong>FishGuard Hotline:</strong> 1-800-FISH-GUARD</div>
                    <div><strong>International:</strong> +1-555-FISHING-ALERT</div>
                </div>
            </div>

            <div class="emergency-card">
                <i class="fas fa-tasks"></i>
                <h2>What to Do</h2>
                <ol>
                    <li>Stay safe - don't confront violators</li>
                    <li>Take photos/videos from a safe distance</li>
                    <li>Note vessel details and location</li>
                    <li>Call emergency hotline immediately</li>
                    <li>File a detailed report on our platform</li>
                </ol>
            </div>
        </div>

        <div class="info-card">
            <h2><i class="fas fa-info-circle"></i> What to Report</h2>
            <div class="info-grid">
                <div>
                    <h3>Vessel Information</h3>
                    <ul>
                        <li>Boat name and registration number</li>
                        <li>Hull color and size</li>
                        <li>Direction of travel</li>
                    </ul>
                </div>
                <div>
                    <h3>Activity Details</h3>
                    <ul>
                        <li>Type of illegal fishing</li>
                        <li>Time and date observed</li>
                        <li>Duration of activity</li>
                    </ul>
                </div>
                <div>
                    <h3>Location</h3>
                    <ul>
                        <li>GPS coordinates if available</li>
                        <li>Distance from shore</li>
                        <li>Nearby landmarks</li>
                    </ul>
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