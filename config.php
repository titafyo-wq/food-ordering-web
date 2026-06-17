<?php
// Start session for user login
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'gurshago';
$username = 'root';
$password = '';

try {
    // Create PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// ========== HELPER FUNCTIONS ==========

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}

// Redirect to another page
function redirect($url) {
    header("Location: $url");
    exit();
}

// Get cart item count for logged in user
function getCartCount() {
    if(isLoggedIn()) {
        global $conn;
        $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    return 0;
}

// Get user's wallet balance
function getUserWallet() {
    global $conn;
    $stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch()['wallet_balance'] ?? 0;
}

// Get site settings
function getSetting($key) {
    global $conn;
    $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result['setting_value'] ?? '';
}

// ========== SANITIZE FUNCTION (ADD THIS!) ==========
function sanitize($input) {
    // Remove leading/trailing spaces
    $input = trim($input);
    // Convert special characters to HTML entities
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    // Remove backslashes
    $input = stripslashes($input);
    return $input;
}
?>