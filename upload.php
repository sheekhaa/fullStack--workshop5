<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upload Portfolio</title>
    <link rel="stylesheet" type="text/css" href="index.css">
    <script>
        // JavaScript to show selected file name
        function updateFileName() {
            const fileInput = document.getElementById('portfolio');
            const fileNameDisplay = document.getElementById('file-name');
            
            if (fileInput.files.length > 0) {
                fileNameDisplay.textContent = fileInput.files[0].name;
            } else {
                fileNameDisplay.textContent = 'No file chosen';
            }
        }
    </script>
</head>
<body>
    <?php
        require "components/header.php";
        require "functions.php";

        $errors = [];
        $success = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Check if file was uploaded
                if (!isset($_FILES['portfolio']) || $_FILES['portfolio']['error'] === UPLOAD_ERR_NO_FILE) {
                    throw new Exception("Please select a file to upload");
                }
                
                // Check for upload errors
                if ($_FILES['portfolio']['error'] !== UPLOAD_ERR_OK) {
                    throw new Exception("File upload error: " . $_FILES['portfolio']['error']);
                }

                uploadPortfolioFile($_FILES['portfolio']);
                $success = "File uploaded successfully to uploads/ directory";

            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }
    ?>

    <div class="upload-content">
        <h1>Upload Portfolio File</h1>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $err): ?>
                    <p><?= htmlspecialchars($err) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success">
                <p><?= htmlspecialchars($success) ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" action="">
            <div class="upload-box">
                <div class="upload-file">
                    <input type="file" name="portfolio" id="portfolio" hidden onchange="updateFileName()">
                    <button type="button" onclick="document.getElementById('portfolio').click()">
                        Choose file
                    </button>
                    <p id="file-name">No file chosen</p>
                </div>
                <button type="submit">Upload</button>
            </div>

        </form>
    </div>

    <?php 
        include "components/footer.php";
    ?>
</body>
</html>