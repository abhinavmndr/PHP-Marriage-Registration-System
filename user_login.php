<link rel="stylesheet" href="user_login_styles.css">
<?php include('db_connection.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<a class = "home" href="index.php">Go Back</a>
<form method="POST" action="user_login.php">
        <h2>Sign in</h2>
        Username: <input type="text" name="username" required>
        Password: <input type="password" name="password" required>
        <input type="submit" value="Login">
        <p class="goto">If you are not already registered, <a href="register.php">Click Here</a></p>
    </form>

<p class="errorMsg">
<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] == 'admin') {
            echo "Invalid credentials!";
        } else {
            header('Location: dashboard.php');
        }
    } else {
        echo "Invalid credentials!";
    }
}
?>
</p>
</body>
</html>