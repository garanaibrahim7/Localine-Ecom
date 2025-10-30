<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <style>
       /* Reset default browser styles */
body, h1, img {
    margin: 0;
    padding: 0;
    border: 0;
}

/* Center content vertically and horizontally */
body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* Full viewport height */
    background-color: #fff;
}

.center-container {
    text-align: center;
}

/* Style the h1 text */
h1 {
    font-size: 24px;
    color: #333;
}

/* Style the image (you can adjust the size as needed) */
img {
    max-width: 100%;
    height: auto;
}

button {
    background-color: black;
    color: white;
    padding: 10px 5px;
    border: none;
    cursor: pointer;
    width: 35%;
    font-size: 14px;
    border-radius: 4px;
    margin-top: 20px;
}

button:hover {
    background-color: rgb(197, 197, 197);
    color: black;
}

</style>
</head>
<body>
    <div class="center-container">
        <img id="gif" src="file-source/order_success.gif" alt="Animated GIF">
        <h1>Your Order Placed Successfully</h1>
        <a href="home.php"><button>Continue Shopping</button></a>
    </div>

    <script>
        function freezeGif() {
            var animatedGif = document.getElementById("gif");
            var stillImageSrc = "file-source/order_success.jpg";
            animatedGif.src = stillImageSrc;
        }

        var startTime = null;
        function animate(timestamp) {
            if (!startTime) {
                startTime = timestamp;
            }
            if (timestamp - startTime < 1500) {
                requestAnimationFrame(animate);
            } else {
                freezeGif();
            }
        }
        requestAnimationFrame(animate);
    </script>
</body>
</html>