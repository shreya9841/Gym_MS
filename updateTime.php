<?php

include('conn.php');

$sid = $_GET['id'];
$update = " SELECT * FROM time WHERE id='$sid'  ";

$query = mysqli_query($mysqli, $update);

$row = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $sid = $_GET['id'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];
    
    

    $update_sql = "UPDATE time SET duration='$duration', price='$price' WHERE id='$sid'";


    $data = mysqli_query($mysqli, $update_sql);
    if ($data) {
        echo "updated successfully";

        header("Location: duration.php");
        exit();
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duration Form</title>

    <style>
        body{
            background-color:lightgray;
        }
        h1 {
    text-align: center;
    margin-top: 40px;
    font-family: sans-serif;
}

form {
    width: 320px;
    margin: 30px auto;
    padding: 20px;
    background-color: #e9e9e9;
    border-radius: 8px;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
    font-family: sans-serif;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

input[type="text"] {
    width: 100%;
    padding: 8px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

input[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #333;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

    </style>
</head>
<body>

    <h1>Duration Form for Admin Only</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="duration">Duration:</label>
        <input type="text" name="duration" value="<?php echo $row['duration']  ?>" >
        <br><br>

        <label for="price">Price:</label>
        <input type="text" name="price" value="<?php echo $row['price']  ?>">
        <br><br>

        <input type="submit" name="submit" value="Add ">
    </form>

    <br><br>

    

</body>
</html>