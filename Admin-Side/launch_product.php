<?php
include('connection.php');

// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST["product_name"];
    $product_description = $_POST["product_description"];
    $product_price = $_POST["product_price"];
    $seller = $_POST["seller"];
    $stock = $_POST["stock"];

    // Handle the image upload (you may want to add more validation here)
    $target_directory = "uploads/";
    $target_file = $target_directory . basename($_FILES["product_image"]["name"]);

    if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
        // Insert the product data into the database
        $sql = "INSERT INTO products (product_name, product_description, product_price, product_image, seller, stock)
                VALUES ('$product_name', '$product_description', $product_price, '$target_file', '$seller','$stock')";

        if ($conn->query($sql) === TRUE) {
            header("Location: manage_products.php");
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error uploading the image.";
    }
}

// Close the connection
$conn->close();
?>