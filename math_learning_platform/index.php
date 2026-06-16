<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once 'includes/db.php';
require_once 'includes/lang.php';
$error = '';
$success = '';
$show_reset_button = false;
$reset_pending = false;
$username = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['action']) && $_POST['action'] === 'request_reset') {
        $username = trim($_POST['username']);
        $stmt = $pdo->prepare("UPDATE users SET reset_requested = 1 WHERE username = ?");
        $stmt->execute([$username]);
        $success = __('request_sent');
        // Show pending message immediately after requesting
        $error = __('invalid_device');
        $reset_pending = true;
    } else {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $device_id = $_POST['device_id'] ?? '';
    
    if(empty($device_id)) {
        $error = "Device ID missing. Please enable JavaScript.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if($user) {
            if(password_verify($password, $user['password'])) {
                // Check device_id
                if (empty($user['device_id'])) {
                    // Bind new device
                    $device_name = substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown Device', 0, 255);
                    $update = $pdo->prepare("UPDATE users SET device_id = ?, device_name = ? WHERE id = ?");
                    $update->execute([$device_id, $device_name, $user['id']]);
                } else if ($user['device_id'] !== $device_id) {
                    // Mismatch
                    $error = __('invalid_device');
                    if ($user['reset_requested']) {
                        $reset_pending = true;
                    } else {
                        $show_reset_button = true;
                    }
                    $user = false;
                }
                
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    header("Location: dashboard.php");
                    exit;
                }
            } else {
                $error = __('invalid_login');
            }
        } else {
            // User does not exist, so register!
            // Check if device already has an account
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE device_id = ?");
            $stmt->execute([$device_id]);
            if($stmt->fetchColumn() > 0) {
                $error = __('device_exists');
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $device_name = substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown Device', 0, 255);
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role, device_id, device_name, reset_requested) VALUES (?, ?, 'normal', ?, ?, 0)");
                if($stmt->execute([$username, $hashed, $device_id, $device_name])) {
                    $_SESSION['user_id'] = $pdo->lastInsertId();
                    $_SESSION['username'] = $username;
                    $_SESSION['role'] = 'normal';
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $error = __('reg_error'); // This might not be defined but we can use a generic string or define it
                }
            }
        }
    }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div style="max-width: 400px; margin: 5rem auto;">
    <div class="card">
        <h2 style="text-align: center; color: var(--primary-color);"><?php echo __('welcome_title'); ?></h2>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;"><?php echo __('enter_details'); ?></p>
        
        <?php if($success): ?>
            <div style="background: rgba(34, 197, 94, 0.2); color: var(--success); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div style="background: rgba(239, 68, 68, 0.2); color: var(--danger); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <?php echo $error; ?>
                <?php if($show_reset_button): ?>
                    <form method="POST" style="margin-top: 10px;">
                        <input type="hidden" name="action" value="request_reset">
                        <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">
                        <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 0.9rem; padding: 0.5rem;"><i class="fa-solid fa-mobile-screen-button"></i> <?php echo __('request_device_change'); ?></button>
                    </form>
                <?php elseif($reset_pending): ?>
                    <div style="margin-top: 10px; font-weight: bold; color: #ffc107; font-size: 0.9rem;">
                        <i class="fa-solid fa-clock"></i> <?php echo __('device_change_pending'); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label"><?php echo __('username'); ?></label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('password'); ?></label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <input type="hidden" name="device_id" id="device_id_input" value="">
            <button type="submit" class="btn btn-primary" style="width: 100%;"><?php echo __('login'); ?></button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    let devId = localStorage.getItem('device_id');
    if (!devId) {
        devId = 'dev_' + Math.random().toString(36).substring(2) + Date.now().toString(36);
        localStorage.setItem('device_id', devId);
    }
    document.getElementById('device_id_input').value = devId;
});
</script>

<?php include 'includes/footer.php'; ?>
