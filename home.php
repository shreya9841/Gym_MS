<?php

session_start();
include('conn.php');

//check login
if(!isset($_SESSION['id']))
{
    echo "Access denied, please login";
    exit();
}

//fetch only logged-in users data
$fid=$_SESSION['id'];
$sql = "SELECT * FROM users WHERE id = '$fid'";
$result = mysqli_query($mysqli, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="homepage.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <!-- Brand Name -->
    <a class="navbar-brand" href="#" style="font-size: 25px;">Gym Management System</a>
    
    <!-- Navbar Toggler Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link  text-white" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="duration.php">Duration</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="schedule.php">Schedule</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-danger text-white px-3" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="profile-container">
    <h1>Your Profile</h1>
    <table border="2px solid">
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            
            <th>Gender</th>

            <th>Role</th>

            
            <th>Update</th>
        </tr>



        <!-- PHP CODE TO FETCH DATA FROM ROWS -->
        <?php

        if (isset($result)) {
            // LOOP TILL END OF DATA
            while ($rows = mysqli_fetch_array($result)) {        // while ($rows = $results->fetch_assoc()) { //results is from search  
        ?>
                <tr>
                    <!-- FETCHING DATA FROM EACH
                    ROW OF EVERY COLUMN -->
                    <td style="font-weight: 500;"><?php echo $rows['id']; ?></td>
                    <td style="font-weight: 500;"><?php echo $rows['name']; ?></td>
                    <td style="font-weight: 500;"><?php echo $rows['email']; ?></td>
                    
                    
                    <td style="font-weight: 500;"><?php echo $rows['gender']; ?></td>
                    <td style="font-weight: 500;"><?php echo $rows['role']; ?></td>

                    
                    <td><a href="updatemem.php?id=<?php echo $rows['id']; ?>">Update</a></td>

                </tr>
        <?php
            }
        } else {
            echo "No DATA FOUND";
        }
        ?>


    </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>