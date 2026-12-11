<?php
require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query("SELECT id, slug, title, description, ingredients, steps FROM recipes");
$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
file_put_contents(__DIR__ . '/scratch_recipes.json', json_encode($recipes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Exported " . count($recipes) . " recipes.\n";
