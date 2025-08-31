<?php

session_start();

include('conn.php');

if (isset($_POST['submit'])) {
    $lname = mysqli_real_escape_string($mysqli, $_POST['name']);
    $lpassword = $_POST['password']; 

    // Fetch hashed password from DB
    $sql = "SELECT * FROM users WHERE name='$lname'";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();


        // Verify password
        if (password_verify($lpassword, $row['password'])) {
            $_SESSION['id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            // Redirect based on user role
            if ($row['role'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: home.php");
            }
            exit();
        } else {
            echo "<p style='color:red;'>Invalid Password!</p>";
        }
    } else {
        echo "<p style='color:red;'>No user found with this name! Please <a href='register.php'>register</a>.</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="login.css" >
</head>
<body>
    <div class="login-container">
    <form action="" method="POST">
        <h1>LOGIN</h1>
        <label for="name">Name:</label>
        <input type="text" name="name" required>
        <br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" required>
        <br><br>

        <input type="submit" name="submit" value="Login">
        <h2>Don't have an account?Please <a href="register.php" style="color: blue;">Register</a></h2>
        </form>
    </div>
</body>
</html>
