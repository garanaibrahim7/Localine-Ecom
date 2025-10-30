<?php
include('connection.php');

// Capture data from the form
$name = $_POST['name'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$password = $_POST['password']; // In practice, you should hash the password for security.

// SQL query to insert data into the database
$sql = "INSERT INTO users (name, email, contact, gender, address, password) VALUES (?,?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $name, $email, $contact, $gender, $address, $password);
if ($stmt->execute()) {
    session_start();
    $_SESSION['username'] = $name;
    header("Location: profile.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$stmt->close();
$conn->close();
?>