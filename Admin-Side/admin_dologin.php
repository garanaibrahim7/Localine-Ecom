<?php
session_start();
include('connection.php');

    // Retrieve user input from the form
    $email = $_POST["email"];
    $password = $_POST["password"];

    $query = "SELECT name FROM admin WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['admin_name'] = $result->fetch_assoc()['name'];
        header("Location: admin_profile.php");
        exit();
    } else {
        ?>
            <script> alert("Invalid Username or Password, Try Again.");
                        window.location.href = "admin_login.php";
        </script>
        <?php
    }

    // Close the database connection
    $stmt->close();
    $conn->close();
?>