<?php
    session_start();
    include('admin_header.php');
    include('connection.php');
    if (isset($_SESSION['admin_name'])) {

    $admin_name = $_SESSION['admin_name'];

    $query = "SELECT name, email, contact, gender, address FROM admin WHERE name = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $admin_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        while ($row = $result->fetch_assoc()) {
            $name = $row["name"];
            $email = $row["email"];
            $contact = $row["contact"];
            $gender = $row["gender"];
            $address = $row["address"];
        }        
    }
    ?>
     
     <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - E-commerce</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin-left: 0;
            padding: 0;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <h1><?php echo "Welcome, " . $_SESSION['admin_name'] . " To Admin Panel"; ?></h1>
            <a href="admin_logout.php" class="logout-link">Logout</a>
        </div>
    </header>

    <main>
        <section class="profile-info">
            <h2>Profile Information</h2>
            <h5><ul>
                <li><strong>Name:</strong> <?php echo $name; ?></li>
                <li><strong>Email:</strong> <?php echo $email; ?></li>
                <li><strong>Contact:</strong> <?php echo $contact; ?></li>
                <li><strong>Gender:</strong> <?php echo $gender; ?></li>
                <li><strong>Address:</strong> <?php echo $address; ?></li>
            </ul></h5>
        </section>
    </main>
</body>
</html>

<?php
}
else {
    header("Location: admin_login.php");
}
    include("admin_footer.php");
?>