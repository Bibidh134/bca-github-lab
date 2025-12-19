<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['note_name'])) {
    $note_name = $_GET['note_name'];

    // Check if pending notes are stored in session
    if (isset($_SESSION['pending_notes']) && !empty($_SESSION['pending_notes'])) {
        foreach ($_SESSION['pending_notes'] as $index => $note) {
            if ($note['note_name'] == $note_name) {
                // Remove the note from session
                unset($_SESSION['pending_notes'][$index]);
                $_SESSION['pending_notes'] = array_values($_SESSION['pending_notes']); // Reindex the array

                // Redirect back to pending.php with success message or simply back
                header("Location: pending.php?decline=1");
                exit;
            }
        }
    }
}

// If note not found or error, redirect back to pending.php
header("Location: pending.php?decline_error=1");
exit;
?>
