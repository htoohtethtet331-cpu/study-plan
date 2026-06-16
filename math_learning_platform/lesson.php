<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
require_once 'includes/db.php';

$lesson_id = $_GET['id'] ?? null;
if(!$lesson_id) {
    die("Lesson not found");
}

// Fetch Lesson
$stmt = $pdo->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt->execute([$lesson_id]);
$lesson = $stmt->fetch();
if(!$lesson) {
    die("Lesson not found");
}

// Access Control check
require_once 'includes/lang.php';
if ($_SESSION['role'] === 'limited') {
    include 'includes/header.php';
    ?>
    <div style="display: flex; justify-content: center; align-items: center; min-height: 60vh;">
        <div class="card" style="max-width: 400px; width: 90%; text-align: center; animation: slideIn 0.3s ease;">
            <div style="font-size: 3rem; color: #ffc107; margin-bottom: 1rem;">
                <i class="fa-solid fa-crown"></i>
            </div>
            <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Premium Required</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                <?php echo isset($translations) ? __('buy_premium_prompt') : 'Premium is required to access this feature.'; ?>
            </p>
            <a href="dashboard.php" class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-arrow-left"></i> <?php echo __('back'); ?></a>
        </div>
    </div>
    <?php
    include 'includes/footer.php';
    exit;
}

// In a real app, we'd check against user's progress or exactly limit to first N lessons.

// Fetch Quizzes
$stmt_q = $pdo->prepare("SELECT * FROM quizzes WHERE lesson_id = ?");
$stmt_q->execute([$lesson_id]);
$quizzes = $stmt_q->fetchAll();

// Fetch Sequences
$stmt_s = $pdo->prepare("SELECT * FROM sequences WHERE lesson_id = ?");
$stmt_s->execute([$lesson_id]);
$sequences = $stmt_s->fetchAll();

// Function to convert YouTube URL to embed format
function getEmbedUrl($url) {
    if(preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $match)) {
        return "https://www.youtube.com/embed/" . $match[1];
    }
    return "";
}
$embed_url = $lesson['youtube_url'] ? getEmbedUrl($lesson['youtube_url']) : "";

?>
<?php require_once __DIR__ . '/includes/lang.php'; ?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($lesson['title']); ?> - <?php echo __('app_title'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <!-- Initial Theme Setup Script to prevent flash of wrong theme -->
    <script>
        if (localStorage.getItem('theme') !== 'dark') {
            document.documentElement.classList.add('light-mode');
        }
        
        // MathJax configuration
        window.MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']]
            }
        };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <!-- SortableJS for Drag and Drop -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
</head>
<body>
    <!-- Floating Menu Button -->
    <button id="drawer-open-btn" class="fab-menu">
        <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Overlay -->
    <div id="drawer-overlay" class="drawer-overlay"></div>

    <!-- Drawer -->
    <div id="drawer" class="drawer">
        <div class="drawer-header">
            <h3><?php echo __('drawer_menu'); ?></h3>
            <button id="drawer-close-btn" class="drawer-btn">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        
        <div class="drawer-content">
            <!-- Back/Dashboard Button -->
            <a href="dashboard.php" class="btn" style="background-color: #f59e0b; color: #000; width: 100%; text-align: center; margin-bottom: 1.5rem; font-weight: bold; display: flex; justify-content: center; align-items: center; gap: 10px; border-radius: 8px;">
                <i class="fa-solid fa-house"></i> <?php echo __('dashboard'); ?>
            </a>

            <!-- Language Toggle -->
            <div class="drawer-section">
                <h4><i class="fa-solid fa-language"></i> <?php echo __('language'); ?></h4>
                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <a href="/change_lang.php?lang=my" class="btn <?php echo $_SESSION['lang'] === 'my' ? 'btn-primary' : 'btn-outline'; ?>" style="flex: 1; text-align: center; padding: 0.5rem;">မြန်မာ</a>
                    <a href="/change_lang.php?lang=en" class="btn <?php echo $_SESSION['lang'] === 'en' ? 'btn-primary' : 'btn-outline'; ?>" style="flex: 1; text-align: center; padding: 0.5rem;">English</a>
                </div>
            </div>

            <!-- Theme Toggle -->
            <div class="drawer-section">
                <h4><i class="fa-solid fa-palette"></i> <?php echo __('theme'); ?></h4>
                <button id="theme-toggle" class="btn btn-outline" style="width: 100%; margin-top: 10px; display: flex; justify-content: center; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-moon"></i> Change Theme
                </button>
            </div>

            <?php if(isset($_SESSION['user_id'])): ?>
            <!-- User Plan -->
            <div class="drawer-section">
                <h4><i class="fa-solid fa-star"></i> Plan</h4>
                <div style="background: var(--bg-dark); padding: 1rem; border-radius: 8px; margin-top: 10px; border: 1px solid var(--border-color);">
                    <div style="margin-bottom: 0.5rem; color: var(--success); font-weight: bold;">
                        <i class="fa-solid fa-circle-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </div>
                    <div style="font-size: 1.1rem; font-weight: bold; color: var(--primary-color); margin-bottom: 0.5rem;">
                        <?php echo strtoupper($_SESSION['role']); ?>
                    </div>
                    <?php if($_SESSION['role'] !== 'premium' && $_SESSION['role'] !== 'admin'): ?>
                        <a href="#" class="btn btn-primary" style="width: 100%; text-align: center; font-size: 0.9rem; padding: 0.5rem;"><i class="fa-solid fa-crown"></i> <?php echo __('buy_premium'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Navigation Links -->
            <div class="drawer-links">
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <a href="/admin/index.php"><i class="fa-solid fa-screwdriver-wrench"></i> <?php echo __('admin_panel'); ?></a>
                <?php endif; ?>
                <a href="/logout.php" style="color: var(--danger); margin-top: 2rem;"><i class="fa-solid fa-right-from-bracket"></i> <?php echo __('logout'); ?></a>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Lesson Header -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: var(--primary-color); font-size: 2.5rem;"><?php echo htmlspecialchars($lesson['title']); ?></h1>
        </div>

        <!-- Math Explanation (Feature 1) -->
        <div class="math-explanation">
            <?php 
                // Render exact HTML from database (Admin is trusted programmer)
                echo $lesson['content_html']; 
            ?>
        </div>

        <!-- Video Optional (Feature 4) -->
        <?php if($embed_url): ?>
            <div class="card" style="margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1rem;"><i class="fa-brands fa-youtube" style="color: #FF0000;"></i> <?php echo __('video_lesson'); ?></h3>
                <div class="video-wrapper">
                    <iframe src="<?php echo $embed_url; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        <?php endif; ?>

        <!-- MCQ Quizzes (Feature 2) -->
        <?php if(count($quizzes) > 0): ?>
            <div class="card" style="margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-clipboard-question"></i> <?php echo __('knowledge_check'); ?></h3>
                <?php foreach($quizzes as $i => $q): ?>
                    <div class="mcq-container" data-correct="<?php echo $q['correct_answer']; ?>" style="margin-bottom: 2rem; padding: 1rem; background: rgba(0,0,0,0.2); border-radius: 8px;">
                        <h4 style="margin-bottom: 1rem;">Q<?php echo $i+1; ?>: <?php echo htmlspecialchars($q['question_text']); ?></h4>
                        
                        <div class="quiz-option" data-ans="a">A. <?php echo htmlspecialchars($q['option_a']); ?></div>
                        <div class="quiz-option" data-ans="b">B. <?php echo htmlspecialchars($q['option_b']); ?></div>
                        <div class="quiz-option" data-ans="c">C. <?php echo htmlspecialchars($q['option_c']); ?></div>
                        <div class="quiz-option" data-ans="d">D. <?php echo htmlspecialchars($q['option_d']); ?></div>
                        
                        <div class="feedback" style="margin-top: 1rem; font-weight: bold; display: none;"></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Sequence Games (Feature 3) -->
        <?php if(count($sequences) > 0): ?>
            <div class="card" style="margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-list-ol"></i> <?php echo __('sequence_ordering'); ?></h3>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;"><?php echo __('drag_drop_desc'); ?></p>
                
                <?php foreach($sequences as $i => $s): ?>
                    <?php 
                        $steps = json_decode($s['steps_json'], true);
                        $original_steps = $steps; // Keep original for verification
                        shuffle($steps); // Shuffle for the user
                    ?>
                    <div class="sequence-container" data-correct='<?php echo htmlspecialchars($s['steps_json'], ENT_QUOTES, 'UTF-8'); ?>' style="margin-bottom: 2rem; padding: 1rem; background: rgba(0,0,0,0.2); border-radius: 8px;">
                        <h4 style="margin-bottom: 1rem;"><?php echo htmlspecialchars($s['question_title']); ?></h4>
                        
                        <ul class="sortable-list" id="sortable-<?php echo $s['id']; ?>">
                            <?php foreach($steps as $step): ?>
                                <li class="sortable-item" data-step="<?php echo htmlspecialchars($step, ENT_QUOTES, 'UTF-8'); ?>" style="cursor: grab;">
                                    <?php echo htmlspecialchars($step); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <button class="btn btn-primary check-sequence-btn" style="margin-top: 1rem;"><?php echo __('check_answer'); ?></button>
                        <div class="seq-feedback" style="margin-top: 1rem; font-weight: bold; display: none;"></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div> <!-- End container -->

    <script src="/assets/js/main.js"></script>
</body>
</html>
