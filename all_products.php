<?php
include("connection.php");
?>
    <style>

        .container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-left: 130px;
            margin-right: 130px;
            justify-content: center;
        }
        .list-body {
            margin: 20px;
            padding: 20px;
        }

        .product-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 10px;
        }

        .product-card {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 250px;
            height: 270px;
            transition: transform 0.1s;
            cursor: pointer;
        }
        .product-card:hover {
            transform: scale(1.05);
            transition: 0.2s;
        }

        .product-card img {
            max-width: 35%;
            height: auto;
        }

        .product-card button {
            background-color: #13416e;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
            /* margin-top: 10px; */
            
        }
        .desc {
            height: 40px;
        }
        .product-card button:hover {
            background-color: #16508a;
        }
        a {
            color: #383838;
            text-decoration: none;
            font-weight: bold;
        }
        h2 {
            height: 50px;
        }
    </style>

    <h1 align="center">Our All Products</h1>
<div class="container">
<?php
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc())
        {
            $product_id = $row["id"];
            $product_name = $row["product_name"];
            $product_description = $row["product_description"];
            $product_price = $row["product_price"];
            $product_image = $row["product_image"];
            ?>
            <div class="list-body">
            <a href="view_product.php?id=<?php echo $row["id"];?>">
            <section class="product-list">
                <div class="product-card">
                    <img src="Admin-Side/<?php echo $product_image; ?>" alt="$product_image">
                    <h2><?php echo $product_name; ?></h2>
                    <!-- <p class="desc"><?php echo $product_description; ?></p> -->
                    <p><h3>Price: ₹ <?php echo number_format($product_price, 2); ?></h3></p>
                    <a href="add_to_cart.php?id=<?php echo $product_id;?>"><button>Add to Cart</button></a>
                </div>
                
                <!-- Repeat product cards for each product -->
            </section></a>
            </div>
        <?php }
        } else {
            echo "Product not found.";
    }
?> </div>  <?php
    $conn->close();
?>