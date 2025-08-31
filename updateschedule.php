<?php

include('conn.php');

$sid = $_GET['id'];
$update = " SELECT * FROM schedule WHERE id='$sid'  ";

$query = mysqli_query($mysqli, $update);

$row = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $sid = $_GET['id'];
    $day = $_POST['day'];
    $exercise = $_POST['exercise'];
    

    $update_sql = "UPDATE schedule SET day='$day', exercise='$exercise' WHERE id='$sid'";


    $data = mysqli_query($mysqli, $update_sql);
    if ($data) {
        echo "updated successfully";

        header("Location: schedule.php");
        exit();
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Form</title>
    <link rel ="stylesheet" href = "updateschedule.css"></link>
</head>
<body>

    <h1>Schedule Form for Admin Only</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="day">Day:</label>
        <input type="text" name="day" value="<?php echo $row['day']  ?>" >
        <br><br>

        <label for="exercise">Exercise:</label>
        <input type="text" name="exercise" value="<?php echo $row['exercise']  ?>">
        <br><br>

        <input type="submit" name="submit" value="Add Schedule">
    </form>

    <br><br>

    

</body>
</html>