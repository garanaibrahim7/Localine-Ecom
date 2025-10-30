<?php
    include("admin_header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            padding-right: 45px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-style: Arial;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="file"] {
            margin-bottom: 15px;
        }

        button[type="submit"] {
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #444;
        }
        .btn {
            display: flex;
            justify-content: center;
            align-items: center;
        }


    </style>
</head>
<body>
<main>            
    <section class="products">
    <h1>Edit in Product</h1>

    <?php
        include('connection.php');

        $id = $_GET["id"];
        $sql = "SELECT * FROM products where id = '$id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if ($result->num_rows > 0) {

            $name = $row["product_name"];
            $desc = $row["product_description"];
            $price = $row["product_price"];
            $seller = $row["seller"];
            $stock = $row["stock"];
    ?>

    <form action="doedit_product.php" method="post" enctype="multipart/form-data">

        <input type = "hidden" name = "id" value = "<?php echo $id; ?>">

        <label for="product_name">Product Name:</label>
        <input type="text" id="product_name" name="product_name" value="<?php echo $name; ?>" required>

        <label for="product_description">Product Description:</label>
        <textarea id="product_description" name="product_description" required><?php echo $desc; ?></textarea>

        <label for="product_price">Product Price:</label>
        <input type="number" id="product_price" name="product_price" value="<?php echo $price; ?>" step="0.01" required>

        <label for="seller">Seller Name:</label>
        <input type="text" id="seller" name="seller" value="<?php echo $seller; ?>" required>

        <label for="stock">Available Stock:</label>
        <input type="number" id="stock" name="stock" value="<?php echo $stock; ?>" step="1" required>

        <b>Note :</b> Imgage Update Feature Available Soon. </br></br>
        <div class="btn"><button type="submit">Edit Product</button></div>
    </form>

    <?php
        } else {
            ?> <h3>Product Not Found ! </h3> <?php
        }

    ?>
</section>
</main>
</body>
</html>


<?php
    include("admin_footer.php");
?>