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
 * Иконка соцсети по полю accent. Возвращает безопасный inline-SVG.
 */
function social_icon(string $network): string
{
    return match ($network) {
        'telegram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7Z"/></svg>',
        'youtube' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10.2 9.4 4.8 2.6-4.8 2.6V9.4Z" fill="currentColor" stroke="none"/></svg>',
        default => '',
    };
}
