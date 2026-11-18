<?php
// =============================================
// Bitebook - Internationalization (i18n) Engine
// Supports: English (en), Hindi (hi), Gujarati (gu)
// =============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Language Detection & Switching
$availableLangs = ['en' => 'English', 'hi' => 'हिन्दी', 'gu' => 'ગુજરાતી'];

if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $availableLangs)) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('bitbook_lang', $_GET['lang'], time() + (86400 * 365), '/');
    
    // Redirect to clean URL without the 'lang' GET parameter if desired
    $cleanUri = preg_replace('/([?&])lang=[^&]+(&|$)/', '$1', $_SERVER['REQUEST_URI']);
    $cleanUri = rtrim($cleanUri, '?&');
    if ($cleanUri !== $_SERVER['REQUEST_URI'] && !empty($cleanUri)) {
        header('Location: ' . $cleanUri);
        exit;
    }
}

if (!isset($_SESSION['lang'])) {
    if (isset($_COOKIE['bitbook_lang']) && array_key_exists($_COOKIE['bitbook_lang'], $availableLangs)) {
        $_SESSION['lang'] = $_COOKIE['bitbook_lang'];
    } else {
        $_SESSION['lang'] = 'en'; // default
    }
}

function getCurrentLang(): string {
    return $_SESSION['lang'] ?? 'en';
}

function getAvailableLangs(): array {
    return [
        'en' => ['name' => 'English', 'label' => 'English', 'flag' => '🇬🇧'],
        'hi' => ['name' => 'Hindi', 'label' => 'हिन्दी', 'flag' => '🇮🇳'],
        'gu' => ['name' => 'Gujarati', 'label' => 'ગુજરાતી', 'flag' => '🇮🇳']
    ];
}

// 2. Comprehensive Translations Dictionary
$GLOBALS['BITBOOK_TRANSLATIONS'] = [
    // Navigation & Global
    'nav_home' => [
        'en' => 'Home',
        'hi' => 'होम',
        'gu' => 'મુખપૃષ્ઠ'
    ],
    'nav_recipes' => [
        'en' => 'Recipes',
        'hi' => 'रेसिपीज',
        'gu' => 'વાનગીઓ'
    ],
    'nav_ai_chef' => [
        'en' => 'AI Chef',
        'hi' => 'एआई शेफ',
        'gu' => 'એઆઈ શેફ'
    ],
    'nav_categories' => [
        'en' => 'Categories',
        'hi' => 'श्रेणियां',
        'gu' => 'કેટેગરીઝ'
    ],
    'nav_planner' => [
        'en' => 'Planner',
        'hi' => 'मील प्लानर',
        'gu' => 'ભોજન પ્લાનર'
    ],
    'nav_shopping_list' => [
        'en' => 'Shopping List',
        'hi' => 'सामग्री सूची',
        'gu' => 'ખરીદી યાદી'
    ],
    'nav_submit_recipe' => [
        'en' => 'Submit Recipe',
        'hi' => 'रेसिपी जोड़ें',
        'gu' => 'નવી વાનગી ઉમેરો'
    ],
    'nav_profile' => [
        'en' => 'My Profile',
        'hi' => 'मेरी प्रोफाइल',
        'gu' => 'મારી પ્રોફાઇલ'
    ],
    'nav_login' => [
        'en' => 'Login',
        'hi' => 'लॉगिन',
        'gu' => 'લૉગિન'
    ],
    'nav_register' => [
        'en' => 'Register',
        'hi' => 'साइन अप',
        'gu' => 'સાઇન અપ'
    ],
    'nav_logout' => [
        'en' => 'Logout',
        'hi' => 'लॉगआउट',
        'gu' => 'લૉગઆઉટ'
    ],

    // Hero Section
    'hero_title' => [
        'en' => 'Discover the Magic of Indian Spices',
        'hi' => 'भारतीय मसालों और पारंपरिक स्वाद का जादू',
        'gu' => 'ભારતીય મસાલા અને કાઠિયાવાડી સ્વાદનો જાદુ'
    ],
    'hero_subtitle' => [
        'en' => 'Explore authentic Indian recipes and global culinary delights. Join our community of food lovers and share your favorite dishes.',
        'hi' => 'प्रामाणिक भारतीय और गुजराती व्यंजनों की खोज करें। भोजन प्रेमियों के हमारे समुदाय से जुड़ें और अपने पसंदीदा पकवान साझा करें।',
        'gu' => 'અસલ ગુજરાતી અને ભારતીય વાનગીઓનો રસથાળ માણો. સ્વાદના શોખીનોના પરિવારમાં જોડાઓ અને તમારી મનપસંદ વાનગીઓ શેર કરો.'
    ],
    'hero_search_placeholder' => [
        'en' => 'Search for recipes (e.g., Khaman, Thepla, Biryani)...',
        'hi' => 'रेसिपी खोजें (जैसे: खमन, थेपला, बिरयानी, उंधियू)...',
        'gu' => 'વાનગી શોધો (દા.ત. ખમણ, થેપલાં, ઊંધિયું, ખીચડી)...'
    ],
    'search_btn' => [
        'en' => 'Search',
        'hi' => 'खोजें',
        'gu' => 'શોધો'
    ],
    'featured_recipes' => [
        'en' => 'Featured Recipes',
        'hi' => 'विशेष चुनिंदा रेसिपीज',
        'gu' => 'સ્પેશિયલ વાનગીઓ'
    ],
    'view_all_recipes' => [
        'en' => 'View All Recipes',
        'hi' => 'सभी रेसिपीज देखें',
        'gu' => 'બધી વાનગીઓ જુઓ'
    ],
    'browse_by_category' => [
        'en' => 'Browse by Category',
        'hi' => 'श्रेणी अनुसार खोजें',
        'gu' => 'કેટેગરી મુજબ શોધો'
    ],
    'recipes_count' => [
        'en' => 'Recipes',
        'hi' => 'रेसिपीज',
        'gu' => 'વાનગીઓ'
    ],

    // Recipes Catalog Page
    'catalog_title' => [
        'en' => 'Culinary Catalog',
        'hi' => 'रेसिपी संग्रह',
        'gu' => 'વાનગી સંગ્રહ'
    ],
    'showing_recipes' => [
        'en' => 'Showing',
        'hi' => 'दिखा रहे हैं',
        'gu' => 'દર્શાવી રહ્યાં છીએ'
    ],
    'authentic_recipes' => [
        'en' => 'authentic recipes',
        'hi' => 'प्रामाणिक रेसिपीज',
        'gu' => 'અસલ વાનગીઓ'
    ],
    'all_categories' => [
        'en' => 'All Categories',
        'hi' => 'सभी श्रेणियां',
        'gu' => 'બધી કેટેગરીઝ'
    ],
    'all_difficulties' => [
        'en' => 'All Difficulties',
        'hi' => 'सभी कठिनाई स्तर',
        'gu' => 'તમામ મુશ્કેલી સ્તર'
    ],
    'sort_newest' => [
        'en' => 'Newest First',
        'hi' => 'नवीनतम पहले',
        'gu' => 'નવું પ્રથમ'
    ],
    'sort_popular' => [
        'en' => 'Most Popular',
        'hi' => 'सर्वाधिक लोकप्रिय',
        'gu' => 'સૌથી લોકપ્રિય'
    ],
    'sort_rated' => [
        'en' => 'Highest Rated',
        'hi' => 'उच्चतम रेटेड',
        'gu' => 'શ્રેષ્ઠ રેટિંગ'
    ],
    'sort_quick' => [
        'en' => 'Quick & Easy (<30m)',
        'hi' => 'झटपट तैयार (<30 मिनट)',
        'gu' => 'ઝટપટ તૈયાર (<30 મિનિટ)'
    ],
    'filter_btn' => [
        'en' => 'Filter',
        'hi' => 'फ़िल्टर करें',
        'gu' => 'ફિલ્ટર કરો'
    ],
    'reset_btn' => [
        'en' => 'Reset',
        'hi' => 'रीसेट',
        'gu' => 'રીસેટ'
    ],
    'no_recipes_found' => [
        'en' => 'No recipes found matching your filters.',
        'hi' => 'आपके फ़िल्टर से मेल खाती कोई रेसिपी नहीं मिली।',
        'gu' => 'તમારી પસંદગી મુજબ કોઈ વાનગી મળી નથી.'
    ],
    'clear_filters' => [
        'en' => 'Clear Filters',
        'hi' => 'फ़िल्टर हटाएं',
        'gu' => 'ફિલ્ટર હટાવો'
    ],

    // Recipe Metrics & Meta
    'difficulty' => [
        'en' => 'Difficulty',
        'hi' => 'कठिनाई',
        'gu' => 'મુશ્કેલી'
    ],
    'easy' => [
        'en' => 'Easy',
        'hi' => 'सरल',
        'gu' => 'સરળ'
    ],
    'medium' => [
        'en' => 'Medium',
        'hi' => 'मध्यम',
        'gu' => 'મધ્યમ'
    ],
    'hard' => [
        'en' => 'Hard',
        'hi' => 'कठिन',
        'gu' => 'કઠિન'
    ],
    'prep_time' => [
        'en' => 'Prep Time',
        'hi' => 'तैयारी का समय',
        'gu' => 'તૈયારીનો સમય'
    ],
    'cook_time' => [
        'en' => 'Cook Time',
        'hi' => 'पकाने का समय',
        'gu' => 'બનાવવાનો સમય'
    ],
    'total_time' => [
        'en' => 'Total Time',
        'hi' => 'कुल समय',
        'gu' => 'કુલ સમય'
    ],
    'servings' => [
        'en' => 'Servings',
        'hi' => 'कितने लोगों के लिए',
        'gu' => 'સર્વિંગ્સ (માણસો)'
    ],
    'calories' => [
        'en' => 'Calories',
        'hi' => 'कैलोरी',
        'gu' => 'કેલરી'
    ],
    'views' => [
        'en' => 'views',
        'hi' => 'बार देखा गया',
        'gu' => 'વ્યૂઝ'
    ],
    'reviews' => [
        'en' => 'reviews',
        'hi' => 'समीक्षाएं',
        'gu' => 'રિવ્યૂઝ'
    ],
    'recipe_by' => [
        'en' => 'Recipe by',
        'hi' => 'रेसिपी रचयिता',
        'gu' => 'વાનગી કર્તા'
    ],

    // Nutrition
    'nutritional_profile' => [
        'en' => 'Nutritional Profile',
        'hi' => 'पोषण विवरण (Nutritional Profile)',
        'gu' => 'પોષણ મૂલ્ય (Nutritional Profile)'
    ],
    'estimated_nutrients' => [
        'en' => 'Estimated nutrients per single serving',
        'hi' => 'प्रति सर्विंग अनुमानित पोषक तत्व',
        'gu' => 'પ્રતિ સર્વિંગ અંદાજિત પોષક તત્વો'
    ],
    'protein' => [
        'en' => 'Protein',
        'hi' => 'प्रोटीन',
        'gu' => 'પ્રોટીન'
    ],
    'carbs' => [
        'en' => 'Carbohydrates',
        'hi' => 'कार्बोहाइड्रेट',
        'gu' => 'કાર્બોહાઇડ્રેટ્સ'
    ],
    'healthy_fats' => [
        'en' => 'Healthy Fats',
        'hi' => 'हेल्दी फैट्स',
        'gu' => 'હેલ્ધી ફેટ્સ'
    ],
    'dietary_fiber' => [
        'en' => 'Dietary Fiber',
        'hi' => 'फाइबर',
        'gu' => 'ફાઇબર'
    ],

    // Ingredients & Instructions
    'ingredients' => [
        'en' => 'Ingredients',
        'hi' => 'आवश्यक सामग्री',
        'gu' => 'જરૂરી સામગ્રી'
    ],
    'check_off_prep' => [
        'en' => 'Check off items as you prep',
        'hi' => 'तैयारी करते समय चेक करते जाएं',
        'gu' => 'તૈયારી સાથે ચેકમાર્ક કરતા જાઓ'
    ],
    'add_to_shopping_list' => [
        'en' => 'Add to Shopping List',
        'hi' => 'खरीदारी सूची में जोड़ें',
        'gu' => 'ખરીદી યાદીમાં ઉમેરો'
    ],
    'servings_scaler' => [
        'en' => 'Servings Scaler',
        'hi' => 'सर्विंग एडजस्टर',
        'gu' => 'સર્વિંગ માપક'
    ],
    'scaler_sub' => [
        'en' => 'Amounts adjust dynamically',
        'hi' => 'मात्रा स्वचालित रूप से बदलती है',
        'gu' => 'માત્રા આપોઆપ બદલાશે'
    ],
    'method_prep' => [
        'en' => 'Method & Preparation',
        'hi' => 'बनाने की विधि',
        'gu' => 'બનાવવાની રીત'
    ],
    'start_cook_mode' => [
        'en' => 'Start Cook Mode',
        'hi' => 'कुक मोड शुरू करें',
        'gu' => 'કૂક મોડ શરૂ કરો'
    ],
    'start_timer' => [
        'en' => 'Start Timer',
        'hi' => 'टाइमर शुरू करें',
        'gu' => 'ટાઈમર શરૂ કરો'
    ],
    'exit_cook_mode' => [
        'en' => 'Exit Cook Mode',
        'hi' => 'कुक मोड से बाहर आएं',
        'gu' => 'કૂક મોડમાંથી બહાર નીકળો'
    ],
    'step' => [
        'en' => 'Step',
        'hi' => 'चरण',
        'gu' => 'પગલું'
    ],
    'previous' => [
        'en' => 'Previous',
        'hi' => 'पिछला',
        'gu' => 'પાછળ'
    ],
    'next' => [
        'en' => 'Next',
        'hi' => 'अगला',
        'gu' => 'આગળ'
    ],
    'finish_cooking' => [
        'en' => 'Finish Cooking',
        'hi' => 'खाना तैयार है',
        'gu' => 'વાનગી તૈયાર છે'
    ],
    'culinary_actions' => [
        'en' => 'Culinary Actions',
        'hi' => 'रसोई टूल्स व विकल्प',
        'gu' => 'રસોઈ ક્રિયાઓ અને વિકલ્પો'
    ],
    'print_recipe' => [
        'en' => 'Print Recipe Card',
        'hi' => 'रेसिपी कार्ड प्रिंट करें',
        'gu' => 'રેસિપી કાર્ડ પ્રિન્ટ કરો'
    ],
    'copy_share_link' => [
        'en' => 'Copy Share Link',
        'hi' => 'शेयर लिंक कॉपी करें',
        'gu' => 'શેર લિંક કૉપિ કરો'
    ],
    'like_dish' => [
        'en' => 'Like Dish',
        'hi' => 'पसंद करें',
        'gu' => 'પસંદ કરો'
    ],
    'liked' => [
        'en' => 'Liked',
        'hi' => 'पसंद किया',
        'gu' => 'પસંદ કરેલ'
    ],
    'bookmark_save' => [
        'en' => 'Save to Bookmarks',
        'hi' => 'बुकमार्क में सहेजें',
        'gu' => 'બુકમાર્કમાં સેવ કરો'
    ],
    'bookmark_saved' => [
        'en' => 'Saved to Bookmarks',
        'hi' => 'बुकमार्क सहेजा गया',
        'gu' => 'બુકમાર્કમાં સેવ થયેલ'
    ],
    'community_reviews' => [
        'en' => 'Community Reviews',
        'hi' => 'समुदाय की समीक्षाएं',
        'gu' => 'રસોઈ સમુદાય રિવ્યૂ'
    ],
    'add_your_review' => [
        'en' => 'Add Your Review',
        'hi' => 'अपनी समीक्षा जोड़ें',
        'gu' => 'તમારો અભિપ્રાય આપો'
    ],
    'post_review' => [
        'en' => 'Post Review',
        'hi' => 'समीक्षा भेजें',
        'gu' => 'સમીક્ષા સબમિટ કરો'
    ],

    // AI Chef
    'ai_chef_badge' => [
        'en' => 'Smart Culinary Assistant',
        'hi' => 'स्मार्ट रसोई सहायक',
        'gu' => 'સ્માર્ટ રસોઈ સહાયક'
    ],
    'ai_chef_headline' => [
        'en' => 'What’s In Your Kitchen?',
        'hi' => 'आपकी रसोई या फ्रिज में क्या है?',
        'gu' => 'તમારા રસોડા કે ફ્રિજમાં શું છે?'
    ],
    'ai_chef_sub' => [
        'en' => 'Tell me what ingredients or leftovers you have, and I will recommend what delicious dishes you can make right now!',
        'hi' => 'मुझे बताएं कि आपके पास कौन सी सामग्री या बची हुई चीजें हैं, और मैं आपको तुरंत स्वादिष्ट व्यंजन सुझाऊंगा!',
        'gu' => 'તમારી પાસે રહેલી સામગ્રી કે વધેલી વસ્તુઓ જણાવો, અને હું તરત જ સ્વાદિષ્ટ વાનગીઓ સૂચવીશ!'
    ],
    'ai_chef_placeholder' => [
        'en' => 'E.g., I have boiled potatoes, curd, coriander, green chilies and onions...',
        'hi' => 'जैसे: मेरे पास उबले आलू, दही, हरा धनिया, हरी मिर्च और प्याज हैं...',
        'gu' => 'જેમ કે: મારી પાસે બટેટા, દહીં, કોથમરી, લીલા મરચા અને ડુંગળી છે...'
    ],
    'ai_chef_voice_tip' => [
        'en' => 'Tap microphone to speak your ingredients',
        'hi' => 'सामग्री बोलने के लिए माइक दबाएं',
        'gu' => 'સામગ્રી બોલવા માટે માઇક દબાવો'
    ],
    'ai_chef_submit_btn' => [
        'en' => 'Get AI Recipe Suggestions',
        'hi' => 'स्वादिष्ट रेसिपी सुझाव पाएं',
        'gu' => 'વાનગીના સ્વાદિષ્ટ સુઝાવો મેળવો'
    ],
    'ready_in_kitchen' => [
        'en' => 'Ready in Kitchen',
        'hi' => 'रसोई में मौजूद',
        'gu' => 'રસોડામાં હાજર'
    ],
    'missing_items' => [
        'en' => 'Missing Items',
        'hi' => 'आवश्यक बाकी सामग्री',
        'gu' => 'જરૂરી ખૂટતી સામગ્રી'
    ],
    'match' => [
        'en' => 'Match',
        'hi' => 'मैच',
        'gu' => 'મેળ'
    ],
    'read_aloud' => [
        'en' => 'Read Aloud',
        'hi' => 'बोलकर सुनाएं',
        'gu' => 'બોલીને સંભળાવો'
    ],
    'send_to_planner' => [
        'en' => 'Add to Meal Plan',
        'hi' => 'मील प्लान में जोड़ें',
        'gu' => 'ભોજન પ્લાનમાં ઉમેરો'
    ],
    'chef_tip' => [
        'en' => 'Chef Secret Hack',
        'hi' => 'शेफ का खास नुस्खा',
        'gu' => 'શેફની ખાસ ટિપ'
    ],
    'flavor_profile' => [
        'en' => 'Flavor Profile',
        'hi' => 'स्वाद की विशेषता',
        'gu' => 'સ્વાદની વિશેષતા'
    ],

    // Meal Planner
    'meal_planner_title' => [
        'en' => 'Weekly Meal Planner',
        'hi' => 'साप्ताहिक भोजन योजना (7-दिन)',
        'gu' => 'સાપ્તાહિક ભોજન આયોજક (૭ દિવસ)'
    ],
    'meal_planner_sub' => [
        'en' => 'Organize your weekly breakfast, lunch, and dinner. Automatically saves and syncs.',
        'hi' => 'अपने पूरे सप्ताह के नाश्ते, दोपहर और रात के खाने की योजना बनाएं। यह अपने आप सुरक्षित रहता है।',
        'gu' => 'તમારા આખા અઠવાડિયાના નાસ્તા અને ભોજનનું આયોજન કરો. આપોઆપ સેવ થઈ જશે.'
    ],
    'breakfast' => [
        'en' => 'Breakfast',
        'hi' => 'सुबह का नाश्ता',
        'gu' => 'સવારનો નાસ્તો'
    ],
    'lunch' => [
        'en' => 'Lunch',
        'hi' => 'दोपहर का भोजन',
        'gu' => 'બપોરનું ભોજન'
    ],
    'dinner' => [
        'en' => 'Dinner',
        'hi' => 'रात का खाना',
        'gu' => 'સાંજનું ભોજન'
    ],
    'snack' => [
        'en' => 'Snack / Evening',
        'hi' => 'शाम का नाश्ता',
        'gu' => 'સાંજનો નાસ્તો'
    ],
    'empty_slot' => [
        'en' => '+ Add Recipe',
        'hi' => '+ रेसिपी जोड़ें',
        'gu' => '+ વાનગી ઉમેરો'
    ],
    'clear_week' => [
        'en' => 'Clear Week',
        'hi' => 'हफ्ता साफ करें',
        'gu' => 'આખું અઠવાડિયું સાફ કરો'
    ],
    'print_plan' => [
        'en' => 'Print Plan',
        'hi' => 'प्रिंट करें',
        'gu' => 'પ્રિન્ટ કરો'
    ],

    // Days of Week
    'monday' => ['en' => 'Monday', 'hi' => 'सोमवार', 'gu' => 'સોમવાર'],
    'tuesday' => ['en' => 'Tuesday', 'hi' => 'मंगलवार', 'gu' => 'મંગળવાર'],
    'wednesday' => ['en' => 'Wednesday', 'hi' => 'बुधवार', 'gu' => 'બુધવાર'],
    'thursday' => ['en' => 'Thursday', 'hi' => 'गुरुवार', 'gu' => 'ગુરુવાર'],
    'friday' => ['en' => 'Friday', 'hi' => 'शुक्रवार', 'gu' => 'શુક્રવાર'],
    'saturday' => ['en' => 'Saturday', 'hi' => 'शनिवार', 'gu' => 'શનિવાર'],
    'sunday' => ['en' => 'Sunday', 'hi' => 'रविवार', 'gu' => 'રવિવાર'],

    // Shopping List
    'shopping_list_title' => [
        'en' => 'Pantry & Grocery List',
        'hi' => 'किराना व सामग्री सूची',
        'gu' => 'કરિયાણું અને ખરીદી યાદી'
    ],
    'shopping_list_sub' => [
        'en' => 'Keep track of all ingredients you need to buy for your planned meals.',
        'hi' => 'उन सभी सामग्रियों की सूची रखें जो आपको अपनी रेसिपीज के लिए खरीदनी हैं।',
        'gu' => 'તમારી વાનગીઓ માટે ખરીદવાની તમામ સામગ્રીની યાદી રાખો.'
    ],
    'add_item_placeholder' => [
        'en' => 'Add custom grocery item (e.g. 500g Besan, Fresh Coriander)...',
        'hi' => 'सामग्री जोड़ें (जैसे: 500g बेसन, ताजा हरा धनिया)...',
        'gu' => 'વસ્તુ ઉમેરો (દા.ત. ૫૦૦ ગ્રામ ચણાનો લોટ, તાજી કોથમરી)...'
    ],
    'add_item_btn' => [
        'en' => 'Add Item',
        'hi' => 'जोड़ें',
        'gu' => 'ઉમેરો'
    ],
    'clear_all' => [
        'en' => 'Clear All',
        'hi' => 'सभी हटाएं',
        'gu' => 'બધું સાફ કરો'
    ],
    'checked_items' => [
        'en' => 'Purchased',
        'hi' => 'खरीदी गई वस्तुएं',
        'gu' => 'ખરીદાઈ ગયેલ'
    ],

    // Footer
    'footer_tagline' => [
        'en' => 'Discover, share, and celebrate the rich flavors of Indian cuisine and global recipes. Your ultimate digital recipe book.',
        'hi' => 'भारतीय और गुजराती व्यंजनों के समृद्ध स्वाद की खोज करें, साझा करें और उत्सव मनाएं। आपकी अपनी डिजिटल रेसिपी बुक।',
        'gu' => 'અસલ કાઠિયાવાડી, સુરતી અને સમૃદ્ધ ભારતીય વાનગીઓનો ડિજિટલ ખજાનો. સ્વાદિષ્ટ રસોઈની તમારી પોતાની બુક.'
    ],
    'quick_links' => [
        'en' => 'Quick Links',
        'hi' => 'त्वरित लिंक',
        'gu' => 'ઝડપી લિંક્સ'
    ],
    'top_categories' => [
        'en' => 'Top Categories',
        'hi' => 'प्रमुख श्रेणियां',
        'gu' => 'મુખ્ય કેટેગરીઝ'
    ],
    'all_rights_reserved' => [
        'en' => 'All rights reserved.',
        'hi' => 'सर्वाधिकार सुरक्षित।',
        'gu' => 'સર્વ હક સુરક્ષિત.'
    ],

    // Categories Dictionary
    'cat_farsan-snacks' => [
        'en' => 'Farsan & Snacks',
        'hi' => 'फरसाण और स्नैक्स',
        'gu' => 'ફરસાણ અને નાસ્તો'
    ],
    'cat_curries-shaak' => [
        'en' => 'Curries & Shaak',
        'hi' => 'शाक और कढ़ी',
        'gu' => 'શાક અને કઢી'
    ],
    'cat_comfort-khichdi' => [
        'en' => 'Comfort Bowls & Khichdi',
        'hi' => 'खिचड़ी और कंफर्ट फूड',
        'gu' => 'ખીચડી અને દેશી વાનગીઓ'
    ],
    'cat_sweets-desserts' => [
        'en' => 'Sweets & Desserts',
        'hi' => 'मिठाई और मिष्ठान्न',
        'gu' => 'મીઠાઈ અને મિષ્ટાન્ન'
    ],
    'cat_breakfast' => [
        'en' => 'Breakfast',
        'hi' => 'सुबह का नाश्ता',
        'gu' => 'સવારનો નાસ્તો'
    ],
    'cat_healthy' => [
        'en' => 'Healthy & Diet',
        'hi' => 'पौष्टिक और स्वास्थ्य',
        'gu' => 'પૌષ્ટિક અને હેલ્ધી'
    ],
    'cat_indian' => [
        'en' => 'Indian Classics',
        'hi' => 'पारंपरिक भारतीय',
        'gu' => 'પરંપરાગત ભારતીય'
    ],
    'cat_italian' => [
        'en' => 'Italian',
        'hi' => 'इटैलियन',
        'gu' => 'ઇટાલિયન'
    ],
    'cat_desserts' => [
        'en' => 'Desserts',
        'hi' => 'डेसर्ट और मीठा',
        'gu' => 'ડેઝર્ટ અને સ્વીટ્સ'
    ],
    'cat_chinese' => [
        'en' => 'Chinese',
        'hi' => 'चाइनीज',
        'gu' => 'ચાઇનીઝ'
    ],
    'cat_mexican' => [
        'en' => 'Mexican',
        'hi' => 'मैक्सिकन',
        'gu' => 'મેક્સિકન'
    ],
    'cat_american' => [
        'en' => 'American',
        'hi' => 'अमेरिकन',
        'gu' => 'અમેરિકન'
    ]
];

// 3. Translation Helper Functions
function t(string $key, array $replace = []): string {
    $lang = getCurrentLang();
    $translations = $GLOBALS['BITBOOK_TRANSLATIONS'];

    $text = $translations[$key][$lang] ?? $translations[$key]['en'] ?? $key;

    if (!empty($replace)) {
        foreach ($replace as $placeholder => $value) {
            $text = str_replace(':' . $placeholder, $value, $text);
            $text = str_replace('{' . $placeholder . '}', $value, $text);
        }
    }

    return $text;
}

// Short alias
function __(string $key, array $replace = []): string {
    return t($key, $replace);
}

// Category name translation helper
function tCategory(string $slug, string $defaultName = ''): string {
    $key = 'cat_' . $slug;
    if (isset($GLOBALS['BITBOOK_TRANSLATIONS'][$key])) {
        return t($key);
    }
    // Check fallback direct mappings
    $lower = strtolower($slug);
    foreach ($GLOBALS['BITBOOK_TRANSLATIONS'] as $k => $vals) {
        if (str_starts_with($k, 'cat_') && str_contains($k, $lower)) {
            return t($k);
        }
    }
    return $defaultName ?: ucfirst(str_replace('-', ' ', $slug));
}

// Recipe Title and Description Translator
$GLOBALS['RECIPE_TITLE_TRANSLATIONS'] = [
    'authentic-surti-gujarati-undhiyu' => [
        'hi' => 'सूरती गुजराती उंधियू (पारंपरिक)',
        'gu' => 'અસલ સુરતી ઊંધિયું (કાઠિયાવાડી મસાલેદાર)'
    ],
    'crispy-gujarati-methi-thepla' => [
        'hi' => 'स्वादिष्ट गुजराती मेथी थेपला',
        'gu' => 'નરમ પોચા મસાલેદાર મેથીના થેપલાં'
    ],
    'authentic-gujarati-khaman-dhokla' => [
        'hi' => 'नायलॉन खमन ढोकला (स्पंजी व रसीला)',
        'gu' => 'પોચા જાળીદાર નાયલોન ખમણ ઢોકળાં'
    ],
    'kathiyawadi-ringna-no-oro' => [
        'hi' => 'काठियावाड़ी रिंगणा नो ओरो (बैंगन का भर्ता)',
        'gu' => 'દેશી કાઠિયાવાડી રીંગણાનો ઓળો અને બાજરીનો રોટલો'
    ],
    'traditional-gujarati-vaghareli-khichdi' => [
        'hi' => 'गुजराती वघारेली खिचड़ी (मसालेदार)',
        'gu' => 'ગરમા ગરમ વઘારેલી ખીચડી અને કઢી'
    ],
    'sweet-and-tangy-gujarati-dal-dhokli' => [
        'hi' => 'खट्टी-मीठी गुजराती दाल ढोकली',
        'gu' => 'ખાટી-મીઠી સ્વાદિષ્ટ ગુજરાતી દાળ ઢોકળી'
    ],
    'butter-chicken-murgh-makhani' => [
        'hi' => 'बटर चिकन (मुर्ग मखनी)',
        'gu' => 'બટર ચિકન (મુરગ મખની)'
    ],
    'classic-spaghetti-carbonara' => [
        'hi' => 'क्लासिक स्पेगेटी कार्बोनारा',
        'gu' => 'ક્લાસિક સ્પેગેટી કાર્બોનારા'
    ],
    'margherita-pizza' => [
        'hi' => 'मारग्रिटा पिज्जा',
        'gu' => 'માર્ગરીટા પિઝા'
    ]
];

function tRecipeTitle(array $recipe): string {
    $lang = getCurrentLang();
    if ($lang === 'en') {
        return $recipe['title'] ?? '';
    }
    $slug = $recipe['slug'] ?? '';
    if (isset($GLOBALS['RECIPE_TITLE_TRANSLATIONS'][$slug][$lang])) {
        return $GLOBALS['RECIPE_TITLE_TRANSLATIONS'][$slug][$lang];
    }
    return $recipe['title'] ?? '';
}

// Language Switcher Component Renderer
function renderLanguageSwitcher(): string {
    $current = getCurrentLang();
    $langs = getAvailableLangs();

    $html = '<div class="lang-switcher-dropdown">';
    $html .= '<button type="button" class="lang-switcher-btn" id="langDropdownBtn" aria-label="Select Language">';
    $html .= '<span class="lang-globe-icon" style="display:inline-flex;align-items:center;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span><span class="lang-current-label">' . e($langs[$current]['label']) . '</span> <span style="font-size:0.65rem; margin-left:2px;">▼</span>';
    $html .= '</button>';
    $html .= '<div class="lang-dropdown-menu" id="langDropdownMenu">';

    foreach ($langs as $code => $data) {
        $isActive = ($code === $current) ? 'active' : '';
        // Build URL preserving existing query parameters
        $params = $_GET;
        $params['lang'] = $code;
        $url = '?' . http_build_query($params);

        $html .= '<a href="' . e($url) . '" class="lang-option ' . $isActive . '" data-lang="' . $code . '">';
        $html .= '<span class="lang-flag">' . $data['flag'] . '</span> ';
        $html .= '<span class="lang-name">' . e($data['label']) . '</span>';
        if ($code === $current) {
            $html .= ' <span class="lang-check">✓</span>';
        }
        $html .= '</a>';
    }

    $html .= '</div>';
    $html .= '</div>';

    return $html;
}
