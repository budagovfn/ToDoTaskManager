<?php
session_start();
date_default_timezone_set('Asia/Baku');

require_once __DIR__ . '/../classes/entities.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/queries.php';

function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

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

function idFromCode($code): ?int
{
    return is_string($code) ? ($_SESSION['code'][$code] ?? null) : null;
}

function setFlash(string $message, string $kind = 'info'): void
{
    $_SESSION['flash'] = ['message' => $message, 'kind' => $kind];
}

function formatDate(?string $date): string
{
    return $date ? date('d M Y', strtotime($date)) : '—';
}

function getParam(string $name): string
{
    return isset($_GET[$name]) && is_string($_GET[$name]) ? trim($_GET[$name]) : '';
}

function isDate(string $text): bool
{
    $date = DateTime::createFromFormat('Y-m-d', $text);
    return $date && $date->format('Y-m-d') === $text;
}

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

const TASK_COLUMNS = ['name' => 'Task', 'deadline' => 'Deadline', 'priority' => 'Priority', 'category' => 'Category', 'status' => 'Status'];

function readSort(): array
{
    $sort = array_key_exists(getParam('sort'), TASK_COLUMNS) ? getParam('sort') : 'deadline';
    return [$sort, getParam('dir') === 'desc' ? 'desc' : 'asc'];
}

function writeOptions(array $items, ?int $selected = null): void
{
    foreach ($items as $item) {
        $sel = $item->getId() === $selected ? ' selected' : '';
        echo "<option value=\"{$item->getId()}\"$sel>" . e($item->getLabel()) . "</option>\n";
    }
}
