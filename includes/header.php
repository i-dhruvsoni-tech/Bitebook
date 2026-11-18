<?php
// includes/header.php
// Global site header with luxury navigation, i18n language switcher, dark/light toggle, and responsive mobile menu
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/i18n.php';
$currentLang = getCurrentLang();
$activePage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> — <?= t('hero_title') ?></title>
    <meta name="description" content="Discover authentic Indian &amp; Gujarati recipes, AI Chef pantry matcher, weekly meal planning, and interactive smart cooking guides.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,400&family=Outfit:wght@500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700;800&family=Noto+Sans+Gujarati:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css?v=<?= file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : time() ?>">
    <script>
        (function() {
            var savedTheme = localStorage.getItem('Bitebook-theme') || 'light';
            var savedPalette = localStorage.getItem('bitebook-palette') || 'saffron';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.documentElement.setAttribute('data-palette', savedPalette);
        })();
        window.SITE_URL = <?= json_encode(SITE_URL) ?>;
        window.BitebookCurrentLang = <?= json_encode($currentLang) ?>;
    </script>
</head>
<body class="lang-<?= e($currentLang) ?>">
<header class="header">
    <div class="container header-container">
        <!-- Brand Logo -->
        <a href="<?= SITE_URL ?>/" class="brand-logo" aria-label="Bitebook Homepage">
            <div class="logo-icon-emblem">
                <?= getSvgIcon('chef-hat') ?>
            </div>
            <div class="logo-text-group">
                <span class="logo-title">Bite<span>book</span></span>
                <span class="logo-subtitle">Authentic Spices &amp; AI Chef</span>
            </div>
        </a>

        <!-- Main Desktop Navigation -->
        <nav class="nav-desktop">
            <ul class="nav-links">
                <li><a href="<?= SITE_URL ?>/" class="<?= $activePage == 'index.php' ? 'active' : '' ?>"><?= t('nav_home') ?></a></li>
                <li><a href="<?= SITE_URL ?>/recipes.php" class="<?= $activePage == 'recipes.php' ? 'active' : '' ?>"><?= t('nav_recipes') ?></a></li>
                <li>
                    <a href="<?= SITE_URL ?>/ai-chef.php" class="nav-ai-pill <?= $activePage == 'ai-chef.php' ? 'active' : '' ?>">
                        <span class="ai-spark-dot"></span>
                        <?= t('nav_ai_chef') ?>
                    </a>
                </li>
                <li><a href="<?= SITE_URL ?>/categories.php" class="<?= $activePage == 'categories.php' ? 'active' : '' ?>"><?= t('nav_categories') ?></a></li>
                <li>
                    <a href="<?= SITE_URL ?>/meal-planner.php" class="<?= $activePage == 'meal-planner.php' ? 'active' : '' ?>">
                        <?= t('nav_planner') ?>
                    </a>
                </li>
                <li>
                    <a href="<?= SITE_URL ?>/shopping-list.php" class="nav-list-link <?= $activePage == 'shopping-list.php' ? 'active' : '' ?>">
                        <?= t('nav_shopping_list') ?>
                        <span class="header-cart-badge" id="headerCartCount" style="display:none;">0</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Right Action Controls (Auth, Theme Toggle, Palette Switcher, Language Switcher) -->
        <div class="header-actions">
            <!-- Language Switcher -->
            <div class="header-lang-wrapper">
                <?= renderLanguageSwitcher() ?>
            </div>

            <!-- Color Palette Template Switcher -->
            <div class="palette-dropdown-wrapper">
                <button type="button" id="paletteToggleBtn" class="palette-toggle-btn" aria-label="Change Color Theme" title="Choose Color Template">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" style="display:block;margin:auto;"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 9.5 10c.8 0 1.5-.7 1.5-1.5 0-.4-.2-.8-.4-1.1-.3-.4-.4-.8-.4-1.4 0-1.1.9-2 2-2h2.3c3.6 0 6.5-2.9 6.5-6.5C23 6 18 2 12 2z"/></svg>
                </button>
                <div class="palette-menu" id="paletteMenu">
                    <div class="palette-menu-header">
                        <span>Color Theme Template</span>
                    </div>
                    <div class="palette-options">
                        <button type="button" class="palette-btn-opt" data-theme-val="saffron">
                            <span class="swatch-circle" style="background: linear-gradient(135deg, #FF6B35, #D94F00);"></span>
                            <span>Saffron Spice (Default)</span>
                        </button>
                        <button type="button" class="palette-btn-opt" data-theme-val="emerald">
                            <span class="swatch-circle" style="background: linear-gradient(135deg, #10B981, #059669);"></span>
                            <span>Cardamom &amp; Mint</span>
                        </button>
                        <button type="button" class="palette-btn-opt" data-theme-val="ruby">
                            <span class="swatch-circle" style="background: linear-gradient(135deg, #EF4444, #B91C1C);"></span>
                            <span>Kashmiri Ruby</span>
                        </button>
                        <button type="button" class="palette-btn-opt" data-theme-val="teal">
                            <span class="swatch-circle" style="background: linear-gradient(135deg, #06B6D4, #0891B2);"></span>
                            <span>Coastal Teal</span>
                        </button>
                        <button type="button" class="palette-btn-opt" data-theme-val="amber">
                            <span class="swatch-circle" style="background: linear-gradient(135deg, #F97316, #C2410C);"></span>
                            <span>Roast &amp; Amber</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Dark / Light Mode Switcher -->
            <button type="button" id="themeToggleBtn" class="theme-toggle-btn" aria-label="Toggle Theme" title="Toggle Light/Dark Theme">
                <svg id="themeToggleSvg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" style="display:block;margin:auto;"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </button>

            <!-- User Auth Links / Account Dropdown -->
            <div class="header-auth-group">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= SITE_URL ?>/submit-recipe.php" class="btn btn-primary btn-sm btn-submit-nav" style="display: inline-flex; align-items: center; gap: 4px;">
                        <span>+</span> <?= t('nav_submit_recipe') ?>
                    </a>
                    <a href="<?= SITE_URL ?>/profile.php" class="user-profile-badge" title="My Profile">
                        <span class="user-avatar-initial"><?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></span>
                    </a>
                    <a href="<?= SITE_URL ?>/logout.php" class="btn-logout-nav" title="<?= t('nav_logout') ?>">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    </a>
                <?php else: ?>
                    <a href="<?= SITE_URL ?>/login.php" class="btn btn-secondary btn-sm"><?= t('nav_login') ?></a>
                    <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary btn-sm"><?= t('nav_register') ?></a>
                <?php endif; ?>
            </div>

            <!-- Mobile Hamburger Toggle -->
            <button type="button" class="mobile-toggle" id="mobileMenuToggle" aria-label="Open Navigation Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <!-- Mobile Slide-out Menu -->
    <div class="mobile-menu-drawer" id="mobileMenuDrawer">
        <ul class="mobile-nav-links">
            <li><a href="<?= SITE_URL ?>/" class="<?= $activePage == 'index.php' ? 'active' : '' ?>"><?= t('nav_home') ?></a></li>
            <li><a href="<?= SITE_URL ?>/recipes.php" class="<?= $activePage == 'recipes.php' ? 'active' : '' ?>"><?= t('nav_recipes') ?></a></li>
            <li><a href="<?= SITE_URL ?>/ai-chef.php" class="<?= $activePage == 'ai-chef.php' ? 'active' : '' ?>"><?= t('nav_ai_chef') ?></a></li>
            <li><a href="<?= SITE_URL ?>/categories.php" class="<?= $activePage == 'categories.php' ? 'active' : '' ?>"><?= t('nav_categories') ?></a></li>
            <li><a href="<?= SITE_URL ?>/meal-planner.php" class="<?= $activePage == 'meal-planner.php' ? 'active' : '' ?>"><?= t('nav_planner') ?></a></li>
            <li><a href="<?= SITE_URL ?>/shopping-list.php" class="<?= $activePage == 'shopping-list.php' ? 'active' : '' ?>"><?= t('nav_shopping_list') ?></a></li>
            <li class="mobile-divider"></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="<?= SITE_URL ?>/submit-recipe.php"><?= t('nav_submit_recipe') ?></a></li>
                <li><a href="<?= SITE_URL ?>/profile.php"><?= t('nav_profile') ?></a></li>
                <li><a href="<?= SITE_URL ?>/logout.php" style="color: #EF4444;"><?= t('nav_logout') ?></a></li>
            <?php else: ?>
                <li><a href="<?= SITE_URL ?>/login.php"><?= t('nav_login') ?></a></li>
                <li><a href="<?= SITE_URL ?>/register.php"><?= t('nav_register') ?></a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>
<main class="main-content">
