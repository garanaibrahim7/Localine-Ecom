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
            max-width: 1000px;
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
        .products h2 {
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

        a {
            text-decoration: none;
            color: #000;
            font-weight: bold;
        }

        .btn a {
            color: #fff;
            text-decoration: none;
            font-weight: normal;
        }
        button {            
            background-color: #444;            
        }
        .btn{
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top:30px;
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
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {  ?>

        <main>            
            <section class="products">
            <h2>All Products</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Product Description</th>
                            <th>Price</th>
                            <th>Seller</th>                            
                            <th>Stock</th>
                            <th>View in Detail</th>
                            <th>Edit Details</th>
                            <th>Delete Product</th>                            
                        </tr>
                    </thead>
                    <tbody>
        <?php
        while ($row = $result->fetch_assoc()) {  
            ?>
                <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td><?php echo $row["product_name"]; ?></td>
                    <td><?php echo $row["product_description"]; ?></td>
                    <td><?php echo $row["product_price"]; ?></td>
                    <td><?php echo $row["seller"]; ?></td>
                    <td><?php echo $row["stock"]; ?></td>                                        
                    <td><a href="../view_product.php?id=<?php echo $row["id"]; ?>">View</a></td>
                    <td><a href="edit_product.php?id=<?php echo $row["id"]; ?>">Edit</a></td>
                    <td><a href="delete_product.php?id=<?php echo $row["id"]; ?>">Delete</a></td>
                </tr>
        <?php 
        }        
    }
    ?>                 
            </tbody>
        </table>

        <div class="btn"><button><a href="add_product.php">Add a New Product</a></button></div>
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