<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/i18n.php';

header('Content-Type: application/json; charset=utf-8');

$input = json_decode(file_get_contents('php://input'), true);
$prompt = trim($input['prompt'] ?? '');
$diet = trim($input['diet'] ?? 'all');
$lang = trim($input['lang'] ?? getCurrentLang());
if (in_array($lang, ['en', 'hi', 'gu'], true)) {
    $_SESSION['lang'] = $lang;
}

if (empty($prompt)) {
    $emptyMsg = $lang === 'gu' ? 'કૃપા કરીને જણાવો તમારી પાસે કઈ સામગ્રી છે.' : ($lang === 'hi' ? 'कृपया बताएं कि आपके पास क्या सामग्री है।' : 'Please tell the AI Chef what ingredients or items you have.');
    echo json_encode(['success' => false, 'error' => $emptyMsg], JSON_UNESCAPED_UNICODE);
    exit;
}

// 1. Comprehensive Multilingual Culinary Dictionary (English, Hindi, Gujarati, Hinglish, Gujlish)
$ingredientAliases = [
    'potato' => ['potato', 'potatoes', 'aloo', 'alu', 'batata', 'bataka', 'आलू', 'बटाटा', 'બટાટા', 'બટેટા', 'બટેકા'],
    'onion' => ['onion', 'onions', 'pyaz', 'pyaaz', 'dungri', 'kanda', 'प्याज', 'कांदा', 'ડુંગળી', 'કાંદા'],
    'tomato' => ['tomato', 'tomatoes', 'tamatar', 'tameta', 'टमाटर', 'ટામેટા', 'ટામેટાં'],
    'garlic' => ['garlic', 'lasan', 'lahsun', 'lehsun', 'लहसुन', 'લસણ'],
    'ginger' => ['ginger', 'adrak', 'aadu', 'अदरक', 'આદુ'],
    'green chili' => ['green chili', 'green chillies', 'green chilli', 'chili', 'chilli', 'mirchi', 'marcha', 'हरी मिर्च', 'मिर्च', 'મરચા', 'લીલા મરચા', 'મરચું'],
    'rice' => ['rice', 'chawal', 'bhat', 'khichdi', 'poha', 'चावल', 'भात', 'खिचड़ी', 'ભાત', 'ખીચડી', 'ખિચડી', 'ચોખા'],
    'wheat flour' => ['wheat flour', 'atta', 'gehu ka atta', 'thepla', 'rotli', 'roti', 'puri', 'आटा', 'गेहूं का आटा', 'थेपला', 'લોટ', 'ઘઉંનો લોટ', 'થેપલા', 'રોટલી'],
    'besan' => ['besan', 'gram flour', 'chana flour', 'dhokla', 'khaman', 'handvo', 'patra', 'fafda', 'बेसन', 'ढोकला', 'खमन', 'ચણાનો લોટ', 'બેસન', 'ઢોકળા', 'ખમણ'],
    'curd' => ['curd', 'yogurt', 'dahi', 'chaas', 'buttermilk', 'kadhi', 'shrikhand', 'दही', 'छाछ', 'कढ़ी', 'દહીં', 'છાશ', 'કઢી'],
    'paneer' => ['paneer', 'cottage cheese', 'cheese', 'पनीर', 'પનીર', 'ચીઝ'],
    'oil' => ['oil', 'oli', 'cooking oil', 'groundnut oil', 'mustard oil', 'olive oil', 'tel', 'तेल', 'તેલ', 'સીંગતેલ'],
    'ghee' => ['ghee', 'desi ghee', 'butter', 'makkhan', 'घी', 'मक्खन', 'ઘી', 'માખણ'],
    'methi' => ['methi', 'fenugreek', 'fenugreek leaves', 'मेथी', 'મેથી'],
    'spinach' => ['spinach', 'palak', 'पालक', 'પાલક'],
    'coriander' => ['coriander', 'cilantro', 'kothmir', 'dhania', 'dhaniya', 'धनिया', 'हरा धनिया', 'કોથમરી', 'કોથમીર', 'ધાણા'],
    'curry leaves' => ['curry leaves', 'kadi patta', 'kadipatta', 'limbdo', 'मीठा नीम', 'करी पत्ता', 'લીમડો', 'મીઠો લીમડો'],
    'bread' => ['bread', 'toast', 'pav', 'पाव', 'ब्रेड', 'ટોસ્ટ', 'બ્રેડ', 'પાઉં'],
    'peas' => ['peas', 'green peas', 'matar', 'vatana', 'lilva', 'toovar', 'tuver', 'मटर', 'લીલા વટાણા', 'વટાણા', 'લીલવા', 'તુવેર'],
    'brinjal' => ['eggplant', 'brinjal', 'baingan', 'ringna', 'ringan', 'ravaiya', 'बैंगन', 'રીંગણા', 'રીંગણ', 'રવૈયા'],
    'milk' => ['milk', 'doodh', 'dudh', 'दूध', 'દૂધ'],
    'jaggery' => ['jaggery', 'gud', 'gol', 'sugar', 'sakkar', 'khand', 'गुड़', 'चीनी', 'शक्कर', 'ગોળ', 'ખાંડ', 'સાકર'],
    'dry fruits' => ['almonds', 'badam', 'cashew', 'kaju', 'pista', 'pistachio', 'dry fruits', 'काजू', 'बादाम', 'पिस्ता', 'કાજુ', 'બદામ', 'પિસ્તા', 'ડ્રાયફ્રૂટ્સ'],
    'sesame' => ['sesame', 'sesame seeds', 'til', 'tal', 'peanuts', 'singdana', 'moongfali', 'तिल', 'मूंगफली', 'તલ', 'સીંગદાણા'],
    'sev' => ['sev', 'sev tameta', 'ratlami sev', 'सेव', 'સેવ'],
    'turmeric' => ['turmeric', 'haldi', 'haldar', 'हल्दी', 'હળદર'],
    'cumin' => ['cumin', 'jeera', 'jiru', 'जीरा', 'જીરું'],
    'mustard' => ['mustard', 'mustard seeds', 'rai', 'राई', 'રાઈ'],
    'ajwain' => ['ajwain', 'carom seeds', 'ajmo', 'अजवाइन', 'અજમો'],
    'lemon' => ['lemon', 'lime', 'nimbu', 'limbu', 'नींबू', 'લીંબુ'],
    'tamarind' => ['tamarind', 'imli', 'amli', 'इमली', 'આમલી'],
    'dal' => ['dal', 'lentil', 'lentils', 'moong', 'toor', 'chana dal', 'dhokli', 'दाल', 'मूंग', 'દાળ', 'મગ', 'તુવેર'],
    'coconut' => ['coconut', 'nariyal', 'kopru', 'नारियल', 'નાળિયેર', 'કોપરું'],
    'cabbage' => ['cabbage', 'patta gobhi', 'kobi', 'पत्तागोभी', 'કોબીજ', 'કોબી'],
    'carrot' => ['carrot', 'gajar', 'गाजर', 'ગાજર'],
    'maida' => ['maida', 'all purpose flour', 'momo', 'momos', 'jalebi', 'मैदा', 'मोमो', 'મેંદો', 'મોમો']
];

$promptLower = mb_strtolower($prompt, 'UTF-8');
$extracted = [];

foreach ($ingredientAliases as $canonical => $aliases) {
    foreach ($aliases as $alias) {
        $aliasLower = mb_strtolower($alias, 'UTF-8');
        $matched = false;
        if (preg_match('/^[a-z0-9\s\-]+$/', $aliasLower) && strlen($aliasLower) <= 4) {
            $matched = (bool)preg_match('/\b' . preg_quote($aliasLower, '/') . 's?\b/i', $promptLower);
        } else {
            $matched = (mb_strpos($promptLower, $aliasLower, 0, 'UTF-8') !== false);
        }
        if ($matched) {
            if (!in_array($canonical, $extracted, true)) {
                $extracted[] = $canonical;
            }
            break;
        }
    }
}

// Fallback: if no dictionary match, split by common delimiters
if (empty($extracted)) {
    $rawTokens = preg_split('/[,;\.\n]+|\band\b|\bwith\b|\bhave\b|और|तथा|અને|સાથે/iu', $promptLower);
    foreach ($rawTokens as $tok) {
        $clean = trim(preg_replace('/[^\p{L}\p{N}\s]/u', '', $tok));
        $clean = trim(preg_replace('/\b(i|have|some|few|leftover|little|bit|of|in|my|fridge|kitchen|need|want|to|make|cook|recipe|banana|banane)\b/iu', '', $clean));
        if (mb_strlen($clean, 'UTF-8') >= 2 && !in_array($clean, $extracted, true)) {
            $extracted[] = $clean;
        }
    }
}

$extractedDisplay = array_map(fn($c) => translateCanonicalIngredient($c, $lang), $extracted);

// 2. Query Catalog Recipes for match scoring
$matchedCatalog = findRecipesByIngredients($pdo, $extracted);

// Apply dietary filters if requested
if ($diet === 'jain') {
    $matchedCatalog = array_filter($matchedCatalog, function($r) {
        $str = strtolower(($r['title'] ?? '') . ' ' . ($r['tags'] ?? '') . ' ' . ($r['ingredients'] ?? ''));
        return !str_contains($str, 'onion') && !str_contains($str, 'garlic') && !str_contains($str, 'potato');
    });
} elseif ($diet === 'veg') {
    $matchedCatalog = array_filter($matchedCatalog, function($r) {
        $str = strtolower(($r['title'] ?? '') . ' ' . ($r['tags'] ?? '') . ' ' . ($r['category_name'] ?? ''));
        return !str_contains($str, 'chicken') && !str_contains($str, 'mutton') && !str_contains($str, 'egg') && !str_contains($str, 'meat');
    });
} elseif ($diet === 'quick') {
    $matchedCatalog = array_filter($matchedCatalog, function($r) {
        return ((int)$r['prep_time'] + (int)$r['cook_time']) <= 25;
    });
}

// Format catalog recipes with translations
$formattedCatalog = [];
foreach (array_slice($matchedCatalog, 0, 4) as $catRecipe) {
    $catImg = str_starts_with($catRecipe['image'], 'http') ? $catRecipe['image'] : UPLOAD_URL . $catRecipe['image'];
    $matchedTranslated = array_map(fn($i) => translateIngredientText($i, $lang), array_slice($catRecipe['matched_ingredients'] ?? [], 0, 4));
    $missingTranslated = array_map(fn($i) => translateIngredientText($i, $lang), array_slice($catRecipe['missing_ingredients'] ?? [], 0, 4));
    $formattedCatalog[] = [
        'id' => $catRecipe['id'],
        'title' => tRecipeTitle($catRecipe),
        'slug' => $catRecipe['slug'],
        'image' => $catImg,
        'category' => tCategory($catRecipe['category_slug'] ?? '', $catRecipe['category_name'] ?? 'Indian'),
        'match_percentage' => $catRecipe['match_percentage'] ?? 50,
        'matched_ingredients' => $matchedTranslated,
        'missing_ingredients' => $missingTranslated,
        'missing_ingredients_raw' => array_slice($catRecipe['missing_ingredients'] ?? [], 0, 4),
        'cook_time' => formatTime((int)$catRecipe['prep_time'] + (int)$catRecipe['cook_time'])
    ];
}

// 3. Generative AI Chef Creations
$aiCreations = [];

$hasPotato = in_array('potato', $extracted, true);
$hasOnion = in_array('onion', $extracted, true);
$hasTomato = in_array('tomato', $extracted, true);
$hasRice = in_array('rice', $extracted, true);
$hasCurd = in_array('curd', $extracted, true);
$hasBesan = in_array('besan', $extracted, true);
$hasMethi = in_array('methi', $extracted, true);
$hasBread = in_array('bread', $extracted, true);
$hasMilk = in_array('milk', $extracted, true);

// Idea 1: Rice + Curd / Onions
if ($hasRice && ($hasCurd || $hasOnion || $hasTomato)) {
    if ($lang === 'gu') {
        $aiCreations[] = [
            'title' => 'વઘારેલા મસાલા ભાત (કાઠિયાવાડી તડકા ભાત)',
            'tagline' => 'વધેલા ભાતને માત્ર ૧૦ મિનિટમાં ગરમા ગરમ સ્વાદિષ્ટ ડિશમાં ફેરવો.',
            'time' => '૧૨ મિનિટ',
            'difficulty' => 'એકદમ સરળ',
            'flavor' => 'રાઈ-જીરાના વઘાર અને લીમડાની સુગંધ સાથે ચટપટો સ્વાદ',
            'hack' => 'ઘીમાં રાઈ અને જીરું કકડી જાય પછી જ ડુંગળી ઉમેરવાથી ભાતનો સ્વાદ બમણો થઈ જાય છે.',
            'steps' => [
                'કડાઈમાં ૧ મોટી ચમચી તેલ કે ઘી ગરમ કરી રાઈ, જીરું અને લીલા મરચાંનો વઘાર કરો.',
                'સમારેલી ડુંગળી અને ટામેટા ઉમેરી ૨ મિનિટ સાંતળો.',
                'હળદર, લાલ મરચું, મીઠું ઉમેરી ભાત હળવા હાથે મિક્સ કરો.',
                'ઉપરથી કોથમરી અને અડધું લીંબુ નીચોવી દહીં સાથે ગરમા ગરમ પીરસો.'
            ]
        ];
    } elseif ($lang === 'hi') {
        $aiCreations[] = [
            'title' => 'तड़का वघारेला राइस (मसाला तड़का चावल)',
            'tagline' => 'बचे हुए चावल से सिर्फ 10 मिनट में बनाएं लाजवाब पारंपरिक स्वाद।',
            'time' => '12 मिनट',
            'difficulty' => 'बहुत आसान',
            'flavor' => 'राई, करी पत्ता और हरी मिर्च के कुरकुरे तड़के का चटपटा स्वाद',
            'hack' => 'गर्म घी में राई और जीरा तड़कने के बाद ही चावल मिलाने से हर दाना खिला-खिला रहता है।',
            'steps' => [
                'पैन में 1 चम्मच घी या तेल गरम कर राई, जीरा, करी पत्ता और हरी मिर्च तड़काएं।',
                'कटा प्याज और टमाटर डालकर सुनहरा होने तक भूनें।',
                'हल्दी, लाल मिर्च, नमक डालकर पके हुए चावल हल्के हाथों से मिलाएं।',
                'ऊपर से हरा धनिया और नींबू का रस डालकर दही के साथ गरमा-गरम परोसें।'
            ]
        ];
    } else {
        $aiCreations[] = [
            'title' => 'Tempered Vagharelo Masala Rice (Tadka Chawal)',
            'tagline' => 'Transform leftover rice into a vibrant, crunchy comfort meal in minutes.',
            'time' => '12 mins',
            'difficulty' => 'Super Easy',
            'flavor' => 'Earthy, tangy & mildly spiced with a crackling mustard-curry leaf crunch',
            'hack' => 'Sautéing mustard seeds and cumin until they pop in hot ghee releases essential oils that coat cold rice evenly.',
            'steps' => [
                'Heat 1 tbsp ghee or oil in a pan. Splutter mustard seeds, cumin, and green chillies.',
                'Toss in sliced onions and chopped tomatoes, sautéing until soft and fragrant.',
                'Add turmeric, red chili powder, salt, and gently fold in the cooked rice on medium flame.',
                'Finish with a squeeze of fresh lemon juice and chopped coriander. Serve piping hot with curd!'
            ]
        ];
    }
}

// Idea 2: Besan + Curd / Methi
if ($hasBesan && ($hasCurd || $hasMethi || count($extracted) <= 3)) {
    if ($lang === 'gu') {
        $aiCreations[] = [
            'title' => 'પોચા ને ક્રિસ્પી બેસન પુડા / ચીલા',
            'tagline' => 'પ્રોટીનથી ભરપૂર, પાચનમાં હળવો અને સવાર-સાંજ માટે શ્રેષ્ઠ નાસ્તો.',
            'time' => '૧૫ મિનિટ',
            'difficulty' => 'સરળ',
            'flavor' => 'ચણાના લોટની સુગંધ, અજમાનો સ્વાદ અને કરકરી કિનારીઓ',
            'hack' => 'ખીરામાં ૧ ચમચી દહીં અને ચપટી અજમો ઉમેરવાથી પુડા એકદમ પોચા અને સુપાચ્ય બને છે.',
            'steps' => [
                'એક બાઉલમાં બેસન, પાણી, ૧ ચમચી દહીં, હળદર, મરચું અને અજમો ઉમેરી પાતળું ખીરું તૈયાર કરો.',
                'તેમાં ઝીણી સમારેલી ડુંગળી, લીલા મરચાં અથવા તાજી મેથી ઉમેરો.',
                'ગરમ તવા પર તેલ લગાવી એક ચમચો ખીરું ગોળાકાર પાથરો.',
                'કિનારી પર તેલ લગાવી બંને બાજુ સોનેરી શેકી ચટણી સાથે સર્વ કરો.'
            ]
        ];
    } elseif ($lang === 'hi') {
        $aiCreations[] = [
            'title' => 'कुरकुरा बेसन का चीला / पूड़ा',
            'tagline' => 'प्रोटीन से भरपूर, स्वादिष्ट और झटपट बनने वाला परफेक्ट नाश्ता।',
            'time' => '15 मिनट',
            'difficulty' => 'सरल',
            'flavor' => 'अजवाइन और ताजी हरी सब्जियों की खुशबू के साथ क्रिस्पी किनारी',
            'hack' => 'घोल में एक चम्मच दही और चुटकी भर अजवाइन मिलाने से चीला बेहद नर्म और स्वादिष्ट बनता है।',
            'steps' => [
                'बाउल में बेसन, पानी, 1 चम्मच दही, हल्दी, मिर्च और अजवाइन डालकर चिकना घोल बनाएं।',
                'बारीक कटा प्याज, मिर्च या मेथी के पत्ते मिलाएं।',
                'गरम तवे पर थोड़ा तेल लगाकर घोल को गोल फैलाएं।',
                'दोनों तरफ से सुनहरा और कुरकुरा सेंककर हरी चटनी के साथ आनंद लें।'
            ]
        ];
    } else {
        $aiCreations[] = [
            'title' => 'Crispy Besan Puda (Instant Savory Crepes)',
            'tagline' => 'High-protein, golden spiced pancakes that satisfy any sudden snack or dinner craving.',
            'time' => '15 mins',
            'difficulty' => 'Easy',
            'flavor' => 'Nutty gram flour base with zesty herbs and crispy golden edges',
            'hack' => 'Whisk a spoonful of curd and a pinch of ajwain (carom seeds) into the batter for digestive ease and incredible softness.',
            'steps' => [
                'In a mixing bowl, whisk besan with water, a spoon of curd, turmeric, chili powder, and ajwain into a smooth pouring batter.',
                'Fold in finely chopped onions, chillies, or fresh methi leaves.',
                'Pour a ladleful on a hot greased griddle/tawa, spreading outwards gently into a circle.',
                'Drizzle drops of oil along the edges, flip when bubbles appear, and cook till speckled brown and crisp.'
            ]
        ];
    }
}

// Idea 3: Potato + Peas / Veggies
if ($hasPotato) {
    if ($lang === 'gu') {
        $aiCreations[] = [
            'title' => 'કાઠિયાવાડી તળેલા જીરા-હીંગ બટેટા (સૂકી ભાજી)',
            'tagline' => 'મંદિર-શૈલીની ઓછા મસાલેદાર પણ અદ્ભુત સ્વાદિષ્ટ બટેટાની સૂકી ભાજી.',
            'time' => '૧૮ મિનિટ',
            'difficulty' => 'સરળ',
            'flavor' => 'મીઠી, તીખી અને લીંબુની ખટાશ સાથે તલનો કરકરો સ્વાદ',
            'hack' => 'છેલ્લે થોડા સફેદ તલ અને તાજું લીંબુ નીચોવવાથી અસલ સૌરાષ્ટ્રનો સ્વાદ આવે છે.',
            'steps' => [
                'બાફેલા બટેટાના ચોરસ ટુકડા કરો.',
                'તેલમાં રાઈ, જીરું, હિંગ અને લીલા મરચાં સાંતળો.',
                'બટેટા, હળદર, ધાણાજીરું, ચપટી ખાંડ અને મીઠું ઉમેરી ધીમી આંચે હલાવો.',
                'લીલી કોથમરી ભભરાવી પૂરી કે થેપલા સાથે ગરમ ગરમ માણો.'
            ]
        ];
    } elseif ($lang === 'hi') {
        $aiCreations[] = [
            'title' => 'काठियावाड़ी जीरा-हींग आलू की सूखी सब्जी',
            'tagline' => 'कम तेल और पारंपरिक मसालों से बनी झटपट स्वादिष्ट आलू भाजी।',
            'time' => '18 मिनट',
            'difficulty' => 'आसान',
            'flavor' => 'खट्टे-मीठे और चटपटे स्वाद का बेहतरीन संतुलन',
            'hack' => 'अंत में थोड़े से सफेद तिल और नींबू का रस डालने से इसका स्वाद कई गुना बढ़ जाता है।',
            'steps' => [
                'उबले आलू को चौकोर टुकड़ों में काटें।',
                'तेल में राई, जीरा, हींग और हरी मिर्च का तड़का लगाएं।',
                'आलू, हल्दी, धनिया पाउडर और नमक डालकर 3 मिनट धीमी आंच पर भूनें।',
                'हरा धनिया डालकर परांठे या पूरी के साथ परोसें।'
            ]
        ];
    } else {
        $aiCreations[] = [
            'title' => 'Kathiyawadi Sukhi Bhaji with Cumin & Curry Leaves',
            'tagline' => 'A royal temple-style potato preparation without heavy gravies.',
            'time' => '18 mins',
            'difficulty' => 'Beginner Friendly',
            'flavor' => 'Sweet, spicy, and tangy harmony with sesame crunch',
            'hack' => 'Sprinkle a teaspoon of sesame seeds and a dash of lemon juice right at the end for an authentic Saurashtra flavor.',
            'steps' => [
                'Cube boiled potatoes into bite-sized pieces.',
                'In hot oil, crackle mustard seeds, cumin, hing, and fresh green chillies.',
                'Toss potatoes with turmeric, coriander powder, a pinch of sugar, and salt.',
                'Simmer covered on low heat for 3 minutes until flavors marry. Garnish with fresh coriander.'
            ]
        ];
    }
}

// Fallback versatile creation if needed
if (empty($aiCreations)) {
    if ($lang === 'gu') {
        $aiCreations[] = [
            'title' => 'શેફ સ્પેશિયલ તવા મસાલા સ્ટિર-ફ્રાય',
            'tagline' => 'તમારી હાજર સામગ્રીમાંથી ૧૫ મિનિટમાં બનતું ટેસ્ટી શાક/વાનગી.',
            'time' => '૧૫ મિનિટ',
            'difficulty' => 'સરળ',
            'flavor' => 'જીરા અને હિંગના દેશી વઘાર સાથે મસાલેદાર ટેસ્ટ',
            'hack' => 'પહેલા કઠણ સામગ્રી સાંતળીને પછી જ નરમ શાકભાજી ઉમેરો જેથી બરાબર રંધાય.',
            'steps' => [
                'કડાઈમાં તેલ ગરમ કરી જીરું અને હિંગનો વઘાર કરો.',
                'તમારી પાસે રહેલી સામગ્રી ઉમેરી મધ્યમ તાપે ૪-૫ મિનિટ સાંતળો.',
                'હળદર, મીઠું, મરચું અને ધાણાજીરું પાવડર ઉમેરી હલાવો.',
                'ઢાંકીને ૨ મિનિટ રહેવા દો અને રોટલી કે ભાત સાથે સર્વ કરો.'
            ]
        ];
    } elseif ($lang === 'hi') {
        $aiCreations[] = [
            'title' => 'शेफ स्पेशल तवा मसाला ड्राई फ्राई',
            'tagline' => 'आपकी मौजूदा सामग्री से सिर्फ 15 मिनट में बनने वाली स्वादिष्ट डिश।',
            'time' => '15 मिनट',
            'difficulty' => 'सरल',
            'flavor' => 'जीरा और भुने मसालों का शानदार देसी स्वाद',
            'hack' => 'सख्त सब्जियों को पहले भूनें और बाद में मुलायम सामग्री डालें।',
            'steps' => [
                'पैन में तेल गरम कर जीरा और हींग तड़काएं।',
                'सामग्री डालकर मध्यम आंच पर 4-5 मिनट भूनें।',
                'हल्दी, नमक, धनिया पाउडर और मिर्च मिलाएं।',
                'ढककर 2 मिनट पकाएं और रोटी या चावल के साथ गरमा-गरम परोसें।'
            ]
        ];
    } else {
        $aiCreations[] = [
            'title' => 'Chef\'s Custom Tawa Sauté with Fragrant Tempering',
            'tagline' => 'A personalized dry curry created specifically around your kitchen staples.',
            'time' => '15 mins',
            'difficulty' => 'Easy',
            'flavor' => 'Zesty, homestyle spiced stir-fry with cumin and roasted spice crust',
            'hack' => 'Cook on medium-high heat initially to seal in moisture, then lower flame to let spices caramelize naturally.',
            'steps' => [
                'Heat 1.5 tbsp cooking oil or ghee in a pan. Add cumin seeds and a pinch of asafoetida (hing).',
                'Add your firmer ingredients first and sauté for 4-5 minutes.',
                'Stir in turmeric, salt, coriander-cumin powder, and any softer ingredients.',
                'Cover with a lid for 3-4 minutes, garnish with fresh herbs and a squeeze of lime.'
            ]
        ];
    }
}

echo json_encode([
    'success' => true,
    'prompt' => $prompt,
    'extracted_ingredients' => $extracted,
    'extracted_ingredients_display' => $extractedDisplay,
    'catalog_matches' => $formattedCatalog,
    'ai_creations' => $aiCreations
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
