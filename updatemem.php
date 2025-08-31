<?php

session_start();

//check login
if (!isset($_SESSION['id'])) {
    echo " Access denied, please <a href='login.php'>login</a>";
    exit();
}


include('conn.php');

$sid = $_GET['id'];
$update = " SELECT * FROM users WHERE id='$sid'  ";

$query = mysqli_query($mysqli, $update);

$row = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $sid = $_GET['id'];
    $sname = $_POST['name'];
    $semail = $_POST['email'];
    $spassword = $_POST['password'];

    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
    if (preg_match($pattern, $spassword)) {
        echo "Valid Password";
    } else {
        echo "Invalid Password";
    }
    $hashedPassword = password_hash($spassword, PASSWORD_DEFAULT);


    $sgender = $_POST['gender'];
    $srole = $_POST['role'];

    $update_sql = "UPDATE users SET name='$sname', email='$semail', password='$hashedPassword' ,
    gender='$sgender', role='$srole'  WHERE id='$sid'";


    $data = mysqli_query($mysqli, $update_sql);
    if ($role == 'admin') {
        echo "updated successfully";

        header("Location: viewmember.php");
        exit();
    } else {
        header("Location: admin.php");
        exit();
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="updatemem.css">
    </link>

</head>

<body>


    <div class="container">
        <a href="home.php">
        <img src="images/back-button.png" alt="back"  style="height: 20px; width:20px;">
        </a>

        <h1>Update Information</h1>
        <form action="" method="POST" enctype="multipart/form-data">

            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="<?php echo $row['name']  ?>">
            <br><br>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo $row['email']  ?>">
            <br><br>

            <label for="password">Password</label>
            <input type="text" name="password" id="password" value="<?php echo $row['password']  ?>">
            <br><br>

            <label for="gender">Gender</label>
            <input type="radio" name="gender" value="male" id="male" <?php echo ($row['gender'] == 'male') ? 'checked' : ''; ?>> Male
            <input type="radio" name="gender" value="female" id="female" <?php echo ($row['gender'] == 'female') ? 'checked' : ''; ?>>Female
            <br><br>

            <?php
            $role = $_SESSION['role'];
            if ($role == 'admin') {

            ?>
                <label for="role">Role</label>
                <input type="radio" name="role" value="admin" <?php echo ($row['role'] == 'admin') ? 'checked' : ''; ?>> Admin
                <input type="radio" name="role" value="user" <?php echo ($row['role'] == 'user') ? 'checked' : ''; ?>>User
                <br><br>
            <?php
            }
            ?>
            <input type="submit" value="submit" name="submit">
        </form>
    </div>
</body>

</html>