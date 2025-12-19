<?php
session_start();

include('C:\wamp64\www\Note Project\Dashboard\db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve username and password from the form
    $admin_username = $_POST['username']; // Corrected variable name
    $password = $_POST['password'];

    //
    $check_query = "SELECT * FROM admin WHERE admin_username='$admin_username' AND password='$password'"; 
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) == 1) {
        // If username and password match, set the session and redirect to dashboard.php
        $_SESSION['username'] = $admin_username; // Corrected session variable name
        header('location:\Note Project\Dashboard\dashboard.php'); // Use correct relative path
        exit();
    } else {
        // If username and password do not match, set an error message
        $error_message = "Incorrect username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <div class="login-form" id="loginForm">
        <h2>Admin Login</h2>
        <!-- Display error message if set -->
        <?php if (isset($error_message)) : ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <form id="loginForm" action="#" method="post" onsubmit="return validateForm()">
            <input type="text" name="username" id="username" placeholder="Username">
            <input type="password" name="password" id="password" placeholder="Password">
            <button type="submit" name="login">Login</button>
        </form>
    </div>
    <script>
        function validateForm() {
            var username = document.getElementById('username').value;
            if (username === "") {
                alert("Please enter a valid username");
                return false;
            }
            var password = document.getElementById('password').value;
            if (password.length < 8) {
                alert("Password must be at least 8 characters long");
                return false;
            }
            if (username === "" || password === "") {
                alert("All fields must be filled out");
                return false;
            }
            return true; 
        }
    </script> 
</body>
</html>
