<?php
session_start();
include('connection.php');



// Retrieve user input from the form
$email = $_POST["email"];
$password = $_POST["password"];

$query = "SELECT name FROM users WHERE email = ? AND password = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $_SESSION['username'] = $result->fetch_assoc()['name'];
    // echo "Name : ", $_SESSION['username'];
    // echo "</br>", session_save_path();
    header("Location: profile.php");
    exit();
} else {
    ?>
    <script> alert("Invalid Username or Password, Try Again.");
        window.location.href = "login.php";
    </script>
    <?php
}

// Close the database connection
$stmt->close();
$conn->close();
?>