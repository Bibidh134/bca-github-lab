<?php
session_start();
include('C:\wamp64\www\Note Project\Login and register\server.php');
include('db_connect.php');

// Check if the note ID is set
if (isset($_GET['id'])) {
    $note_id = $_GET['id'];

    // Fetch note details from the database
    $query = "SELECT * FROM note WHERE note_id = $note_id";
    $result = $conn->query($query);
    $note = $result->fetch_assoc();
} else {
    // Redirect to the note list if no note ID is provided
    header('Location: Note.php');
}

// Update note details in the database
if (isset($_POST['update_note'])) {
    $note_name = $_POST['note_name'];
    $note_type = $_POST['note_type'];
    $description = $_POST['description'];
    $file_path = $_POST['file_path'];

    // Handle the picture file upload
    if (isset($_FILES['picture']['name']) && $_FILES['picture']['name'] != '') {
        $picture = $_FILES['picture']['name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($picture);

        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES['picture']['tmp_name'], $target_file)) {
            // Update the picture file path in the database
            $picture_path = $target_file;
        } else {
            echo "Error uploading file.";
        }
    } else {
        // Keep the existing picture if no new picture is uploaded
        $picture_path = $note['Picture'];
    }

    $update_query = "UPDATE note SET note_name = '$note_name', note_type = '$note_type', Description = '$description', Picture = '$picture_path', File_path = '$file_path' WHERE note_id = $note_id";

    if ($conn->query($update_query) === TRUE) {
        // Redirect to the note list after updating
        header('Location: Note.php');
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Note</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Note</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="note_name" class="form-label">Note Name</label>
                <input type="text" class="form-control" id="note_name" name="note_name" value="<?php echo $note['note_name']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="note_type" class="form-label">Note Type</label>
                <input type="text" class="form-control" id="note_type" name="note_type" value="<?php echo $note['note_type']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required><?php echo isset($note['Description']) ? $note['Description'] : ''; ?></textarea>
            </div>
            <div class="mb-3">
                <label for="picture" class="form-label">Picture File</label>
                <input type="file" class="form-control" id="picture" name="picture">
                <img src="<?php echo isset($note['Picture']) ? $note['Picture'] : ''; ?>" alt="Current Picture" style="max-width: 100px; margin-top: 10px;">
            </div>
            <div class="mb-3">
                <label for="file_path" class="form-label">File Path</label>
                <input type="text" class="form-control" id="file_path" name="file_path" value="<?php echo isset($note['File_path']) ? $note['File_path'] : ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary" name="update_note">Update Note</button>
        </form>
    </div>
</body>
</html>
