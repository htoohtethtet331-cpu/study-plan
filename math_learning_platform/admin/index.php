<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
?>
<?php include '../includes/header.php'; ?>

<div class="card" style="margin-bottom: 2rem;">
    <h2><?php echo __('admin_dashboard'); ?></h2>
    <p style="color: var(--text-muted);"><?php echo __('admin_desc'); ?></p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
    <!-- Manage Users -->
    <a href="users.php" style="text-decoration: none;">
        <div class="card" style="text-align: center; cursor: pointer;">
            <i class="fa-solid fa-users" style="font-size: 3rem; color: #3B82F6; margin-bottom: 1rem;"></i>
            <h3><?php echo __('manage_users'); ?></h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;"><?php echo __('manage_users_desc'); ?></p>
        </div>
    </a>

    <!-- Manage Lessons -->
    <a href="lessons.php" style="text-decoration: none;">
        <div class="card" style="text-align: center; cursor: pointer;">
            <i class="fa-solid fa-person-chalkboard" style="font-size: 3rem; color: #10B981; margin-bottom: 1rem;"></i>
            <h3><?php echo __('manage_lessons'); ?></h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;"><?php echo __('manage_lessons_desc'); ?></p>
        </div>
    </a>

    <!-- Manage Quizzes/Sequences -->
    <a href="quizzes.php" style="text-decoration: none;">
        <div class="card" style="text-align: center; cursor: pointer;">
            <i class="fa-solid fa-list-check" style="font-size: 3rem; color: #8B5CF6; margin-bottom: 1rem;"></i>
            <h3><?php echo __('manage_quizzes'); ?></h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;"><?php echo __('manage_quizzes_desc'); ?></p>
        </div>
    </a>
</div>

<?php include '../includes/footer.php'; ?>
