<?php
    session_start();
    include('admin_header.php');
    include('connection.php');
    if (isset($_SESSION['admin_name'])) {

    $admin_name = $_SESSION['admin_name'];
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
        main {
            max-width: 1100px;
            margin: 20px auto;
            /* margin-left: 360px; */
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
            <h1><?php echo "Welcome, " . $admin_name . " To Admin Panel"; ?></h1>
            <a href="admin_logout.php" class="logout-link">Logout</a>
        </div>
    </header>

<?php
    $sql = "SELECT * FROM user_orders";
    $result = $conn->query($sql);
        $total=0;
    if ($result->num_rows > 0) {  ?>

        <main>
            <section class="order-history">
            <h2>Order History</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Order Name</th>
                            <th>Order Date</th>
                            <th>Order Amount</th>
                            <th>Order By</th>
                            <th>Order From</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
        <?php
        while ($row = $result->fetch_assoc()) {  
            $price = $row["order_price"];
            $total = $total + $price;
            ?>
                <tr>
                    <td><?php echo $row["order_id"]; ?></td>
                    <td><?php echo $row["product_name"]; ?></td>
                    <td><?php echo $row["order_date"]; ?></td>
                    <td><?php echo $price; ?></td>
                    <td><?php echo $row["by_user"]; ?></td>
                    <td><?php echo $row["user_address"]; ?></td>
                    <td><?php echo $row["status"]; ?></td>                                        
                    <td><a href="approve_order.php?id=<?php echo $row["order_id"]; ?>">Approve</a></td>
                </tr>
        <?php 
        }        
    }
    ?>            <tr><td colspan="6"></td><td><b>Order Total : </b></td><td><?php echo $total; ?></td></tr>     
            </tbody>
        </table>
    </section>
</main> 
<?php
}
else {
    header("Location: admin_login.php");
}
$conn->close();
    include("admin_footer.php");
?>