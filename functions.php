
	<?php
		//remove extra spaces and capitalize words
		function formatName($name){
			$name = trim($name);
			return ucwords(strtolower($name));
		}
		//validate email
		function validateEmail($email){
			return filter_var($email, FILTER_VALIDATE_EMAIL);
		}
		//clean string string to array
		function cleanSkills ($string){
			$string = trim($string);
			$skillsArray = explode(',', $string);

			//remove extra spaces from each skill
			return array_map('trim', $skillsArray);
		}

		function saveStudent($name, $email, $skillsArray){
			$skillsString = implode(',', $skillsArray);
			$data = $name . "|" . $email . "|" . $skillsString .PHP_EOL;

			if(!file_put_contents("students.txt", $data, FILE_APPEND)){
				throw new Exception("Failed to save data");				
			}
		}

		function showMessage($message){
			echo '<div class = "message success">' .htmlspecialchars($message). '</div>';	
		}

		function errorMessage($message){
			echo '<div class="message error">' . htmlspecialchars($message) . '</div>';
		}

		function uploadPortfolioFile($file) {
    		$allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];

	    	if (!in_array($file['type'], $allowedTypes)) {
	        	throw new Exception("Invalid file type");
	    	}

	    	if ($file['size'] > 2 * 1024 * 1024) {
	        	throw new Exception("File size must be 2MB or less");
	    	}

	    	if (!is_dir("uploads")) {
	        	throw new Exception("Upload directory not found");
	    	}

		    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
		    $newName = "portfolio_" . time() . "." . $extension;

	    	if (!move_uploaded_file($file['tmp_name'], "uploads/" . $newName)) {
	        	throw new Exception("File upload failed");
	    	}

	    	return $newName;
		}
?>
