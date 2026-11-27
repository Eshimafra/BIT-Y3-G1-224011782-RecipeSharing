<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if (!isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        || !hash_equals((string) $_SESSION['csrf_token'], (string) $_POST['csrf_token'])) {
        http_response_code(403);
        exit('Invalid or expired form token.');
    }
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function base_url(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $base = rtrim(substr($script, 0, strrpos($script, '/') + 1), '/');
    $depth = substr_count(trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/'), '/');
    return '';
}

function recipe_image_url(array $recipe): string
{
    $title = strtolower((string) ($recipe['title'] ?? ''));
    $ingredients = strtolower((string) ($recipe['ingredients'] ?? ''));
    $text = $title . ' ' . $ingredients;

    if (str_contains($text, 'pasta') || str_contains($text, 'spaghetti')) {
        $photo = 'photo-1473093295043-cdd812d0e601';
    } elseif (str_contains($text, 'chicken') || str_contains($text, 'turkey')) {
        $photo = 'photo-1532550907401-a500c9a57435';
    } elseif (str_contains($text, 'curry') || str_contains($text, 'vegetable')) {
        $photo = 'photo-1603894584373-5ac82b2ae398';
    } elseif (str_contains($text, 'salad') || str_contains($text, 'garden')) {
        $photo = 'photo-1512621776951-a57141f2eefd';
    } elseif (str_contains($text, 'cake') || str_contains($text, 'dessert')) {
        $photo = 'photo-1578985545062-69928b1d9587';
    } elseif (str_contains($text, 'fish') || str_contains($text, 'seafood')) {
        $photo = 'photo-1467003909585-2f8a72700288';
    } elseif (str_contains($text, 'soup')) {
        $photo = 'photo-1547592180-85f173990554';
    } else {
        $photo = 'photo-1547592180-85f173990554';
    }

    return 'https://images.unsplash.com/' . $photo . '?auto=format&fit=crop&w=900&q=85';
}
