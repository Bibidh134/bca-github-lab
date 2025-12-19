<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Define the directory where uploaded files will be stored
    $baseUploadDirectory = 'C:/wamp64/www/Note Project/Dashboard/uploads/';
    $pictureUploadDirectory = $baseUploadDirectory . "pictures/";
    $fileUploadDirectory = $baseUploadDirectory; // Corrected the file upload directory

    // Process the uploaded files
    $note_name = $_POST['note_name'];
    $note_type = $_POST['note_type'];
    $description = $_POST['description'];

    // Validate and process the uploaded picture
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
        $picture_name = basename($_FILES['picture']['name']);
        $picture_tmp = $_FILES['picture']['tmp_name'];
        $picture_path = $pictureUploadDirectory . $picture_name;

        // Validate picture file type
        $allowed_picture_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['picture']['type'], $allowed_picture_types)) {
            echo "Invalid picture file type.<br>";
            exit;
        }

        // Move uploaded picture file to the directory
        if (!move_uploaded_file($picture_tmp, $picture_path)) {
            echo "Failed to upload picture.<br>";
            exit;
        }
    } else {
        echo "Error uploading picture: " . $_FILES['picture']['error'] . "<br>";
        exit;
    }

    // Validate and process the uploaded note file
    if (isset($_FILES['note_file']) && $_FILES['note_file']['error'] === UPLOAD_ERR_OK) {
        $note_file_name = basename($_FILES['note_file']['name']);
        $note_file_tmp = $_FILES['note_file']['tmp_name'];
        $note_file_path = $fileUploadDirectory . $note_file_name;

        // Validate note file type
        $allowed_note_types = ['application/pdf', 'application/msword', 'text/plain'];
        if (!in_array($_FILES['note_file']['type'], $allowed_note_types)) {
            echo "Invalid note file type.<br>";
            exit;
        }

        // Move uploaded note file to the directory
        if (!move_uploaded_file($note_file_tmp, $note_file_path)) {
            echo "Failed to upload note file.<br>";
            exit;
        }
    } else {
        echo "Error uploading note file: " . $_FILES['note_file']['error'] . "<br>";
        exit;
    }

    // Store information about the uploaded note in session
    $_SESSION['pending_notes'][] = [
        'note_name' => $note_name,
        'note_type' => $note_type,
        'picture_path' => $picture_path,
        'note_file_path' => $note_file_path,
        'description' => $description
    ];

    // Redirect to self with a success message
    header("Location: " . htmlspecialchars($_SERVER['PHP_SELF']) . "?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Note</title>
    <link rel="stylesheet" href="/Note Project/Login and register/css/upload.css">
</head>
<body>
<div class="container">
    <h2>Upload Note</h2>
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div class="success-message">Note has been sent for approval!</div>
    <?php endif; ?>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
        <label for="note_name">Note Name:</label>
        <input type="text" id="note_name" name="note_name" required>
        
        <label for="note_type">Note Type:</label>
        <select id="note_type" name="note_type" required>
            <option value="" disabled selected>Select Note Type</option>
            <option>Programming</option>
            <option>Other</option>
            <!-- Add more options as needed -->
        </select>
        
        <label for="picture">Upload Picture:</label>
        <input type="file" id="picture" name="picture" accept="image/*" required>
        
        <label for="note_file">Upload File:</label>
        <input type="file" id="note_file" name="note_file" accept=".pdf, .docx, .txt" required>
        
        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="4" required></textarea>
        
        <input type="submit" value="Upload">
    </form>
    <a href="homepage.php" class="return-btn">Return</a>
</div>
</body>
</html>
