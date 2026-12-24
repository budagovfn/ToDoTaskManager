<?php
require 'includes/init.php';
$pageTitle = 'Tasks';
$page = 'tasks.php';

$filters = readFilters();
[$sort, $dir] = readSort();
$tasks = getTasks($filters, $sort, $dir);
$statuses = getStatuses();

$query = array_filter(array_merge($filters, ['archived' => $filters['archived'] ? '1' : '']));
$list = http_build_query($query + ['sort' => $sort, 'dir' => $dir]);
$back = "tasks.php?$list";
$anchor = '';
require 'includes/header.php';
?>
<form class="filters" method="get" action="tasks.php" role="search">
  <input type="hidden" name="sort" value="<?= $sort ?>">
  <input type="hidden" name="dir" value="<?= $dir ?>">
  <div class="field wide">
    <label for="q">Search</label>
    <input type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Name, description or place">
  </div>
<?php require 'includes/filterFields.php'; ?>
  <div class="field">
    <label for="tag">Tag</label>
    <select id="tag" name="tag"><option value="">All</option>
<?php writeOptions(getTags(), $filters['tag']); ?>
    </select>
  </div>
  <div class="check"><input type="checkbox" id="archived" name="archived" value="1"<?= $filters['archived'] ? ' checked' : '' ?>><label for="archived">Show archived</label></div>
  <div class="form-actions"><button>Apply</button><a href="tasks.php">Reset</a></div>
</form>

<p><?= count($tasks) ?> <?= count($tasks) === 1 ? 'task' : 'tasks' ?> found<?php if ($tasks): ?>. <a href="export.php?<?= e($list) ?>">Export CSV</a><?php endif; ?></p>
<?php if (!$tasks): ?>
<p class="empty">No task matches these filters. <a href="tasks.php">Show all tasks</a></p>
<?php else: ?>
<?php require 'includes/taskTable.php'; ?>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
