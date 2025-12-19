<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .error{
        color:red;
    }
    </style>
<body>
    
</body>
</html>
<?php
// session_start();



$email = "";
$password = "";
$errors = array(); 

// database ma connect garna
$db = mysqli_connect('localhost', 'root', '', 'project');

// Registration form ko lagi
if (isset($_POST['reg'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['password']);
   // $admin_id = 1;
  
   //validation garni array ma using array_push
   if (empty($username)) { 
    array_push($errors, "username is required"); 
}

    if (empty($email)) { 
        array_push($errors, "Email is required"); 
    }
    if (empty($password)) { 
        array_push($errors, "Password is required"); 
    }
    
    //  email already exists in the database or not
    $user_check_query = "SELECT * FROM student WHERE email='$email' LIMIT 1";// limit : auuta matra data ek choti matra
    $result = mysqli_query($db, $user_check_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        array_push($errors, "Email already exists");
    }

    // register if there is no error
    if (count($errors) == 0) {
        $password = md5($password); //encrypt the password before saving in the database
        $query = "INSERT INTO student (username, email, password,admin_id) VALUES ('$username','$email','$password','$admin_id')";
        mysqli_query($db, $query);
        $_SESSION['email'] = $email;
        $_SESSION['success'] = "You are now logged in";
        header('location:homepage.php');
    }
}

// LOGIN ko lagi
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    if (empty($email)) {
        array_push($errors, "Email is required");
    }
    if (empty($password)) {
        array_push($errors, "Password is required");
    }

    if (count($errors) == 0) {
        $password = md5($password);
        $query = "SELECT * FROM student WHERE email='$email' AND password='$password'";
        $results = mysqli_query($db, $query);
        if (mysqli_num_rows($results) == 1) {
            $_SESSION['email'] = $email;
            $_SESSION['success'] = "You are now logged in";
            header('location:homepage.php');
        } else {
            array_push($errors, "Wrong email/password combination");
        }
    }
}
?>