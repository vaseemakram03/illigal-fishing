<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'fishguard_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_URL', 'http://localhost/fishguard/');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['role'] ?? null;
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . 'login.php');
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header('Location: ' . SITE_URL . 'index.php');
        exit();
    }
}

function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="badge badge-pending">⏳ Pending</span>',
        'verified' => '<span class="badge badge-verified">✓ Verified</span>',
        'in-progress' => '<span class="badge badge-progress">🔄 In Progress</span>',
        'solved' => '<span class="badge badge-solved">✅ Solved</span>',
        'rejected' => '<span class="badge badge-rejected">✗ Rejected</span>'
    ];
    return $badges[$status] ?? '<span class="badge">' . $status . '</span>';
}

function generateReportId() {
    return 'REP' . date('Ymd') . rand(100, 999);
}

function generateCaseId() {
    return 'CASE' . date('Ymd') . rand(100, 999);
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}
?>