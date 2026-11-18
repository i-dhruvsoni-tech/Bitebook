-- ============================================
-- BitBook Recipe Website - Database Schema
-- ============================================
-- Import via phpMyAdmin or: mysql -u root -p < bitbook.sql
-- ============================================

CREATE DATABASE IF NOT EXISTS `bitbook` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bitbook`;

-- =====================
-- Table: users
-- =====================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `avatar` VARCHAR(255) DEFAULT 'default-avatar.png',
    `bio` TEXT,
    `role` ENUM('user','admin') NOT NULL DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `icon` VARCHAR(10) DEFAULT '🍽️',
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- Table: recipes
-- =====================
CREATE TABLE IF NOT EXISTS `recipes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `category_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `description` TEXT,
    `image` VARCHAR(255) DEFAULT 'default-recipe.jpg',
    `video_url` VARCHAR(500) DEFAULT NULL,
    `prep_time` INT UNSIGNED DEFAULT 0 COMMENT 'in minutes',
    `cook_time` INT UNSIGNED DEFAULT 0 COMMENT 'in minutes',
    `servings` INT UNSIGNED DEFAULT 4,
    `difficulty` ENUM('Easy','Medium','Hard') DEFAULT 'Medium',
    `ingredients` JSON,
    `steps` JSON,
    `tags` VARCHAR(500),
    `status` ENUM('pending','approved','rejected') DEFAULT 'approved',
    `views` INT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE,
    INDEX `idx_status` (`status`),
    INDEX `idx_category` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- Table: ratings
-- =====================
CREATE TABLE IF NOT EXISTS `ratings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `recipe_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_rating` (`recipe_id`, `user_id`),
    FOREIGN KEY (`recipe_id`) REFERENCES `recipes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- Table: comments
-- =====================
CREATE TABLE IF NOT EXISTS `comments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `recipe_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `comment` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`recipe_id`) REFERENCES `recipes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- Table: saved_recipes
-- =====================
CREATE TABLE IF NOT EXISTS `saved_recipes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `recipe_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_save` (`user_id`, `recipe_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`recipe_id`) REFERENCES `recipes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- Table: likes
-- =====================
CREATE TABLE IF NOT EXISTS `likes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `recipe_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_like` (`recipe_id`, `user_id`),
    FOREIGN KEY (`recipe_id`) REFERENCES `recipes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- SEED DATA
-- ============================================

-- Admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `bio`) VALUES
('Admin Chef', 'admin@bitbook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Head chef and administrator of BitBook.'),
('Sarah Johnson', 'sarah@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Home cook passionate about Italian cuisine.'),
('Marco Rossi', 'marco@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Professional chef from Rome, Italy.'),
('Priya Sharma', 'priya@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Spice enthusiast and Indian food expert.');

-- NOTE: The hashed password above is for "password" (Laravel default hash).
-- For production use password_hash('admin123', PASSWORD_DEFAULT) in PHP.
-- Use the included register page to create new accounts properly.

-- Categories
INSERT INTO `categories` (`name`, `slug`, `icon`, `description`) VALUES
('Italian', 'italian', '🍝', 'Classic Italian dishes from pasta to pizza and everything in between.'),
('Indian', 'indian', '🍛', 'Rich and aromatic Indian recipes full of spices and flavors.'),
('Desserts', 'desserts', '🍰', 'Sweet treats, cakes, cookies, and decadent desserts for every occasion.'),
('Chinese', 'chinese', '🥟', 'Authentic Chinese recipes from stir-fries to dumplings and soups.'),
('Mexican', 'mexican', '🌮', 'Vibrant Mexican cuisine with bold flavors and fresh ingredients.'),
('American', 'american', '🍔', 'Classic American comfort food, BBQ, and crowd-pleasing favorites.'),
('Healthy', 'healthy', '🥗', 'Nutritious and delicious recipes that are good for your body and soul.'),
('Breakfast', 'breakfast', '🥞', 'Start your day right with these amazing breakfast and brunch recipes.');

-- Sample Recipes
INSERT INTO `recipes` (`user_id`, `category_id`, `title`, `slug`, `description`, `image`, `prep_time`, `cook_time`, `servings`, `difficulty`, `ingredients`, `steps`, `tags`, `status`, `views`) VALUES

(2, 1, 'Classic Spaghetti Carbonara', 'classic-spaghetti-carbonara',
'A rich and creamy Roman pasta dish made with eggs, Pecorino Romano, guanciale, and black pepper. No cream required — the magic is in the technique!',
'https://images.unsplash.com/photo-1612874742237-6526221588e3?w=800',
15, 20, 4, 'Medium',
'["400g spaghetti", "200g guanciale or pancetta", "4 large eggs", "100g Pecorino Romano, grated", "50g Parmesan, grated", "2 cloves garlic", "Black pepper to taste", "Salt for pasta water"]',
'["Bring a large pot of salted water to boil and cook spaghetti al dente.", "Meanwhile, cook guanciale in a pan over medium heat until crispy. Remove from heat.", "Whisk together eggs, Pecorino, Parmesan, and generous black pepper in a bowl.", "Reserve 1 cup of pasta water before draining.", "Add hot pasta to the guanciale pan off heat. Add egg mixture, tossing quickly.", "Add pasta water gradually to achieve a creamy consistency. Serve immediately with extra cheese and pepper."]',
'pasta, italian, carbonara, eggs, cheese', 'approved', 342),

(3, 1, 'Margherita Pizza', 'margherita-pizza',
'The original Neapolitan pizza with San Marzano tomatoes, fresh mozzarella, and basil. Simple perfection from Naples.',
'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=800',
90, 15, 2, 'Medium',
'["500g 00 flour", "7g instant yeast", "300ml warm water", "10g salt", "2 tbsp olive oil", "400g San Marzano tomatoes, crushed", "250g fresh mozzarella", "Fresh basil leaves", "Extra virgin olive oil", "Sea salt"]',
'["Mix flour, yeast, salt, and water. Knead for 10 minutes until smooth. Rest for 1 hour.", "Preheat oven to maximum temperature (250°C/480°F) with a baking stone or sheet.", "Stretch dough into a 30cm circle on a floured surface.", "Spread crushed tomatoes leaving a 2cm border. Add torn mozzarella.", "Bake for 10-12 minutes until crust is golden and cheese is bubbly.", "Top with fresh basil and a drizzle of olive oil. Serve immediately."]',
'pizza, italian, vegetarian, mozzarella, basil', 'approved', 521),

(4, 2, 'Butter Chicken (Murgh Makhani)', 'butter-chicken-murgh-makhani',
'India''s most beloved curry — tender chicken in a velvety tomato-based sauce enriched with butter and cream. Restaurant quality at home!',
'https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?w=800',
30, 45, 4, 'Medium',
'["800g chicken thighs, cubed", "2 cups yogurt", "2 tsp garam masala", "1 tsp turmeric", "400g tomatoes, pureed", "100g butter", "1/2 cup heavy cream", "2 onions, chopped", "4 cloves garlic", "2 inch ginger", "2 tsp cumin", "1 tsp coriander", "Salt to taste", "Fresh cilantro"]',
'["Marinate chicken in yogurt, garam masala, turmeric, and salt for at least 2 hours.", "Grill or sear chicken until charred. Set aside.", "Sauté onions in butter until golden. Add garlic and ginger, cook 2 minutes.", "Add tomato puree and spices. Simmer 15 minutes until sauce thickens.", "Blend sauce until smooth. Return to pan with chicken.", "Stir in cream and simmer 10 minutes. Garnish with cilantro and serve with naan."]',
'indian, curry, chicken, butter, creamy', 'approved', 687),

(1, 3, 'Classic Tiramisu', 'classic-tiramisu',
'The iconic Italian dessert with layers of espresso-soaked ladyfingers and mascarpone cream. Elegantly simple yet utterly irresistible.',
'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=800',
30, 0, 8, 'Easy',
'["500g mascarpone cheese", "4 eggs, separated", "100g sugar", "300ml strong espresso, cooled", "3 tbsp coffee liqueur (Kahlúa)", "24 ladyfinger biscuits (savoiardi)", "Cocoa powder for dusting", "Dark chocolate shavings"]',
'["Beat egg yolks with sugar until pale and thick. Fold in mascarpone until smooth.", "Whisk egg whites to stiff peaks and gently fold into mascarpone mixture.", "Mix espresso with coffee liqueur in a shallow dish.", "Quickly dip ladyfingers in espresso mixture (don''t soak) and layer in dish.", "Spread half the mascarpone cream over ladyfingers. Add another layer.", "Finish with remaining cream. Refrigerate 4-6 hours or overnight.", "Dust generously with cocoa powder and chocolate shavings before serving."]',
'italian, dessert, tiramisu, coffee, mascarpone', 'approved', 445),

(2, 7, 'Avocado Power Bowl', 'avocado-power-bowl',
'A nutritious and vibrant grain bowl loaded with fresh vegetables, creamy avocado, and a zesty lemon tahini dressing.',
'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800',
20, 25, 2, 'Easy',
'["1 cup quinoa", "2 avocados, sliced", "200g cherry tomatoes", "1 cucumber, diced", "1 can chickpeas, roasted", "2 cups spinach", "2 tbsp tahini", "2 tbsp lemon juice", "1 clove garlic", "Olive oil", "Salt and pepper", "Seeds for topping"]',
'["Cook quinoa according to package instructions. Let cool slightly.", "Roast chickpeas with olive oil and paprika at 200°C for 25 minutes until crispy.", "Whisk together tahini, lemon juice, garlic, and 3 tbsp water for dressing.", "Arrange quinoa, spinach, avocado, tomatoes, and cucumber in bowls.", "Top with roasted chickpeas and drizzle generously with tahini dressing.", "Sprinkle with seeds and serve immediately."]',
'healthy, vegan, bowl, quinoa, avocado', 'approved', 298),

(3, 8, 'Fluffy Buttermilk Pancakes', 'fluffy-buttermilk-pancakes',
'The fluffiest, most golden pancakes you''ll ever make. The secret is buttermilk and a light hand when mixing.',
'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=800',
10, 20, 4, 'Easy',
'["2 cups all-purpose flour", "2 tbsp sugar", "2 tsp baking powder", "1 tsp baking soda", "1/2 tsp salt", "2 cups buttermilk", "2 eggs", "1/4 cup melted butter", "1 tsp vanilla extract", "Maple syrup and butter to serve"]',
'["Whisk together flour, sugar, baking powder, baking soda, and salt.", "In another bowl, whisk buttermilk, eggs, melted butter, and vanilla.", "Pour wet ingredients into dry and stir until just combined (lumps are okay!).", "Heat a griddle over medium heat. Brush with butter.", "Pour 1/4 cup batter per pancake. Cook until bubbles form and edges set, about 2-3 min.", "Flip and cook 1-2 minutes more until golden. Serve with maple syrup."]',
'breakfast, pancakes, fluffy, buttermilk', 'approved', 512),

(4, 4, 'Pork Dumplings (Jiaozi)', 'pork-dumplings-jiaozi',
'Handmade Chinese dumplings filled with juicy pork and cabbage, perfect for steaming, boiling, or pan-frying.',
'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=800',
60, 15, 6, 'Hard',
'["300g all-purpose flour", "150ml warm water", "400g ground pork", "200g napa cabbage, finely chopped", "3 green onions, minced", "2 tbsp soy sauce", "1 tbsp sesame oil", "1 tbsp ginger, grated", "2 cloves garlic, minced", "Salt and pepper"]',
'["Mix flour and water, knead into smooth dough. Rest 30 minutes covered.", "Salt cabbage, let sit 10 minutes, then squeeze out excess water.", "Combine pork, cabbage, green onions, soy sauce, sesame oil, ginger, garlic.", "Roll dough thin and cut into circles using a glass.", "Place filling in center, fold and pleat edges to seal.", "Steam for 10 minutes or boil for 6-8 minutes until cooked through.", "Serve with soy sauce, rice vinegar, and chili oil."]',
'chinese, dumplings, pork, steamed, handmade', 'approved', 378),

(1, 5, 'Street Tacos al Pastor', 'street-tacos-al-pastor',
'Authentic Mexican tacos al pastor with marinated pork, fresh pineapple, and traditional toppings. Street food heaven!',
'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=800',
240, 20, 6, 'Medium',
'["1kg pork shoulder, thinly sliced", "3 dried ancho chiles", "2 chipotle peppers in adobo", "1/2 pineapple", "4 cloves garlic", "1 tsp cumin", "1 tsp oregano", "3 tbsp apple cider vinegar", "Small corn tortillas", "Cilantro, diced onion, lime wedges"]',
'["Blend chiles, chipotle, garlic, spices, and vinegar into marinade.", "Marinate pork slices at least 4 hours (overnight preferred).", "Grill pork over high heat until caramelized and cooked through.", "Grill pineapple slices until caramelized.", "Warm corn tortillas on the grill or griddle.", "Build tacos: pork + pineapple chunks + onion + cilantro + lime squeeze."]',
'mexican, tacos, pork, street food, pineapple', 'approved', 423);

-- Sample Ratings
INSERT INTO `ratings` (`recipe_id`, `user_id`, `rating`) VALUES
(1, 3, 5), (1, 4, 4), (1, 1, 5),
(2, 2, 5), (2, 4, 5), (2, 1, 4),
(3, 2, 5), (3, 3, 5), (3, 1, 5),
(4, 2, 4), (4, 3, 5), (4, 4, 5),
(5, 1, 4), (5, 3, 5), (5, 4, 4),
(6, 3, 5), (6, 4, 5), (6, 1, 5),
(7, 2, 4), (7, 4, 4), (7, 1, 5),
(8, 2, 5), (8, 3, 4), (8, 4, 5);

-- Sample Comments
INSERT INTO `comments` (`recipe_id`, `user_id`, `comment`) VALUES
(1, 3, 'Made this last night and it was absolutely incredible! The technique tip about off-heat mixing is game-changing.'),
(1, 4, 'Authentic carbonara at home! My Italian grandmother would be proud.'),
(2, 2, 'Perfect pizza every time. I added fresh arugula after baking — highly recommend!'),
(3, 2, 'This butter chicken rivals any restaurant I''ve been to. The marinating time really makes a difference.'),
(3, 3, 'Incredible depth of flavor. I used coconut cream instead of heavy cream for a lighter version.'),
(4, 3, 'The tiramisu was a showstopper at my dinner party. Making it the day before is key!'),
(5, 1, 'Such a satisfying and healthy meal. I add some pickled red onion on top for extra zing.'),
(6, 4, 'These pancakes are life-changing. Never going back to regular pancakes!'),
(7, 1, 'The pleating technique took some practice but the result was worth it. Absolutely delicious!'),
(8, 2, 'Authentic flavors! The pineapple makes such a difference. Perfect for summer gatherings.');

-- Sample Likes
INSERT INTO `likes` (`recipe_id`, `user_id`) VALUES
(1, 2), (1, 3), (1, 4),
(2, 2), (2, 3), (2, 4), (2, 1),
(3, 1), (3, 2), (3, 3),
(4, 1), (4, 2), (4, 4),
(5, 1), (5, 3),
(6, 2), (6, 3), (6, 4), (6, 1),
(7, 1), (7, 2),
(8, 1), (8, 3), (8, 4);

-- Sample Saved Recipes
INSERT INTO `saved_recipes` (`user_id`, `recipe_id`) VALUES
(2, 3), (2, 4), (2, 6),
(3, 1), (3, 5), (3, 8),
(4, 2), (4, 4), (4, 7);
