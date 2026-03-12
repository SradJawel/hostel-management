<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_HOST', 'sql202.yzz.me');
define('DB_NAME', 'yzzme_41015758_hostel');
define('DB_USER', 'yzzme_41015758');
define('DB_PASS', 'YXnuJpyTIvMo');

// Base URL - auto-detect the base path
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    
    // Normalize slashes for Windows XAMPP
    $scriptPath = str_replace('\\', '/', $scriptPath);
    
    // Remove /admin if we're in admin folder
    $basePath = str_replace('/admin', '', $scriptPath);
    $basePath = rtrim($basePath, '/');
    
    return $protocol . '://' . $host . $basePath;
}

define('BASE_URL', getBaseUrl());

// Create database connection
function getDB() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Get settings
function getSettings() {
    try {
        $pdo = getDB();
        $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
        $settings = $stmt->fetch();
        
        if (!$settings) {
            // Return defaults if no settings found
            return [
                'hostel_name' => 'Hostel Management',
                'hostel_address' => '123 Hostel Street',
                'hostel_phone' => '+234 800 000 0000',
                'hostel_email' => 'admin@hostel.com',
                'monthly_rate' => 150000,
                'weekly_rate' => 37500,
                'paystack_public_key' => '',
                'paystack_secret_key' => ''
            ];
        }
        return $settings;
    } catch (PDOException $e) {
        // Return defaults on error
        return [
            'hostel_name' => 'Hostel Management',
            'hostel_address' => 'System Error',
            'hostel_phone' => '',
            'hostel_email' => '',
            'monthly_rate' => 0,
            'weekly_rate' => 0
        ];
    }
}

// Format currency
function formatMoney($amount) {
    return '₦' . number_format($amount, 0);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Check if tenant is logged in
function isTenantLoggedIn() {
    return isset($_SESSION['tenant_id']) && !empty($_SESSION['tenant_id']);
}

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit();
}

// Flash message helper
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>