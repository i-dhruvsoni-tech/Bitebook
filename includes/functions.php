<?php
// =============================================
// Bitebook - Helper Functions
// =============================================

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        redirect(SITE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        redirect(SITE_URL . '/index.php');
    }
}

function redirect(string $url): void {
    if (!headers_sent()) {
        header('Location: ' . $url);
        exit;
    }
    echo '<script>window.location.href = ' . json_encode($url) . ';</script>';
    echo '<noscript><meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"></noscript>';
    exit;
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

function formatTime(int $minutes): string {
    if ($minutes < 60) return $minutes . ' min';
    $h = intdiv($minutes, 60);
    $m = $minutes % 60;
    return $m > 0 ? "{$h}h {$m}min" : "{$h}h";
}

function getAvgRating(PDO $pdo, int $recipeId): array {
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg, COUNT(*) as count FROM ratings WHERE recipe_id = ?");
    $stmt->execute([$recipeId]);
    $row = $stmt->fetch();
    return ['avg' => round($row['avg'] ?? 0, 1), 'count' => (int)$row['count']];
}

function renderStars(float $rating): string {
    $html = '<span class="stars">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) $html .= '<i class="star full">★</i>';
        elseif ($i - 0.5 <= $rating) $html .= '<i class="star half">★</i>';
        else $html .= '<i class="star empty">☆</i>';
    }
    $html .= '</span>';
    return $html;
}

function getLikeCount(PDO $pdo, int $recipeId): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE recipe_id = ?");
    $stmt->execute([$recipeId]);
    return (int)$stmt->fetchColumn();
}

function isLiked(PDO $pdo, int $recipeId, ?int $userId): bool {
    if (!$userId) return false;
    $stmt = $pdo->prepare("SELECT 1 FROM likes WHERE recipe_id = ? AND user_id = ?");
    $stmt->execute([$recipeId, $userId]);
    return (bool)$stmt->fetchColumn();
}

function isSaved(PDO $pdo, int $recipeId, ?int $userId): bool {
    if (!$userId) return false;
    $stmt = $pdo->prepare("SELECT 1 FROM saved_recipes WHERE recipe_id = ? AND user_id = ?");
    $stmt->execute([$recipeId, $userId]);
    return (bool)$stmt->fetchColumn();
}

function getUserRating(PDO $pdo, int $recipeId, ?int $userId): int {
    if (!$userId) return 0;
    $stmt = $pdo->prepare("SELECT rating FROM ratings WHERE recipe_id = ? AND user_id = ?");
    $stmt->execute([$recipeId, $userId]);
    return (int)($stmt->fetchColumn() ?: 0);
}

function uploadImage(array $file, string $prefix = 'recipe'): string|false {
    // Allowed MIME types and extensions
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!isset($allowed[$file['type']])) return false;

    // Verify the file is indeed an image
    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) return false;

    // Enforce size limit (5 MB)
    if ($file['size'] > 5 * 1024 * 1024) return false;

    $ext = $allowed[$file['type']];
    $filename = $prefix . '_' . uniqid() . '.' . $ext;
    $dest = rtrim(UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $filename;
    }
    return false;
}

function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function flashHtml(): string {
    $f = getFlash();
    if (!$f) return '';
    $icon = $f['type'] === 'success' ? '✓' : '✕';
    return "<div class='flash flash-{$f['type']}'><span>{$icon}</span> " . e($f['msg']) . "</div>";
}

function getCategories(PDO $pdo): array {
    return $pdo->query("SELECT *, (SELECT COUNT(*) FROM recipes r WHERE r.category_id = categories.id AND r.status='approved') as recipe_count FROM categories ORDER BY name")->fetchAll();
}

function getFeaturedRecipes(PDO $pdo, int $limit = 6): array {
    $stmt = $pdo->prepare("
        SELECT r.*, u.name as author_name, c.name as category_name,
               COALESCE(AVG(rt.rating),0) as avg_rating,
               COUNT(DISTINCT rt.id) as rating_count,
               COUNT(DISTINCT l.id) as like_count
        FROM recipes r
        JOIN users u ON r.user_id = u.id
        JOIN categories c ON r.category_id = c.id
        LEFT JOIN ratings rt ON rt.recipe_id = r.id
        LEFT JOIN likes l ON l.recipe_id = r.id
        WHERE r.status = 'approved'
        GROUP BY r.id
        ORDER BY r.views DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function timeAgo(string $datetime): string {
    $now  = new DateTime();
    $then = new DateTime($datetime);
    $diff = $now->diff($then);
    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
}

function uniqueSlug(PDO $pdo, string $title, string $table = 'recipes', int $excludeId = 0): string {
    $base = slugify($title);
    $slug = $base;
    $i = 1;
    while (true) {
        $stmt = $pdo->prepare("SELECT id FROM `$table` WHERE slug = ? AND id != ?");
        $stmt->execute([$slug, $excludeId]);
        if (!$stmt->fetch()) break;
        $slug = $base . '-' . $i++;
    }
    return $slug;
}

function getCurrentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

function getSvgIcon(string $name, string $class = ''): string {
    $icons = [
        'chef-hat' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/><line x1="6" y1="17" x2="18" y2="17"/></svg>',
        'search' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
        'clock' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'bookmark' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>',
        'heart' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
        'users' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'flame' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>',
        'arrow-right' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'eye' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
        'heart-fill' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" stroke="none"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>',
        'bookmark-fill' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" stroke="none"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>',
        'printer' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7"/><rect x="6" y="13" width="12" height="8"/><path d="M6 13v-2h12v2"/></svg>',
        'link' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"/></svg>',
        'calendar' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'cart' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>',
        'user' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'sparkles' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>',
        'alert' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
        'star' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'bot' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8.01" y2="16"/><line x1="16" y1="16" x2="16.01" y2="16"/></svg>',
        'shield' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'trash' => '<svg class="icon-svg ' . $class . '" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>',
    ];
    return $icons[$name] ?? '';
}

function getCategoryBySlug(PDO $pdo, string $slug): ?array {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}

function getRecipeBySlug(PDO $pdo, string $slug): ?array {
    $stmt = $pdo->prepare("
        SELECT r.*, u.name as author_name, u.avatar as author_avatar, u.bio as author_bio, u.email as author_email,
               c.name as category_name, c.slug as category_slug, c.icon as category_icon,
               COALESCE(AVG(rt.rating), 0) as avg_rating,
               COUNT(DISTINCT rt.id) as rating_count,
               COUNT(DISTINCT l.id) as like_count
        FROM recipes r
        JOIN users u ON r.user_id = u.id
        JOIN categories c ON r.category_id = c.id
        LEFT JOIN ratings rt ON rt.recipe_id = r.id
        LEFT JOIN likes l ON l.recipe_id = r.id
        WHERE r.slug = ?
        GROUP BY r.id
    ");
    $stmt->execute([$slug]);
    $recipe = $stmt->fetch();
    if ($recipe) {
        $recipe['ingredients'] = json_decode($recipe['ingredients'] ?? '[]', true) ?: [];
        $recipe['steps'] = json_decode($recipe['steps'] ?? '[]', true) ?: [];
    }
    return $recipe ?: null;
}

function getRecipeById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("
        SELECT r.*, u.name as author_name, u.avatar as author_avatar,
               c.name as category_name, c.slug as category_slug,
               COALESCE(AVG(rt.rating), 0) as avg_rating,
               COUNT(DISTINCT rt.id) as rating_count,
               COUNT(DISTINCT l.id) as like_count
        FROM recipes r
        JOIN users u ON r.user_id = u.id
        JOIN categories c ON r.category_id = c.id
        LEFT JOIN ratings rt ON rt.recipe_id = r.id
        LEFT JOIN likes l ON l.recipe_id = r.id
        WHERE r.id = ?
        GROUP BY r.id
    ");
    $stmt->execute([$id]);
    $recipe = $stmt->fetch();
    if ($recipe) {
        $recipe['ingredients'] = json_decode($recipe['ingredients'] ?? '[]', true) ?: [];
        $recipe['steps'] = json_decode($recipe['steps'] ?? '[]', true) ?: [];
    }
    return $recipe ?: null;
}

function incrementRecipeViews(PDO $pdo, int $recipeId): void {
    $stmt = $pdo->prepare("UPDATE recipes SET views = views + 1 WHERE id = ?");
    $stmt->execute([$recipeId]);
}

function getRecipeComments(PDO $pdo, int $recipeId): array {
    $stmt = $pdo->prepare("
        SELECT cm.*, u.name as user_name, u.avatar as user_avatar, u.role as user_role
        FROM comments cm
        JOIN users u ON cm.user_id = u.id
        WHERE cm.recipe_id = ?
        ORDER BY cm.created_at DESC
    ");
    $stmt->execute([$recipeId]);
    return $stmt->fetchAll();
}

function findRecipesByIngredients(PDO $pdo, array $userIngredients): array {
    if (empty($userIngredients)) return [];

    $cleanUser = array_values(array_unique(array_map(function($i) {
        return mb_strtolower(trim($i), 'UTF-8');
    }, array_filter($userIngredients))));

    $stmt = $pdo->query("
        SELECT r.*, c.name as category_name, c.slug as category_slug,
               COALESCE(AVG(rt.rating), 0) as avg_rating,
               COUNT(DISTINCT rt.id) as rating_count
        FROM recipes r
        JOIN categories c ON r.category_id = c.id
        LEFT JOIN ratings rt ON rt.recipe_id = r.id
        WHERE r.status = 'approved'
        GROUP BY r.id
    ");
    $all = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $results = [];

    foreach ($all as $recipe) {
        $ingredients = json_decode($recipe['ingredients'] ?? '[]', true) ?: [];
        if (empty($ingredients)) continue;

        $matchedList = [];
        $missingList = [];
        $matchedTokens = [];

        foreach ($ingredients as $ing) {
            $ingLower = mb_strtolower($ing, 'UTF-8');
            $found = false;
            foreach ($cleanUser as $u) {
                if ($u === '') continue;
                // Use word boundary for short ASCII terms to avoid false positives (e.g. "oil" in "boiled")
                if (preg_match('/^[a-z0-9\s]+$/', $u) && strlen($u) <= 5) {
                    $hit = (bool)preg_match('/\b' . preg_quote($u, '/') . 's?\b/i', $ingLower);
                } else {
                    $hit = (mb_strpos($ingLower, $u, 0, 'UTF-8') !== false || mb_strpos($u, $ingLower, 0, 'UTF-8') !== false);
                }
                if ($hit) {
                    $found = true;
                    $matchedTokens[$u] = true;
                    break;
                }
            }
            if ($found) {
                $matchedList[] = $ing;
            } else {
                $missingList[] = $ing;
            }
        }

        // Also check title and tags for direct dish/ingredient relevance bonus
        $titleTagsLower = mb_strtolower(($recipe['title'] ?? '') . ' ' . ($recipe['tags'] ?? ''), 'UTF-8');
        $titleTagHits = 0;
        foreach ($cleanUser as $u) {
            if ($u !== '' && mb_strpos($titleTagsLower, $u, 0, 'UTF-8') !== false) {
                $titleTagHits++;
            }
        }

        $matchedCount = count($matchedList);
        $totalCount = count($ingredients);

        if ($matchedCount > 0 || $titleTagHits > 0) {
            $basePct = round(($matchedCount / max(1, $totalCount)) * 100);
            $userCoverage = round((count($matchedTokens) / max(1, count($cleanUser))) * 100);
            $score = ($matchedCount * 10) + ($titleTagHits * 25) + $userCoverage + ($basePct * 0.5);

            $recipe['matched_count'] = $matchedCount;
            $recipe['total_ingredients'] = $totalCount;
            $recipe['missing_ingredients'] = $missingList;
            $recipe['matched_ingredients'] = $matchedList;
            $recipe['missing_list'] = $missingList;
            $recipe['matched_list'] = $matchedList;
            $recipe['match_percentage'] = $basePct;
            $recipe['_relevance_score'] = $score;
            $results[] = $recipe;
        }
    }

    usort($results, function($a, $b) {
        return ($b['_relevance_score'] ?? 0) <=> ($a['_relevance_score'] ?? 0);
    });

    return $results;
}

function getAdminStats(PDO $pdo): array {
    $totalRecipes = (int)$pdo->query("SELECT COUNT(*) FROM recipes")->fetchColumn();
    $pendingRecipes = (int)$pdo->query("SELECT COUNT(*) FROM recipes WHERE status = 'pending'")->fetchColumn();
    $totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $totalViews = (int)$pdo->query("SELECT COALESCE(SUM(views), 0) FROM recipes")->fetchColumn();

    return [
        'total_recipes' => $totalRecipes,
        'pending_recipes' => $pendingRecipes,
        'total_users' => $totalUsers,
        'total_views' => $totalViews,
    ];
}

/**
 * Video Embed and Player Info Helper
 * Supports YouTube, Instagram Reels/Posts, and Facebook Videos
 */
function getYouTubeVideoId(?string $url): ?string {
    if (empty($url)) return null;
    $url = trim($url);
    $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i';
    if (preg_match($pattern, $url, $matches)) {
        return $matches[1];
    }
    return null;
}

function getVideoPlatformInfo(?string $url): ?array {
    if (empty($url)) return null;
    $url = trim($url);

    // 1. YouTube
    $ytId = getYouTubeVideoId($url);
    if ($ytId) {
        return [
            'platform' => 'youtube',
            'name' => 'YouTube',
            'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="#EF4444"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
            'embed_url' => 'https://www.youtube-nocookie.com/embed/' . $ytId . '?rel=0',
            'watch_url' => 'https://www.youtube.com/watch?v=' . $ytId,
            'aspect_ratio' => '56.25%'
        ];
    }

    // 2. Instagram (Reels & Posts)
    // Matches: instagram.com/reel/CODE or instagram.com/p/CODE
    if (preg_match('/instagram\.com\/(?:reel|p)\/([a-zA-Z0-9_\-]+)/i', $url, $m)) {
        $igCode = $m[1];
        return [
            'platform' => 'instagram',
            'name' => 'Instagram',
            'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E1306C" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>',
            'embed_url' => 'https://www.instagram.com/p/' . $igCode . '/embed/',
            'watch_url' => 'https://www.instagram.com/reel/' . $igCode . '/',
            'aspect_ratio' => '100%' // standard square/portrait for reels
        ];
    }

    // 3. Facebook Video / Reels
    if (str_contains($url, 'facebook.com') || str_contains($url, 'fb.watch')) {
        return [
            'platform' => 'facebook',
            'name' => 'Facebook',
            'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
            'embed_url' => 'https://www.facebook.com/plugins/video.php?href=' . urlencode($url) . '&show_text=0',
            'watch_url' => $url,
            'aspect_ratio' => '56.25%'
        ];
    }

    return null;
}

