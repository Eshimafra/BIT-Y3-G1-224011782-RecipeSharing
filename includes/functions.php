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
    return '';
}

function save_recipe_image(array $upload): string
{
    if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $message = match ($upload['error'] ?? UPLOAD_ERR_NO_FILE) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The image must be no larger than 5 MB.',
            UPLOAD_ERR_PARTIAL => 'The image upload was incomplete. Please try again.',
            UPLOAD_ERR_NO_FILE => 'Choose a recipe image to upload.',
            default => 'The image could not be uploaded. Please try again.',
        };
        throw new RuntimeException($message);
    }

    $temporaryPath = (string) ($upload['tmp_name'] ?? '');
    $fileSize = (int) ($upload['size'] ?? 0);
    if ($fileSize < 1 || $fileSize > 5 * 1024 * 1024 || !is_uploaded_file($temporaryPath)) {
        throw new RuntimeException('Choose a valid image file no larger than 5 MB.');
    }

    $imageInfo = getimagesize($temporaryPath);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if ($imageInfo === false || !isset($extensions[$mime])
        || $imageInfo[0] > 6000 || $imageInfo[1] > 6000) {
        throw new RuntimeException('Upload a valid JPEG, PNG or WebP image (maximum dimensions 6000 × 6000).');
    }

    $directory = dirname(__DIR__) . '/assets/uploads';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('The recipe image upload directory could not be created.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($temporaryPath, $directory . '/' . $filename)) {
        throw new RuntimeException('The recipe image could not be saved. Check folder permissions.');
    }

    return $filename;
}

function delete_recipe_image(?string $filename): void
{
    if ($filename === null || !preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $filename)) {
        return;
    }

    $path = dirname(__DIR__) . '/assets/uploads/' . $filename;
    if (is_file($path) && !unlink($path)) {
        error_log('Unable to remove recipe image: ' . $filename);
    }
}

function recipe_image_url(array $recipe): string
{
    $filename = (string) ($recipe['image_path'] ?? '');
    if (preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $filename)
        && is_file(dirname(__DIR__) . '/assets/uploads/' . $filename)) {
        return '/RecipeSharing/assets/uploads/' . rawurlencode($filename);
    }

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
