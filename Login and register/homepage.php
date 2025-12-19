<?php
session_start();
include('C:\wamp64\www\Note Project\Dashboard\db_connect.php');

// Check if user is logged in
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    // Fetch username from the database based on email
    $sql = "SELECT username FROM student WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Output data of each row
        $row = $result->fetch_assoc();
        $username = $row['username'];
        // Store username in session
        $_SESSION['username'] = $username;
    } 
    $stmt->close();
}

// Use the session variable to display the username
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Note Management System</title>
    <link rel="stylesheet" href="../Login and register/css/homepage.css"> <!-- Updated path to the CSS file -->
</head>
<body>
    <div class="blur-background"></div> <!-- Background with blur effect -->
    <div class="content-container"> <!-- Container for content -->
        <header>
            <h1>Note Harmony</h1>
            <a href="index.php" class="log-out-btn">Log Out</a> 
        </header>
        <main>
            <section class="container">
                <h2>Welcome to Note Harmony</h2>
                <p>This is a simple note-taking application to help you organize your thoughts and tasks.</p>
                <a href="../Dashboard/user_view.php" class="btn">View Notes</a>
                <a href="upload.php" class="btn">Add Notes</a> 
            </section>
        </main>
        <footer>
            <p>&copy; 2024 Note Management System</p>
        </footer>
    </div>
</body>
</html>
