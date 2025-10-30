<?php
    include("connection.php");

    $id = $_GET['id'];

    $sql = "DELETE From products WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage_products.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
?>