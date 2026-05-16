<?php
include("connection.php");
$promt = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['user_name'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $middle_name = $_POST['middle_name'];
    $email = $_POST['email'];
    $role = "Buyer";
    $password = $_POST['password'];
    $Repassword = $_POST['Repassword'];

    if ($password != $Repassword) $promt = "Password And Re Enter Password does not match";
    else {
        $stmt = $conn->prepare("
                INSERT INTO users (username, firstname, lastname, middlename, email, role, password)
                VALUES (?, ?, ?, ?, ?, ?, ?) ");
        $stmt->bind_param("sssssss", $username, $first_name, $last_name, $middle_name, $email, $role, $password);

        if ($stmt->execute()) {
            header("Location: login_module.php");
        } else {
            $promt = "Error inserting annoucement";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action=<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?> method="POST">
        <label for="user_name">Username</label>
        <input type="text" name="user_name" placeholder="Enter Username" required>
        <label for="first_name">First Name</label>
        <input type="text" name="first_name" placeholder="Enter First Name" required>
        <label for="last_name">Last Name</label>
        <input type="text" name="last_name" placeholder="Enter Last Name" required>
        <label for="middle_name">Middle Name</label>
        <input type="text" name="middle_name" placeholder="Enter Middle Name" required>
        <label for="email">Email Address</label>
        <input type="email" name="email" placeholder="Enter Email Address" required>
        <label for="password">Password</label>
        <input type="text" name="password" placeholder="Enter Password" required>
        <label for="reenter">ReEnter Password</label>
        <input type="text" name="Repassword" placeholder="ReEnter Password" required>

        <input type="submit" name="Log In" value="Login">
        <?php echo $promt; ?>
    </form>
</body>

</html>