<?php
/** @var array $site */
/** @var array $profile */

$pageTitle = $pageTitle ?? ($site['title'] ?? 'Олег Герман');
$pageDescription = $pageDescription ?? ($site['description'] ?? '');
$active = $active ?? '/';
$lang = $site['lang'] ?? 'ru';
$avatar = avatar_path($profile['avatar'] ?? null);
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <?php if (!empty($site['url'])): ?>
    <link rel="canonical" href="<?= e(rtrim($site['url'], '/') . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#0d1117">
    <meta property="og:image" content="https://og-lab.ru/assets/img/logo-512.png">
    <link rel="icon" href="<?= e(asset_url('/assets/img/favicon.png')) ?>" type="image/png" sizes="64x64">
    <link rel="apple-touch-icon" href="<?= e(asset_url('/assets/img/apple-touch-icon.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('/assets/css/style.css')) ?>">
    <?php foreach (($extraCss ?? []) as $cssHref): ?>
    <link rel="stylesheet" href="<?= e(asset_url($cssHref)) ?>">
    <?php endforeach; ?>
</head>
<body>
<a class="skip-link" href="#main">Перейти к содержимому</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/" aria-label="На главную">
            <span class="brand-mark" aria-hidden="true">
                <img src="/assets/img/logo-96.png" alt="" width="42" height="42">
            </span>
            <span class="brand-text">
                <span class="brand-name"><?= e($profile['name'] ?? 'Олег Герман') ?></span>
                <span class="brand-role"><?= e($profile['role'] ?? '') ?> · @engeneer_13</span>
            </span>
        </a>

        <nav class="nav" aria-label="Основная навигация">
            <?php foreach ($site['nav'] ?? [] as $item): ?>
                <?php $isActive = ($item['href'] ?? '') === $active; ?>
                <a class="nav-link<?= $isActive ? ' is-active' : '' ?>" href="<?= e($item['href'] ?? '/') ?>">
                    <?= e($item['title'] ?? '') ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="header-socials" aria-label="Соцсети">
            <?php foreach (visible_links($links ?? []) as $link): ?>
                <?php if (!in_array($link['accent'] ?? '', ['telegram', 'youtube'], true)): continue; endif; ?>
                <?php
                $socialLabel = match ($link['id'] ?? '') {
                    'telegram' => 'Канал',
                    'telegram-group' => 'Группа',
                    'youtube' => 'YouTube',
                    default => '',
                };
                ?>
                <a
                    class="header-social badge-<?= e($link['accent'] ?? 'default') ?><?= $socialLabel !== '' ? ' header-social--labeled' : '' ?>"
                    href="<?= e($link['url'] ?? '#') ?>"
                    target="_blank"
                    rel="noopener"
                    title="<?= e($link['title'] ?? '') ?>"
                    aria-label="<?= e($link['title'] ?? '') ?>"
                >
                    <?= social_icon($link['accent'] ?? '') ?>
                    <?php if ($socialLabel !== ''): ?>
                        <span class="header-social-label"><?= e($socialLabel) ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</header>

<main id="main">
