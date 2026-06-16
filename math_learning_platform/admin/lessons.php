<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
require_once '../includes/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_lesson') {
    $title = $_POST['title'];
    $content_html = $_POST['content_html']; // Admins are trusted, inserting raw HTML
    $youtube_url = $_POST['youtube_url'] ?? '';
    
    $stmt = $pdo->prepare("INSERT INTO lessons (title, content_html, youtube_url) VALUES (?, ?, ?)");
    $stmt->execute([$title, $content_html, $youtube_url]);
    
    header("Location: lessons.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_lesson') {
    $lesson_id = $_POST['lesson_id'];
    $stmt = $pdo->prepare("DELETE FROM lessons WHERE id = ?");
    $stmt->execute([$lesson_id]);
    
    header("Location: lessons.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM lessons ORDER BY created_at DESC");
$lessons = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<div class="card" style="margin-bottom: 2rem;">
    <h2><i class="fa-solid fa-person-chalkboard"></i> <?php echo __('manage_lessons'); ?></h2>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
    <!-- Add Lesson Form -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; color: var(--success);"><?php echo __('add_lesson'); ?></h3>
        <form method="POST">
            <input type="hidden" name="action" value="add_lesson">
            <div class="form-group">
                <label class="form-label"><?php echo __('lesson_title'); ?></label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('explanation'); ?></label>
                <textarea name="content_html" class="form-control" rows="10" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('youtube_url'); ?></label>
                <input type="text" name="youtube_url" class="form-control">
            </div>
            <button type="submit" class="btn btn-success" style="width: 100%;"><?php echo __('save_lesson'); ?></button>
        </form>
    </div>

    <!-- Existing Lessons -->
    <div>
        <h3 style="margin-bottom: 1.5rem;"><?php echo __('existing_lessons'); ?></h3>
        <?php foreach($lessons as $l): ?>
            <div class="card" style="margin-bottom: 1rem; padding: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="margin-bottom: 0.5rem; color: var(--primary-color);">#<?php echo $l['id']; ?> - <?php echo htmlspecialchars($l['title']); ?></h4>
                        <span style="font-size: 0.85rem; color: var(--text-muted);"><i class="fa-solid fa-clock"></i> <?php echo $l['created_at']; ?></span>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="../lesson.php?id=<?php echo $l['id']; ?>" class="btn btn-primary" target="_blank" style="padding: 0.5rem 1rem; font-size: 0.9rem;"><?php echo __('preview_lesson'); ?></a>
                        <form method="POST" onsubmit="return confirm('<?php echo __('confirm_delete'); ?>');">
                            <input type="hidden" name="action" value="delete_lesson">
                            <input type="hidden" name="lesson_id" value="<?php echo $l['id']; ?>">
                            <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.9rem;"><i class="fa-solid fa-trash"></i> <?php echo __('delete'); ?></button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if(count($lessons) === 0): ?>
            <p style="color: var(--text-muted);"><?php echo __('no_lessons'); ?></p>
        <?php endif; ?>
    </div>
</div>

<div style="margin-top: 2rem;">
    <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> <?php echo __('back_to_admin'); ?></a>
</div>

<?php include '../includes/footer.php'; ?>
