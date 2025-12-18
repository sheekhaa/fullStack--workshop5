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
		$errors = [];
		$success = "";
		$name = $email = $skills = "";

		if($_SERVER['REQUEST_METHOD'] === 'POST'){
			try{
				$name = formatName($_POST['name'] ?? '');
				$email = $_POST['email'] ?? '';
				$skills = $_POST['skills'] ?? '';
						

			//validation
			if (empty($name)){
				throw new Exception("Name is required");
			}

                if (!validateEmail($email)) {
                    throw new Exception("Invalid email address");
                }
                
                if (empty($skills)){
                	throw new Exception("Skills are required");
                }
                	
                	//convert skills string to array
                	$skillsArray = cleanSkills($skills);  
                	$skillsString = implode(',', $skillsArray);

                	$data = $name . "|" . $email . "|" . $skillsString . PHP_EOL; 


                	//save to file
                saveStudent($name,$email, $skillsArray ){
                	throw new Exception("Failed to save data");
                }

                $success = "Student information saved successfully";
                $name = $email = $skills = ""; //clear form
		} catch(Exception $e){
			$errors [] = $e->getMessage();
		}
	}	
	?>	
	<div class="student-content">
		<h1>Add Student Info</h1>

		<?php if (!empty($errors)): ?>
        	<ul class="error">
            	<?php foreach ($errors as $err): ?>
                	<li><?= htmlspecialchars($err) ?></li>
            	<?php endforeach; ?>
        	</ul>
    	<?php endif; ?>   		

		<form method="POST" action="" class="student-info">
			<div class="student-details">
				<label>Name:</label>
				<input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>	
			</div>

			<div class="student-details">
				<label>Email:</label>
				<input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email)?>" required>
			</div>

			<div class="student-details">
				<label>Skills:</label>
				<textarea name="skills" required><?php echo htmlspecialchars($skills);?></textarea>
			</div>
			
				<button>Submit</button>	
				<?php if ($success): ?>
        	<p class="success"><?= htmlspecialchars($success) ?></p>
    	<?php endif; ?>

		</form>
	</div>

	<?php 
		include "components/footer.php";
	?>
</body>
</html>