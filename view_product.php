<?php
    include("header.php");
    include("connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Explorer - E-commerce</title>
    <style>

        main {
            margin: 50px;
            margin-left: 200px;
            margin-right: 100px;
        }
        h1 {
            margin-bottom: 60px;
            font-size: 40px;
        }
        .product-details {
            display: flex;
            gap: 100px;
            margin: 20px;
        }
        .product-image img {
            margin-top: 120px;
            max-width: 100%;
            height: auto;
        }
        .product-info {
            flex-grow: 1;
            margin: 100px;
            font-size: large;
        }
        p {
            margin: 10px;
        }
        .product-info button {
            background-color: #13416e;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
            margin-top: 10px;
        }
        .product-info button:hover {
            background-color: #16508a;
        }
        .description {
            /* margin-right: 100px; */
            font-style: italic;
            font-size: 22px;
        }
        .btn a {
            color: #fff;
            text-decoration: none;
            font-weight: normal;
        }
        button {            
            background-color: #444;
            width: 200px;
        }
        .btn{
            /* display: flex;
            justify-content: center; */
            align-items: center;
            margin-top:8px;
        }

    </style>
</head>
<body>
<?php
    $id = $_GET['id'];
    $sql = "SELECT * FROM products where id = $id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
            $product_name = $row["product_name"];
            $product_description = $row["product_description"];
            $product_price = $row["product_price"];
            $product_image = $row["product_image"];
            ?>
    <main>
        <section class="product-details">
            <div class="product-image">
                <img src="admin-side/<?php echo $product_image; ?>" width="350px" alt="Product Image">
            </div>
            <div class="product-info">
                <h1><?php echo $product_name; ?></h1>
                <!-- <p>Category: Electronics</p><br> -->
                <p class="description"><?php echo $product_description; ?></p>
                <h3>Price ₹ : <?php echo $product_price; ?></h3>
                <div class="btn"><a href="buy_now.php?id=<?php echo $id;?>"><button>Buy Now</button></a></div>
                <div class="btn"><a href="add_to_cart.php?id=<?php echo $id;?>"><button>Add to Cart</button></a></div>
            </div>
        </section>
    </main>
<?php 
    }
?>
</body>
</html>

<?php
    include("footer.php");
?>