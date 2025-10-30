<?php
session_start();
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Localine</title>
    <style>
        /* body, h1, h2, p, ul, li, a, button, input, textarea {
            margin: 0;
            padding: 0;
            border: 0;
            outline: 0;
        } */

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background-color: #232f3e;
            color: #ffffff;
            padding: 10px 0;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .nav {
            list-style: none;
            display: flex;
        }

        .nav li {
            margin-right: 20px;
        }

        .nav a {
            color: #ffffff;
            text-decoration: none;
        }

        .order-summary {
            background-color: #ffffff;
            padding: 20px;
            margin: 20px;
            border-radius: 4px;
        }

        .order-summary h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .order-items {
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            padding: 20px 0;
        }

        .order-item {
            display: flex;
            margin-bottom: 20px;
        }

        .order-item img {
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

        .order-total {
            text-align: right;
            font-size: 18px;
            margin-top: 20px;
        }

        .order-total p {
            font-weight: bold;
        }

        .shipping-address {
            margin-top: 30px;
        }

        .shipping-address h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .order-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .order-body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 70vh;
            margin-top: 30px;
        }

        .order-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        .edit_address {
            max-width: 100%;
            margin: 0 auto;
            margin-right: 25px;
        }

        h4 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="name"],
        input[type="contact"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        button {
            background-color: #13416e;
            color: white;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
            width: 50%;
            font-size: 16px;
            border-radius: 4px;
            margin-top: 20px;
            margin: 10px;
            ;
        }

        button:hover {
            background-color: #16508a;
        }

        .edit_addr {
            display: none;
        }
    </style>
</head>

<body>

    <?php
    include('connection.php');

    if (isset($_SESSION['username'])) {
        $id = $_GET['id'];
        $sql = "SELECT * FROM products where id = $id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            $product_name = $row["product_name"];
            $product_description = $row["product_description"];
            $product_price = $row["product_price"];
            $product_image = $row["product_image"];

            $s_name = $_SESSION['username'];

            $query = "SELECT name, contact, address FROM users WHERE name = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $s_name);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                $name = $row["name"];
                $contact = $row["contact"];
                $address = $row["address"];
                $date = date('d-M-Y');
            }
        }
    } else {
        header("Location: login.php");
    }

    ?>

    <div class="order-body">
        <div class="order-container">

            <main>
                <div class="order-summary">
                    <h1>Your Order Summary</h1>

                    <!-- Order Items -->
                    <div class="order-items">
                        <div class="order-item">
                            <img src="Admin-side/<?php echo $product_image; ?>" alt="Product 1">
                            <div class="item-details">
                                <h2><?php echo $product_name; ?></h2>
                                <p>Price: ₹<?php echo $product_price; ?></p>
                                <p>Quantity: 1</p>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="shipping-address">
                        <h2>Shipping Address</h2>
                        <address>
                            <?php echo $name; ?><br>
                            <?php echo $contact; ?><br><br>
                            <?php echo $address; ?>
                        </address>
                    </div>

                    <!-- Order Total -->
                    <div class="order-total">
                        <h2>Order Total:</h2>
                        <p>₹ <?php echo $product_price; ?></p>
                    </div>
                </div>
            </main>

            <form class="edit_address" action="do_order.php" method="post">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="checkbox" id="edit_box" name="edit_addr"> Do You Want to Deliver Product at Other Address
                <div class="edit_addr" id="edit_div">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="name" id="name" name="name">
                    </div>
                    <div class="form-group">
                        <label for="address">Address:</label>
                        <textarea id="address" name="address" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact:</label>
                        <input type="contact" id="contact" name="contact">
                    </div>
                </div>
                <div class="order-actions">
                    <button class="button primary-button">Cancel</button>
                    <button type="submit">Place Your Order</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const toggleCheckbox = document.getElementById("edit_box");
        const targetDiv = document.getElementById("edit_div");

        toggleCheckbox.addEventListener("change", function () {
            if (toggleCheckbox.checked) {
                targetDiv.style.display = "block";
            } else {
                targetDiv.style.display = "none";
            }
        });

    </script>
</body>

</html>

<?php
include('footer.php');
?>