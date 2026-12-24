<?php /* Filter fields shared by tasks.php and statistics.php. Expects $filters. */ ?>
<?php foreach (['status' => getStatuses(), 'priority' => getPriorities(), 'category' => getCategories()] as $name => $items): ?>
  <div class="field">
    <label for="<?= $name ?>"><?= ucfirst($name) ?></label>
    <select id="<?= $name ?>" name="<?= $name ?>"><option value="">All</option>
<?php writeOptions($items, $filters[$name]); ?>
    </select>
  </div>
<?php endforeach; ?>
  <div class="field">
    <label for="from">Deadline from</label>
    <input type="date" id="from" name="from" value="<?= e($filters['from']) ?>">
  </div>
  <div class="field">
    <label for="to">Deadline to</label>
    <input type="date" id="to" name="to" value="<?= e($filters['to']) ?>">
  </div>
