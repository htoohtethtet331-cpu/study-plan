<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
require_once '../includes/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_role') {
    $user_id = $_POST['user_id'];
    $new_role = $_POST['role'];
    if($new_role === 'normal' || $new_role === 'premium' || $new_role === 'admin' || $new_role === 'limited') {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$new_role, $user_id]);
    }
    header("Location: users.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'reset_device') {
    $user_id = $_POST['user_id'];
    $stmt = $pdo->prepare("UPDATE users SET device_id = NULL, device_name = NULL, reset_requested = 0 WHERE id = ?");
    $stmt->execute([$user_id]);
    header("Location: users.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_user') {
    $user_id = $_POST['user_id'];
    if($user_id !== $_SESSION['user_id']) { // Prevent self-deletion
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
    }
    header("Location: users.php");
    exit;
}

$stmt = $pdo->query("SELECT id, username, role, device_name, reset_requested FROM users ORDER BY id ASC");
$users = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<div class="card" style="margin-bottom: 2rem;">
    <h2><i class="fa-solid fa-users"></i> <?php echo __('manage_users'); ?></h2>
</div>

<div class="card">
    <table style="width: 100%; text-align: left; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border-color);">
                <th style="padding: 1rem;">ID</th>
                <th style="padding: 1rem;"><?php echo __('username'); ?></th>
                <th style="padding: 1rem;"><?php echo __('current_role'); ?></th>
                <th style="padding: 1rem;"><?php echo __('change_role'); ?></th>
                <th style="padding: 1rem; text-align: center;"><?php echo __('delete'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $u): ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 1rem;">#<?php echo $u['id']; ?></td>
                    <td style="padding: 1rem; font-weight: bold;">
                        <?php echo htmlspecialchars($u['username']); ?>
                        <?php if($u['reset_requested']): ?>
                            <span style="background: var(--danger); color: white; padding: 2px 6px; border-radius: 4px; font-size: 0.75rem; margin-left: 8px; animation: pulse 2s infinite;"><i class="fa-solid fa-bell"></i> Reset Requested</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem;">
                        <span style="background: rgba(255,255,255,0.1); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">
                            <?php echo strtoupper($u['role']); ?>
                        </span>
                    </td>
                    <td style="padding: 1rem;">
                        <?php if($u['id'] !== $_SESSION['user_id']): ?>
                            <form method="POST" style="display: flex; gap: 0.5rem;">
                                <input type="hidden" name="action" value="update_role">
                                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                <select name="role" class="form-control" style="width: auto; padding: 0.25rem 0.5rem;">
                                    <option value="normal" <?php echo $u['role'] === 'normal' ? 'selected' : ''; ?>>Normal</option>
                                    <option value="limited" <?php echo $u['role'] === 'limited' ? 'selected' : ''; ?>>Limited</option>
                                    <option value="premium" <?php echo $u['role'] === 'premium' ? 'selected' : ''; ?>>Premium</option>
                                    <option value="admin" <?php echo $u['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                                <button type="submit" class="btn btn-primary" style="padding: 0.25rem 0.75rem;"><?php echo __('update'); ?></button>
                            </form>
                        <?php else: ?>
                            <span style="color: var(--text-muted); font-size: 0.85rem;"><?php echo __('you_admin'); ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem; text-align: center; display: flex; gap: 0.5rem; justify-content: center;">
                        <?php if($u['id'] !== $_SESSION['user_id']): ?>
                            <?php 
                                $device_info = !empty($u['device_name']) ? htmlspecialchars($u['device_name']) : 'Unknown Device';
                                $confirm_msg = "Device: " . $device_info . "\\n\\nAre you sure you want to reset this user\'s device?";
                            ?>
                            <form method="POST" title="<?php echo __('reset_device'); ?>" onsubmit="return confirm('<?php echo $confirm_msg; ?>');">
                                <input type="hidden" name="action" value="reset_device">
                                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                <?php if($u['reset_requested']): ?>
                                    <button type="submit" class="btn" style="padding: 0.25rem 0.75rem; background: var(--danger); color: white;"><i class="fa-solid fa-mobile-screen-button"></i></button>
                                <?php else: ?>
                                    <button type="submit" class="btn btn-outline" style="padding: 0.25rem 0.75rem; border-color: var(--primary-color); color: var(--primary-color);"><i class="fa-solid fa-mobile-screen-button"></i></button>
                                <?php endif; ?>
                            </form>
                            <form method="POST" onsubmit="return confirm('<?php echo __('confirm_delete'); ?>');">
                                <input type="hidden" name="action" value="delete_user">
                                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem;"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div style="margin-top: 1rem;">
    <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> <?php echo __('back_to_admin'); ?></a>
</div>

<?php include '../includes/footer.php'; ?>
