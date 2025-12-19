<?php
session_start();

// Check if pending notes are stored in session
if (isset($_SESSION['pending_notes']) && !empty($_SESSION['pending_notes'])) {
    $pending_notes = $_SESSION['pending_notes'];
} else {
    $pending_notes = array();
}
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
    <link rel="stylesheet" href="../Dashboard/css/pending.css" />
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
                <a href="dashboard.php" class="list-group-item list-group-item-action bg-transparent second-text active">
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
                <a href="../Login and register/index.php" class="list-group-item list-group-item-action bg-transparent text-danger fw-bold">
                    <i class="fas fa-power-off me-2"></i>Logout
                </a>
            </div>
        </div>

        <div class="container">
            <h2>Pending Notes for Approval</h2>
            <?php if (!empty($pending_notes)) : ?>
                <table>
                    <thead>
                        <tr>
                            <th>Note Name</th>
                            <th>Note Type</th>
                            <th>Description</th>
                            <th>Picture</th>
                            <th>Note File</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_notes as $note) : ?>
                            <tr>
                                <td><?php echo htmlspecialchars(isset($note['note_name']) ? $note['note_name'] : ''); ?></td>
                                <td><?php echo htmlspecialchars(isset($note['note_type']) ? $note['note_type'] : ''); ?></td>
                                <td><?php echo htmlspecialchars(isset($note['description']) ? $note['description'] : ''); ?></td>
                                <td>
                                    <?php if (isset($note['picture_path']) && !empty($note['picture_path'])) : ?>
                                        <img src="/Note%20Project/Dashboard/uploads/pictures/<?php echo htmlspecialchars(basename($note['picture_path'])); ?>" alt="Note Picture" style="max-width: 100px;">
                                    <?php else : ?>
                                        No Image
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($note['note_file_path']) && !empty($note['note_file_path'])) : ?>
                                        <a href="/Note%20Project/Dashboard/uploads/<?php echo htmlspecialchars(basename($note['note_file_path'])); ?>" target="_blank"><?php echo htmlspecialchars(basename($note['note_file_path'])); ?></a>
                                    <?php else : ?>
                                        No File
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="approve-btn" onclick="approveNote('<?php echo htmlspecialchars($note['note_name']); ?>')">Approve</button>
                                    <button class="decline-btn" onclick="declineNote('<?php echo htmlspecialchars($note['note_name']); ?>')">Decline</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p>No pending notes for approval.</p>
            <?php endif; ?>
        </div>

        <script>
            function approveNote(noteName) {
                window.location.href = "approve.php?note_name=" + encodeURIComponent(noteName);
            }
            function declineNote(noteName) {
                if (confirm("Are you sure you want to decline this note?")) {
                    window.location.href = "decline.php?note_name=" + encodeURIComponent(noteName);
                }
            }
        </script>
    </body>
</html>
