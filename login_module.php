<?php
require("connection.php");
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["username"]);
    $pass = trim($_POST["password"]);

    if (empty($name)) {
        $error = "Username must not be empty";
    } elseif (empty($pass)) {
        $error = "Password must not be empty";
    } else {

        $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($pass == $row['password']) {

                $_SESSION["username"] = $name;

                $stmt = $conn->prepare("SELECT user_id,role,firstname,lastname FROM users WHERE username = ?");
                $stmt->bind_param("s", $name);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();

                $_SESSION["role"] = $user["role"];
                $_SESSION["user_id"] = $user['user_id'];
                $_SESSION["firstname"] = $user["firstname"];
                $_SESSION["lastname"] = $user["lastname"];

                header("Location: buyer_panel.php");
                exit;
            } else {
                $error = "Invalid Password";
            }
        } else {
            $error = "Invalid Username";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>

</head>

<style>
    body {
        height: 100vh;
        background: #1e1e2f;
        display: flex;
        justify-content: center;
        align-items: center;
    }
</style>

<body>

    <div class="login-container">
        <h2>Login</h2>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">

            <label>Username</label>
            <input type="text" name="username" placeholder="Enter your username">

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password">

            <button type="submit">Log In</button>

            <div class="link">
                <a href="create_account.php">Create Account</a>
            </div>

            <?php if (!empty($error)) { ?>
                <div class="error"><?php echo $error; ?></div>
            <?php } ?>

        </form>
    </div>

</body>

</html>