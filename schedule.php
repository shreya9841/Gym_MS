<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    echo "Access denied, please <a href='login.php'>login</a>";
    exit();
}

include('conn.php');

// Get logged-in user's ID
$user_id = $_SESSION['id'];

// Fetch user role from the database
$sql = "SELECT role FROM users WHERE id = '$user_id'";
$result = mysqli_query($mysqli, $sql);
$user = mysqli_fetch_assoc($result);
$role = $user['role'];

// Handle new schedule entry (Admin Only)
if ($role == 'admin' && isset($_POST['submit'])) {
    $day = $_POST['day'];
    $exercise = $_POST['exercise'];

    $sql = "INSERT INTO `schedule` (`day`, `exercise`) VALUES ('$day', '$exercise')";
    if ($mysqli->query($sql) === TRUE) {
        header("Location: schedule.php");
        exit();
    } else {
        echo "Error: " . $mysqli->error;
    }
}

// Handle checkbox updates
if (isset($_POST['save'])) {
    foreach ($_POST['checked'] as $schedule_id => $value) {
        // Check if the record exists
        $check_sql = "SELECT * FROM users_schedule WHERE user_id = '$user_id' AND schedule_id = '$schedule_id'";
        $check_result = mysqli_query($mysqli, $check_sql);

        if ($value == 'Yes') {
            if (mysqli_num_rows($check_result) == 0) {
                // Insert if not exists
                $sql = "INSERT INTO users_schedule (user_id, schedule_id) VALUES ('$user_id', '$schedule_id')";
                $mysqli->query($sql);
            }
        } else {
            // Delete if unchecked
            $sql = "DELETE FROM users_schedule WHERE user_id = '$user_id' AND schedule_id = '$schedule_id'";
            $mysqli->query($sql);
        }
    }
    
}

// Fetch schedule data with user-specific check status
$sql = "SELECT s.id, s.day, s.exercise, 
        CASE WHEN us.schedule_id IS NOT NULL THEN 'Yes' ELSE 'No' END AS checked 
        FROM schedule s 
        LEFT JOIN users_schedule us ON s.id = us.schedule_id AND us.user_id = '$user_id'
        ORDER BY s.id";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Form</title>
    <link rel = "stylesheet" href="schedule.css"></link>
</head>
<body>
<?php include 'navbar.php'; ?>

    <?php if ($role == 'admin') { ?>
        <form action="" method="POST">
        <h1>Schedule Form for Admin Only</h1>
            <label for="day">Day:</label>
            <input type="text" name="day" required><br><br>

            <label for="exercise">Exercise:</label>
            <input type="text" name="exercise" required><br><br>

            <input type="submit" name="submit" value="Add Schedule">
        </form>
    <?php } ?>

    <br><br>

    <form action="" method="POST">
        <table border="2px solid">
            <tr>
                <th>ID</th>
                <th>Day</th>
                <th>Exercise</th>
                <th>Completed</th>
                <?php if ($role == 'admin') { ?>
                    <th>Update</th>
                <?php } ?>
            </tr>

            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($rows = mysqli_fetch_assoc($result)) {
            ?>
                    <tr>
                        <td><?php echo $rows['id']; ?></td>
                        <td><?php echo $rows['day']; ?></td>
                        <td><?php echo $rows['exercise']; ?></td>
                        <td>
                            <input type="hidden" name="checked[<?php echo $rows['id']; ?>]" value="No">
                            <input type="checkbox" name="checked[<?php echo $rows['id']; ?>]" value="Yes" 
                                <?php echo ($rows['checked'] == 'Yes') ? 'checked' : ''; ?>>
                        </td>
                        <?php if ($role == 'admin') { ?>
                            <td><a href="updateschedule.php?id=<?php echo $rows['id']; ?>">Update</a></td>
                        <?php } ?>
                    </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='5'>No Data Found</td></tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" name="save" value="Save Changes">
    </form>

</body>
</html>
