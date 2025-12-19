<?php
session_start();
include('C:\wamp64\www\Note Project\Login and register\server.php');
include('C:\wamp64\www\Note Project\Dashboard\db_connect.php');

if (isset($_GET['note_name'])) {
    $note_name = $_GET['note_name'];

    if (isset($_SESSION['pending_notes'])) {
        foreach ($_SESSION['pending_notes'] as $index => $note) {
            if ($note['note_name'] == $note_name) {
                // Extract note details
                $note_name = $_SESSION['pending_notes'][$index]['note_name'];
                $note_type = $_SESSION['pending_notes'][$index]['note_type'];
                $description = $_SESSION['pending_notes'][$index]['description'];
                $picture_path = $_SESSION['pending_notes'][$index]['picture_path'];
                $note_file_path = $_SESSION['pending_notes'][$index]['note_file_path'];

                // Insert into the note table
                $query = "INSERT INTO note (note_name, note_type, Description, Picture, File_path) 
                          VALUES ('$note_name', '$note_type', '$description', '$picture_path', '$note_file_path')";
                
                if ($conn->query($query) === TRUE) {
                    // Remove the approved note from session
                    unset($_SESSION['pending_notes'][$index]);
                    $_SESSION['pending_notes'] = array_values($_SESSION['pending_notes']); // Reindex the array
                    header("Location: pending.php"); // Redirect to pending.php after successful insertion
                    exit;
                } else {
                    echo "Error: " . $query . "<br>" . $conn->error;
                }
            }
        }
    }
}

// If the note is not found or there was an error, redirect to pending.php
header("Location: pending.php");
exit;
?>
