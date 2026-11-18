<?php
require_once __DIR__ . '/../config/db.php';

echo "Checking database schema...\n";

// 1. Comments table: image column
try {
    $pdo->query("SELECT image FROM comments LIMIT 1");
    echo "✓ comments.image exists\n";
} catch (Exception $e) {
    $pdo->exec("ALTER TABLE comments ADD COLUMN image VARCHAR(255) DEFAULT NULL AFTER comment");
    echo "+ Added image column to comments\n";
}

// 2. Recipes table: nutrition columns
$nutrCols = [
    'calories' => 'INT UNSIGNED DEFAULT 0',
    'protein' => 'INT UNSIGNED DEFAULT 0',
    'carbs' => 'INT UNSIGNED DEFAULT 0',
    'fat' => 'INT UNSIGNED DEFAULT 0',
    'fiber' => 'INT UNSIGNED DEFAULT 0'
];

foreach ($nutrCols as $col => $type) {
    try {
        $pdo->query("SELECT $col FROM recipes LIMIT 1");
        echo "✓ recipes.$col exists\n";
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE recipes ADD COLUMN $col $type");
        echo "+ Added $col column to recipes\n";
    }
}

// 3. Shopping list table
$pdo->exec("
CREATE TABLE IF NOT EXISTS `shopping_list` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `ingredient` VARCHAR(255) NOT NULL,
    `recipe_id` INT UNSIGNED DEFAULT NULL,
    `is_checked` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");
echo "✓ shopping_list table ready\n";

// 4. Meal plans table
$pdo->exec("
CREATE TABLE IF NOT EXISTS `meal_plans` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `day_of_week` ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
    `meal_type` ENUM('breakfast','lunch','dinner') NOT NULL,
    `recipe_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_user_slot` (`user_id`, `day_of_week`, `meal_type`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`recipe_id`) REFERENCES `recipes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");
echo "✓ meal_plans table ready\n";

// Populate sample nutrition values for existing recipes if 0
$sampleNutrition = [
    'authentic-surti-gujarati-undhiyu' => ['calories' => 380, 'protein' => 12, 'carbs' => 48, 'fat' => 16, 'fiber' => 9],
    'crispy-gujarati-methi-thepla' => ['calories' => 160, 'protein' => 5, 'carbs' => 24, 'fat' => 6, 'fiber' => 4],
    'authentic-gujarati-khaman-dhokla' => ['calories' => 220, 'protein' => 8, 'carbs' => 38, 'fat' => 5, 'fiber' => 3],
    'kathiyawadi-ringna-no-oro' => ['calories' => 290, 'protein' => 7, 'carbs' => 32, 'fat' => 14, 'fiber' => 8],
    'traditional-gujarati-vaghareli-khichdi' => ['calories' => 310, 'protein' => 10, 'carbs' => 54, 'fat' => 7, 'fiber' => 6],
    'royal-kesar-pista-shrikhand' => ['calories' => 340, 'protein' => 9, 'carbs' => 42, 'fat' => 14, 'fiber' => 1],
    'spicy-khandvi-rolls' => ['calories' => 180, 'protein' => 7, 'carbs' => 26, 'fat' => 6, 'fiber' => 3],
    'crunchy-surti-locho' => ['calories' => 260, 'protein' => 9, 'carbs' => 36, 'fat' => 9, 'fiber' => 5],
    'chilled-masala-chaas' => ['calories' => 65, 'protein' => 3, 'carbs' => 6, 'fat' => 3, 'fiber' => 1],
    'gujarati-kadhi-sweet-sour' => ['calories' => 140, 'protein' => 5, 'carbs' => 18, 'fat' => 5, 'fiber' => 1],
    'crispy-fafda-with-besan-chutney' => ['calories' => 320, 'protein' => 8, 'carbs' => 38, 'fat' => 16, 'fiber' => 4],
    'warm-moong-dal-sheera' => ['calories' => 420, 'protein' => 8, 'carbs' => 56, 'fat' => 20, 'fiber' => 3],
];

foreach ($sampleNutrition as $slug => $nutr) {
    $stmt = $pdo->prepare("UPDATE recipes SET calories = ?, protein = ?, carbs = ?, fat = ?, fiber = ? WHERE slug = ?");
    $stmt->execute([$nutr['calories'], $nutr['protein'], $nutr['carbs'], $nutr['fat'], $nutr['fiber'], $slug]);
}
echo "✓ Nutrition data initialized\n";
echo "Database migration complete!\n";
