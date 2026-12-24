<?php
require 'includes/init.php';

// The original form of webform.html, now sent to PHP.
// One form for creating (id 0) and editing, as in LC4
$idTask = idFromCode($_GET['code'] ?? null);
$task = $idTask ? getTask($idTask) : null;
if ($idTask === null || ($idTask > 0 && !$task)) {
    setFlash('This task was not found. Please choose it from the list.', 'error');
    header('Location: tasks.php');
    exit();
}

// What the fields show: the task, or the rejected input if taskAction.php found errors
$values = [
    'name' => $task?->getName(),
    'deadline' => $task?->getDeadline(),
    'priority' => $task?->getPriority()->getId(),
    'type' => $task?->getType()->getId(),
    'category' => $task?->getCategory()?->getId(),
    'status' => $task?->getStatus()->getId(),
    'place' => $task?->getPlace(),
    'description' => $task?->getDescription(),
    'tags' => implode(', ', array_map(fn($tag) => $tag->getLabel(), $task?->getTags() ?? [])),
];
$errors = [];
if (isset($_SESSION['rejected']) && $_SESSION['rejected']['idTask'] === $idTask) {
    $values = $_SESSION['rejected']['values'];
    $errors = $_SESSION['rejected']['errors'];
}
unset($_SESSION['rejected']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Task Manager</title>

<style>
  @media (max-width: 640px) {
    body {
      padding: 10px;
    }

    main {
      width: 100%;
      padding: 15px;
      border: none;
      border-radius: 0;
      box-shadow: none;
    }

    h1 {
      font-size: 1.4em;
      text-align: center;
    }

    p {
      font-size: 1.2em;
      text-align: center;
    }

    label {
      font-size: 0.9em;
    }

    textarea, input[type="date"], select {
      font-size: 0.9em;
      padding: 6px 8px;
    }

    button {
      font-size: 14px;
      padding: 8px 12px;
      width: 100%;
    }

    footer {
      font-size: 0.8em;
      padding: 8px;
    }
  }

  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    background-color: #f5f5f5;
    /*>background-image: url('./stars.jpeg')*/

  }

  main {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px;
    border: 2px solid #008080;
    border-radius: 8px;
    background-color: #fff;
    width: 90%;
    max-width: 600px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    gap: 15px;
  }

  form {
    display: flex;
    flex-direction: column;
    width: 100%;
    gap: 15px;
  }

  p {
    font-family: cursive;
    font-size: 1.5em;
  }

  label {
    font-weight: bold;
    color: #008080;
  }

  select {font-family: Arial; font-size: 1em;}
  label {font-family: Arial; font-size: 1em;}
  select {
    box-sizing: border-box;
    align-items: center;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    background-color: #f9f9f9;
    font-size: 14px;
    color: #008080;
    cursor: pointer;
  }

  textarea, input[type="date"], select {
    width: 100%;
    padding: 8px 10px;
    border: 2px solid #008080;
    border-radius: 6px;
    font-size: 14px;
    font-family: Arial, sans-serif;
    box-sizing: border-box;
    resize: none;
    background-color: #f9f9f9;
  }

  button {
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    background-color: #008080;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.2s;
  }

  button:hover {
    background-color: #006666;
  }

  footer {
    margin-top: 20px;
    padding: 10px;
    background-color: #008080;
    color: white;
    text-align: center;
    border-radius: 4px;
  }

</style>
</head>

<body>

<h1>Task assignment</h1>
<main>
<form action="taskAction.php" method="post">
<input type="hidden" name="code" value="<?= codeFor($idTask) ?>">
<input type="hidden" name="action" value="save">
<p>Please, enter the new task</p>
<?php foreach ($errors as $error): ?>
  <strong role="alert" style="color: #b00020"><?= e($error) ?></strong>
<?php endforeach; ?>
  <label class="champ1" for="name">Enter the task text</label><br>
  <textarea class="nameInput" id="name" name="name" maxlength="150" required placeholder="Type the name of the task"><?= e($values['name']) ?></textarea><br><br>

  <label class="champ1" for="deadline">Select the Deadline Date</label>
  <input type="date" id="deadline" name="deadline" value="<?= e($values['deadline']) ?>"><br>

  <label for="priority">Select the Priority</label>
  <select id="priority" name="priority" required>
    <option value="">[priority]</option>
<?php writeOptions(getPriorities(), $values['priority']); ?>
  </select>

  <label for="type">Select the type of the task</label>
  <select id="type" name="type" required>
    <option value="">[type]</option>
<?php writeOptions(getTypes(), $values['type']); ?>
      </select><br>

  <label for="category">Select the category of the task (optional)</label>
  <select id="category" name="category">
    <option value="">[category]</option>
<?php writeOptions(getCategories(), $values['category']); ?>
      </select><br>

  <label for="status">Select the status (not completed by default)</label>
  <select id="status" name="status">
    <option value="">[status]</option>
<?php writeOptions(getStatuses(), $values['status']); ?>

      </select><br>

<!-- PLACE -->
<label class="champ1" for="place">Enter the place of actoin (optional)</label>
<textarea class="placeInput" id="place" name="place" maxlength="50" placeholder="type the place"><?= e($values['place']) ?></textarea><br><br>

 <!-- DESCRIPTION -->
<label class="champ1" for="description">Enter the task description</label><br>
<textarea class="descriptionInput" id="description" name="description" placeholder="Type the description of the task"><?= e($values['description']) ?></textarea><br><br>
<!-- TAGS -->
<label class="champ1" for="tags">Enter the tags, separated by commas (optional)</label>
<textarea class="tagsInput" id="tags" name="tags" placeholder="quick, online"><?= e($values['tags']) ?></textarea><br><br>
<button>SUBMIT</button>
<button type="button" onclick="window.location.href='tasks.php'">VIEW ALL TASKS</button>
     <!-- as far as I remember we didn't learn it, but it is the fastest way to represent link  -->
</form>
</main>

<footer id="pageFooter">Farhad Nizami Budagov, 2025</footer>
<script>
  // secret easter egg found
  const footer = document.getElementById("pageFooter");

  footer.onclick = function () {
    document.body.style.backgroundImage = "url('./farhad.jpeg')";
    document.body.style.backgroundSize = "cover";
    document.body.style.backgroundRepeat = "no-repeat";
    document.body.style.backgroundPosition = "center";

    const mainBlock = document.querySelector("main");
    mainBlock.style.backgroundColor = "transparent";
    console.log('secret found!');
  }
</script>
</body>
</html>
