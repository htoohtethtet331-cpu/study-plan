<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
require_once '../includes/db.php';

// Add MCQ
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_mcq') {
    $lesson_id = $_POST['lesson_id'];
    $question_text = $_POST['question_text'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_answer = $_POST['correct_answer'];
    
    $stmt = $pdo->prepare("INSERT INTO quizzes (lesson_id, question_text, option_a, option_b, option_c, option_d, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$lesson_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer]);
    
    header("Location: quizzes.php");
    exit;
}

// Add Sequence
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_sequence') {
    $lesson_id = $_POST['lesson_id'];
    $question_title = $_POST['question_title'];
    
    // Convert newlines to JSON array of steps
    $steps_raw = explode("\n", trim($_POST['steps_text']));
    $steps_clean = array_map('trim', $steps_raw);
    $steps_clean = array_filter($steps_clean, function($value) { return $value !== ''; });
    $steps_json = json_encode(array_values($steps_clean));
    
    $stmt = $pdo->prepare("INSERT INTO sequences (lesson_id, question_title, steps_json) VALUES (?, ?, ?)");
    $stmt->execute([$lesson_id, $question_title, $steps_json]);
    
    header("Location: quizzes.php");
    exit;
}

// Delete MCQ
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_mcq') {
    $mcq_id = $_POST['mcq_id'];
    $stmt = $pdo->prepare("DELETE FROM quizzes WHERE id = ?");
    $stmt->execute([$mcq_id]);
    header("Location: quizzes.php");
    exit;
}

// Delete Sequence
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_sequence') {
    $seq_id = $_POST['seq_id'];
    $stmt = $pdo->prepare("DELETE FROM sequences WHERE id = ?");
    $stmt->execute([$seq_id]);
    header("Location: quizzes.php");
    exit;
}

$stmt = $pdo->query("SELECT id, title FROM lessons ORDER BY created_at DESC");
$lessons = $stmt->fetchAll();

// Fetch existing quizzes for display
$stmt_mcqs = $pdo->query("SELECT q.*, l.title as lesson_title FROM quizzes q JOIN lessons l ON q.lesson_id = l.id ORDER BY q.id DESC");
$mcqs = $stmt_mcqs->fetchAll();

$stmt_seqs = $pdo->query("SELECT s.*, l.title as lesson_title FROM sequences s JOIN lessons l ON s.lesson_id = l.id ORDER BY s.id DESC");
$seqs = $stmt_seqs->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<div class="card" style="margin-bottom: 2rem;">
    <h2><i class="fa-solid fa-list-check"></i> <?php echo __('manage_quizzes'); ?></h2>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    
    <!-- Add MCQ Form -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; color: #F59E0B;"><?php echo __('add_mcq'); ?></h3>
        <form method="POST">
            <input type="hidden" name="action" value="add_mcq">
            <div class="form-group">
                <label class="form-label"><?php echo __('select_lesson'); ?></label>
                <select name="lesson_id" class="form-control" required>
                    <?php foreach($lessons as $l): ?>
                        <option value="<?php echo $l['id']; ?>"><?php echo htmlspecialchars($l['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('question_text'); ?></label>
                <textarea name="question_text" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('option_a'); ?></label>
                <input type="text" name="option_a" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('option_b'); ?></label>
                <input type="text" name="option_b" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('option_c'); ?></label>
                <input type="text" name="option_c" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('option_d'); ?></label>
                <input type="text" name="option_d" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('correct_answer'); ?></label>
                <select name="correct_answer" class="form-control" required>
                    <option value="a">A</option>
                    <option value="b">B</option>
                    <option value="c">C</option>
                    <option value="d">D</option>
                </select>
            </div>
            <button type="submit" class="btn" style="background-color: #F59E0B; color: white; width: 100%;"><?php echo __('save_mcq'); ?></button>
        </form>
    </div>

    <!-- Add Sequence Form -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; color: #8B5CF6;"><?php echo __('add_sequence'); ?></h3>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;"><?php echo __('sequence_desc'); ?></p>
        <form method="POST">
            <input type="hidden" name="action" value="add_sequence">
            <div class="form-group">
                <label class="form-label"><?php echo __('select_lesson'); ?></label>
                <select name="lesson_id" class="form-control" required>
                    <?php foreach($lessons as $l): ?>
                        <option value="<?php echo $l['id']; ?>"><?php echo htmlspecialchars($l['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('sequence_title'); ?></label>
                <input type="text" name="question_title" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('steps_desc'); ?></label>
                <textarea name="steps_text" class="form-control" rows="8" required></textarea>
            </div>
            
            <button type="submit" class="btn" style="background-color: #8B5CF6; color: white; width: 100%;"><?php echo __('save_sequence'); ?></button>
        </form>
    </div>

</div>

<!-- Existing Quizzes Lists -->
<div style="margin-top: 3rem; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <!-- Existing MCQs -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem;"><?php echo __('existing_mcqs'); ?></h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tbody>
                <?php foreach($mcqs as $q): ?>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding: 1rem;">
                            <div style="font-weight: bold; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($q['question_text']); ?></div>
                            <div style="font-size: 0.85rem; color: var(--text-muted);"><?php echo __('lesson'); ?>: <?php echo htmlspecialchars($q['lesson_title']); ?></div>
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <form method="POST" onsubmit="return confirm('<?php echo __('confirm_delete'); ?>');">
                                <input type="hidden" name="action" value="delete_mcq">
                                <input type="hidden" name="mcq_id" value="<?php echo $q['id']; ?>">
                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem;"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(count($mcqs) === 0): ?>
                    <tr><td colspan="2" style="padding: 1rem; color: var(--text-muted);"><?php echo __('no_questions'); ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Existing Sequences -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem;"><?php echo __('existing_sequences'); ?></h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tbody>
                <?php foreach($seqs as $s): ?>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding: 1rem;">
                            <div style="font-weight: bold; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($s['question_title']); ?></div>
                            <div style="font-size: 0.85rem; color: var(--text-muted);"><?php echo __('lesson'); ?>: <?php echo htmlspecialchars($s['lesson_title']); ?></div>
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <form method="POST" onsubmit="return confirm('<?php echo __('confirm_delete'); ?>');">
                                <input type="hidden" name="action" value="delete_sequence">
                                <input type="hidden" name="seq_id" value="<?php echo $s['id']; ?>">
                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem;"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(count($seqs) === 0): ?>
                    <tr><td colspan="2" style="padding: 1rem; color: var(--text-muted);"><?php echo __('no_questions'); ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 2rem;">
    <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> <?php echo __('back_to_admin'); ?></a>
</div>

<?php include '../includes/footer.php'; ?>
