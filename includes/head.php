<?php
require_once dirname(__DIR__) . '/config/app.php';

$resolvedTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' - Breaking News Universitas Islam Madura'
    : 'Breaking News Universitas Islam Madura - Portal Informasi Kampus';

$resolvedDescription = $pageDescription ?? 'Portal berita breaking news dan pusat informasi resmi kampus Universitas Islam Madura (UIM) Pamekasan.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($resolvedDescription) ?>">
    <title><?= e($resolvedTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/logo-breaking-uim.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>?v=<?= e((string) @filemtime(APP_ROOT . '/assets/css/app.css')) ?>">
</head>
<body class="bg-white text-gray-900 antialiased" data-base-url="<?= e(app_base_url()) ?>">
