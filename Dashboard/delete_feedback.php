<?php
session_start();
include('db_connect.php');

if (isset($_GET['id'])) {
    $feedback_id = $_GET['id'];

    // Delete feedback from the database
    $delete_query = "DELETE FROM feedback WHERE feedback_id = $feedback_id";
    if ($conn->query($delete_query) === TRUE) {
        // Redirect back to feedback.php after successful deletion
        header("Location: feedback.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Feedback ID not specified.";
}
?>
