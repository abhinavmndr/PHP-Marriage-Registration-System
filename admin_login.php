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
<form method="POST" action="admin_login.php">
        Admin Username: <input type="text" name="username" required>
        Admin Password: <input type="password" name="password" required>
        <input type="submit" value="Login">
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
        if ($user['role'] == 'user') {
            echo "Invalid credentials!";
        } else {
            header('Location: admin_dashboard.php');
        }
    } else {
        echo "Invalid credentials!";
    }
}
?>
</p>
</body>
</html>