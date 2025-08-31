<?php
include('conn.php');
include('validate.php');
//check login
if (!isset($_SESSION['id'])) {
    echo "Access denied, please login as admin";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="admin.css">
    <!-- Bootstrap CDN -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->

</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="viewmem">
        <a href="viewmember.php" class="button-link">View Members</a>
    </div>
    <div class="form-box">
        <!-- Form Section -->
        <h1>Add New Members</h1>

        <form action="" method="POST" enctype="multipart/form-data">

            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-input" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-input" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-input" required>


            <div class="radio-group">
                <label>Gender:</label>
                <label><input type="radio" name="gender" value="male" required> Male</label>
                <label style="padding-left: 12px;"><input type="radio" name="gender" value="female" required> Female</label>
            </div>


            <div class="radio-group">
                <label style="padding-right: 25px;">Role:</label>
                <label><input type="radio" name="role" value="admin" required> Admin</label>
                <label><input type="radio" name="role" value="user" required> User</label>
            </div>

            <input type="submit" value="Submit" name="submit" class="form-submit">
        </form>
    </div>

    <!-- Bootstrap JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
</body>

</html>