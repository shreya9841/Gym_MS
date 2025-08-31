<?php

include('conn.php');

//search operation
if (isset($_GET['search'])) {
    $text = $_GET['search-text'];
    $sql = " SELECT * FROM users WHERE name LIKE '%" . $text . "%' ";
    $result = mysqli_query($mysqli, $sql); //results

} else {

    $sql = " SELECT * FROM users ORDER BY id  ";
    $result = mysqli_query($mysqli, $sql);
    $mysqli->close();
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view members</title>
    <link rel = "stylesheet" href = "viewmember.css"></link>
</head>

<body>
<?php include 'navbar.php'; ?>

<div class="search-container">
    <form action="" method="get" class="search-box">
        <input type="text" name="search-text" class="search-input">
        <input type="submit" name="search" value="Search" class="search-button">
    </form>
</div>

    <table border="2px solid">
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            
            <th>Gender</th>

            <th>Role</th>
            <th>Payment</th>

            <th>Delete</th>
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
                    <td><?php echo $rows['id']; ?></td>
                    <td><?php echo $rows['name']; ?></td>
                    <td><?php echo $rows['email']; ?></td>
                    
                    
                    <td><?php echo $rows['gender']; ?></td>
                    <td><?php echo $rows['role']; ?></td>
                    <td><?php echo $rows['payment']; ?></td>

                    <td><a href="delete.php?id=<?php echo $rows['id']; ?>">Delete</a></td>
                    <td><a href="updatemem.php?id=<?php echo $rows['id']; ?>">Update</a></td>

                </tr>
        <?php
            }
        } else {
            echo "No DATA FOUND";
        }
        ?>


    </table>

</body>

</html>