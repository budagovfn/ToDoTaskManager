<table class="task-table">
  <thead>
    <tr>
<?php foreach (TASK_COLUMNS as $key => $label):
    $active = $key === $sort;
    $next = $active && $dir === 'asc' ? 'desc' : 'asc'; ?>
      <th scope="col"<?= $active ? ' aria-sort="' . $dir . 'ending"' : '' ?>><a href="<?= $page ?>?<?= e(http_build_query($query + ['sort' => $key, 'dir' => $next]) . $anchor) ?>"><?= $label ?><?= $active ? ($dir === 'asc' ? ' ▲' : ' ▼') : '' ?></a></th>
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
