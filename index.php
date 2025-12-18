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
	?>

	<div class="main-content">
		<p> Select an option below</p>
		<div class="btn-content">
			<a href="add_student.php" class="btn"> Add student Info</a>
			<a href="upload.php" class="btn"> Upload Portfolio File</a>
			<a href="students.php" class="btn"> View Students</a>
		</div>
	</div>

	<?php 
		include "components/footer.php";
	?>

</body>
</html>