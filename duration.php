<?php

session_start();

// Check login
if (!isset($_SESSION['id'])) {
    echo "Access denied, please <a href='login.php'>login</a>";
    exit();
}

include('conn.php');

// Fetch user role from the database
$user_id = $_SESSION['id'];
$sql = "SELECT role, payment FROM users WHERE id = '$user_id'";
$result = mysqli_query($mysqli, $sql);
$user = mysqli_fetch_assoc($result);
$role = $user['role'];
$payment_status = $user['payment'];

if (isset($_POST['submit'])) {
    $duration = $_POST['duration'];
    $price = $_POST['price'];

    $sql = "INSERT INTO `time` (`duration`, `price`) VALUES ('$duration', '$price')";
    if ($mysqli->query($sql) === TRUE) {
        echo "Record inserted successfully";
        header("Location: duration.php");
        exit();
    } else {
        echo "Error: " . $mysqli->error;
    }
}

// Fetch table data
$sql = "SELECT * FROM time ORDER BY id";
$result = mysqli_query($mysqli, $sql);

// Dropdown price selection
$selected_price = "";
$selected_duration = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['duration'])) {
    $duration_id = $_POST['duration'];

    // Fetch the selected price and duration
    $query = "SELECT duration, price FROM time WHERE id = '$duration_id'";
    $result_price = mysqli_query($mysqli, $query);
    $row_price = mysqli_fetch_assoc($result_price);

    if ($row_price) {
        $selected_price = $row_price['price'];
        $selected_duration = $row_price['duration'];
    }
}

// Payment process
if (isset($_POST['pay'])) {
    $duration_id = $_POST['duration'];
    $payment_status = "Paid ($selected_duration)";

    $sql = "UPDATE users SET payment = '$payment_status' WHERE id = '$user_id'";
    if ($mysqli->query($sql) === TRUE) {
        echo "Payment successful";
        header("Location: duration.php");
        exit();
    } else {
        echo "Error: " . $mysqli->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duration</title>
    <link rel="stylesheet" href="duration.css">
    

</head>

<body>
    <?php include 'navbar.php'; ?>

    

    <?php if ($role == 'admin') { ?>
        
        <form action="" method="POST" class="admin-form">
            <h2>Add duration</h2>
            <label for="duration">Duration:</label>
            <input type="text" name="duration" required><br><br>

            <label for="price">Price:</label>
            <input type="number" name="price" required><br><br>

            <input type="submit" name="submit" value="Add">
            <br><br>
        </form>
    <?php } ?>

    <table border="2px solid">
        <thead>
            <tr>
                <th>ID</th>
                <th>Duration</th>
                <th>Price</th>
                <?php if ($role == 'admin') { ?>
                    <th>Update</th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($rows = $result->fetch_assoc()) {
            ?>
                    <tr>
                        <td><?php echo htmlspecialchars($rows['id']); ?></td>
                        <td><?php echo htmlspecialchars($rows['duration']); ?></td>
                        <td><?php echo htmlspecialchars($rows['price']); ?></td>
                        <?php if ($role == 'admin') { ?>
                            <td><a href="updateTime.php?id=<?php echo $rows['id']; ?>">Update</a></td>
                        <?php } ?>
                    </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='4'>No data found</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <?php if ($role == 'user') { ?>
        <div class="payment-container">
            <form action="" method="POST" class="duration-form">
                <h1>Make Payment</h1>
                <label for="duration">Select Duration:</label>
                <select name="duration" onchange="this.form.submit()">
                    <option value="" disabled selected>Select Duration</option>
                    <?php
                    $due = mysqli_query($mysqli, "SELECT * FROM time ORDER BY id");
                    while ($rows = mysqli_fetch_array($due)) {
                    ?>
                        <option value="<?php echo $rows['id']; ?>"
                            <?php echo (isset($_POST['duration']) && $_POST['duration'] == $rows['id']) ? 'selected' : ''; ?>>
                            <?php echo $rows['duration']; ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </form>

            <?php if (!empty($selected_price)) {
            ?>

                <form action="" method="POST" class="payment-method-form">
                    <h1>Select payment method</h1>
                    <div class="paymentimg">
                        <div class="esewa">
                            <a href="https://esewa.com.np/" style="text-decoration: none;">
                                <img src="images/esewa.png" alt="esewa">
                                <h2>E-Sewa</h2>
                            </a>

                        </div>
                        <div class="khalti">
                            <a href="https://khalti.com/" style="text-decoration: none;">
                                <img src="images/khalti.png" alt="khalti">
                                <h2>Khalti</h2>
                            </a>

                        </div>

                    </div>

                </form>
            <?php } ?>
        </div>
        <h3>Current Payment Status: <?php echo htmlspecialchars($payment_status); ?></h3>
    <?php } ?>

    
</body>

</html>