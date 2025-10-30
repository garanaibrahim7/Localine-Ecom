<?php
    include("connection.php");

    $id = $_GET['id'];

    $sql = "DELETE From user_cart WHERE product_id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: shopping_cart.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
?>