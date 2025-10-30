<?php

session_start();
include("connection.php");

$date = date('d-M-Y');
$name = $_POST["name"];
$address = $_POST["address"];
$contact = $_POST["contact"];
if (isset($_SESSION['username'])) {
    $id = $_POST['id'];




    $sql = "SELECT * FROM products where id = $id";
    $result = $conn->query($sql);
    echo $id;
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
            $product_name = $row["product_name"];
            $product_description = $row["product_description"];
            $product_price = $row["product_price"];
            $product_image = $row["product_image"];

            if (empty($name) && empty($address) && empty($contact)) {
                $s_name = $_SESSION['username'];

                $query = "SELECT name, contact, address FROM users WHERE name = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("s", $s_name);
                $stmt->execute();
                $resultuser = $stmt->get_result();
            
                if ($resultuser->num_rows === 1) {
                    $row = $resultuser->fetch_assoc();
                    $name = $row["name"];
                    $contact = $row["contact"];
                    $address = $row["address"];

                    $sql = "INSERT INTO user_orders (product_name, order_date, order_price, by_user, user_address)
                    VALUES ('$product_name', '$date', $product_price, '$name', '$address')";

                    if ($conn->query($sql) === TRUE) {
                        header("Location: order_success.php");
                    } else {
                        echo "Error: " . $sql . "<br>" . $conn->error;
                    }
                }
            }
            else {
                $sql = "INSERT INTO user_orders (product_name, order_date, order_price, by_user, user_address)
                VALUES ('$product_name', '$date', $product_price, '$name', '$address')";

                if ($conn->query($sql) === TRUE) {
                    header("Location: order_success.php");
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            }
    }
}
else {
    header("Location: login.php");
}
?>