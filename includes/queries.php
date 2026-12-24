<?php
// All SQL queries of the application. Values always go through prepared statements.

// Prepare and execute one query. Returns the rows of a SELECT, an empty array otherwise.
function runQuery(string $sql, array $params = []): array
{
    global $conn; // opened in db.php
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// ---------- lookup tables: arrays of objects, the key is the id ----------

function getPriorities(): array
{
    $items = [];
    foreach (runQuery('SELECT idPriority, label, isUrgent, importance FROM priority ORDER BY idPriority') as $r) {
        $items[$r['idPriority']] = new Priority($r['idPriority'], $r['label'], (bool) $r['isUrgent'], $r['importance']);
    }
    return $items;
}

function getStatuses(): array
{
    $items = [];
    // in the order of the work: not completed, in progress, completed, freezed
    foreach (runQuery('SELECT idStatus, status FROM status ORDER BY FIELD(idStatus, 1, 4, 2, 3)') as $r) {
        $items[$r['idStatus']] = new Status($r['idStatus'], $r['status']);
    }
    return $items;
}

function getTypes(): array
{
    $items = [];
    foreach (runQuery('SELECT idType, type FROM type ORDER BY idType') as $r) {
        $items[$r['idType']] = new Type($r['idType'], $r['type']);
    }
    return $items;
}

function getCategories(): array
{
    $items = [];
    foreach (runQuery('SELECT idCategory, category FROM category ORDER BY idCategory') as $r) {
        $items[$r['idCategory']] = new Category($r['idCategory'], $r['category']);
    }
    return $items;
}

// Only the tags used by at least one task
function getTags(): array
{
    $items = [];
    foreach (runQuery('SELECT DISTINCT g.idTag, g.tag FROM tag g JOIN task_tag tt ON tt.idTag = g.idTag ORDER BY g.tag') as $r) {
        $items[$r['idTag']] = new Tag($r['idTag'], $r['tag']);
    }
    return $items;
}

// ---------- reading tasks ----------

// SQL conditions on the table task (alias t) for the filters, and their values
function filterConditions(array $f): array
{
    $conditions = ['1 = 1'];
    $params = [];
    if (!$f['archived']) {
        $conditions[] = 't.archived = 0';
    }
    if ($f['q'] !== '') {
        $conditions[] = "CONCAT_WS(' ', t.task_name, t.description, t.place_of_action) LIKE ?";
        $params[] = '%' . addcslashes($f['q'], '\\%_') . '%'; // % and _ are ordinary characters here
    }
    foreach (['status' => 't.idStatus', 'priority' => 't.idPriority', 'category' => 't.idCategory'] as $name => $column) {
        if ($f[$name]) {
            $conditions[] = "$column = ?";
            $params[] = $f[$name];
        }
    }
    if ($f['tag']) {
        $conditions[] = 't.idTask IN (SELECT idTask FROM task_tag WHERE idTag = ?)';
        $params[] = $f['tag'];
    }
    if ($f['from'] !== '') {
        $conditions[] = 't.deadline >= ?';
        $params[] = $f['from'];
    }
    if ($f['to'] !== '') {
        $conditions[] = 't.deadline <= ?';
        $params[] = $f['to'];
    }
    return [implode(' AND ', $conditions), $params];
}

// Task objects for a condition, with their labels and tags. The key is the id.
function selectTasks(string $where, array $params, string $orderBy = 't.idTask'): array
{
    $rows = runQuery("SELECT t.idTask, t.task_name, t.description, t.place_of_action, t.deadline,
            DATE(t.created_at) AS created, DATE(t.completed_at) AS completed, t.archived,
            p.idPriority, p.label, p.isUrgent, p.importance,
            s.idStatus, s.status, y.idType, y.type, c.idCategory, c.category
        FROM task t
        JOIN priority p ON p.idPriority = t.idPriority
        JOIN status s ON s.idStatus = t.idStatus
        JOIN type y ON y.idType = t.idType
        LEFT JOIN category c ON c.idCategory = t.idCategory
        WHERE $where
        ORDER BY $orderBy", $params);

    $tags = [];
    foreach (runQuery("SELECT t.idTask, g.idTag, g.tag
        FROM task t
        JOIN task_tag tt ON tt.idTask = t.idTask
        JOIN tag g ON g.idTag = tt.idTag
        WHERE $where
        ORDER BY g.tag", $params) as $r) {
        $tags[$r['idTask']][] = new Tag($r['idTag'], $r['tag']);
    }

    $tasks = [];
    foreach ($rows as $r) {
        $tasks[$r['idTask']] = new Task(
            $r['idTask'],
            $r['task_name'],
            new Priority($r['idPriority'], $r['label'], (bool) $r['isUrgent'], $r['importance']),
            new Status($r['idStatus'], $r['status']),
            new Type($r['idType'], $r['type']),
            $r['idCategory'] ? new Category($r['idCategory'], $r['category']) : null,
            $r['deadline'],
            $r['place_of_action'],
            $r['description'],
            $tags[$r['idTask']] ?? [],
            $r['created'],
            $r['completed'],
            (bool) $r['archived']
        );
    }
    return $tasks;
}

function getTask(int $idTask): ?Task
{
    return selectTasks('t.idTask = ?', [$idTask])[$idTask] ?? null;
}

function getTasks(array $filters, string $sort = 'deadline', string $dir = 'asc'): array
{
    $dir = $dir === 'desc' ? 'DESC' : 'ASC';
    // Column names cannot be parameters, so they come from this list only.
    // Tasks without a deadline or a category are always last.
    $orderBy = match ($sort) {
        'name' => "t.task_name $dir",
        'priority' => "t.idPriority $dir",
        'category' => "c.category IS NULL, c.category $dir",
        'status' => "FIELD(t.idStatus, 1, 4, 2, 3) $dir",
        default => "t.deadline IS NULL, t.deadline $dir",
    };
    [$where, $params] = filterConditions($filters);
    return selectTasks($where, $params, "$orderBy, t.idTask");
}

// ---------- statistics ----------

// Number of tasks per status, priority or category: [label => number].
// LEFT JOIN keeps the labels without tasks, with 0.
function countBy(string $what, array $filters): array
{
    [$table, $id, $label, $orderBy] = match ($what) {
        'status' => ['status', 'idStatus', 'status', 'FIELD(l.idStatus, 1, 4, 2, 3)'],
        'priority' => ['priority', 'idPriority', 'label', 'l.idPriority'],
        'category' => ['category', 'idCategory', 'category', 'l.idCategory'],
    };
    [$where, $params] = filterConditions($filters);
    $rows = runQuery("SELECT l.$label AS label, COUNT(t.idTask) AS total
        FROM $table l
        LEFT JOIN task t ON t.$id = l.$id AND $where
        GROUP BY l.$id, l.$label
        ORDER BY $orderBy", $params);
    return array_column($rows, 'total', 'label');
}

// Created and completed tasks for each of the last six months
function monthlyCounts(array $filters): array
{
    $months = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("first day of -$i months"));
        $months[$month] = ['label' => date('M Y', strtotime("$month-01")), 'created' => 0, 'completed' => 0];
    }
    [$where, $params] = filterConditions($filters);
    foreach (['created', 'completed'] as $event) {
        $rows = runQuery("SELECT DATE_FORMAT(t.{$event}_at, '%Y-%m') AS month, COUNT(*) AS total
            FROM task t
            WHERE t.{$event}_at IS NOT NULL AND $where
            GROUP BY month", $params);
        foreach ($rows as $r) {
            if (isset($months[$r['month']])) $months[$r['month']][$event] = $r['total'];
        }
    }
    return array_values($months);
}

// ---------- changing tasks ----------

// completed_at follows the status. MySQL runs SET from left to right, so
// completed_at must come before idStatus: it still compares with the old status.
const SET_STATUS = 'completed_at = CASE WHEN ? <> 2 THEN NULL WHEN idStatus <> 2 THEN NOW() ELSE completed_at END,
    idStatus = ?'; // 2 = Status::COMPLETED

// Create (id 0) or change a task together with its tags. $v holds checked values.
function saveTask(int $idTask, array $v): void
{
    global $conn;
    $columns = [$v['name'], $v['description'], $v['place'], $v['deadline'], $v['priority'], $v['type'], $v['category']];

    $conn->begin_transaction(); // the task and its tags are saved together or not at all
    try {
        if ($idTask === 0) {
            runQuery('INSERT INTO task (task_name, description, place_of_action, deadline, idPriority, idType, idCategory, idStatus, completed_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, IF(? = 2, NOW(), NULL))', [...$columns, $v['status'], $v['status']]);
            $idTask = $conn->insert_id;
        } else {
            runQuery('UPDATE task SET task_name = ?, description = ?, place_of_action = ?, deadline = ?,
                idPriority = ?, idType = ?, idCategory = ?, ' . SET_STATUS . '
                WHERE idTask = ?', [...$columns, $v['status'], $v['status'], $idTask]);
            runQuery('DELETE FROM task_tag WHERE idTask = ?', [$idTask]);
        }
        foreach ($v['tags'] as $tag) {
            // Upper and lower case are equal for MySQL here: "Quick" finds "quick"
            $idTag = runQuery('SELECT idTag FROM tag WHERE tag = ?', [$tag])[0]['idTag'] ?? null;
            if ($idTag === null) {
                runQuery('INSERT INTO tag (tag) VALUES (?)', [$tag]);
                $idTag = $conn->insert_id;
            }
            // IGNORE: the same tag written twice is saved once
            runQuery('INSERT IGNORE INTO task_tag (idTask, idTag) VALUES (?, ?)', [$idTask, $idTag]);
        }
        $conn->commit();
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        throw $e;
    }
}

function updateStatus(int $idTask, int $idStatus): void
{
    runQuery('UPDATE task SET ' . SET_STATUS . ' WHERE idTask = ?', [$idStatus, $idStatus, $idTask]);
}

function setArchived(int $idTask, bool $archived): void
{
    runQuery('UPDATE task SET archived = ? WHERE idTask = ?', [(int) $archived, $idTask]);
}

// The rows of task_tag are deleted by ON DELETE CASCADE
function deleteTask(int $idTask): void
{
    runQuery('DELETE FROM task WHERE idTask = ?', [$idTask]);
}
