<?php
session_start();
include('C:\wamp64\www\Note Project\Login and register\server.php');
include('C:\wamp64\www\Note Project\Dashboard\db_connect.php');

// Check if a comment was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment']) && isset($_POST['note_id'])) {
    $comment = $conn->real_escape_string($_POST['comment']);
    $note_id = intval($_POST['note_id']);
    
    // Insert the comment into the feedback table
    $query = "INSERT INTO feedback (note_id, feedback_text) VALUES ('$note_id', '$comment')";
    if (!$conn->query($query)) {
        echo "Error: " . $conn->error;
    }
}

// Fetch notes from the database
$notesQuery = "SELECT * FROM note";
$notesResult = $conn->query($notesQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User View - Note Harmony</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            background-color: #d4edda;
        }

        h2 {
            text-align: center;
            margin: 50px 0; /* Added margin for spacing */
        }

        .container {
            max-width: 1200px; /* Adjusted to accommodate two notes per row */
            margin: 0 auto;
            padding: 0 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px; /* Space between notes */
        }

        .note-card {
            flex: 1 1 calc(50% - 20px); /* Takes half the width minus the gap */
            border: 1px solid #ced4da;
            border-radius: 8px;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: flex-start;
            flex-direction: row;
            box-sizing: border-box;
        }

        .note-card img {
            max-width: 100px;
            max-height: 100px;
            width: auto;
            height: auto;
            border-radius: 5px;
            margin-right: 20px;
            object-fit: cover;
        }

        .note-card-content {
            flex: 1;
        }

        .note-card h3 {
            margin-top: 0;
            color: #343a40;
        }

        .note-card p {
            margin-bottom: 10px;
            color: #6c757d;
        }

        .note-card a {
            color: #007bff;
            text-decoration: none;
            display: inline-block;
            margin-top: 5px;
            margin-right: 10px;
        }

        .note-card a:hover {
            text-decoration: underline;
        }

        .btn-view, .btn-download {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-view {
            background-color: #007bff;
            color: white;
            margin-right: 5px;
        }

        .btn-view:hover {
            background-color: #0056b3;
        }

        .btn-download {
            background-color: #28a745;
            color: white;
        }

        .btn-download:hover {
            background-color: #218838;
        }

        /* Comment Box Styles */
        .comment-box {
            margin-top: 30px;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .comment-box h3 {
            margin-top: 0;
            color: #343a40;
        }

        .comment-box textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            resize: vertical;
            margin-bottom: 10px;
        }

        .comment-box input[type="submit"] {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .comment-box input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .comments-list {
            margin-top: 20px;
            padding: 10px;
            border-top: 1px solid #ced4da;
        }

        .comment {
            padding: 10px;
            border-bottom: 1px solid #ced4da;
            margin-bottom: 10px;
        }

        .comment:last-child {
            border-bottom: none;
        }

        .comment-text {
            color: #6c757d;
        }
    </style>
</head>
<body>
    <h2>Notes</h2>
    <div class="container">
        <?php
        while ($note = $notesResult->fetch_assoc()) {
            $picturePath = '/Note%20Project/Dashboard/uploads/pictures/' . (isset($note['Picture']) ? htmlspecialchars(basename($note['Picture'])) : '');
            $filePath = '/Note%20Project/Dashboard/uploads/' . (isset($note['File_path']) ? htmlspecialchars(basename($note['File_path'])) : '');
            
            // Fetch comments for this note
            $commentsQuery = "SELECT feedback_text FROM feedback WHERE note_id = " . intval($note['note_id']);
            $commentsResult = $conn->query($commentsQuery);
            
            echo "<div class='note-card'>";
            echo "<img src='" . $picturePath . "' alt='Note Picture' onerror=\"this.onerror=null;this.src='path/to/default.png';\">";
            echo "<div class='note-card-content'>";
            echo "<h3>" . htmlspecialchars($note['note_name']) . "</h3>";
            echo "<p><strong>Type:</strong> " . htmlspecialchars($note['note_type']) . "</p>";
            echo "<p>" . (isset($note['Description']) ? htmlspecialchars($note['Description']) : '') . "</p>";
            echo "<a href='" . $filePath . "' class='btn-view' target='_blank'>View</a>";
            echo "<a href='" . $filePath . "' class='btn-download' download>Download</a>";
            echo "<div class='comment-box'>";
            echo "<h3>Leave a Comment</h3>";
            echo "<form action='' method='post'>";
            echo "<input type='hidden' name='note_id' value='" . htmlspecialchars($note['note_id']) . "'>";
            echo "<textarea name='comment' placeholder='Enter your comment here...' required></textarea>";
            echo "<input type='submit' value='Submit Comment'>";
            echo "</form>";
            echo "</div>";
            echo "<div class='comments-list'>";
            while ($comment = $commentsResult->fetch_assoc()) {
                echo "<div class='comment'>";
                echo "<p class='comment-text'>" . htmlspecialchars($comment['feedback_text']) . "</p>";
                echo "</div>";
            }
            echo "</div>";
            echo "</div>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
