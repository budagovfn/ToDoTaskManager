<?php
require 'includes/init.php';
$pageTitle = 'Statistics';
$page = 'statistics.php';

$filters = readFilters();
$filters['archived'] = true; // archived tasks still count in reports
$perStatus = countBy('status', $filters);
$total = array_sum($perStatus);
$done = $perStatus[getStatuses()[Status::COMPLETED]->getLabel()];
$charts = [
    'status' => ['Tasks by status', $perStatus],
    'priority' => ['Tasks by priority', countBy('priority', $filters)],
    'category' => ['Tasks by category', countBy('category', $filters)],
];
$months = monthlyCounts($filters);
// Data for Chart.js, prepared by PHP
$json = json_encode([
    'bars' => array_map(fn($c) => ['labels' => array_keys($c[1]), 'values' => array_values($c[1])], $charts),
    'months' => $months,
], JSON_HEX_TAG | JSON_HEX_AMP);
require 'includes/header.php';
?>
<form class="filters" method="get" action="statistics.php">
<?php require 'includes/filterFields.php'; ?>
  <div class="form-actions"><button>Apply</button><a href="statistics.php">Reset</a></div>
</form>

<?php if (!$total): ?>
<p class="empty">No task matches these filters. <a href="statistics.php">Show all statistics</a></p>
<?php else: ?>
<p><?= $done ?> of <?= $total ?> tasks completed (<?= round(100 * $done / $total) ?>%), archived tasks included.</p>
<div class="columns">
<?php foreach ($charts as $key => [$title, $counts]): ?>
  <section>
    <h2><?= $title ?></h2>
    <div class="chart"><canvas id="chart-<?= $key ?>" role="img" aria-label="<?= $title ?>. The numbers are in the table below."></canvas></div>
    <details><summary>Show as table</summary>
      <table class="data"><thead><tr><th scope="col"><?= ucfirst($key) ?></th><th scope="col">Tasks</th></tr></thead><tbody>
<?php foreach ($counts as $label => $n): ?>
        <tr><td><?= e($label) ?></td><td><?= $n ?></td></tr>
<?php endforeach; ?>
      </tbody></table>
    </details>
  </section>
<?php endforeach; ?>
  <section>
    <h2>Created and completed per month</h2>
    <div class="chart"><canvas id="chart-months" role="img" aria-label="Created and completed tasks per month. The numbers are in the table below."></canvas></div>
    <details><summary>Show as table</summary>
      <table class="data"><thead><tr><th scope="col">Month</th><th scope="col">Created</th><th scope="col">Completed</th></tr></thead><tbody>
<?php foreach ($months as $m): ?>
        <tr><td><?= $m['label'] ?></td><td><?= $m['created'] ?></td><td><?= $m['completed'] ?></td></tr>
<?php endforeach; ?>
      </tbody></table>
    </details>
  </section>
</div>
<script type="application/json" id="chart-data"><?= $json ?></script>
<script src="js/chart.umd.min.js"></script>
<script src="js/charts.js"></script>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
