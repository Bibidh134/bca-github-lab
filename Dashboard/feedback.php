<?php
session_start();
include('db_connect.php');

// Query to fetch notes and related feedback
$query = "
    SELECT n.note_id, n.note_name, n.note_type, n.Description, n.File_path, n.Picture, f.feedback_id, f.feedback_text
    FROM note n
    LEFT JOIN feedback f ON n.note_id = f.note_id
";
$result = $conn->query($query);

// Check if there was an error executing the query
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="css/feedback.css">
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom">
                <i class="fas fa-user-secret me-2"></i>Note Harmony
            </div>
            <div class="list-group list-group-flush my-3">
                <a href="dashboard.php" class="list-group-item list-group-item-action bg-transparent second-text"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                <a href="Student.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="fas fa-user-graduate"></i>Students</a>
                <a href="pending.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="fas fa-user-graduate"></i>Pending</a>
                <a href="Note.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold"><i class="fas fa-book-open"></i>Notes</a>
                <a href="feedback.php" class="list-group-item list-group-item-action bg-transparent second-text active"><i class="fas fa-comment-alt"></i>Feedback</a>
                <a href="\Note Project\Login and register\index.php" class="list-group-item list-group-item-action bg-transparent text-danger fw-bold"><i class="fas fa-power-off me-2"></i>Logout</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2>Feedback List</h2>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="feedback-card">
                    <h3><?= htmlspecialchars($row['note_name']) ?></h3>
                    <p><strong>Type:</strong> <?= htmlspecialchars($row['note_type']) ?></p>
                    <p><?= htmlspecialchars($row['Description']) ?></p>
                    <div class="feedback-actions">
                        <a href="#" class="btn btn-danger" onclick="deleteFeedback(<?php echo $row['feedback_id']; ?>)">Delete</a>
                    </div>
                    <?php if (!empty($row['feedback_text'])): ?>
                        <div class="feedback">
                            <p><?= htmlspecialchars($row['feedback_text']) ?></p>
                        </div>
                    <?php else: ?>
                        <p>No feedback yet.</p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        // Function to handle delete action for feedback
        function deleteFeedback(id) {
            if (confirm("Are you sure you want to delete this feedback?")) {
                window.location.href = "delete_feedback.php?id=" + id;
            }
        }
    </script>
</body>
</html>
