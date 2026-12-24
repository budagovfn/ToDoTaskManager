<?php
require 'includes/init.php';
$pageTitle = 'Tasks';
$page = 'tasks.php';

$filters = readFilters();
$columns = ['name' => 'Task', 'deadline' => 'Deadline', 'priority' => 'Priority', 'category' => 'Category', 'status' => 'Status'];
$sort = array_key_exists(getParam('sort'), $columns) ? getParam('sort') : 'deadline';
$dir = getParam('dir') === 'desc' ? 'desc' : 'asc';
$tasks = getTasks($filters, $sort, $dir);
$statuses = getStatuses();

// Current filters as URL variables, without the empty ones
$query = array_filter(array_merge($filters, ['archived' => $filters['archived'] ? '1' : '']));
$back = 'tasks.php?' . http_build_query($query + ['sort' => $sort, 'dir' => $dir]);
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

<p><?= count($tasks) ?> <?= count($tasks) === 1 ? 'task' : 'tasks' ?> found</p>
<?php if (!$tasks): ?>
<p class="empty">No task matches these filters. <a href="tasks.php">Show all tasks</a></p>
<?php else: ?>
<table class="task-table">
  <thead>
    <tr>
<?php foreach ($columns as $key => $label):
    $active = $key === $sort;
    $next = $active && $dir === 'asc' ? 'desc' : 'asc'; ?>
      <th scope="col"<?= $active ? ' aria-sort="' . $dir . 'ending"' : '' ?>><a href="tasks.php?<?= e(http_build_query($query + ['sort' => $key, 'dir' => $next])) ?>"><?= $label ?><?= $active ? ($dir === 'asc' ? ' ▲' : ' ▼') : '' ?></a></th>
<?php endforeach; ?>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
<?php foreach ($tasks as $task): $code = codeFor($task->getId()); ?>
    <tr>
      <td data-label="Task">
        <a class="task-name" href="taskForm.php?code=<?= $code ?>"><?= e($task->getName()) ?></a>
<?php if ($task->isArchived()): ?>
        <span class="tag">archived</span>
<?php endif; ?>
<?php if ($task->getDescription()): ?>
        <p class="meta"><?= e($task->getDescription()) ?></p>
<?php endif; ?>
<?php if ($task->getTags()): ?>
        <p class="tags"><?php foreach ($task->getTags() as $tag): ?><span class="tag"><?= e($tag->getLabel()) ?></span> <?php endforeach; ?></p>
<?php endif; ?>
      </td>
      <td data-label="Deadline"><?= formatDate($task->getDeadline()) ?><?php if ($task->isOverdue()): ?> <span class="late">overdue</span><?php endif; ?></td>
      <td data-label="Priority"><?= e($task->getPriority()->getLabel()) ?></td>
      <td data-label="Category"><?= e($task->getCategory()?->getLabel() ?? '—') ?></td>
      <td data-label="Status">
<?php include 'includes/statusForm.php'; ?>
      </td>
      <td data-label="Actions">
        <form class="row-actions" action="taskAction.php" method="post">
          <input type="hidden" name="code" value="<?= $code ?>">
          <input type="hidden" name="back" value="<?= e($back) ?>">
          <a class="button small" href="taskForm.php?code=<?= $code ?>">Edit</a>
          <button class="small" name="action" value="<?= $task->isArchived() ? 'restore' : 'archive' ?>"><?= $task->isArchived() ? 'Restore' : 'Archive' ?></button>
          <button class="small danger" name="action" value="delete" data-confirm="Delete “<?= e($task->getName()) ?>”?">Delete</button>
        </form>
      </td>
    </tr>
<?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
