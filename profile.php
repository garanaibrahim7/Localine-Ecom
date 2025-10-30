<?php
session_start();

// Check if the user is logged in
if (@($_SESSION['username'])) {
    include('header.php');
    include('connection.php');

    $s_name = $_SESSION['username'];

    $query = "SELECT name, email, contact, gender, address FROM users WHERE name = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $s_name);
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
        
    } else {
        ?>
            <script> alert("User Not Found !");</script>
        <?php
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
            margin: 0;
            padding: 0;
        }

        /* Header */
        header {
            background-color: #ffffff;
            color: rgb(0, 0, 0);
            padding: 20px;
            text-align: center;
        }

        .logout-link {
            color: #383838;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-link:hover {
            text-decoration: underline;
        }

        /* Main content */
        main {
            max-width: 800px;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        section {
            margin-bottom: 20px;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #fff;
            border-radius: 8px;
        }

        /* Profile Info Section */
        .profile-info h2 {
            font-size: 24px;
            color: #333;
            text-align: center;
        }

        .profile-info ul {
            list-style: none;
            padding: 0;
            text-align: center;
        }

        .profile-info li {
            margin-bottom: 10px;
            font-size: 16px;
            color: #555;
        }

        /* Order History Section */
        .order-history h2 {
            font-size: 24px;
            color: #333;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
            font-size: 16px;
            color: #555;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <h1><?php echo "Welcome, " . $_SESSION['username'] . " To Profile Page"; ?></h1>
            <a href="logout.php" class="logout-link">Logout</a>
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
                <!-- Add more user information here -->
            </ul></h5>
        </section>

    </main>

</body>
</html>


<?php
} else {
    // echo "You are not logged in.";
    header("Location: login.php");
    exit();
}
include('footer.php');
?>