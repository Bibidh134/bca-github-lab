<?php
include('db_connect.php');

// Check if the ID parameter is set in the URL
if(isset($_GET['id'])) {
    // Sanitize and store the student ID
    $student_id = mysqli_real_escape_string($conn, $_GET['id']);

    // SQL to delete student record
    $query = "DELETE FROM student WHERE student_id = '$student_id'";

    // Execute the query
    if(mysqli_query($conn, $query)) {
        // If deletion is successful, redirect back to student list page
        header("Location: Student.php");
        exit();
    } else {
        // If deletion fails, display an error message
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    // If no ID parameter is provided, display an error message
    echo "No student ID provided.";
}
?>
