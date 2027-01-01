<?php
require_once dirname(__DIR__) . '/config/app.php';

$resolvedTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' — ' . $siteConfig['app_name'] . ' ' . $siteConfig['school_short']
    : $siteConfig['app_name'] . ' — ' . $siteConfig['school_name'];

$resolvedDescription = $pageDescription ?? $siteConfig['tagline'];
$resolvedBodyClass = $bodyClass ?? 'min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($resolvedDescription) ?>">
    <title><?= e($resolvedTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/logo-sekolah.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="<?= e($resolvedBodyClass) ?>" data-base-url="<?= e(app_base_url()) ?>">
