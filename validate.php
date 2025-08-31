<?php

session_start();
include('conn.php'); // Database connection

if (isset($_POST['submit'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $gender = $_POST['gender'];
    $role = "user"; // Default role is "user", no selection needed
    $errors = [];

    // Name Validation
    if (empty($name) || strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters long.";
    }

    // Email Validation
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Password Validation
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
    if (!preg_match($pattern, $password)) {
        $errors[] = "Password must be at least 8 characters long, include an uppercase letter, a number, and a special character.";
    }

    // Gender Validation
    if (empty($gender)) {
        $errors[] = "Please select a gender.";
    }

    // If there are errors, show them
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists using prepared statement
        $checkEmail = "SELECT * FROM users WHERE email = ?";
        $stmt = $mysqli->prepare($checkEmail);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<p style='color:red;'>Email already registered! Please <a href='login.php'>Login</a>.</p>";
        } else {
            // Insert new user using prepared statement
            $sql = "INSERT INTO `users` (`name`, `email`, `password`, `gender`, `role`) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("sssss", $name, $email, $hashedPassword, $gender, $role);

            if ($stmt->execute()) {
                echo "<p style='color:green;'>Registration successful! Redirecting to login...</p>";
                header("Refresh: 2; URL=login.php");
                exit();
            } else {
                echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
            }
        }
        $stmt->close();
    }
    $mysqli->close();
}

?>

