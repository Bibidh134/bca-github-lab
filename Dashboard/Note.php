<?php
session_start();
include('C:\wamp64\www\Note Project\Login and register\server.php');
include('db_connect.php');

// Fetch notes from database
$query = "SELECT * FROM note";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="css/note.css" />
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom">
                <i class="fas fa-user-secret me-2"></i>Note Harmony
            </div>
            <div class="list-group list-group-flush my-3">
                <a href="Dashboard.php" class="list-group-item list-group-item-action bg-transparent second-text active">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <a href="Student.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold">
                    <i class="fas fa-user-graduate"></i>Students
                </a>
                <a href="pending.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold">
                    <i class="fas fa-exclamation-circle"></i>Pending
                </a>
                <a href="Note.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold">
                    <i class="fas fa-book-open"></i>Note
                </a>
                <a href="feedback.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold">
                    <i class="fas fa-comment-alt"></i>Feedback
                </a>
                <a href="C:/wamp64/www/Note Project/Login and register/index.php" class="list-group-item list-group-item-action bg-transparent text-danger fw-bold">
                    <i class="fas fa-power-off me-2"></i>Logout
                </a>
            </div>
        </div>
        <!-- Main Content -->
        <div class="main-content">
            <h2>Note List</h2>
            <a href="add_note.php" class="add-note-btn">Add Note</a>
            <table>
                <thead>
                    <tr>
                        <th>Note ID</th>
                        <th>Note Name</th>
                        <th>Note Type</th>
                        <th>Description</th>
                        <th>Picture</th>
                        <th>File</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['note_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['note_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['note_type']) . "</td>";
                        echo "<td>" . (isset($row['Description']) ? htmlspecialchars($row['Description']) : '') . "</td>";
                        echo "<td><img src='/Note%20Project/Dashboard/uploads/pictures/" . (isset($row['Picture']) ? htmlspecialchars(basename($row['Picture'])) : '') . "' alt='Note Picture' style='max-width: 100px;'></td>";
                        echo "<td><a href='/Note%20Project/Dashboard/uploads/" . (isset($row['File_path']) ? htmlspecialchars(basename($row['File_path'])) : '') . "' target='_blank'>" . (isset($row['File_path']) ? basename($row['File_path']) : '') . "</a></td>";
                        echo "<td>
                                <button class='edit-btn' onclick='editNote(" . htmlspecialchars($row['note_id']) . ")'>Edit</button>
                                <button class='delete-btn' onclick='deleteNote(" . htmlspecialchars($row['note_id']) . ")'>Delete</button>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function editNote(noteId) {
            window.location.href = "edit_note.php?id=" + noteId;
        }

        function deleteNote(noteId) {
            if (confirm("Are you sure you want to delete this note?")) {
                window.location.href = "delete_note.php?id=" + noteId;
            }
        }
    </script>
</body>
</html>
