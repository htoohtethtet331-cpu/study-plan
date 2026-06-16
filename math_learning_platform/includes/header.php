<?php require_once __DIR__ . '/lang.php'; ?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('app_title'); ?></title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    <link rel="stylesheet" href="/assets/css/style.css">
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
            <?php if(isset($_SESSION['user_id'])): ?>
            <!-- Dashboard Button -->
            <a href="/dashboard.php" class="btn" style="background-color: #f59e0b; color: #000; width: 100%; text-align: center; margin-bottom: 1.5rem; font-weight: bold; display: flex; justify-content: center; align-items: center; gap: 10px; border-radius: 8px;">
                <i class="fa-solid fa-house"></i> <?php echo __('dashboard'); ?>
            </a>
            <?php endif; ?>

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
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <a href="/admin/index.php"><i class="fa-solid fa-screwdriver-wrench"></i> <?php echo __('admin_panel'); ?></a>
                    <?php endif; ?>
                    <a href="/logout.php" style="color: var(--danger); margin-top: 2rem;"><i class="fa-solid fa-right-from-bracket"></i> <?php echo __('logout'); ?></a>
                <?php else: ?>
                    <a href="/index.php"><i class="fa-solid fa-right-to-bracket"></i> <?php echo __('login'); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="container">
