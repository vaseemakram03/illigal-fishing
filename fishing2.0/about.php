<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - FishGuard</title>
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
                <a href="about.php" class="active">About</a>
                <a href="statistics.php">Statistics</a>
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
            <h1>About FishGuard</h1>
            <p>Protecting our oceans through collective action</p>
        </div>

        <div class="about-content">
            <div class="about-section">
                <h2><i class="fas fa-bullseye"></i> Our Mission</h2>
                <p>FishGuard is committed to combating illegal, unreported, and unregulated (IUU) fishing by empowering citizens with tools to report suspicious activities and enabling authorities to take swift action.</p>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-eye"></i> Our Vision</h2>
                <p>We envision a world where marine ecosystems thrive, free from the threat of illegal fishing, through community engagement and technological innovation.</p>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-users"></i> Who We Serve</h2>
                <div class="grid-3">
                    <div class="card">
                        <i class="fas fa-user-friends"></i>
                        <h3>Citizens</h3>
                        <p>Report illegal fishing activities easily and anonymously</p>
                    </div>
                    <div class="card">
                        <i class="fas fa-user-shield"></i>
                        <h3>Government</h3>
                        <p>Track and respond to reports efficiently</p>
                    </div>
                    <div class="card">
                        <i class="fas fa-chart-line"></i>
                        <h3>Researchers</h3>
                        <p>Access data for marine conservation studies</p>
                    </div>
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