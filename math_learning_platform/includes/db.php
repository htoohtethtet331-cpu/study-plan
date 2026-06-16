<?php
// ==========================================
// DATABASE CONFIGURATION (For InfinityFree)
// ==========================================
// 1. Change 'localhost' to your InfinityFree Hostname (e.g., 'sql123.infinityfree.com')
$host = 'localhost';

// 2. Change 'math_learning_platform' to your InfinityFree DB Name (e.g., 'if0_12345678_math')
$dbname = 'math_learning_platform';

// 3. Change 'root' to your InfinityFree DB Username (e.g., 'if0_12345678')
$username = 'root';

// 4. Change 'TeachApp@2026!' to your InfinityFree DB Password (found in vPanel)
$password = 'TeachApp@2026!';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // In production (InfinityFree), it's better to log errors rather than display them to users.
    // For now, we keep ERRMODE_EXCEPTION to catch bugs easily.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Hide the actual error message in production so DB credentials don't leak
    // die("Database Connection failed: " . $e->getMessage());
    die("Database connection failed. Please check your credentials.");
}

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['role'] = $u['role'];
    }
}
?>