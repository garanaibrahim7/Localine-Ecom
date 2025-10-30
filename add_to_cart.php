<?php


// if (session_status() == PHP_SESSION_NONE) {
// }
session_start();
if (@$_SESSION['username']) {
    include 'connection.php';
    $product_id = $_GET["id"];
    $name = $_SESSION['username'];

    $sql = "INSERT INTO user_cart (product_id, username) VALUES ('$product_id', '$name')";

    if ($conn->query($sql) === TRUE) {
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
} else {
    echo "<script>
                if(confirm('Please, Login to Add Product in Cart')){
                    window.location.href = 'login.php'
                } else {
                    history.go(-1)
                }";
}
?>