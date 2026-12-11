<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = t('nav_home');
$currentLang = getCurrentLang();

$featuredRecipes = getFeaturedRecipes($pdo, 8);
$spotlightDish = !empty($featuredRecipes) ? $featuredRecipes[0] : null;
$categories = getCategories($pdo);
?>

<!-- ==============================================
     HERO SECTION: Editorial Dual-Column Showcase
     ============================================== -->
<section class="luxury-hero has-video-bg">
    <!-- Cinematic Aesthetic Video Background -->
    <div class="hero-video-wrap">
        <video id="heroBgVideo" class="hero-bg-video" autoplay muted loop playsinline preload="auto">
            <source src="<?= SITE_URL ?>/assets/videos/hero-bg.mp4" type="video/mp4">
        </video>
        <div class="hero-video-overlay"></div>
    </div>
    <div class="luxury-hero-ambient"></div>
    <!-- Video Play/Pause Toggle Pill -->
    <button type="button" id="heroVideoToggleBtn" class="hero-video-toggle" title="Pause/Play Video Background" aria-label="Toggle background video">
        <span class="video-icon">⏸</span>
    </button>
    <div class="container luxury-hero-container">
        <!-- Left Column: Story, Search & Quick Pills -->
        <div class="hero-left-content">
            <div class="hero-badge-pill">
                <span class="badge-fire-icon"><?= getSvgIcon('flame') ?></span>
                <span class="badge-text"><?= $currentLang === 'gu' ? 'અધિકૃત ભારતીય વાનગીઓ અને એઆઈ રસોઈ સહાયક' : ($currentLang === 'hi' ? 'प्रामाणिक भारतीय व्यंजन और एआई रसोई सहायक' : 'The Heritage Culinary Archive &amp; AI Chef') ?></span>
            </div>

            <h1 class="hero-editorial-heading">
                <?php if ($currentLang === 'gu'): ?>
                    અસલ સ્વાદિષ્ટ <span class="text-gradient">કાઠિયાવાડી અને ભારતીય</span> રસોઈનો ખજાનો
                <?php elseif ($currentLang === 'hi'): ?>
                    पारंपरिक <span class="text-gradient">भारतीय और गुजराती</span> स्वाद का अद्भुत संगम
                <?php else: ?>
                    Discover the Soul of <span class="text-gradient">Authentic Indian</span> Cuisine
                <?php endif; ?>
            </h1>

            <p class="hero-editorial-subtitle">
                <?= t('hero_subtitle') ?>
            </p>

            <!-- Interactive Smart Search Capsule -->
            <form action="<?= SITE_URL ?>/recipes.php" method="GET" class="hero-search-capsule">
                <div class="search-capsule-input-wrap">
                    <span class="search-capsule-icon"><?= getSvgIcon('search') ?></span>
                    <input type="text" name="q" placeholder="<?= e(t('hero_search_placeholder')) ?>" class="search-capsule-input" required autocomplete="off">
                </div>
                <button type="submit" class="search-capsule-btn">
                    <span><?= t('search_btn') ?></span>
                    <span class="search-btn-arrow">&rarr;</span>
                </button>
            </form>

            <!-- Quick Inspiration Search Tags -->
            <div class="hero-quick-tags">
                <span class="quick-tags-label"><?= $currentLang === 'gu' ? 'લોકપ્રિય વાનગીઓ:' : ($currentLang === 'hi' ? 'लोकप्रिय खोजें:' : 'Trending Dishes:') ?></span>
                <div class="quick-tags-list">
                    <a href="<?= SITE_URL ?>/recipes.php?q=thepla" class="hero-tag-chip"><?= $currentLang === 'gu' ? 'મેથીના થેપલાં' : ($currentLang === 'hi' ? 'मेथी थेपला' : 'Methi Thepla') ?></a>
                    <a href="<?= SITE_URL ?>/recipes.php?q=dhokla" class="hero-tag-chip"><?= $currentLang === 'gu' ? 'ખમણ ઢોકળાં' : ($currentLang === 'hi' ? 'खमन ढोकला' : 'Khaman Dhokla') ?></a>
                    <a href="<?= SITE_URL ?>/recipes.php?q=undhiyu" class="hero-tag-chip"><?= $currentLang === 'gu' ? 'સુરતી ઊંધિયું' : ($currentLang === 'hi' ? 'सूरती उंधियू' : 'Surti Undhiyu') ?></a>
                    <a href="<?= SITE_URL ?>/recipes.php?q=khichdi" class="hero-tag-chip"><?= $currentLang === 'gu' ? 'વઘારેલી ખીચડી' : ($currentLang === 'hi' ? 'वघारेली खिचड़ी' : 'Vaghareli Khichdi') ?></a>
                </div>
            </div>

            <!-- Key Metrics Counter Ribbon -->
            <div class="hero-metrics-ribbon">
                <div class="metric-item">
                    <strong class="metric-number">100+</strong>
                    <span class="metric-label"><?= $currentLang === 'gu' ? 'અસલ વાનગીઓ' : ($currentLang === 'hi' ? 'पारंपरिक रेसिपीज' : 'Authentic Dishes') ?></span>
                </div>
                <div class="metric-divider"></div>
                <div class="metric-item">
                    <strong class="metric-number" style="display: inline-flex; align-items: center; gap: 4px;"><span style="color: #F59E0B;"><?= getSvgIcon('star') ?></span> 4.9</strong>
                    <span class="metric-label"><?= $currentLang === 'gu' ? 'ગૃહિણીઓની પસંદ' : ($currentLang === 'hi' ? 'शेફ્સ की रेटिंग' : 'Chef Rated') ?></span>
                </div>
                <div class="metric-divider"></div>
                <div class="metric-item">
                    <strong class="metric-number">AI Chef</strong>
                    <span class="metric-label"><?= $currentLang === 'gu' ? 'ફ્રિજ મટિરિયલ મેચર' : ($currentLang === 'hi' ? 'पेंट्री रेसिपी मेकर' : 'Pantry Matcher') ?></span>
                </div>
            </div>
        </div>

        <!-- Right Column: Chef's Signature Spotlight Card -->
        <div class="hero-right-spotlight">
            <?php if ($spotlightDish): ?>
                <?php 
                $spotImg = str_starts_with($spotlightDish['image'], 'http') ? e($spotlightDish['image']) : UPLOAD_URL . e($spotlightDish['image']);
                $spotTotalTime = (int)$spotlightDish['prep_time'] + (int)$spotlightDish['cook_time'];
                ?>
                <div class="spotlight-card-glass">
                    <div class="spotlight-badge-floating">
                        <span><?= $currentLang === 'gu' ? 'આજનો શેફ સ્પેશિયલ' : ($currentLang === 'hi' ? 'आज का स्पेशल व्यंजन' : "Today's Chef Special") ?></span>
                    </div>

                    <div class="spotlight-media-wrap">
                        <img src="<?= $spotImg ?>" alt="<?= e($spotlightDish['title']) ?>" class="spotlight-media-img">
                        <div class="spotlight-overlay-gradient"></div>
                        <div class="spotlight-time-tag">
                            <span style="display: inline-flex; align-items: center; gap: 4px;"><?= getSvgIcon('clock') ?> <?= formatTime($spotTotalTime) ?></span>
                        </div>
                    </div>

                    <div class="spotlight-body">
                        <div class="spotlight-cat-badge"><?= e(tCategory($spotlightDish['category_slug'] ?? '', $spotlightDish['category_name'])) ?></div>
                        <h3 class="spotlight-title">
                            <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($spotlightDish['slug']) ?>">
                                <?= e(tRecipeTitle($spotlightDish)) ?>
                            </a>
                        </h3>

                        <div class="spotlight-meta-row">
                            <div class="spotlight-rating">
                                <?= renderStars((float)$spotlightDish['avg_rating']) ?>
                                <span class="rating-text"><?= number_format((float)$spotlightDish['avg_rating'], 1) ?> (<?= $spotlightDish['rating_count'] ?>)</span>
                            </div>
                            <span class="spotlight-diff-pill badge-<?= strtolower($spotlightDish['difficulty']) ?>">
                                <?= t(strtolower($spotlightDish['difficulty'])) ?>
                            </span>
                        </div>

                        <div class="spotlight-actions">
                            <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($spotlightDish['slug']) ?>" class="btn btn-primary btn-sm btn-spotlight-cta">
                                <span><?= $currentLang === 'gu' ? 'વાનગી બનાવો' : ($currentLang === 'hi' ? 'रेसिपी देखें' : 'View Recipe') ?></span>
                                <span>&rarr;</span>
                            </a>
                            <a href="<?= SITE_URL ?>/meal-planner.php" class="btn btn-secondary btn-sm" title="Add to Meal Plan">
                                <?= getSvgIcon('calendar') ?>
                            </a>
                        </div>
                    </div>

                    <!-- Ambient Floating Micro Cards -->
                    <div class="floating-pantry-badge">
                        <span class="fp-icon"><?= getSvgIcon('sparkles') ?></span>
                        <div class="fp-text">
                            <strong><?= $currentLang === 'gu' ? '૧૦૦% શુદ્ધ શાકાહારી' : ($currentLang === 'hi' ? '100% शुद्ध शाकाहारी' : '100% Pure Veg') ?></strong>
                            <span><?= $currentLang === 'gu' ? 'જૈન વિકલ્પ ઉપલબ્ધ' : ($currentLang === 'hi' ? 'जैन विकल्प उपलब्ध' : 'Jain Options Available') ?></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ==============================================
     INTERACTIVE SPICE & HERITAGE BAR
     ============================================== -->
<section class="spice-heritage-strip">
    <div class="container">
        <div class="spice-strip-header">
            <span class="spice-strip-subtitle"><?= $currentLang === 'gu' ? 'અસલ રસોઈનું રહસ્ય' : ($currentLang === 'hi' ? 'रसोई का प्राचीन रहस्य' : 'The Ayurvedic & Flavor Foundations') ?></span>
            <h2 class="spice-strip-title"><?= $currentLang === 'gu' ? 'ભારતીય રસોઈના ૬ અદ્ભુત પાયાના મસાલા' : ($currentLang === 'hi' ? 'भारतीय रसोई के 6 चमत्कारी मुख्य मसाले' : 'The 6 Essential Heritage Spices') ?></h2>
        </div>

        <div class="spice-cards-carousel">
            <div class="spice-pill-card">
                <div class="spice-icon-avatar" style="font-weight: 700; font-size: 0.95rem; color: var(--primary);">01</div>
                <div class="spice-details">
                    <strong class="spice-name"><?= $currentLang === 'gu' ? 'રાઈ (Mustard Seeds)' : ($currentLang === 'hi' ? 'राई (Mustard Seeds)' : 'Mustard Seeds (Rai)') ?></strong>
                    <span class="spice-desc"><?= $currentLang === 'gu' ? 'કાઠિયાવાડી વઘારની ઓળખ અને અદ્ભુત સુગંધ.' : ($currentLang === 'hi' ? 'तड़के की जान और बेहतरीन पाचन शक्ति।' : 'Pungent aroma that defines authentic tempering.') ?></span>
                </div>
            </div>

            <div class="spice-pill-card">
                <div class="spice-icon-avatar" style="font-weight: 700; font-size: 0.95rem; color: var(--primary);">02</div>
                <div class="spice-details">
                    <strong class="spice-name"><?= $currentLang === 'gu' ? 'જીરું (Cumin)' : ($currentLang === 'hi' ? 'जीरा (Cumin)' : 'Cumin (Jeera)') ?></strong>
                    <span class="spice-desc"><?= $currentLang === 'gu' ? 'દાળ-શાકને સંતુલિત કરતો ધરતીનો મીઠો સ્વાદ.' : ($currentLang === 'hi' ? 'दाल और सब्जियों को संतुलित करने वाला स्वाद।' : 'Warm, earthy notes that elevate every dish.') ?></span>
                </div>
            </div>

            <div class="spice-pill-card">
                <div class="spice-icon-avatar" style="font-weight: 700; font-size: 0.95rem; color: var(--primary);">03</div>
                <div class="spice-details">
                    <strong class="spice-name"><?= $currentLang === 'gu' ? 'હળદર (Turmeric)' : ($currentLang === 'hi' ? 'हल्दी (Turmeric)' : 'Turmeric (Haldi)') ?></strong>
                    <span class="spice-desc"><?= $currentLang === 'gu' ? 'સુવર્ણ રંગ અને રોગપ્રતિકારક શક્તિનો ખજાનો.' : ($currentLang === 'hi' ? 'सुनहरा रंग और औषधीય गुणों का भंडार।' : 'Golden glow packed with ancient healing power.') ?></span>
                </div>
            </div>

            <div class="spice-pill-card">
                <div class="spice-icon-avatar" style="font-weight: 700; font-size: 0.95rem; color: var(--primary);">04</div>
                <div class="spice-details">
                    <strong class="spice-name"><?= $currentLang === 'gu' ? 'હિંગ (Asafetida)' : ($currentLang === 'hi' ? 'हींग (Asafoetida)' : 'Asafetida (Hing)') ?></strong>
                    <span class="spice-desc"><?= $currentLang === 'gu' ? 'સુપાચ્ય ભોજન અને દમદાર સ્વાદિષ્ટ વઘાર.' : ($currentLang === 'hi' ? 'बेजोड़ खुशबू और सुपाच्य भोजन की चाबी।' : 'Savory umami essence for deep digestive wellness.') ?></span>
                </div>
            </div>

            <div class="spice-pill-card">
                <div class="spice-icon-avatar" style="font-weight: 700; font-size: 0.95rem; color: var(--primary);">05</div>
                <div class="spice-details">
                    <strong class="spice-name"><?= $currentLang === 'gu' ? 'મેથી (Fenugreek)' : ($currentLang === 'hi' ? 'मेथी (Fenugreek)' : 'Fenugreek (Methi)') ?></strong>
                    <span class="spice-desc"><?= $currentLang === 'gu' ? 'થેપલાં અને ઊંધિયુંની જાન, ઔષધીય ગુણોથી ભરપૂર.' : ($currentLang === 'hi' ? 'थेपले और कढ़ी का लाजवाब महकता स्वाद।' : 'Distinct herbal aroma rich in micronutrients.') ?></span>
                </div>
            </div>

            <div class="spice-pill-card">
                <div class="spice-icon-avatar" style="font-weight: 700; font-size: 0.95rem; color: var(--primary);">06</div>
                <div class="spice-details">
                    <strong class="spice-name"><?= $currentLang === 'gu' ? 'દેશી લસણ (Garlic)' : ($currentLang === 'hi' ? 'देसी लहसुन (Garlic)' : 'Country Garlic (Lasan)') ?></strong>
                    <span class="spice-desc"><?= $currentLang === 'gu' ? 'સૌરાષ્ટ્રના ઓળા અને શાકનો તીખો તમતમતો સ્વાદ.' : ($currentLang === 'hi' ? 'काठियावाड़ी चटकदार व्यंजनों का मूल आधार।' : 'Robust savory depth cherished across western India.') ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================
     MAIN CONTENT & SECTIONS CONTAINER
     ============================================== -->
<div class="container" style="padding-top: 40px; padding-bottom: 70px;">
    <?= flashHtml() ?>

    <!-- 4 CORE CULINARY FEATURES QUARTET -->
    <div class="features-quad-section">
        <div class="quad-card feature-ai-card">
            <div class="quad-icon-badge"><?= getSvgIcon('bot') ?></div>
            <h3><?= $currentLang === 'gu' ? 'સ્માર્ટ એઆઈ શેફ' : ($currentLang === 'hi' ? 'स्मार्ट एआई शेफ' : 'Smart AI Chef Assistant') ?></h3>
            <p><?= $currentLang === 'gu' ? 'તમારા ફ્રિજમાં રહેલી વધેલી સામગ્રી જણાવો અથવા માઇકમાં બોલો — એઆઈ તરત જ સ્પેશિયલ રેસિપી સૂચવશે.' : ($currentLang === 'hi' ? 'फ्रिज में बची सामग्री बताएं या बोलकर बताएं — एआई तुरंत सटीक स्वादिष्ट रेसिपीज सुझाएगा।' : 'Got leftover veggies or curd? Tell or speak to AI Chef to get instant tailored creations.') ?></p>
            <a href="<?= SITE_URL ?>/ai-chef.php" class="quad-link"><?= $currentLang === 'gu' ? 'એઆઈ શેફ અજમાવો' : ($currentLang === 'hi' ? 'एआई शेफ देखें' : 'Try AI Chef') ?> &rarr;</a>
        </div>

        <div class="quad-card">
            <div class="quad-icon-badge"><?= getSvgIcon('calendar') ?></div>
            <h3><?= $currentLang === 'gu' ? '૭-દિવસીય ભોજન પ્લાનર' : ($currentLang === 'hi' ? '7-दिवसीय मील प्लानर' : '7-Day Weekly Meal Planner') ?></h3>
            <p><?= $currentLang === 'gu' ? 'આજે શું બનાવવું તેની ચિંતા મુકો. આખા અઠવાડિયાનું આયોજન કરો જે પેજ રિફ્રેશ પછી પણ સેવ રહેશે.' : ($currentLang === 'hi' ? 'रोज की चिंता खत्म। सोमवार से रविवार के नाश्ते और खाने का परफेक्ट शेड्यूल बनाएं।' : 'Organize your weekly breakfast, lunch, and dinner with zero-loss refresh-proof persistence.') ?></p>
            <a href="<?= SITE_URL ?>/meal-planner.php" class="quad-link"><?= t('nav_planner') ?> &rarr;</a>
        </div>

        <div class="quad-card">
            <div class="quad-icon-badge"><?= getSvgIcon('cart') ?></div>
            <h3><?= $currentLang === 'gu' ? 'ઇન્ટેલિજન્ટ ખરીદી યાદી' : ($currentLang === 'hi' ? 'स्मार्ट खरीदारी सूची' : 'Smart Shopping List') ?></h3>
            <p><?= $currentLang === 'gu' ? 'કોઈપણ વાનગીમાંથી ૧-ક્લિકમાં ખૂટતી સામગ્રી લિસ્ટમાં ઉમેરો અને સીધું WhatsApp પર શેર કરો.' : ($currentLang === 'hi' ? 'रेसिपी से 1-क्लिक में सामग्री लिस्ट में जोड़ें और सीधे व्हाट्सएप पर शेयर करें।' : 'Add missing ingredients in 1-tap, check items off at the market, or share via WhatsApp.') ?></p>
            <a href="<?= SITE_URL ?>/shopping-list.php" class="quad-link"><?= t('nav_shopping_list') ?> &rarr;</a>
        </div>

        <div class="quad-card">
            <div class="quad-icon-badge"><?= getSvgIcon('chef-hat') ?></div>
            <h3><?= $currentLang === 'gu' ? 'હેન્ડ્સ-ફ્રી કૂક મોડ' : ($currentLang === 'hi' ? 'हैंड्स-फ्री कुक मोड' : 'Hands-Free Cook Mode') ?></h3>
            <p><?= $currentLang === 'gu' ? 'મોટા અક્ષરોમાં સ્ટેપ-બાય-સ્ટેપ ગાઈડન્સ અને ઓટોમેટિક કૂકિંગ ટાઈમર સાથે રસોઈ બનાવવી એકદમ સરળ.' : ($currentLang === 'hi' ? 'कदम-दर-कदम बड़े अक्षरों में निर्देश और टाइमर के साथ बिना परेशानी खाना बनाएं।' : 'Distraction-free fullscreen steps with voice narration and built-in cooking timers.') ?></p>
            <a href="<?= SITE_URL ?>/recipes.php" class="quad-link"><?= t('nav_recipes') ?> &rarr;</a>
        </div>
    </div>

    <!-- FEATURED RECIPES SECTION -->
    <div class="section-heading-editorial">
        <div>
            <span class="section-kicker"><?= $currentLang === 'gu' ? 'હાથબનાવટ વાનગીઓ' : ($currentLang === 'hi' ? 'खास चयन' : 'Handpicked Delicacies') ?></span>
            <h2 class="section-title-large"><?= t('featured_recipes') ?></h2>
        </div>
        <a href="<?= SITE_URL ?>/recipes.php" class="btn btn-secondary btn-sm" style="margin-left: auto;">
            <?= t('view_all_recipes') ?> &rarr;
        </a>
    </div>

    <div class="recipe-grid">
        <?php foreach ($featuredRecipes as $recipe): ?>
            <?php 
            $imgSrc = str_starts_with($recipe['image'], 'http') ? e($recipe['image']) : UPLOAD_URL . e($recipe['image']);
            $totalCookTime = (int)$recipe['prep_time'] + (int)$recipe['cook_time'];
            $isSaved = isSaved($pdo, (int)$recipe['id'], getCurrentUserId());
            ?>
            <div class="recipe-card">
                <div class="recipe-card-media">
                    <span class="recipe-badge badge-<?= strtolower($recipe['difficulty']) ?>">
                        <?= t(strtolower($recipe['difficulty'])) ?>
                    </span>
                    <?php if (!empty($recipe['video_url'])): ?>
                        <?php $platform = getVideoPlatformInfo($recipe['video_url']); ?>
                        <span class="badge" style="position: absolute; bottom: 12px; left: 12px; background: <?= ($platform && $platform['platform'] === 'instagram') ? 'linear-gradient(45deg, #f09433 0%, #dc2743 50%, #bc1888 100%)' : (($platform && $platform['platform'] === 'facebook') ? '#1877F2' : 'rgba(239, 68, 68, 0.95)') ?>; color: #fff; font-size: 0.72rem; padding: 3px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; z-index: 2;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> <?= e($platform['name'] ?? 'Video') ?>
                        </span>
                    <?php endif; ?>

                    <button type="button" class="recipe-bookmark-btn btn-bookmark-ajax <?= $isSaved ? 'saved' : '' ?>" data-recipe-id="<?= $recipe['id'] ?>" title="Save to bookmarks">
                        <?= $isSaved ? getSvgIcon('bookmark-fill') : getSvgIcon('bookmark') ?>
                    </button>

                    <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>">
                        <img src="<?= $imgSrc ?>" alt="<?= e($recipe['title']) ?>" class="recipe-card-img" loading="lazy">
                    </a>
                </div>

                <div class="recipe-card-body">
                    <div class="recipe-card-category">
                        <?= e(tCategory($recipe['category_slug'] ?? '', $recipe['category_name'])) ?>
                    </div>
                    <h3 class="recipe-title">
                        <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>"><?= e(tRecipeTitle($recipe)) ?></a>
                    </h3>

                    <div class="recipe-meta-row">
                        <div class="recipe-rating-chip">
                            <?= renderStars((float)$recipe['avg_rating']) ?>
                            <span>(<?= $recipe['rating_count'] ?>)</span>
                        </div>
                        <div class="recipe-time-chip" style="display: inline-flex; align-items: center; gap: 4px;">
                            <?= getSvgIcon('clock') ?> <?= formatTime($totalCookTime) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin: 44px 0 64px;">
        <a href="<?= SITE_URL ?>/recipes.php" class="btn btn-primary" style="padding: 14px 34px; font-size: 1.05rem; border-radius: 30px;">
            <?= t('view_all_recipes') ?> ➔
        </a>
    </div>

    <!-- BROWSE BY CATEGORY SECTION -->
    <div class="section-heading-editorial">
        <div>
            <span class="section-kicker"><?= $currentLang === 'gu' ? 'પરંપરા અને સ્વાદ' : ($currentLang === 'hi' ? 'स्वाद की विविधता' : 'Regional Heritage') ?></span>
            <h2 class="section-title-large"><?= t('browse_by_category') ?></h2>
        </div>
        <a href="<?= SITE_URL ?>/categories.php" class="btn btn-secondary btn-sm" style="margin-left: auto;">
            <?= $currentLang === 'gu' ? 'બધી કેટેગરીઝ' : ($currentLang === 'hi' ? 'सभी श्रेणियां' : 'All Categories') ?> &rarr;
        </a>
    </div>

    <div class="category-showcase-grid">
        <?php foreach (array_slice($categories, 0, 6) as $cat): ?>
            <a href="<?= SITE_URL ?>/recipes.php?category=<?= e($cat['slug']) ?>" class="category-pill-card">
                <div class="cat-pill-icon"><?= $cat['icon'] ?></div>
                <div class="cat-pill-info">
                    <h4 class="cat-pill-title"><?= e(tCategory($cat['slug'], $cat['name'])) ?></h4>
                    <span class="cat-pill-count"><?= $cat['recipe_count'] ?> <?= t('recipes_count') ?></span>
                </div>
                <span class="cat-pill-arrow">&rarr;</span>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- ==============================================
     COMMUNITY VOICES & CHEF TESTIMONIALS
     ============================================== -->
<section class="testimonials-editorial-section">
    <div class="container">
        <div class="testimonials-header">
            <span class="section-kicker"><?= $currentLang === 'gu' ? 'રસોઈ પ્રેમીઓનો પ્રેમ' : ($currentLang === 'hi' ? 'भोजन प्रेमियों के अनुभव' : 'Loved by Home Chefs') ?></span>
            <h2 class="section-title-large"><?= $currentLang === 'gu' ? 'ગૃહિણીઓ અને ફૂડ લવર્સ શું કહે છે' : ($currentLang === 'hi' ? 'घर की रसोइयों और शेफ्स के दिल की बात' : 'Stories from Our Global Kitchen') ?></h2>
        </div>

        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars" style="color: #F59E0B; letter-spacing: 2px;">★★★★★</div>
                <p class="testimonial-quote">
                    <?= $currentLang === 'gu' ? '"બિટબુકના એઆઈ શેફે મારા રસોડાની રમત બદલી નાખી! સાંજે ફ્રિજમાં વધેલા ભાત અને દહીં હતા, અને એણે જે વઘારેલા ભાતનું વર્ઝન આપ્યું એ આખા પરિવારે વખાણ્યું."' : ($currentLang === 'hi' ? '"एआई शेफ कमाल का है! शाम को जब समझ नहीं आता क्या बनाएं, तो बची हुई सामग्री डालकर 2 मिनट में स्वादिष्ट रेसिपी मिल जाती है।"' : '"The AI Chef is magic! I had leftover curd and cold rice, and it recommended an authentic tempered Vagharelo Bhat recipe that my family devoured in minutes."') ?>
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar-chip">B</div>
                    <div>
                        <strong class="author-name">Bhavna Patel</strong>
                        <span class="author-location">Ahmedabad, Gujarat</span>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-stars" style="color: #F59E0B; letter-spacing: 2px;">★★★★★</div>
                <p class="testimonial-quote">
                    <?= $currentLang === 'gu' ? '"સુરતી ઊંધિયું અને કાઠિયાવાડી રીંગણાનો ઓળો બનાવવાની આટલી સચોટ સામગ્રી અને સ્ટેપ્સ મેં ક્યારેય ઓનલાઇન જોયા નથી. કૂક મોડ ટાઈમર સાથે રસોઈ બનાવવી ખૂબ સરળ બની ગઈ."' : ($currentLang === 'hi' ? '"काठियावाड़ी रिंगणा नो ओरो और ढोकली की रेसिपी बिल्कुल वैसी बनी जैसी मेरी दादी बनाती थीं। गुजराती और हिंदी भाषा का विकल्प बहुत उपयोगी है!"' : '"The recipe for authentic Surti Undhiyu was flawless. Step-by-step Cook Mode with built-in timers ensured our Sunday feast tasted just like grandma’s kitchen."') ?>
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar-chip">R</div>
                    <div>
                        <strong class="author-name">Rajesh Shah</strong>
                        <span class="author-location">Mumbai, Maharashtra</span>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-stars" style="color: #F59E0B; letter-spacing: 2px;">★★★★★</div>
                <p class="testimonial-quote">
                    <?= $currentLang === 'gu' ? '"૭ દિવસનો મીલ પ્લાનર હવે રિફ્રેશ કર્યા પછી પણ સેવ રહે છે અને સીધું વ્હોટ્સએપ પર શાકભાજીની ખરીદી યાદી મોકલી શકાય છે. અદ્ભુત ડિઝાઇન!"' : ($currentLang === 'hi' ? '"पूरे हफ्ते का मील प्लानर और सीधे व्हाट्सएप पर ग्रॉसरी लिस्ट शेयर करने का फीचर मेरे परिवार का हर हफ्ते 3 घंटे बचाता है। शानदार ऐप!"' : '"The weekly meal planner and instant WhatsApp shopping list share saved our household hours of planning every single week. Beautiful, responsive design!"') ?>
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar-chip">P</div>
                    <div>
                        <strong class="author-name">Pooja Trivedi</strong>
                        <span class="author-location">Surat, Gujarat</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
