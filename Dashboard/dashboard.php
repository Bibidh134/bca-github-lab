<?php
session_start();
include('db_connect.php');

// Fetch admin username from the database
$admin_username = isset($_SESSION['username']) ? $_SESSION['username'] : "Admin";

// Initialize variables
$nbr_students = $nbr_cours = $nbr_feed = $nbr_pen = 0;

// Query to get the number of students
$nbr_students_result = $conn->query("SELECT * FROM student");
if ($nbr_students_result) {
    $nbr_students = mysqli_num_rows($nbr_students_result);
} else {
    die("Error in query: " . $conn->error);
}

// Query to get the number of notes
$nbr_cours_result = $conn->query("SELECT * FROM note");
if ($nbr_cours_result) {
    $nbr_cours = mysqli_num_rows($nbr_cours_result);
} else {
    die("Error in query: " . $conn->error);
}

// Query to get the number of feedback
$nbr_feed_result = $conn->query("SELECT * FROM feedback");
if ($nbr_feed_result) {
    $nbr_feed = mysqli_num_rows($nbr_feed_result);
} else {
    die("Error in query: " . $conn->error);
}

// Query to get the number of pending notes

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
    <link rel="stylesheet" href="styles.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        #wrapper {
            display: flex;
            min-height: 100vh;
        }
        #sidebar-wrapper {
            width: 250px;
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .sidebar-heading {
            font-size: 1.25rem;
        }
        .list-group-item {
            border: none;
            padding: 15px;
            font-size: 1rem;
        }
        .container-fluid {
            flex: 1;
            padding: 20px;
        }
        .dashboard-item {
            padding: 15px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .dashboard-item i {
            font-size: 50px;
            color: green;
        }
        .dashboard-item p {
            margin: 0;
            font-size: 1.25rem;
        }
        .navbar-toggler-icon {
            background-image: url('data:image/svg+xml;charset=utf8,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"%3E%3Cpath fill="none" stroke="%23000" stroke-linecap="round" stroke-linejoin="round" d="M2 5h12M2 8h12M2 11h12"/%3E%3C/svg%3E');
        }
    </style>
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
                <a href="\Note Project\Login and register\index.php" class="list-group-item list-group-item-action bg-transparent text-danger fw-bold">
                    <i class="fas fa-power-off me-2"></i>Logout
                </a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-transparent py-4 px-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-align-left primary-text fs-4 me-3" id="menu-toggle"></i>
                    <h2 class="fs-2 m-0">Dashboard</h2>
                </div>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle second-text fw-bold" href="#" id="navbarDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($admin_username, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="\Note Project\Login and register\index.php">Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="container-fluid px-4">
                <div class="row g-3 my-2">
                    <div class="col-md-3">
                        <div class="dashboard-item">
                            <div>
                                <p class="fs-5">Students</p>
                            </div>
                            <i class="fas fa-user-graduate"><?php echo $nbr_students; ?></i>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="dashboard-item">
                            <div>
                                <p class="fs-5">Note</p>
                            </div>
                            <i class="fas fa-book-open"><?php echo $nbr_cours; ?></i>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="dashboard-item">
                            <div>
                                <p class="fs-5">Feedback</p>
                            </div>
                            <i class="fas fa-comment-alt"><?php echo $nbr_feed; ?></i>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="dashboard-item">
                            <div>
                                <p class="fs-5">Pending</p>
                            </div>
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");

        toggleButton.addEventListener("click", function() {
            el.classList.toggle("toggled");
        });
    </script>
</body>
</html>
