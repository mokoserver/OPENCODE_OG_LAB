<?php

declare(strict_types=1);

/**
 * Базовые хелперы сайта: чтение JSON, экранирование, даты.
 */

const APP_ROOT = __DIR__ . '/../..';

function app_path(string $path = ''): string
{
    return APP_ROOT . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

/**
 * URL ассета с версией по времени изменения файла.
 * Сбрасывает кеш браузера после каждой выгрузки.
 */
function asset_url(string $path): string
{
    $path = '/' . ltrim($path, '/');
    $publicRoot = defined('PUBLIC_ROOT') ? PUBLIC_ROOT : app_path('site');
    $file = $publicRoot . $path;
    $version = is_file($file) ? filemtime($file) : time();

    return $path . '?v=' . $version;
}

/**
 * Читает JSON-файл из data/ и возвращает массив.
 * Отсутствующий или битый файл даёт пустой массив — сайт не падает.
 */
function data_load(string $name): array
{
    $file = app_path("data/{$name}.json");
    if (!is_file($file)) {
        return [];
    }

    $raw = file_get_contents($file);
    if ($raw === false) {
        return [];
    }

    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

/** Экранирование для HTML. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/*
 * UTF-8-операции с фолбэком на случай, если на хостинге нет mbstring.
 * Сайт должен работать на любом PHP 8 без расширений.
 */

function u_len(string $text): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($text, 'UTF-8');
    }

    return count(preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: []);
}

function u_substr(string $text, int $start, ?int $length = null): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($text, $start, $length, 'UTF-8');
    }

    $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $slice = $length === null
        ? array_slice($chars, $start)
        : array_slice($chars, $start, $length);

    return implode('', $slice);
}

function u_strrpos(string $text, string $needle): int|false
{
    if (function_exists('mb_strrpos')) {
        return mb_strrpos($text, $needle, 0, 'UTF-8');
    }

    $position = strrpos($text, $needle);
    return $position === false ? false : u_len(substr($text, 0, $position));
}

function u_upper(string $text): string
{
    if (function_exists('mb_strtoupper')) {
        return mb_strtoupper($text, 'UTF-8');
    }

    $map = [
        'а' => 'А', 'б' => 'Б', 'в' => 'В', 'г' => 'Г', 'д' => 'Д', 'е' => 'Е',
        'ё' => 'Ё', 'ж' => 'Ж', 'з' => 'З', 'и' => 'И', 'й' => 'Й', 'к' => 'К',
        'л' => 'Л', 'м' => 'М', 'н' => 'Н', 'о' => 'О', 'п' => 'П', 'р' => 'Р',
        'с' => 'С', 'т' => 'Т', 'у' => 'У', 'ф' => 'Ф', 'х' => 'Х', 'ц' => 'Ц',
        'ч' => 'Ч', 'ш' => 'Ш', 'щ' => 'Щ', 'ъ' => 'Ъ', 'ы' => 'Ы', 'ь' => 'Ь',
        'э' => 'Э', 'ю' => 'Ю', 'я' => 'Я',
    ];

    return strtr($text, $map);
}

/** Русская дата: «8 октября 2026». */
function ru_date(?string $iso): string
{
    if ($iso === null || $iso === '') {
        return '';
    }

    $timestamp = strtotime($iso);
    if ($timestamp === false) {
        return '';
    }

    $months = [
        1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
        5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
        9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
    ];

    $day = (int) date('j', $timestamp);
    $month = $months[(int) date('n', $timestamp)];
    $year = date('Y', $timestamp);

    return "{$day} {$month} {$year}";
}

/** Обрезка текста по границе слова. */
function short_text(string $text, int $limit = 280): string
{
    $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    if (u_len($text) <= $limit) {
        return $text;
    }

    $cut = u_substr($text, 0, $limit);
    $space = u_strrpos($cut, ' ');
    if ($space !== false && $space > 0) {
        $cut = u_substr($cut, 0, $space);
    }

    return rtrim($cut, " \t\n\r\0\x0B.,;:!?—-") . '…';
}

/** Русское склонение: plural_ru(5, ['пост', 'поста', 'постов']). */
function plural_ru(int $number, array $forms): string
{
    $n = abs($number) % 100;
    $n1 = $n % 10;

    if ($n > 10 && $n < 20) {
        return $forms[2];
    }
    if ($n1 > 1 && $n1 < 5) {
        return $forms[1];
    }
    if ($n1 === 1) {
        return $forms[0];
    }
    return $forms[2];
}

/** Путь к аватару, если файл реально существует. */
function avatar_path(?string $avatar): ?string
{
    if ($avatar === null || $avatar === '') {
        return null;
    }

    $relative = '/' . ltrim($avatar, '/');
    $publicRoot = defined('PUBLIC_ROOT') ? PUBLIC_ROOT : app_path('site');

    return is_file($publicRoot . $relative) ? $relative : null;
}

/** Инициалы для заглушки аватара. */
function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $letters = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $letters .= u_upper(u_substr($part, 0, 1));
    }
    return $letters !== '' ? $letters : 'ОГ';
}

/** Видимые ссылки из links.json. */
function visible_links(array $links): array
{
    return array_values(array_filter(
        $links['items'] ?? [],
        static fn (array $item): bool => empty($item['hidden'])
    ));
}

/**
 * Фирменная иконка соцсети (сплошной силуэт).
 * Telegram — белый самолёт на синей подложке, YouTube — белая рамка с треугольником на красной.
 */
function social_icon(string $network): string
{
    return match ($network) {
        'telegram' => '<svg viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true" focusable="false"><path d="M21.9 3.4c.3-1-.7-1.9-1.6-1.5L2.5 9.2c-1 .4-.9 1.9.1 2.2l4.5 1.4 1.7 5.3c.3.9 1.4 1.2 2.1.6l2.4-2.3 4.2 3.1c.8.6 2 .1 2.2-.9l3-15.2Zm-13.5 9.4 9.8-7.6c.2-.1.4.1.3.3l-8.6 8.1-.4 3.3-1.1-4.1Z"/></svg>',
        'youtube' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2.6" y="5.2" width="18.8" height="13.6" rx="4"/><path d="M10.1 9.3v5.4L15.2 12l-5.1-2.7Z" fill="currentColor" stroke="none"/></svg>',
        'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M13.4 21v-7.2h2.4l.36-2.8H13.4V9.2c0-.81.23-1.37 1.4-1.37h1.5V5.35c-.26-.03-1.15-.11-2.19-.11-2.17 0-3.66 1.32-3.66 3.76v2H8v2.8h2.45V21h3Z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true" focusable="false"><rect x="3.2" y="3.2" width="17.6" height="17.6" rx="5"/><circle cx="12" cy="12" r="4.1"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/></svg>',
        default => '',
    };
}

/** Видео — Shorts? Судим по флагу синка, URL и длительности. */
function is_short_video(array $video): bool
{
    if (!empty($video['is_short'])) {
        return true;
    }

    $url = (string) ($video['url'] ?? '');
    if (str_contains($url, '/shorts/')) {
        return true;
    }

    $duration = (string) ($video['duration'] ?? '');
    if ($duration !== '' && preg_match('/^(?:(\d+):)?(\d{1,2}):(\d{2})$/', $duration, $m)) {
        $seconds = ((int) ($m[1] ?: 0) * 3600) + ((int) $m[2] * 60) + (int) $m[3];
        return $seconds > 0 && $seconds <= 60;
    }

    return false;
}

/** Только длинные видео — лента без Shorts. */
function long_videos(array $items): array
{
    return array_values(array_filter($items, static fn (array $v): bool => !is_short_video($v)));
}

/** Узлы schema.org для списка видео (SEO). */
function seo_video_list(array $videos, int $limit = 10, string $name = 'Видео'): array
{
    $items = [];
    foreach (array_slice($videos, 0, $limit) as $index => $video) {
        $node = [
            '@type' => 'VideoObject',
            'name' => $video['title'] ?? 'Без названия',
            'description' => short_text((string) ($video['description'] ?? ''), 200),
            'contentUrl' => $video['url'] ?? '',
            'thumbnailUrl' => [$video['thumbnail'] ?? ''],
        ];
        if (!empty($video['date'])) {
            $node['uploadDate'] = $video['date'];
        }
        $items[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => $node,
        ];
    }

    return [[
        '@type' => 'ItemList',
        'name' => $name,
        'itemListElement' => $items,
    ]];
}

/** Узлы schema.org для блога (SEO). */
function seo_blog(array $posts, string $authorName, int $limit = 10): array
{
    $items = [];
    foreach (array_slice($posts, 0, $limit) as $post) {
        $headline = short_text((string) ($post['text'] ?? ''), 90);
        if ($headline === '') {
            $headline = 'Фото и материалы из канала';
        }
        $node = [
            '@type' => 'BlogPosting',
            'headline' => $headline,
            'url' => $post['url'] ?? '',
            'author' => ['@type' => 'Person', 'name' => $authorName],
        ];
        if (!empty($post['date'])) {
            $node['datePublished'] = $post['date'];
        }
        $items[] = $node;
    }

    return [[
        '@type' => 'Blog',
        'name' => 'Блог — ' . $authorName,
        'url' => 'https://og-lab.ru/blog/',
        'blogPost' => $items,
    ]];
}
