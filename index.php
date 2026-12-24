<?php
require 'includes/init.php';
$pageTitle = 'Dashboard';
$page = 'index.php';
[$sort, $dir] = readSort();
$query = [];
$anchor = '#all-tasks';
$back = 'index.php?' . http_build_query(['sort' => $sort, 'dir' => $dir]);

$statuses = getStatuses();
$filters = ['q' => '', 'from' => '', 'to' => '', 'status' => 0, 'priority' => 0, 'category' => 0, 'tag' => 0, 'archived' => false];
$tasks = getTasks($filters);
$perStatus = countBy('status', $filters);
$total = array_sum($perStatus);
$done = $perStatus[$statuses[Status::COMPLETED]->getLabel()];
$rate = $total ? round(100 * $done / $total) : 0;
$sections = [
    'Overdue' => [array_filter($tasks, fn($t) => $t->isOverdue()), 'Nothing is overdue.'],
    'Due in the next 7 days' => [array_filter($tasks, fn($t) => $t->isUpcoming()), 'No deadlines in the next 7 days.'],
];
require 'includes/header.php';
?>
<section aria-labelledby="counts">
  <h2 id="counts">Tasks by status</h2>
  <ul class="tiles">
    <li><a href="tasks.php"><strong><?= $total ?></strong> all tasks</a></li>
<?php foreach ($statuses as $status): ?>
    <li><a href="tasks.php?status=<?= $status->getId() ?>"><strong><?= $perStatus[$status->getLabel()] ?></strong> <?= e($status->getLabel()) ?></a></li>
<?php endforeach; ?>
  </ul>
  <p class="progress-line">
    <label for="completion">Completion: <?= $done ?> of <?= $total ?> tasks, <?= $rate ?>%</label>
    <progress id="completion" max="100" value="<?= $rate ?>"><?= $rate ?>%</progress>
  </p>
</section>

<div class="columns">
<?php foreach ($sections as $title => [$list, $emptyText]): ?>
  <section>
    <h2><?= $title ?> (<?= count($list) ?>)</h2>
<?php if (!$list): ?>
    <p class="empty"><?= $emptyText ?></p>
<?php else: ?>
    <ul class="task-cards">
<?php foreach ($list as $task): ?>
      <li>
        <div>
          <a class="task-name" href="taskForm.php?code=<?= codeFor($task->getId()) ?>"><?= e($task->getName()) ?></a>
          <p class="meta<?= $task->isOverdue() ? ' late' : '' ?>">Due <?= $task->getDeadline() === date('Y-m-d') ? 'today' : formatDate($task->getDeadline()) ?></p>
          <p class="meta"><?= e($task->getPriority()->getLabel()) ?></p>
        </div>
<?php include 'includes/statusForm.php'; ?>
      </li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
  </section>
<?php endforeach; ?>
</div>

<h2 id="all-tasks" style="margin-top: 24px">All tasks (<?= $total ?>)</h2>
<?php if (!$total): ?>
<p class="empty">There are no tasks yet.</p>
<?php else: ?>
<?php $tasks = getTasks($filters, $sort, $dir); ?>
<?php require 'includes/taskTable.php'; ?>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
