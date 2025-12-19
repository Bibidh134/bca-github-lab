<?php
session_start();
include('C:\wamp64\www\Note Project\Login and register\server.php');
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['note_name'], $_POST['note_type'], $_POST['description']) &&
        isset($_FILES['file'], $_FILES['picture'])) {

        // Retrieve form data
        $noteName = $_POST['note_name'];
        $noteType = $_POST['note_type'];
        $description = $_POST['description'];

        // Define upload directories
        $uploadDir = realpath(__DIR__ . "/uploads/") . "/";
        $uploadDirPictures = realpath(__DIR__ . "/uploads/pictures/") . "/";

        // Create directories if they don't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        if (!is_dir($uploadDirPictures)) {
            mkdir($uploadDirPictures, 0777, true);
        }

        // Handle file upload
        $fileName = basename($_FILES["file"]["name"]);
        $filePath = "uploads/" . $fileName; // Relative path for DB
        $fileType = pathinfo($filePath, PATHINFO_EXTENSION);

        // Handle picture upload
        $pictureName = basename($_FILES["picture"]["name"]);
        $picturePath = "uploads/pictures/" . $pictureName; // Relative path for DB
        $pictureFileType = pathinfo($picturePath, PATHINFO_EXTENSION);

        // Allowed file types
        $allowedTypes = array('pdf', 'doc', 'docx');
        $allowedPictureTypes = array('jpg', 'jpeg', 'png', 'gif');

        // Validate file types
        if (in_array($fileType, $allowedTypes) && in_array($pictureFileType, $allowedPictureTypes)) {
            // Move uploaded files
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $uploadDir . $fileName) &&
                move_uploaded_file($_FILES["picture"]["tmp_name"], $uploadDirPictures . $pictureName)) {

                // Insert note details into database
                $query = "INSERT INTO note (Note_name, Note_type, Description, File_path, Picture) 
                          VALUES ('$noteName', '$noteType', '$description', '$filePath', '$picturePath')";
                if ($conn->query($query) === TRUE) {
                    // Redirect to note list page after successful addition
                    header("Location: Note.php");
                    exit();
                } else {
                    echo "Error: " . $query . "<br>" . $conn->error;
                }
            } else {
                echo "Error uploading files. Check permissions and paths.<br>";
                echo "File Upload Error: " . $_FILES["file"]["error"] . "<br>";
                echo "Picture Upload Error: " . $_FILES["picture"]["error"];
            }
        } else {
            echo "Invalid file format.";
        }
    } else {
        echo "Form data or files are missing.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Note</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="styles.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        .btn-primary {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 10px 20px;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Add Note</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="note_name" class="form-label">Note Name</label>
                <input type="text" class="form-control" id="note_name" name="note_name" required>
            </div>
            <div class="mb-3">
                <label for="note_type" class="form-label">Note Type</label>
                <input type="text" class="form-control" id="note_type" name="note_type" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="file" class="form-label">Note File</label>
                <input type="file" class="form-control" id="file" name="file" required>
            </div>
            <div class="mb-3">
                <label for="picture" class="form-label">Picture</label>
                <input type="file" class="form-control" id="picture" name="picture" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Note</button>
        </form>
    </div>
</body>
</html>
