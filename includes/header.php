<?php
// Expects $pageTitle and $page (current file name)
$nav = ['index.php' => 'Dashboard', 'tasks.php' => 'Tasks', 'statistics.php' => 'Statistics'];
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | Task Manager</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip-link" href="#content">Skip to content</a>
<header class="site-header">
  <a class="brand" href="index.php">Task Manager</a>
  <nav aria-label="Main">
    <ul>
<?php foreach ($nav as $file => $label): ?>
      <li><a href="<?= $file ?>"<?= $file === $page ? ' aria-current="page"' : '' ?>><?= $label ?></a></li>
<?php endforeach; ?>
    </ul>
  </nav>
  <a class="button accent" href="taskForm.php?code=<?= codeFor(0) ?>">New task</a>
</header>
<main id="content">
<h1><?= e($pageTitle) ?></h1>
<?php if ($flash): ?>
<p class="flash <?= e($flash['kind']) ?>" role="status"><?= e($flash['message']) ?></p>
<?php endif; ?>
