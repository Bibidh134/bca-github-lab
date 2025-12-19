<?php
include('db_connect.php');

if(isset($_GET['id'])) {
    // Sanitize and store the note ID
    $note_id = mysqli_real_escape_string($conn, $_GET['id']);

    $query = "DELETE FROM note WHERE Note_id = '$note_id'";

   
    if(mysqli_query($conn, $query)) {
        header("Location: note.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "No note ID provided.";
}
?>
