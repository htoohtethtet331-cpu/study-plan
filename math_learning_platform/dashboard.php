<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'includes/db.php';

// Fetch lessons
$stmt = $pdo->query("SELECT * FROM lessons ORDER BY id ASC");
$lessons = $stmt->fetchAll();

$user_role = $_SESSION['role'];
$user = ['role' => $user_role];
?>
<?php include 'includes/header.php'; ?>

<div>
    <h3 style="margin-bottom: 1.5rem;"><i class="fa-solid fa-book-open"></i> <?php echo __('available_lessons'); ?></h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
        <?php foreach($lessons as $index => $l): ?>
            <?php 
                $is_locked = ($user['role'] === 'limited') || ($user['role'] === 'normal' && $index >= 5);
            ?>
            <div class="card" style="position: relative; overflow: hidden;">
                <?php if($is_locked): ?>
                    <div style="position: absolute; top: 0; right: 0; background: var(--danger); color: white; padding: 0.25rem 1rem; font-size: 0.8rem; font-weight: bold; border-bottom-left-radius: 8px;">
                        <i class="fa-solid fa-lock"></i> <?php echo __('premium_required'); ?>
                    </div>
                <?php endif; ?>
                
                <h4 style="margin-bottom: 0.5rem; <?php echo $is_locked ? 'color: var(--text-muted);' : 'color: var(--primary-color);'; ?>">
                    <?php echo htmlspecialchars($l['title']); ?>
                </h4>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                    <?php echo sprintf(__('lesson_id'), $index + 1); ?>
                </p>
                
                <?php if($is_locked): ?>
                    <button onclick="showPremiumModal()" class="btn" style="background: #ffc107; color: #000; width: 100%; cursor: pointer; font-weight: bold;">
                        <i class="fa-solid fa-crown"></i> <?php echo __('buy_premium'); ?>
                    </button>
                <?php else: ?>
                    <a href="lesson.php?id=<?php echo $l['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center;">
                        <i class="fa-solid fa-play"></i> <?php echo __('start_lesson'); ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if(count($lessons) === 0): ?>
        <p style="color: var(--text-muted);"><?php echo __('no_lessons'); ?></p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
