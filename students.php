<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="index.css">
</head>
<body>
	<?php
		require "components/header.php";
		require "functions.php";
	?>
	<div class="students-contents">
    <h1>Student List</h1>

     <?php
    if (!file_exists("students.txt")) {
        echo "<p>No students found.</p>";
        exit;
    }

    $students = file("students.txt", FILE_IGNORE_NEW_LINES);

    foreach ($students as $student) {
        list($name, $email, $skills) = explode("|", $student);
        $skillsArray = explode(",", $skills);
        ?>
        <div class="students-card-wrapper">
        <div class="students-card ">
            <h3><?= htmlspecialchars($name) ?></h3>
            <p>Email: <?= htmlspecialchars($email) ?></p>
            <p>Skills:</p>
            <ul>
                <?php foreach ($skillsArray as $skill): ?>
                    <li><?= htmlspecialchars($skill) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
      <?php } ?>
  </div>
</div>
	

	<?php 
		include "components/footer.php";
	?>
</body>
</html>