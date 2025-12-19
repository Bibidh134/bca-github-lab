<?php
include('db_connect.php');

if (isset($_GET['id'])) {
    $student_id = $_GET['id'];

    // Fetch 
    $query = "SELECT * FROM student WHERE student_id = $student_id";
    $result = $conn->query($query);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $username = $row['username'];
        $email = $row['email'];
    } else {
        // If no student found with the given ID, redirect back to the student list page
        header("Location: student_list.php");
        exit();
    }
} else {
    // If no ID provided in the URL, redirect back to the student list page
    header("Location: student_list.php");
    exit();
}

// Handle form submission for editing student details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = $_POST['username'];
    $new_email = $_POST['email'];

    // Update student details in the database
    $update_query = "UPDATE student SET username = '$new_username', email = '$new_email' WHERE student_id = $student_id";
    if ($conn->query($update_query) === TRUE) {
        // Redirect back to the student list page after successful update
        header("Location: student.php");
        exit();
    } else {
        // Handle errors if any
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

form {
    max-width: 400px;
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

form label {
    display: block;
    margin-bottom: 10px;
}

form input[type="text"],
form input[type="email"],
form input[type="submit"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

form input[type="submit"] {
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

form input[type="submit"]:hover {
    background-color: #0056b3;
}

    </style>
</head>
<body>
    <h2>Edit Student</h2>
    <form action="" method="post">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" value="<?php echo $username; ?>"><br><br>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>"><br><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>
