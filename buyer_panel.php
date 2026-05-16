<?php
require("connection.php");
include("header.php");
require('auth.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="content">
    <h1 class="title">Welcome, <?php echo $_SESSION['username']?></h1>

    <div class="grid">

        <!-- SAMPLE ITEMS (replace with DB loop later) -->
        <div class="card">
            <img src="https://via.placeholder.com/200" alt="">
            <h3>BMW M5 GT evo</h3>
            <p>₱100,000,000</p>
            <button>Add to Cart</button>
        </div>

        <div class="card">
            <img src="https://via.placeholder.com/200" alt="">
            <h3>Ford Mustang GT</h3>
            <p>₱15,000,000</p>
            <button>Add to Cart</button>
        </div>

        <div class="card">
            <img src="https://via.placeholder.com/200" alt="">
            <h3>Toyota mk4</h3>
            <p>₱300</p>
            <button>Add to Cart</button>
        </div>

    </div>
</div>

</body>
</html>