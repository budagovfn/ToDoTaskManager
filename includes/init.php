<?php
// First include of every page: session, classes, data, helper functions
session_start();
date_default_timezone_set('Asia/Baku');

require_once __DIR__ . '/../classes/entities.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/queries.php';

// Escape text before writing it into HTML (XSS protection)
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

// Random code sent to the browser instead of the task id (0 = new task)
function codeFor(int $idTask): string
{
    $_SESSION['code'] ??= [];
    $code = array_search($idTask, $_SESSION['code'], true);
    if ($code === false) {
        $code = 'c' . bin2hex(random_bytes(8));
        $_SESSION['code'][$code] = $idTask;
    }
    return $code;
}

// The task id behind a code, or null if the code is unknown
function idFromCode($code): ?int
{
    return is_string($code) ? ($_SESSION['code'][$code] ?? null) : null;
}

// Message shown once on the next page
function setFlash(string $message, string $kind = 'info'): void
{
    $_SESSION['flash'] = ['message' => $message, 'kind' => $kind];
}

function formatDate(?string $date): string
{
    return $date ? date('d M Y', strtotime($date)) : '—';
}

// Text value of a URL variable, '' if absent or not a string
function getParam(string $name): string
{
    return isset($_GET[$name]) && is_string($_GET[$name]) ? trim($_GET[$name]) : '';
}

// True for a real date written as Y-m-d
function isDate(string $text): bool
{
    $date = DateTime::createFromFormat('Y-m-d', $text);
    return $date && $date->format('Y-m-d') === $text;
}

// Filters shared by the task list and the statistics page
function readFilters(): array
{
    $filters = ['q' => getParam('q'), 'from' => getParam('from'), 'to' => getParam('to')];
    foreach (['from', 'to'] as $name) {
        if (!isDate($filters[$name])) $filters[$name] = '';
    }
    foreach (['status', 'priority', 'category', 'tag'] as $name) {
        $filters[$name] = (int) getParam($name);
    }
    $filters['archived'] = getParam('archived') === '1';
    return $filters;
}

// <option> list from an array of Lookup objects
function writeOptions(array $items, ?int $selected = null): void
{
    foreach ($items as $item) {
        $sel = $item->getId() === $selected ? ' selected' : '';
        echo "<option value=\"{$item->getId()}\"$sel>" . e($item->getLabel()) . "</option>\n";
    }
}
