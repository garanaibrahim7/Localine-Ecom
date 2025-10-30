<?php  error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE); ?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Localine - Everything at your DoorStep</title>
	<style>
		.hul{
			list-style-type : none;
			margin: 10px;
			margin-top: 30px;
			padding: 8px;
			width: 98%;
			background-color: #183a5d;
			position:sticky;
			height:10%;
			overflow: hidden;
			top:0;
			border-radius: 10px;
		}
		.hul li{
			float: right;
			align-content: center;
		}

		.header-img, .menu-button, .img_op {
			padding: 5px;
			position:sticky;	
			filter: drop-shadow(2px 5px 2px black);
		}
		.img_op {
			margin-top: 8px;
			margin-right: 15px;
		}
		.tg{
			padding: 0%;
			color: rgb(0, 0, 0);
			margin-top: 30px;
			margin-left: 100px;
			float: left;
		}
		.menu-button{
			margin-bottom: 5px;
			margin-left: 8px;
			margin-right: 10px;
		}
		.search{
			display: flex;
			float:right;

			width: 30%;
			height: 40px;
			margin: 10px 0;
			margin-right: 180px;
			border: none;
			border-radius: 6px;
			align-items: center;
			justify-content:center;
			box-shadow: 0px 4px 10px 1px rgba(0, 0, 2, 2);
		}
		.active .search{
			background: #f1f1f1;
		}

		.search ion-icon{
			display: none;
		}

		.search #search{
			display: flex;
			width: 100%;
			height: 100%;
			border: none;
			font-weight: bold;
			padding-left: 20px;
			background: #f1f1f1;
			border-radius: 6px;
		}


		/* Footer-css >> */

		footer {
    background-color: #232f3e;
    color: #ffffff;
    padding: 20px 0;
	}

		.footer-container {
			display: flex;
			justify-content: space-around;
		}

		.footer-section {
			max-width: 300px;
		}

		.footer-section h3 {
			font-size: 18px;
			margin-bottom: 10px;
		}

		.footer-section p {
			font-size: 14px;
			margin-bottom: 5px;
		}

		.footer-section ul {
			list-style: none;
			padding: 0;
		}

		.footer-section li {
			margin-bottom: 5px;
		}

		.copyright {
			text-align: center;
			margin-top: 20px;
		}

		footer {
			background-color: #232f3e;
			color: #ffffff;
			padding: 40px 0;
			margin-top: 50px;
		}

		.footer-container {
			display: flex;
			justify-content: space-around;
			flex-wrap: wrap;
		}

		.footer-section {
			max-width: 300px;
			margin-bottom: 20px;
		}

		.footer-section h3 {
			font-size: 20px;
			margin-bottom: 15px;
			border-bottom: 2px solid #ffffff;
			padding-bottom: 5px;
		}

		.footer-section p {
			font-size: 16px;
			line-height: 1.6;
			margin-bottom: 15px;
		}

		.footer-section ul {
			list-style: none;
			padding: 0;
		}

		.footer-section li {
			margin-bottom: 10px;
		}

		.copyright {
			text-align: center;
			margin-top: 40px;
			font-size: 14px;
		}

		/* Additional styling for links */
		.footer-section a {
			color: #ffffff;
			text-decoration: none;
			transition: color 0.3s ease;
		}

		.footer-section a:hover {
			color: #ff9900;
		}


		.menu-button{
			margin-bottom: 5px;
			margin-left: 8px;
			margin-right: 10px;
		}
		.menu {
			position: fixed;
			top: 0;
			left: -220px;
			width: 200px;
			height: 98%;
			border-right: 1px solid #ccc;
			border-radius:10px;
			list-style: none;
			padding: 0;
			z-index: 2;
			overflow-y: auto;
			transition: left 0.5s ease; 
			background-color: #183a5d;
			margin-top: 120px;
		}
		
		.dropdown-active {
			position: fixed;
			top: 0;
			left: -35px; 
			width: 200px;
			height: 98%;
			border-right: 1px solid #ccc;
			border-radius:10px; 
			transition: 0.4s ease;
			background-color: #203f5f;
		}

		.dropdown li a {
			font-size: 20px;
			font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
			display: inline-block;
			padding: 10px 20px; 
			margin-left: 10px;
			color: #fff;
			text-decoration: none;
			transition: transform 0.2s;
			filter: drop-shadow(1px 2px 10px black);
		}
		
		.dropdown li a:hover {
			transform: scale(1.1);
			filter: drop-shadow(1px 2px 15px black);
		}
	</style>
</head>
<body>
	
	<div id="home">

		<div id="menubar" class="menubar">
			<ul class="hul">	
				<img src="file-source/menu-ico.png" width="35" class="menu-button">
				<a href="home.php"><img src="file-source/logo.png" class="header-img" width="150"></a>
				
				<li><a href="shopping_cart.php"><img src="file-source/cart-ico.png" class="img_op" width="30"></a></li>				
				<li><a href="profile.php"><img src="file-source/acc-ico.png" class="img_op" width="30"></a></li>
				
				<div class="search">
					<ion-icon name="search-outline"></ion-icon>
					<input type="search" name="search" id="search" placeholder="Search">
				</div>

			</ul>
			
		</div>

		<div class="menu">
			<ul class="dropdown">
			  <li><a href="home.php"  style="color:white">Home</a></li>
			  <li><a href="Products.php"  style="color:white">Products</a></li>
			  <li><a href="shopping_cart.php"  style="color:white">My Cart</a></li>
			  <li><a href="my_order.php"  style="color:white">My Orders</a></li>
			</ul>
		</div>	

	<script src="script.js">
		document.body.addEventListener("click", function(event) {
            // Perform your desired action here
            alert("You clicked anywhere on the page!");
        });
	</script>

	