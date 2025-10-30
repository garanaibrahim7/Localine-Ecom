<?php
session_start();

if (@$_SESSION['username']) {
    include("header.php");
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Shopping Cart</title>
        <style>
            /* h1, h2, p, ul, li, a, button, img {
                margin: 0;
                padding: 0;
                border: 0;
                outline: 0;
            } */

            body {
                font-family: Arial, sans-serif;
                background-color: #fff;
                color: #333;
            }

            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 20px;
            }

            header {
                background-color: #fff;
                color: black;
                padding: 10px 0;
                text-align: center;
                margin-top: 50px;
            }

            .cart {
                background-color: #ffffff;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                padding: 20px;
                margin: 20px;
                border-radius: 4px;
            }

            .cart h2 {
                font-size: 24px;
                margin-bottom: 20px;
            }

            .cart-item {
                display: flex;
                margin-bottom: 20px;
                align-items: center;
            }

            .cart-item img {
                max-width: 100px;
                margin-right: 20px;
            }

            .item-details {
                flex-grow: 1;
            }

            .item-details h2 {
                margin-top: 10px;
                font-size: 18px;
            }

            .remove-button {
                background-color: red;
                color: #ffffff;
                border: none;
                padding: 5px 10px;
                cursor: pointer;
                border-radius: 4px;
                font-size: 14px;
            }

            .remove-button:hover {
                background-color: #ff3333;
            }

            .cart-total {
                text-align: right;
                font-size: 18px;
                margin-top: 20px;
                margin-right: 50px;
            }

            .checkout-button {
                background-color: #13416e;
                color: #ffffff;
                border: none;
                padding: 10px 20px;
                cursor: pointer;
                border-radius: 4px;
                font-size: 16px;
                margin-top: 20px;
                margin-left: 25px;
            }

            .checkout-button:hover {
                background-color: #16508a;
            }
        </style>
    </head>

    <body>
        <header>
            <h1>Shopping Cart</h1>
        </header>
        <main>
            <?php
            $name = $_SESSION['username'];
            include("connection.php");
            $query = "SELECT * FROM user_cart WHERE username = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $name);
            $stmt->execute();
            $resultOuter = $stmt->get_result();

            if ($resultOuter->num_rows > 0) {
                while ($rowOuter = $resultOuter->fetch_assoc()) {
                    $id = $rowOuter["product_id"];
                    $sql = "SELECT * FROM products WHERE id = ?";
                    $stmtInner = $conn->prepare($sql);
                    $stmtInner->bind_param("i", $id);
                    $stmtInner->execute();
                    $resultInner = $stmtInner->get_result();

                    if ($resultInner->num_rows === 1) {
                        $rowInner = $resultInner->fetch_assoc();
                        $product_name = $rowInner["product_name"];
                        $product_price = $rowInner["product_price"];
                        $product_image = $rowInner["product_image"];
                        $total = $total + $product_price;
                        ?>
                        <div class="cart">
                            <div class="cart-item">
                                <input type="checkbox" class="item-checkbox" value=<?= $product_name ?>>
                                <img src="admin-side/<?php echo $product_image; ?>" alt="Product 1">
                                <div class="item-details">
                                    <h2><?php echo $product_name; ?></h2>
                                    <p>Price: ₹ <?php echo $product_price; ?></p>
                                </div>
                                <a href="remove_cart.php?id=<?php echo $id; ?>"><button class="remove-button">Remove</button></a>
                            </div>
                        </div>
                        <?php
                    }
                    $stmtInner->close(); // Close the inner statement
                }

                $stmt->close(); // Close the outer statement
                ?>

                <div class="cart-total">
                    <h2>Total : ₹ <?php echo $total; ?></h2>
                </div>

                <button class="checkout-button" id="checkout-button">Checkout Selected</button>
                <button class="checkout-button" id="checkout-all-button">Checkout All</button>
            </main>
            <?php
            } else { ?>
            <h2>No Items in Cart </h2>
        <?php }
            ?>

        <script>
            var checkoutButton = document.getElementById("checkout-button");
            var itemCheckboxes = document.querySelectorAll(".item-checkbox");

            function handleCheckout() {
                var selectedItems = [];
                console.log(itemCheckboxes)

                itemCheckboxes.forEach(function (checkbox, index) {
                    if (checkbox.checked) {
                        var itemId = index + 1;
                        selectedItems.push(itemId);
                    }
                });

                if (selectedItems.length > 0) {
                    alert("Checkout selected items: " + selectedItems.join(", "));
                } else {
                    alert("No items selected for checkout.");
                }
            }
            function handleCheckoutAll() {
                var allItems = [];
                console.log(itemCheckboxes)
                itemCheckboxes.forEach(function (_, index) {
                    var itemId = index + 1;
                    allItems.push(itemId);
                });

                if (allItems.length > 0) {
                    confirm("Checkout all items: " + allItems.join(","));
                } else {
                    alert("No items in the cart.");
                }
            }
            checkoutButton.addEventListener("click", handleCheckout);
            checkoutAllButton.addEventListener("click", handleCheckoutAll);

        </script>
    </body>

    </html>

    </html>

    <?php
    include("footer.php");
} else {
    header("Location: login.php");
    exit();
}
?>