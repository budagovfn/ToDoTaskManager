<?php
require 'includes/init.php';

function csvText(?string $text): string
{
    $text = $text ?? '';
    return preg_match('/^[=+\-@\t\r]/', $text) ? "'" . $text : $text;
}

[$sort, $dir] = readSort();
$tasks = getTasks(readFilters(), $sort, $dir);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="tasks-' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
$columns = ['Task', 'Description', 'Place', 'Deadline', 'Priority', 'Type', 'Category', 'Status', 'Tags', 'Created', 'Last modified', 'Completed', 'Archived'];
fputcsv($out, $columns, ',', '"', '');
foreach ($tasks as $task) {
    $row = [
        $task->getName(),
        $task->getDescription(),
        $task->getPlace(),
        $task->getDeadline(),
        $task->getPriority()->getLabel(),
        $task->getType()->getLabel(),
        $task->getCategory()?->getLabel(),
        $task->getStatus()->getLabel(),
        implode(', ', array_map(fn($tag) => $tag->getLabel(), $task->getTags())),
        $task->getCreatedAt(),
        $task->getUpdatedAt(),
        $task->getCompletedAt(),
        $task->isArchived() ? 'yes' : 'no',
    ];
    fputcsv($out, array_map('csvText', $row), ',', '"', '');
}
