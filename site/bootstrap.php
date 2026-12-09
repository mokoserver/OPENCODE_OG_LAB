<?php

declare(strict_types=1);

/**
 * Точка входа для страниц сайта.
 *
 * Локально структура такая: site/ и src/ — соседи.
 * На хостинге src/ лежит внутри docroot рядом с index.php.
 * Здесь выбираем существующий вариант и запоминаем путь.
 */

$srcRoot = __DIR__ . '/../src';
if (!is_dir($srcRoot)) {
    $srcRoot = __DIR__ . '/src';
}

if (!is_dir($srcRoot)) {
    http_response_code(500);
    exit('Не найдена папка src. Проверьте структуру выгрузки.');
}

define('SRC_ROOT', $srcRoot);

// Корень публичных файлов: локально — site/, на хостинге — docroot.
define('PUBLIC_ROOT', __DIR__);

require SRC_ROOT . '/lib/data.php';
