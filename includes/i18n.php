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
    ],

    // Shopping List UI & JS
    'shopping_items_zero' => [
        'en' => '0 items',
        'hi' => '0 सामग्री',
        'gu' => '0 વસ્તુઓ'
    ],
    'shopping_remaining_total' => [
        'en' => '{pending} remaining / {total} total',
        'hi' => '{pending} शेष / {total} कुल',
        'gu' => '{pending} બાકી / {total} કુલ'
    ],
    'shopping_item_added' => [
        'en' => 'Item added to list!',
        'hi' => 'सामग्री सूची में जोड़ी गई!',
        'gu' => 'વસ્તુ યાદીમાં ઉમેરાઈ ગઈ!'
    ],
    'shopping_confirm_clear' => [
        'en' => 'Clear your entire shopping list?',
        'hi' => 'क्या आप पूरी खरीदारी सूची साफ़ करना चाहते हैं?',
        'gu' => 'શું તમે તમારી આખી ખરીદી યાદી સાફ કરવા માંગો છો?'
    ],
    'shopping_cleared' => [
        'en' => 'Shopping list cleared.',
        'hi' => 'खरीदारी सूची साफ़ कर दी गई।',
        'gu' => 'ખરીદી યાદી સાફ થઈ ગઈ.'
    ],
    'shopping_no_remaining' => [
        'en' => 'No remaining items to buy in your shopping list!',
        'hi' => 'आपकी सूची में खरीदने के लिए कोई सामग्री शेष नहीं है!',
        'gu' => 'તમારી યાદીમાં ખરીદવા માટે કોઈ વસ્તુ બાકી નથી!'
    ],
    'shopping_remove_item' => [
        'en' => 'Remove Item',
        'hi' => 'हटाएं',
        'gu' => 'દૂર કરો'
    ],

    // Submit Recipe Page (Creator Studio)
    'submit_page_title' => [
        'en' => 'Submit a Recipe',
        'hi' => 'रेसिपी जोड़ें',
        'gu' => 'વાનગી ઉમેરો'
    ],
    'creator_studio' => [
        'en' => 'Creator Studio',
        'hi' => 'क्रिएटर स्टूडियो',
        'gu' => 'ક્રિએટર સ્ટુડિયો'
    ],
    'share_your_recipe' => [
        'en' => 'Share Your Recipe',
        'hi' => 'अपनी रेसिपी साझा करें',
        'gu' => 'તમારી વાનગી શેર કરો'
    ],
    'share_recipe_sub' => [
        'en' => 'Share your secret techniques, flavors, and culinary creativity with the Bitebook community.',
        'hi' => 'अपने खास नुस्खे, स्वाद और पाक कला को बाइटबुक समुदाय के साथ साझा करें।',
        'gu' => 'તમારી ખાસ રીત, સ્વાદ અને રસોઈ કલાને બાઇટબુક સમુદાય સાથે શેર કરો.'
    ],
    'fix_errors_heading' => [
        'en' => 'Please correct the following errors:',
        'hi' => 'कृपया निम्नलिखित त्रुटियों को सुधारें:',
        'gu' => 'કૃપા કરીને નીચેની ભૂલો સુધારો:'
    ],
    'sec_basic_details' => [
        'en' => '1. Basic Recipe Details',
        'hi' => '1. रेसिपी का बुनियादी विवरण',
        'gu' => '૧. વાનગીની મૂળભૂત વિગતો'
    ],
    'recipe_title_label' => [
        'en' => 'Recipe Title *',
        'hi' => 'रेसिपी का नाम *',
        'gu' => 'વાનગીનું નામ *'
    ],
    'recipe_title_ph' => [
        'en' => 'e.g. Creamy Tuscan Garlic Chicken',
        'hi' => 'जैसे: काठियावाड़ी सेव टमाटर की सब्जी',
        'gu' => 'દા.ત. કાઠિયાવાડી સેવ ટામેટાનું શાક'
    ],
    'category_cuisine_label' => [
        'en' => 'Category / Cuisine *',
        'hi' => 'श्रेणी / व्यंजन प्रकार *',
        'gu' => 'કેટેગરી / વાનગીનો પ્રકાર *'
    ],
    'select_cuisine' => [
        'en' => 'Select Cuisine',
        'hi' => 'श्रेणी चुनें',
        'gu' => 'કેટેગરી પસંદ કરો'
    ],
    'difficulty_label' => [
        'en' => 'Difficulty *',
        'hi' => 'कठिनाई स्तर *',
        'gu' => 'મુશ્કેલીનું સ્તર *'
    ],
    'short_desc_label' => [
        'en' => 'Short Description / Story *',
        'hi' => 'संक्षिप्त विवरण / कहानी *',
        'gu' => 'ટૂંકું વર્ણન / વાર્તા *'
    ],
    'short_desc_ph' => [
        'en' => 'What makes this dish special? Mention flavor notes or inspiration...',
        'hi' => 'इस व्यंजन को क्या खास बनाता है? स्वाद या प्रेरणा के बारे में लिखें...',
        'gu' => 'આ વાનગીને શું ખાસ બનાવે છે? સ્વાદ અથવા પ્રેરણા વિશે લખો...'
    ],
    'sec_photo_video' => [
        'en' => '2. Dish Photography & Video',
        'hi' => '2. व्यंजन की फ़ोटो और वीडियो',
        'gu' => '૨. વાનગીનો ફોટો અને વિડિયો'
    ],
    'upload_image_file' => [
        'en' => 'Upload Image File',
        'hi' => 'फ़ोटो फ़ाइल अपलोड करें',
        'gu' => 'ફોટો ફાઇલ અપલોડ કરો'
    ],
    'max_6mb_hint' => [
        'en' => 'Max 6MB (JPG, PNG, WEBP)',
        'hi' => 'अधिकतम 6MB (JPG, PNG, WEBP)',
        'gu' => 'મહત્તમ 6MB (JPG, PNG, WEBP)'
    ],
    'or_paste_image_url' => [
        'en' => 'Or Paste Online Image URL',
        'hi' => 'या ऑनलाइन फ़ोटो लिंक पेस्ट करें',
        'gu' => 'અથવા ઓનલાઇન ફોટો લિંક પેસ્ટ કરો'
    ],
    'video_link_label' => [
        'en' => 'Video Tutorial Link (YouTube, Instagram Reel, or Facebook)',
        'hi' => 'वीडियो ट्यूटोरियल लिंक (YouTube, Instagram Reel, या Facebook)',
        'gu' => 'વિડિયો ટ્યુટોરીયલ લિંક (YouTube, Instagram Reel, અથવા Facebook)'
    ],
    'video_link_ph' => [
        'en' => 'Paste YouTube link, Instagram Reel/Post, or Facebook video URL',
        'hi' => 'YouTube लिंक, Instagram Reel/Post, या Facebook वीडियो URL पेस्ट करें',
        'gu' => 'YouTube લિંક, Instagram Reel/Post, અથવા Facebook વિડિયો URL પેસ્ટ કરો'
    ],
    'video_link_hint' => [
        'en' => 'Supports YouTube (videos & shorts), Instagram (reels & videos), or Facebook video links. It will be embedded directly on your recipe page!',
        'hi' => 'YouTube (वीडियो और शॉर्ट्स), Instagram (रील्स और वीडियो), या Facebook वीडियो लिंक का समर्थन करता है। यह सीधे आपकी रेसिपी पेज पर दिखेगा!',
        'gu' => 'YouTube (વિડિયો અને શોર્ટ્સ), Instagram (રીલ્સ અને વિડિયો), અથવા Facebook વિડિયો લિંકને સપોર્ટ કરે છે. તે સીધું તમારા વાનગી પેજ પર દેખાશે!'
    ],
    'sec_cooking_metrics' => [
        'en' => '3. Cooking Metrics',
        'hi' => '3. पकाने का समय और मात्रा',
        'gu' => '૩. રસોઈનો સમય અને માપ'
    ],
    'prep_time_mins' => [
        'en' => 'Prep Time (mins)',
        'hi' => 'तैयारी का समय (मिनट)',
        'gu' => 'તૈયારીનો સમય (મિનિટ)'
    ],
    'cook_time_mins' => [
        'en' => 'Cook Time (mins)',
        'hi' => 'पकाने का समय (मिनट)',
        'gu' => 'પકવવાનો સમય (મિનિટ)'
    ],
    'calories_kcal' => [
        'en' => 'Calories (kcal)',
        'hi' => 'कैलोरी (kcal)',
        'gu' => 'કેલરી (kcal)'
    ],
    'sec_ingredients_list' => [
        'en' => '4. Ingredients List',
        'hi' => '4. सामग्री की सूची',
        'gu' => '૪. સામગ્રીની યાદી'
    ],
    'ingredients_hint' => [
        'en' => 'Include quantities for scaling (e.g. "400g pasta", "2 tbsp olive oil", "3 cloves garlic").',
        'hi' => 'सही मात्रा लिखें ताकि सर्विंग स्केलर काम कर सके (जैसे: "500g पनीर", "2 चम्मच तेल", "3 लहसुन की कलियां")।',
        'gu' => 'યોગ્ય માપ લખો (દા.ત. "૫૦૦ ગ્રામ ચણાનો લોટ", "૨ ચમચી તેલ", "૩ કળી લસણ").'
    ],
    'ingredient_ph_1' => [
        'en' => 'e.g. 500g Chicken Breast, sliced',
        'hi' => 'जैसे: 2 कप बेसन, छना हुआ',
        'gu' => 'દા.ત. ૨ કપ ચણાનો લોટ, ચાળેલો'
    ],
    'ingredient_ph_2' => [
        'en' => 'e.g. 2 tbsp Extra Virgin Olive Oil',
        'hi' => 'जैसे: 2 बड़े चम्मच मूंगफली का तेल',
        'gu' => 'દા.ત. ૨ મોટી ચમચી સીંગતેલ'
    ],
    'ingredient_ph_extra' => [
        'en' => 'e.g. 1 tsp Sea Salt',
        'hi' => 'जैसे: स्वादानुसार नमक',
        'gu' => 'દા.ત. સ્વાદ મુજબ મીઠું'
    ],
    'add_another_ingredient' => [
        'en' => '+ Add Another Ingredient',
        'hi' => '+ एक और सामग्री जोड़ें',
        'gu' => '+ બીજી સામગ્રી ઉમેરો'
    ],
    'sec_cooking_steps' => [
        'en' => '5. Cooking Steps',
        'hi' => '5. बनाने की विधि (स्टेप्स)',
        'gu' => '૫. બનાવવાની રીત (સ્ટેપ્સ)'
    ],
    'steps_hint' => [
        'en' => 'Break into clear numbered steps. Tip: include numbers like "cook for 10 minutes" for automated timers!',
        'hi' => 'स्पष्ट चरणों में लिखें। टिप: ऑटोमैटिक टाइमर के लिए "10 minutes" जैसा समय जोड़ें!',
        'gu' => 'સ્પષ્ટ પગલાઓમાં લખો. ટિપ: ઓટોમેટિક ટાઈમર માટે "10 minutes" જેવો સમય લખો!'
    ],
    'step_ph_1' => [
        'en' => 'Step 1: Prep the ingredients and heat the skillet on medium...',
        'hi' => 'चरण 1: सभी सामग्री तैयार करें और मध्यम आंच पर कड़ाही गर्म करें...',
        'gu' => 'સ્ટેપ ૧: બધી સામગ્રી તૈયાર કરો અને મધ્યમ તાપે કડાઈ ગરમ કરો...'
    ],
    'step_ph_next' => [
        'en' => 'Next instruction...',
        'hi' => 'अगला चरण लिखें...',
        'gu' => 'આગળની રીત લખો...'
    ],
    'add_another_step' => [
        'en' => '+ Add Another Step',
        'hi' => '+ एक और चरण जोड़ें',
        'gu' => '+ બીજું સ્ટેપ ઉમેરો'
    ],
    'tags_label' => [
        'en' => 'Tags (comma-separated)',
        'hi' => 'टैग्स (कॉमा से अलग करें)',
        'gu' => 'ટેગ્સ (અલ્પવિરામથી અલગ કરો)'
    ],
    'tags_ph' => [
        'en' => 'e.g. pasta, quick-dinner, high-protein, comfort-food',
        'hi' => 'जैसे: gujarati, snacks, quick-dinner, healthy',
        'gu' => 'દા.ત. gujarati, snacks, quick-dinner, healthy'
    ],
    'publish_recipe' => [
        'en' => 'Publish Recipe',
        'hi' => 'रेसिपी प्रकाशित करें',
        'gu' => 'વાનગી પ્રકાશિત કરો'
    ],
    'at_least_one_entry' => [
        'en' => 'At least one entry is required.',
        'hi' => 'कम से कम एक प्रविष्टि आवश्यक है।',
        'gu' => 'ઓછામાં ઓછી એક વિગત જરૂરી છે.'
    ],

    // Quick Shopping / Instant Grocery Order
    'qs_btn' => [
        'en' => 'Quick Buy Now',
        'hi' => 'अभी खरीदें (क्विक शॉप)',
        'gu' => 'તરત ખરીદો (ક્વિક શોપ)'
    ],
    'qs_modal_title' => [
        'en' => 'Quick Grocery Checkout',
        'hi' => 'क्विक किराना चेकआउट',
        'gu' => 'ક્વિક કરિયાણા ચેકઆઉટ'
    ],
    'qs_eta_badge' => [
        'en' => 'Express Delivery in 15–25 mins',
        'hi' => '15–25 मिनट में एक्सप्रेस डिलीवरी',
        'gu' => '૧૫–૨૫ મિનિટમાં એક્સપ્રેસ ડિલિવરી'
    ],
    'qs_items_to_order' => [
        'en' => 'Items in Your Basket',
        'hi' => 'आपकी टोकरी की सामग्री',
        'gu' => 'તમારી બાસ્કેટની વસ્તુઓ'
    ],
    'qs_delivery_details' => [
        'en' => 'Delivery Details',
        'hi' => 'डिलीवरी का विवरण',
        'gu' => 'ડિલિવરીની વિગતો'
    ],
    'qs_full_name' => [
        'en' => 'Full Name *',
        'hi' => 'पूरा नाम *',
        'gu' => 'પૂરું નામ *'
    ],
    'qs_phone' => [
        'en' => 'Mobile Number *',
        'hi' => 'मोबाइल नंबर *',
        'gu' => 'મોબાઇલ નંબર *'
    ],
    'qs_address' => [
        'en' => 'Delivery Address (Flat/House No., Street, Landmark) *',
        'hi' => 'डिलीवरी पता (मकान नं., गली, लैंडमार्क) *',
        'gu' => 'ડિલિવરી સરનામું (ઘર નં., શેરી, લેન્ડમાર્ક) *'
    ],
    'qs_city' => [
        'en' => 'City *',
        'hi' => 'शहर *',
        'gu' => 'શહેર *'
    ],
    'qs_pincode' => [
        'en' => 'Pincode *',
        'hi' => 'पिनकोड *',
        'gu' => 'પિનકોડ *'
    ],
    'qs_note' => [
        'en' => 'Delivery Note (Optional)',
        'hi' => 'डिलीवरी निर्देश (वैकल्पिक)',
        'gu' => 'ડિલિવરી સૂચના (વૈકલ્પિક)'
    ],
    'qs_payment_method' => [
        'en' => 'Select Payment Method',
        'hi' => 'भुगतान का तरीका चुनें',
        'gu' => 'ચુકવણીની રીત પસંદ કરો'
    ],
    'qs_pay_cod' => [
        'en' => 'Cash on Delivery (COD)',
        'hi' => 'कैश ऑन डिलीवरी (COD)',
        'gu' => 'કેશ ઓન ડિલિવરી (COD)'
    ],
    'qs_pay_upi' => [
        'en' => 'UPI (GPay / PhonePe / Paytm)',
        'hi' => 'UPI (जीपे / फोनपे / पेटीएम)',
        'gu' => 'UPI (GPay / PhonePe / Paytm)'
    ],
    'qs_pay_card' => [
        'en' => 'Credit / Debit Card',
        'hi' => 'क्रेडिट / डेबिट कार्ड',
        'gu' => 'ક્રેડિટ / ડેબિટ કાર્ડ'
    ],
    'qs_upi_id' => [
        'en' => 'Enter UPI ID (e.g. name@okaxis) *',
        'hi' => 'UPI आईडी दर्ज करें (जैसे: name@okaxis) *',
        'gu' => 'UPI આઈડી દાખલ કરો (દા.ત. name@okaxis) *'
    ],
    'qs_card_num' => [
        'en' => 'Card Number *',
        'hi' => 'कार्ड नंबर *',
        'gu' => 'કાર્ડ નંબર *'
    ],
    'qs_subtotal' => [
        'en' => 'Subtotal',
        'hi' => 'उप-योग',
        'gu' => 'પેટા-કુલ'
    ],
    'qs_delivery_fee' => [
        'en' => 'Delivery Fee',
        'hi' => 'डिलीवरी शुल्क',
        'gu' => 'ડિલિવરી ચાર્જ'
    ],
    'qs_free' => [
        'en' => 'FREE',
        'hi' => 'मुफ़्त',
        'gu' => 'મફત'
    ],
    'qs_free_hint' => [
        'en' => 'Free delivery on orders ₹499+',
        'hi' => '₹499+ के ऑर्डर पर मुफ़्त डिलीवरी',
        'gu' => '₹499+ ના ઓર્ડર પર મફત ડિલિવરી'
    ],
    'qs_total' => [
        'en' => 'Total Payable',
        'hi' => 'कुल देय राशि',
        'gu' => 'કુલ ચૂકવવાપાત્ર રકમ'
    ],
    'qs_place_order' => [
        'en' => 'Place Quick Order',
        'hi' => 'ऑर्डर कन्फर्म करें',
        'gu' => 'ઓર્ડર કન્ફર્મ કરો'
    ],
    'qs_order_confirmed' => [
        'en' => 'Order Confirmed!',
        'hi' => 'ऑर्डर कन्फर्म हो गया!',
        'gu' => 'ઓર્ડર કન્ફર્મ થઈ ગયો!'
    ],
    'qs_order_confirmed_sub' => [
        'en' => 'Your fresh groceries are being packed and will arrive shortly.',
        'hi' => 'आपकी ताज़ा सामग्री पैक की जा रही है और जल्द ही पहुंच जाएगी।',
        'gu' => 'તમારી તાજી સામગ્રી પેક થઈ રહી છે અને ટૂંક સમયમાં પહોંચી જશે.'
    ],
    'qs_recent_orders' => [
        'en' => 'Recent Quick Orders',
        'hi' => 'हाल के क्विक ऑर्डर',
        'gu' => 'તાજેતરના ક્વિક ઓર્ડર'
    ],
    'qs_err_name' => [
        'en' => 'Please enter your full name.',
        'hi' => 'कृपया अपना पूरा नाम दर्ज करें।',
        'gu' => 'કૃપા કરીને તમારું પૂરું નામ દાખલ કરો.'
    ],
    'qs_err_phone' => [
        'en' => 'Please enter a valid 10-digit mobile number.',
        'hi' => 'कृपया सही 10 अंकों का मोबाइल नंबर दर्ज करें।',
        'gu' => 'કૃપા કરીને માન્ય ૧૦ અંકનો મોબાઇલ નંબર દાખલ કરો.'
    ],
    'qs_err_address' => [
        'en' => 'Please enter complete address, city, and pincode.',
        'hi' => 'कृपया पूरा पता, शहर और पिनकोड दर्ज करें।',
        'gu' => 'કૃપા કરીને પૂરું સરનામું, શહેર અને પિનકોડ દાખલ કરો.'
    ],
    'qs_err_upi' => [
        'en' => 'Please enter a valid UPI ID.',
        'hi' => 'कृपया सही UPI आईडी दर्ज करें।',
        'gu' => 'કૃપા કરીને માન્ય UPI આઈડી દાખલ કરો.'
    ],
    'qs_err_card' => [
        'en' => 'Please enter a valid card number.',
        'hi' => 'कृपया सही कार्ड नंबर दर्ज करें।',
        'gu' => 'કૃપા કરીને માન્ય કાર્ડ નંબર દાખલ કરો.'
    ],
    'qs_err_items' => [
        'en' => 'Your basket has no remaining items to order.',
        'hi' => 'आपकी सूची में ऑर्डर करने के लिए कोई सामग्री शेष नहीं है।',
        'gu' => 'તમારી યાદીમાં ઓર્ડર કરવા માટે કોઈ વસ્તુ બાકી નથી.'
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

function translateCanonicalIngredient(string $canonical, string $lang): string {
    if ($lang === 'en') return ucfirst($canonical);
    $map = [
        'potato' => ['hi' => 'आलू', 'gu' => 'બટાટા'],
        'onion' => ['hi' => 'प्याज', 'gu' => 'ડુંગળી'],
        'tomato' => ['hi' => 'टमाटर', 'gu' => 'ટામેટા'],
        'garlic' => ['hi' => 'लहसुन', 'gu' => 'લસણ'],
        'ginger' => ['hi' => 'अदरक', 'gu' => 'આદુ'],
        'green chili' => ['hi' => 'हरी मिर्च', 'gu' => 'લીલા મરચા'],
        'rice' => ['hi' => 'चावल', 'gu' => 'ભાત'],
        'wheat flour' => ['hi' => 'गेहूं का आटा', 'gu' => 'ઘઉંનો લોટ'],
        'besan' => ['hi' => 'बेसन', 'gu' => 'ચણાનો લોટ (બેસન)'],
        'curd' => ['hi' => 'दही', 'gu' => 'દહીં'],
        'paneer' => ['hi' => 'पनीर', 'gu' => 'પનીર'],
        'oil' => ['hi' => 'तेल', 'gu' => 'તેલ'],
        'ghee' => ['hi' => 'घी / मक्खन', 'gu' => 'ઘી / માખણ'],
        'methi' => ['hi' => 'मेथी', 'gu' => 'મેથી'],
        'spinach' => ['hi' => 'पालक', 'gu' => 'પાલક'],
        'coriander' => ['hi' => 'हरा धनिया', 'gu' => 'કોથમરી'],
        'curry leaves' => ['hi' => 'कड़ी पत्ता', 'gu' => 'મીઠો લીમડો'],
        'bread' => ['hi' => 'ब्रेड', 'gu' => 'બ્રેડ'],
        'peas' => ['hi' => 'मटर / तुवर', 'gu' => 'વટાણા / લીલવા'],
        'brinjal' => ['hi' => 'बैंगन', 'gu' => 'રીંગણ'],
        'milk' => ['hi' => 'दूध', 'gu' => 'દૂધ'],
        'jaggery' => ['hi' => 'गुड़ / चीनी', 'gu' => 'ગોળ / ખાંડ'],
        'dry fruits' => ['hi' => 'सूखे मेवे', 'gu' => 'ડ્રાયફ્રૂટ્સ'],
        'sesame' => ['hi' => 'तिल / मूंगफली', 'gu' => 'તલ / સીંગદાણા'],
        'sev' => ['hi' => 'बेसन सेव', 'gu' => 'સેવ'],
        'turmeric' => ['hi' => 'हल्दी', 'gu' => 'હળદર'],
        'cumin' => ['hi' => 'जीरा', 'gu' => 'જીરું'],
        'mustard' => ['hi' => 'राई', 'gu' => 'રાઈ'],
        'ajwain' => ['hi' => 'अजवाइन', 'gu' => 'અજમો'],
        'lemon' => ['hi' => 'नींबू', 'gu' => 'લીંબુ'],
        'tamarind' => ['hi' => 'इमली', 'gu' => 'આમલી'],
        'dal' => ['hi' => 'दाल', 'gu' => 'દાળ'],
        'coconut' => ['hi' => 'नारियल', 'gu' => 'નાળિયેર'],
        'cabbage' => ['hi' => 'पत्तागोभी', 'gu' => 'કોબીજ'],
        'carrot' => ['hi' => 'गाजर', 'gu' => 'ગાજર'],
        'maida' => ['hi' => 'मैदा', 'gu' => 'મેંદો']
    ];
    return $map[strtolower($canonical)][$lang] ?? ucfirst($canonical);
}

function translateIngredientText(string $text, string $lang): string {
    if ($lang === 'en' || $text === '') return $text;
    $terms = [
        'hi' => [
            'to taste' => 'स्वादानुसार',
            'finely chopped' => 'बारीक कटा हुआ',
            'freshly grated' => 'ताजा कद्दूकस किया हुआ',
            'grated' => 'कद्दूकस किया हुआ',
            'chopped' => 'कटा हुआ',
            'slit lengthwise' => 'लंबाई में कटी हुई',
            'cross-slit' => 'चीरा लगा हुआ',
            'peeled & cubed' => 'छिला और टुकड़ों में कटा',
            'sifted' => 'छना हुआ',
            'warm water' => 'गुनगुना पानी',
            'groundnut oil' => 'मूंगफली का तेल',
            'mustard seeds (rai)' => 'राई',
            'mustard seeds' => 'राई',
            'cumin seeds (jeera)' => 'जीरा',
            'cumin seeds' => 'जीरा',
            'carom seeds (ajwain)' => 'अजवाइन',
            'ajwain (carom seeds)' => 'अजवाइन',
            'white sesame seeds (til)' => 'सफेद तिल',
            'white sesame seeds' => 'सफेद तिल',
            'sesame seeds' => 'तिल',
            'curry leaves' => 'कड़ी पत्ता',
            'coriander leaves' => 'हरा धनिया',
            'green chilies' => 'हरी मिर्च',
            'green chili' => 'हरी मिर्च',
            'ginger-green chili paste' => 'अदरक-हरी मिर्च पेस्ट',
            'turmeric powder' => 'हल्दी पाउडर',
            'red chili powder' => 'लाल मिर्च पाउडर',
            'coriander-cumin powder' => 'धनिया-जीरा पाउडर',
            'asafoetida (hing)' => 'हींग',
            'gram flour' => 'बेसन',
            'besan' => 'बेसन',
            'whole wheat flour' => 'गेहूं का आटा',
            'chickpea sev' => 'बेसन की सेव',
            'ripe red tomatoes' => 'पके लाल टमाटर',
            'tomatoes' => 'टमाटर',
            'potatoes' => 'आलू',
            'onions' => 'प्याज',
            'jaggery' => 'गुड़',
            'coconut' => 'नारियल',
            'curd' => 'दही',
            'yogurt' => 'दही',
            'sugar' => 'चीनी',
            'salt' => 'नमक',
            'water' => 'पानी',
            'oil' => 'तेल',
            'ghee' => 'घी',
            'fresh' => 'ताजा',
            'tbsp' => 'बड़े चम्मच',
            'tsp' => 'छोटे चम्मच',
            'cups' => 'कप',
            'cup' => 'कप'
        ],
        'gu' => [
            'to taste' => 'સ્વાદ મુજબ',
            'finely chopped' => 'ઝીણું સમારેલું',
            'freshly grated' => 'તાજું છીણેલું',
            'grated' => 'છીણેલું',
            'chopped' => 'સમારેલું',
            'slit lengthwise' => 'ઊભી ચીરેલી',
            'cross-slit' => 'ચીરો મૂકેલા',
            'peeled & cubed' => 'છાલ ઉતારી ટુકડા કરેલા',
            'sifted' => 'ચાળેલો',
            'warm water' => 'હૂંફાળું પાણી',
            'groundnut oil' => 'સીંગતેલ',
            'mustard seeds (rai)' => 'રાઈ',
            'mustard seeds' => 'રાઈ',
            'cumin seeds (jeera)' => 'જીરું',
            'cumin seeds' => 'જીરું',
            'carom seeds (ajwain)' => 'અજમો',
            'ajwain (carom seeds)' => 'અજમો',
            'white sesame seeds (til)' => 'સફેદ તલ',
            'white sesame seeds' => 'સફેદ તલ',
            'sesame seeds' => 'તલ',
            'curry leaves' => 'મીઠો લીમડો',
            'coriander leaves' => 'લીલા ધાણા (કોથમરી)',
            'green chilies' => 'લીલા મરચાં',
            'green chili' => 'લીલું મરચું',
            'ginger-green chili paste' => 'આદુ-મરચાની પેસ્ટ',
            'turmeric powder' => 'હળદર',
            'red chili powder' => 'લાલ મરચું પાવડર',
            'coriander-cumin powder' => 'ધાણાજીરું',
            'asafoetida (hing)' => 'હિંગ',
            'gram flour' => 'ચણાનો લોટ',
            'besan' => 'ચણાનો લોટ (બેસન)',
            'whole wheat flour' => 'ઘઉંનો લોટ',
            'chickpea sev' => 'ચણાની સેવ',
            'ripe red tomatoes' => 'પાકાં લાલ ટામેટાં',
            'tomatoes' => 'ટામેટાં',
            'potatoes' => 'બટેટા',
            'onions' => 'ડુંગળી',
            'jaggery' => 'ગોળ',
            'coconut' => 'નાળિયેર',
            'curd' => 'દહીં',
            'yogurt' => 'દહીં',
            'sugar' => 'ખાંડ',
            'salt' => 'મીઠું',
            'water' => 'પાણી',
            'oil' => 'તેલ',
            'ghee' => 'ઘી',
            'fresh' => 'તાજું',
            'tbsp' => 'મોટી ચમચી',
            'tsp' => 'નાની ચમચી',
            'cups' => 'કપ',
            'cup' => 'કપ'
        ]
    ];
    if (!isset($terms[$lang])) return $text;
    $res = $text;
    foreach ($terms[$lang] as $en => $local) {
        $res = preg_replace('/\b' . preg_quote($en, '/') . '\b/i', $local, $res);
    }
    return $res;
}

$GLOBALS['RECIPE_MULTILINGUAL_VIDEOS'] = [
    'spongy-nylon-khaman-dhokla' => [
        'en' => 'https://www.youtube.com/watch?v=5N_TyyaWmYc',
        'hi' => 'https://www.youtube.com/watch?v=6R40KFQmOAo',
        'gu' => 'https://www.youtube.com/watch?v=042tcKnABVk',
    ],
    'authentic-surti-gujarati-undhiyu' => [
        'en' => 'https://www.youtube.com/watch?v=Fh-ihsRhznI',
        'hi' => 'https://www.youtube.com/watch?v=2mvwFcfCAyQ',
        'gu' => 'https://www.youtube.com/watch?v=bqiW-nLg8uc',
    ],
    'soft-spiced-gujarati-methi-thepla' => [
        'en' => 'https://www.youtube.com/watch?v=58VEgUs_U1o',
        'hi' => 'https://www.youtube.com/watch?v=YsLX170tDzI',
        'gu' => 'https://www.youtube.com/watch?v=xwEN1fheCf8',
    ],
    'kathiyawadi-sev-tameta-nu-shaak' => [
        'en' => 'https://www.youtube.com/watch?v=n3uWLQbilyk',
        'hi' => 'https://www.youtube.com/watch?v=xKgZSGjH8OM',
        'gu' => 'https://www.youtube.com/watch?v=4jITksMSZeo',
    ],
    'sweet-tangy-gujarati-dal-dhokli' => [
        'en' => 'https://www.youtube.com/watch?v=KIkzn2Y_2gE',
        'hi' => 'https://www.youtube.com/watch?v=Pmqwti9kWj4',
        'gu' => 'https://www.youtube.com/watch?v=8dnJg9RLMnw',
    ],
    'traditional-baked-gujarati-handvo' => [
        'en' => 'https://www.youtube.com/watch?v=Y1nMhH860MA',
        'hi' => 'https://www.youtube.com/watch?v=sMemBVTh2bc',
        'gu' => 'https://www.youtube.com/watch?v=VVd78s0WIis',
    ],
    'vaghareli-moong-khichdi-with-gujarati-kadhi' => [
        'en' => 'https://www.youtube.com/watch?v=i-X-mUDnDes',
        'hi' => 'https://www.youtube.com/watch?v=Z-L_7riajcA',
        'gu' => 'https://www.youtube.com/watch?v=yltnrH40q8M',
    ],
    'crispy-fafda-saffron-jalebi-combo' => [
        'en' => 'https://www.youtube.com/watch?v=rNQiKUo98x0',
        'hi' => 'https://www.youtube.com/watch?v=gNWW_46qJFA',
        'gu' => 'https://www.youtube.com/watch?v=DXBMFUwcvVw',
    ],
    'royal-kesar-pista-shrikhand-with-puffed-puris' => [
        'en' => 'https://www.youtube.com/watch?v=33J-1KGPhAI',
        'hi' => 'https://www.youtube.com/watch?v=2E-JGuRE0Lk',
        'gu' => 'https://www.youtube.com/watch?v=bhlFWKdnuhA',
    ],
    'gujarati-patra-steamed-crisped-alu-vadi' => [
        'en' => 'https://www.youtube.com/watch?v=eUM0TDv0elE',
        'hi' => 'https://www.youtube.com/watch?v=BcNw8vwXkLM',
        'gu' => 'https://www.youtube.com/watch?v=J28APAzBsOM',
    ],
    'momo' => [
        'en' => 'https://www.youtube.com/watch?v=PUAOw0KyUxE',
        'hi' => 'https://www.youtube.com/watch?v=55VjSgeVfFs',
        'gu' => 'https://www.youtube.com/watch?v=5t7LJXZIlhk',
    ],
];

function tRecipeVideo(array $recipe): ?string {
    $lang = getCurrentLang();
    $slug = $recipe['slug'] ?? '';
    if (!empty($slug) && isset($GLOBALS['RECIPE_MULTILINGUAL_VIDEOS'][$slug][$lang])) {
        return $GLOBALS['RECIPE_MULTILINGUAL_VIDEOS'][$slug][$lang];
    }
    if (!empty($slug) && isset($GLOBALS['RECIPE_MULTILINGUAL_VIDEOS'][$slug]['en'])) {
        return $GLOBALS['RECIPE_MULTILINGUAL_VIDEOS'][$slug]['en'];
    }
    return !empty($recipe['video_url']) ? $recipe['video_url'] : null;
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
