<?php
    include("connection.php");

    $id = $_GET['id'];

    $sql = "UPDATE user_orders SET status = 'Approved' WHERE order_id = $id";    
    if ($conn->query($sql) === TRUE) {
        echo "success";
        // header("Location: profile.php");
        // exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
?>
