<?php
    include("connection.php");

    $id = $_GET['id'];

    $sql = "DELETE From users WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        //echo "success";
        header("Location: manage_users.php");
        // exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
?>