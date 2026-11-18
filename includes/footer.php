</main>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col footer-brand-col">
                <a href="<?= SITE_URL ?>/" class="brand-logo footer-logo">
                    <div class="logo-icon-emblem"><?= getSvgIcon('chef-hat') ?></div>
                    <div class="logo-text-group">
                        <span class="logo-title" style="color: #FFFFFF;">Bite<span>book</span></span>
                        <span class="logo-subtitle" style="color: rgba(255, 255, 255, 0.6);"><?= $currentLang === 'gu' ? 'રસોઈ પુસ્તક' : ($currentLang === 'hi' ? 'भारतीय रसोई' : 'Culinary Heritage') ?></span>
                    </div>
                </a>
                <p class="footer-tagline-text"><?= t('footer_tagline') ?></p>
                <div class="footer-lang-pills">
                    <a href="?lang=gu" class="footer-lang-btn <?= ($currentLang ?? '') === 'gu' ? 'active' : '' ?>">ગુજરાતી</a>
                    <a href="?lang=hi" class="footer-lang-btn <?= ($currentLang ?? '') === 'hi' ? 'active' : '' ?>">हिन्दी</a>
                    <a href="?lang=en" class="footer-lang-btn <?= ($currentLang ?? '') === 'en' ? 'active' : '' ?>">English</a>
                </div>
            </div>

            <div class="footer-col">
                <h3 class="footer-heading"><?= $currentLang === 'gu' ? 'સ્માર્ટ ટૂલ્સ' : ($currentLang === 'hi' ? 'स्मार्ट टूल्स' : 'Culinary Tools') ?></h3>
                <ul class="footer-links">
                    <li><a href="<?= SITE_URL ?>/ai-chef.php"><?= t('nav_ai_chef') ?></a></li>
                    <li><a href="<?= SITE_URL ?>/meal-planner.php"><?= t('nav_planner') ?></a></li>
                    <li><a href="<?= SITE_URL ?>/shopping-list.php"><?= t('nav_shopping_list') ?></a></li>
                    <li><a href="<?= SITE_URL ?>/recipes.php"><?= $currentLang === 'gu' ? 'કૂક મોડ ગાઈડ' : ($currentLang === 'hi' ? 'कुक मोड गाइड' : 'Cook Mode Guide') ?></a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3 class="footer-heading"><?= t('top_categories') ?></h3>
                <ul class="footer-links">
                    <?php 
                    $footerCats = [];
                    if (isset($pdo)) {
                        try {
                            $footerCats = $pdo->query("SELECT name, slug FROM categories ORDER BY id ASC LIMIT 5")->fetchAll();
                        } catch (Exception $e) {}
                    }
                    if (!empty($footerCats)):
                        foreach ($footerCats as $fCat): ?>
                            <li><a href="<?= SITE_URL ?>/recipes.php?category=<?= e($fCat['slug']) ?>"><?= e(tCategory($fCat['slug'], $fCat['name'])) ?></a></li>
                        <?php endforeach;
                    else: ?>
                        <li><a href="<?= SITE_URL ?>/recipes.php?category=farsan-snacks"><?= e(tCategory('farsan-snacks', 'Farsan & Snacks')) ?></a></li>
                        <li><a href="<?= SITE_URL ?>/recipes.php?category=curries-shaak"><?= e(tCategory('curries-shaak', 'Curries & Shaak')) ?></a></li>
                        <li><a href="<?= SITE_URL ?>/recipes.php?category=comfort-khichdi"><?= e(tCategory('comfort-khichdi', 'Comfort Bowls & Khichdi')) ?></a></li>
                        <li><a href="<?= SITE_URL ?>/recipes.php?category=sweets-desserts"><?= e(tCategory('sweets-desserts', 'Sweets & Desserts')) ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h3 class="footer-heading"><?= t('quick_links') ?></h3>
                <ul class="footer-links">
                    <li><a href="<?= SITE_URL ?>/"><?= t('nav_home') ?></a></li>
                    <li><a href="<?= SITE_URL ?>/recipes.php"><?= t('nav_recipes') ?></a></li>
                    <li><a href="<?= SITE_URL ?>/categories.php"><?= t('nav_categories') ?></a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?= SITE_URL ?>/profile.php"><?= t('nav_profile') ?></a></li>
                    <?php else: ?>
                        <li><a href="<?= SITE_URL ?>/login.php"><?= t('nav_login') ?></a></li>
                        <li><a href="<?= SITE_URL ?>/register.php"><?= t('nav_register') ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Bitebook. <?= t('all_rights_reserved') ?> &bull; <?= $currentLang === 'gu' ? 'અસલ સ્વાદ અને આધુનિક રસોઈ' : ($currentLang === 'hi' ? 'પરંપરા અને આધુનિક સ્વાદ કા સંગમ' : 'Authentic Spices, Timeless Taste') ?></p>
        </div>
    </div>
</footer>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
