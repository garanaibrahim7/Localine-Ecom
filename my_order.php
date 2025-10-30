<?php
session_start();
include('header.php');
include('connection.php');

// Check if the user is logged in
if (isset($_SESSION['username'])) {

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
            <h1>Your Orders</h1>
        </div>
    </header>

    <main>
<?php    
     
     $sql = "SELECT * FROM user_orders WHERE by_user = '$name'";
    $result = $conn->query($sql);
        ?>
            <section class="order-history">
        <?php
    if ($result->num_rows > 0) {  ?>

                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Order Name</th>
                            <th>Order Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
        <?php
        while ($row = $result->fetch_assoc()) {  
            ?>
                <tr>
                    <td><?php echo $row["order_id"]; ?></td>
                    <td><?php echo $row["product_name"]; ?></td>
                    <td><?php echo $row["order_date"]; ?></td>
                    <td><?php echo $row["order_price"]; ?></td>
                    <td><?php echo $row["status"]; ?></td>                                        
                    <td><a href="view_product.php?id=<?php echo $row["order_id"]; ?>">View</a></td>
                </tr>
        <?php 
        }    
        ?>
            </tbody>
        </table>
        <?php
    }                  
else {
?>
    <center><h3>You are not Ordered Anything</h3></center>
<?php
}

?>
            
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