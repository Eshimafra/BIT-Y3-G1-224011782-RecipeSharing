# FlavorShare - Online Recipe Sharing System

FlavorShare is a PHP/MySQL recipe-sharing application for XAMPP. It uses exactly four database tables:
`users`, `recipes`, `ratings`, and `favourites`.

## Setup

1. Place the project in `C:\xampp\htdocs\RecipeSharing`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database.sql`.
5. Open `http://localhost/RecipeSharing/`.

If you already imported the database before recipe image uploads were added, run
`database_upgrade_recipe_image.sql` once in phpMyAdmin. Uploaded recipe images are
stored in `assets/uploads/`; ensure the Apache/PHP process can write to that folder.

Database connection settings are in `config/database.php`:
- Host: `127.0.0.1`
- Port: `3306`
- Database: `recipe_sharing`
- Username: `root`
- Password: empty

Update these values if your XAMPP MySQL configuration differs.

## Sample accounts

The sample accounts all use password `Password123!`:

- Administrator: `admin@recipes.local`
- Normal user: `martha@recipes.local`
- Normal user: `daniel@recipes.local`
