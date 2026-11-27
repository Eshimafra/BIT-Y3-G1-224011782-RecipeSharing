CREATE DATABASE IF NOT EXISTS recipe_sharing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE recipe_sharing;

DROP TABLE IF EXISTS favourites;
DROP TABLE IF EXISTS ratings;
DROP TABLE IF EXISTS recipes;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(191) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE recipes (
    recipe_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    ingredients TEXT NOT NULL,
    instructions TEXT NOT NULL,
    prep_time VARCHAR(50) NOT NULL,
    image_path VARCHAR(255) NULL,
    PRIMARY KEY (recipe_id),
    KEY idx_recipes_user (user_id),
    KEY idx_recipes_title (title),
    CONSTRAINT fk_recipes_user FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ratings (
    rating_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    recipe_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    stars TINYINT UNSIGNED NOT NULL,
    comment TEXT NULL,
    PRIMARY KEY (rating_id),
    UNIQUE KEY uq_recipe_user_rating (recipe_id, user_id),
    KEY idx_ratings_user (user_id),
    CONSTRAINT chk_rating_stars CHECK (stars BETWEEN 1 AND 5),
    CONSTRAINT fk_ratings_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(recipe_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ratings_user FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favourites (
    fav_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    recipe_id INT UNSIGNED NOT NULL,
    saved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (fav_id),
    UNIQUE KEY uq_user_recipe_favourite (user_id, recipe_id),
    KEY idx_favourites_recipe (recipe_id),
    CONSTRAINT fk_favourites_user FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_favourites_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(recipe_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (username, email, password_hash, role) VALUES
('Administrator', 'admin@recipes.local', '$2y$10$Vl4.h3dGIeOaQWjVSWdE0eBQnQnhXhG26hfPiPsoWx1nuxFjKwduS', 'admin'),
('Martha', 'martha@recipes.local', '$2y$10$Vl4.h3dGIeOaQWjVSWdE0eBQnQnhXhG26hfPiPsoWx1nuxFjKwduS', 'user'),
('Daniel', 'daniel@recipes.local', '$2y$10$Vl4.h3dGIeOaQWjVSWdE0eBQnQnhXhG26hfPiPsoWx1nuxFjKwduS', 'user');

INSERT INTO recipes (user_id, title, ingredients, instructions, prep_time) VALUES
(2, 'Creamy Garlic Chicken', "2 chicken breasts\n2 cloves garlic\n1 cup cream\nSalt and pepper", "Season the chicken.\nSear until golden.\nAdd garlic and cream.\nSimmer until cooked.", '35 minutes'),
(2, 'Fresh Garden Pasta', "200g pasta\nCherry tomatoes\nBasil\nOlive oil\nParmesan", "Cook pasta until al dente.\nToss with tomatoes and oil.\nAdd basil and parmesan.", '25 minutes'),
(3, 'Vegetable Curry', "Mixed vegetables\nCoconut milk\nCurry powder\nOnion\nRice", "Fry the onion and curry powder.\nAdd vegetables and coconut milk.\nSimmer and serve with rice.", '40 minutes');

INSERT INTO ratings (recipe_id, user_id, stars, comment) VALUES
(1, 3, 5, 'Rich, comforting and very easy to make!'),
(2, 3, 4, 'Fresh and delicious.'),
(3, 2, 5, 'Perfect for a family dinner.');

INSERT INTO favourites (user_id, recipe_id) VALUES (2, 3), (3, 1), (3, 2);
