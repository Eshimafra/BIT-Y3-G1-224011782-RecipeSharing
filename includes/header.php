<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/database.php';
}
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'FlavorShare';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | FlavorShare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="/RecipeSharing/assets/css/style.css">
</head>
<body data-open-modal="<?= e($openModal ?? '') ?>">
<?php require __DIR__ . '/navbar.php'; ?>
