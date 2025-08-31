<?php

include('conn.php');

if (isset($_GET['id'])) {
    $sid = $_GET['id'];
    $del = "DELETE FROM users WHERE id='$sid'";
    $data = mysqli_query($mysqli, $del);
    if ($data) {
        echo "Record deleted successfully.";
        header("Location: viewmember.php");
        exit();
    } else {
        echo "Failed to delete record.";
    }
}

?>