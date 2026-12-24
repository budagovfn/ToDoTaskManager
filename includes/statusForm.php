<?php /* Status selector of one task. Expects $task, $statuses and $back (page to return to). */ ?>
<form class="status-form" action="taskAction.php" method="post">
  <input type="hidden" name="code" value="<?= codeFor($task->getId()) ?>">
  <input type="hidden" name="action" value="status">
  <input type="hidden" name="back" value="<?= e($back) ?>">
  <select name="status" class="status-select status-<?= $task->getStatus()->getId() ?>" aria-label="Status of <?= e($task->getName()) ?>">
<?php writeOptions($statuses, $task->getStatus()->getId()); ?>
  </select>
  <button class="small">Save</button>
</form>
