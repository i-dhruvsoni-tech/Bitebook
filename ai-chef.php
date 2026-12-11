<?php
require_once __DIR__ . '/includes/header.php';
$lang = getCurrentLang();

// Clean presets by language (clean typography, no cluttered emojis)
$presets = [
    'en' => [
        ['label' => 'Rice, Onions & Curd', 'prompt' => 'I have leftover rice, onions, tomatoes, and curd'],
        ['label' => 'Potatoes, Peas & Bread', 'prompt' => 'Potatoes, green peas, bread, and butter'],
        ['label' => 'Besan & Fresh Methi', 'prompt' => 'Besan, methi leaves, wheat flour, and spices'],
        ['label' => 'Paneer & Tomatoes', 'prompt' => 'Paneer, tomatoes, ginger, and green chillies'],
        ['label' => 'Milk & Jaggery Sweet', 'prompt' => 'Milk, jaggery, cardamom, and nuts']
    ],
    'hi' => [
        ['label' => 'चावल, प्याज और दही', 'prompt' => 'मेरे पास बचे हुए चावल, प्याज, टमाटर और दही हैं'],
        ['label' => 'आलू, मटर और ब्रेड', 'prompt' => 'उबले आलू, हरी मटर, ब्रेड और मक्खन'],
        ['label' => 'बेसन और ताजी मेथी', 'prompt' => 'बेसन, मेथी के पत्ते, गेहूं का आटा और मसाले'],
        ['label' => 'पनीर और टमाटर', 'prompt' => 'पनीर, टमाटर, अदरक और हरी मिर्च'],
        ['label' => 'दूध और गुड़ की मिठाई', 'prompt' => 'दूध, गुड़, इलायची और काजू बादाम']
    ],
    'gu' => [
        ['label' => 'ભાત, ડુંગળી અને દહીં', 'prompt' => 'મારી પાસે વધેલા ભાત, ડુંગળી, ટામેટા અને દહીં છે'],
        ['label' => 'બટેટા, વટાણા અને બ્રેડ', 'prompt' => 'બાફેલા બટેટા, લીલા વટાણા, બ્રેડ અને માખણ'],
        ['label' => 'બેસન અને લીલી મેથી', 'prompt' => 'ચણાનો લોટ, તાજી મેથીની ભાજી, ઘઉંનો લોટ અને મસાલા'],
        ['label' => 'પનીર અને ટામેટા', 'prompt' => 'પનીર, ટામેટા, આદુ અને લીલા મરચા'],
        ['label' => 'દૂધ અને ગોળની મિઠાઈ', 'prompt' => 'દૂધ, દેશી ગોળ, એલચી અને ડ્રાયફ્રૂટ્સ']
    ]
];

$activePresets = $presets[$lang] ?? $presets['en'];
?>

<div class="container" style="padding-top: 36px; padding-bottom: 70px;">
    <!-- AI Chef Hero Banner -->
    <div class="ai-chef-hero">
        <div class="ai-badge-header">
            <span><?= t('ai_chef_badge') ?></span>
        </div>
        <h1 style="font-size: 2.6rem; margin-bottom: 12px; line-height: 1.2;">
            <?= t('ai_chef_headline') ?>
        </h1>
        <p style="color: var(--text-secondary); font-size: 1.05rem; max-width: 680px; margin: 0 auto 28px; line-height: 1.6;">
            <?= t('ai_chef_sub') ?>
        </p>

        <!-- Main Prompt Card -->
        <div class="ai-prompt-box">
            <form id="aiChefForm">
                <div class="ai-input-wrapper">
                    <textarea id="aiPromptInput" class="form-control ai-textarea" rows="3" placeholder="<?= e(t('ai_chef_placeholder')) ?>"></textarea>
                    
                    <div class="ai-input-bottom-bar">
                        <div class="ai-diet-selector">
                            <label><input type="radio" name="aiDiet" value="all" checked> <?= $lang === 'gu' ? 'બધા' : ($lang === 'hi' ? 'सभी' : 'All') ?></label>
                            <label><input type="radio" name="aiDiet" value="veg"> <?= $lang === 'gu' ? 'શુદ્ધ શાકાહારી' : ($lang === 'hi' ? 'शुद्ध शाकाहारी' : 'Pure Veg') ?></label>
                            <label><input type="radio" name="aiDiet" value="jain"> <?= $lang === 'gu' ? 'જૈન' : ($lang === 'hi' ? 'जैन' : 'Jain (No Root)') ?></label>
                            <label><input type="radio" name="aiDiet" value="quick"> &le; 20 <?= $lang === 'gu' ? 'મિનિટ' : ($lang === 'hi' ? 'मिनट' : 'Mins') ?></label>
                        </div>

                        <button type="submit" id="aiSubmitBtn" class="btn btn-primary" style="padding: 10px 24px; font-size: 1rem; border-radius: 10px;">
                            <?= t('ai_chef_submit_btn') ?>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Quick Tap Pantry Ingredients (Localized for Non-English Users) -->
            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center; margin-top: 14px;">
                <span style="font-size: 0.78rem; font-weight: 700; color: var(--text-muted); align-self: center; margin-right: 4px;">
                    <?= $lang === 'gu' ? 'સામગ્રી ઉમેરો:' : ($lang === 'hi' ? 'सामग्री चुनें:' : 'Quick Add:') ?>
                </span>
                <?php
                $quickTap = [
                    'en' => ['Potato', 'Tomato', 'Onion', 'Besan', 'Curd', 'Rice', 'Methi', 'Sev', 'Jaggery', 'Ginger-Chili'],
                    'hi' => ['आलू', 'टमाटर', 'प्याज', 'बेसन', 'दही', 'चावल', 'मेथी', 'सेव', 'गुड़', 'अदरक-मिर्च'],
                    'gu' => ['બટાટા', 'ટામેટા', 'ડુંગળી', 'બેસન', 'દહીં', 'ભાત', 'મેથી', 'સેવ', 'ગોળ', 'આદુ-મરચા']
                ];
                foreach ($quickTap[$lang] ?? $quickTap['en'] as $qt):
                ?>
                    <button type="button" class="preset-chip quick-ing-chip" data-ing="<?= e($qt) ?>" style="font-size: 0.78rem; padding: 4px 10px;">+ <?= e($qt) ?></button>
                <?php endforeach; ?>
            </div>

            <!-- Quick Inspiration Prompts -->
            <div class="ai-quick-presets">
                <span style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">
                    <?= $lang === 'gu' ? 'ઝડપી પસંદગી:' : ($lang === 'hi' ? 'सुझाव:' : 'Try these:') ?>
                </span>
                <?php foreach ($activePresets as $preset): ?>
                    <button type="button" class="preset-chip" data-prompt="<?= e($preset['prompt']) ?>"><?= e($preset['label']) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Loading State -->
    <div id="aiLoadingState" style="display: none; text-align: center; padding: 60px 20px;">
        <div class="ai-spinner" style="font-size: 2rem;">
            <svg class="icon-spin" width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5" style="animation: spin 1s linear infinite;"><circle cx="12" cy="12" r="10" stroke-opacity="0.25"/><path d="M12 2a10 10 0 0 1 10 10"/></svg>
        </div>
        <h3 style="font-size: 1.35rem; margin-top: 18px; margin-bottom: 6px;">
            <?= $lang === 'gu' ? 'એઆઈ શેફ તમારા માટે વાનગીઓ શોધી રહ્યા છે...' : ($lang === 'hi' ? 'एआई शेफ आपके लिए स्वादिष्ट रेसिपी खोज रहे हैं...' : 'AI Chef is cooking up recommendations...') ?>
        </h3>
        <p style="color: var(--text-muted); font-size: 0.95rem;">
            <?= $lang === 'gu' ? 'મસાલાનું સંતુલન, સામગ્રી મેળવણી અને અધિકૃત વાનગીઓનું વિશ્લેષણ થઈ રહ્યું છે.' : ($lang === 'hi' ? 'मसालों का संतुलन, सामग्री मिलान और प्रामाणिक रेसिपीज का विश्लेषण हो रहा है।' : 'Balancing aromatic spices, pairing ingredients, and scanning Bitebook authentic recipes.') ?>
        </p>
    </div>

    <!-- AI Output Container -->
    <div id="aiResultsContainer" style="display: none; margin-top: 40px;">
        <!-- Extracted Tokens -->
        <div class="ai-summary-bar">
            <div>
                <span style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.05em;">
                    <?= $lang === 'gu' ? 'ઓળખાયેલી સામગ્રી:' : ($lang === 'hi' ? 'पहचानी गई सामग्री:' : 'Ingredients Identified:') ?>
                </span>
                <div id="aiDetectedPills" style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px;"></div>
            </div>
            <a href="<?= SITE_URL ?>/meal-planner.php" id="aiSharePlanBtn" class="btn btn-secondary btn-sm" style="margin-left: auto; display: inline-flex; align-items: center; gap: 6px;">
                <?= getSvgIcon('calendar') ?> <?= t('send_to_planner') ?>
            </a>
        </div>

        <!-- Section 1: Matched Catalog Dishes -->
        <div id="aiCatalogSection" style="margin-bottom: 48px;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 18px;">
                <h2 style="font-size: 1.6rem; margin: 0;">
                    <?= $lang === 'gu' ? 'મેળ ખાતી સંગ્રહિત વાનગીઓ' : ($lang === 'hi' ? 'ડેટાબેઝથી મેળ ખાતી રેસિપીઝ' : 'Authentic Catalog Matches') ?>
                </h2>
                <span id="aiCatalogCount" style="color: var(--text-muted); font-size: 0.9rem;"></span>
            </div>
            <div class="recipe-grid" id="aiCatalogGrid">
                <!-- Dynamically rendered -->
            </div>
        </div>

        <!-- Section 2: AI Chef Creative Originals -->
        <div id="aiCreationsSection" style="margin-bottom: 40px;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 18px;">
                <div>
                    <h2 style="font-size: 1.6rem; margin-bottom: 4px;">
                        <?= $lang === 'gu' ? 'એઆઈ શેફની ખાસ બનાવટો' : ($lang === 'hi' ? 'एआई शेफ की विशेष रचनाएं' : 'AI Chef Custom Creations') ?>
                    </h2>
                    <p style="color: var(--text-muted); font-size: 0.92rem; margin: 0;">
                        <?= $lang === 'gu' ? 'તમારી હાજર સામગ્રીમાંથી ખાસ તમારા માટે તૈયાર કરેલા નવા સ્વાદિષ્ટ આઈડિયાઝ.' : ($lang === 'hi' ? 'आपकी मौजूद सामग्री से खास आपके लिए तैयार किए गए नए स्वादिष्ट आइडियाज।' : 'Tailored recipe concepts crafted exclusively from what you have on hand.') ?>
                    </p>
                </div>
            </div>
            <div class="ai-creations-grid" id="aiCreationsGrid">
                <!-- Dynamically rendered -->
            </div>
        </div>
    </div>
</div>

<script src="<?= SITE_URL ?>/assets/js/ai-chef.js?v=<?= time() ?>"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
