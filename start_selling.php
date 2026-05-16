<?php

require("connection.php");
include("header.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Selling</title>
</head>

<body>
    <form action="" method="POST">
        <p>Kunwari dito may validation if legal ang i ssell na product and also kung legal age paracticing gittt </p>
        <input type="submit" name="StartSelling" value="Start Selling">
    </form>
</body>

</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("UPDATE users set role = 'seller' WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    header("location: login_module.php");
}

?>