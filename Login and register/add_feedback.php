<?php
session_start();
include('C:\wamp64\www\Note Project\Dashboard\db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input
    $note_id = $_POST['note_id'];
    $feedback = $_POST['feedback'];

    // Prepare SQL statement to insert feedback
    $insert_query = "INSERT INTO feedback (note_id, feedback_text) VALUES ('$note_id', '$feedback')";

    if ($conn->query($insert_query) === TRUE) {
        $_SESSION['success_message'] = "Feedback added successfully.";
    } else {
        $_SESSION['error_message'] = "Error: " . $insert_query . "<br>" . $conn->error;
    }

    // Redirect back to indexxxxx.php after submission
    header("Location: indexxxxx.php");
    exit();
}
?>
