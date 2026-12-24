<?php
// Receives every form that changes tasks: save, status, archive, restore, delete.
require 'includes/init.php';

// Text value of a form field, '' if absent or not a string
function postText(string $name): string
{
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
}

// Read the task form. Returns [values, errors]; optional empty fields become null.
function readTaskForm(): array
{
    $v = [
        'name' => preg_replace('/\s+/', ' ', postText('name')), // one line
        'deadline' => postText('deadline') ?: null,
        'priority' => (int) postText('priority'),
        'type' => (int) postText('type'),
        'category' => (int) postText('category') ?: null,
        'status' => (int) postText('status') ?: Status::NOT_COMPLETED,
        'place' => preg_replace('/\s+/', ' ', postText('place')) ?: null,
        'description' => postText('description') ?: null,
        'tags' => [],
    ];
    foreach (explode(',', postText('tags')) as $tag) {
        $tag = preg_replace('/\s+/', ' ', trim($tag));
        if ($tag !== '') $v['tags'][] = $tag;
    }

    $errors = [];
    foreach ($_POST as $text) {
        if (!is_string($text) || !mb_check_encoding($text, 'UTF-8')) $errors['text'] = 'The form contains unreadable text.';
    }
    if ($v['name'] === '') $errors[] = 'Please enter the task text.';
    if (mb_strlen($v['name']) > 150) $errors[] = 'The task text is longer than 150 characters.';
    if ($v['deadline'] !== null && !isDate($v['deadline'])) $errors[] = 'The deadline is not a valid date.';
    if (!isset(getPriorities()[$v['priority']])) $errors[] = 'Please select the priority.';
    if (!isset(getTypes()[$v['type']])) $errors[] = 'Please select the type of the task.';
    if ($v['category'] !== null && !isset(getCategories()[$v['category']])) $errors[] = 'This category does not exist.';
    if (!isset(getStatuses()[$v['status']])) $errors[] = 'This status does not exist.';
    if (mb_strlen($v['place'] ?? '') > 50) $errors[] = 'The place is longer than 50 characters.';
    if (strlen($v['description'] ?? '') > 65535) $errors[] = 'The description is too long.';
    foreach ($v['tags'] as $tag) {
        if (mb_strlen($tag) > 30) $errors[] = "The tag \"$tag\" is longer than 30 characters.";
    }
    return [$v, $errors];
}

$back = $_POST['back'] ?? 'tasks.php';
// Only return to our own pages
if (!is_string($back) || !preg_match('/^(index|tasks)\.php(\?[^\r\n]*)?$/', $back)) {
    $back = 'tasks.php';
}

$idTask = $_SERVER['REQUEST_METHOD'] === 'POST' ? idFromCode($_POST['code'] ?? null) : null;
$action = postText('action');

try {
    $task = $idTask ? getTask($idTask) : null;
    // Id 0 is a new task: it can only be saved
    if ($idTask === null || (!$task && !($idTask === 0 && $action === 'save'))) {
        setFlash('This task was not found. Please choose it from the list.', 'error');
    } elseif ($action === 'save') {
        [$values, $errors] = readTaskForm();
        if ($errors) {
            // Back to the form, with what was typed and the reasons
            $values['tags'] = implode(', ', $values['tags']);
            $_SESSION['rejected'] = ['idTask' => $idTask, 'values' => $values, 'errors' => $errors];
            $back = 'taskForm.php?code=' . codeFor($idTask);
        } else {
            saveTask($idTask, $values);
            setFlash($task ? 'The task was saved.' : 'The task was created.');
        }
    } elseif ($action === 'status' && isset(getStatuses()[(int) postText('status')])) {
        updateStatus($idTask, (int) postText('status'));
        setFlash('The status was saved.');
    } elseif ($action === 'archive' || $action === 'restore') {
        setArchived($idTask, $action === 'archive');
        setFlash($action === 'archive' ? 'The task was archived.' : 'The task was restored.');
    } elseif ($action === 'delete') {
        deleteTask($idTask);
        setFlash('The task was deleted.');
    } else {
        setFlash('Nothing was changed: unknown action.', 'error');
    }
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage()); // details for the developer only
    setFlash('The database could not save this change. Please try again.', 'error');
}
header("Location: $back");
exit();
