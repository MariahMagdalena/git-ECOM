<?php
require("connection.php");
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        display: flex;
    }

    /* SIDEBAR */
    .sidebar {
        width: 250px;
        height: 100vh;
        background: #1e1e2f;
        color: white;
        position: fixed;
        left: 0;
        top: 0;
        padding-top: 20px;
        transition: 0.3s;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .sidebar ul {
        list-style: none;
    }

    .sidebar ul li {
        padding: 15px 20px;
    }

    .sidebar ul li a {
        color: white;
        text-decoration: none;
        display: block;
        transition: 0.2s;
    }

    .sidebar ul li:hover {
        background: #34344a;
    }

    .logout {
        position: absolute;
        bottom: 20px;
        width: 100%;
    }

    /* CONTENT */
    .content {
        margin-left: 250px;
        padding: 20px;
        width: 100%;
    }

    /* BURGER BUTTON */
    .burger {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        font-size: 24px;
        cursor: pointer;
        color: black;
        z-index: 1000;
    }

    /* MOBILE */
    @media (max-width: 768px) {
        .sidebar {
            left: -250px;
        }

        .sidebar.active {
            left: 0;
        }

        .content {
            margin-left: 0;
        }

        .burger {
            display: block;
        }
    }
</style>
</head>

<body>

<div class="burger" onclick="toggleSidebar()">☰</div>

<div class="sidebar" id="sidebar">
    <h2>ShopLift</h2>
    <ul>
        <li><a href="shop.php">SHOP</a></li>
        <li><a href="cart.php">CART</a></li>
        <li><a href="orders.php">ORDERS</a></li>
        <li><a href="rate_orders.php">RATE ORDERS</a></li>

        <?php
        if ($_SESSION['role'] == 'seller') {
            echo '<li><a href="add_product.php">ADD PRODUCT</a></li>';
            echo '<li><a href="my_products.php">MY PRODUCTS</a></li>';
        } else {
            echo '<li><a href="start_selling.php">START SELLING</a></li>';
        }
        ?>

        <li class="logout"><a href="logout_module.php">LOG OUT</a></li>
    </ul>
</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("active");
}
</script>

</body>
</html>