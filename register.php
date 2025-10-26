<link rel="stylesheet" href="register_styless.css">

<?php include('db_connection.php'); ?>
<a class = "home" href="index.php">Go Back</a>
<form method="POST" action="register.php" onsubmit="return validateForm();">
    <h2>Register with Us</h2>
    Username: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" id="password" name="password" required><br>
    Confirm Password: <input type="password" id="confirm_password" name="confirm_password" required><br>
    <p id="error_message" style="color: red;"></p>
    <input type="submit" value="Register">
    <p class="goto">If you already have an account, <a href="user_login.php">Click Here</a></p>
</form>


<script>
function validateForm() {
    var password = document.getElementById('password').value;
    var confirmPassword = document.getElementById('confirm_password').value;
    var email = document.getElementsByName('email')[0].value;
    var errorMessage = document.getElementById('error_message');
    var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    var emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    
    errorMessage.textContent = '';

    // Email validation
    if (!emailRegex.test(email)) {
        errorMessage.textContent = 'Please enter a valid email address.';
        return false;
    }

    // Password validation
    if (!passwordRegex.test(password)) {
        errorMessage.textContent = 'Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, and  number.';
        return false;
    }

    // Password match validation
    if (password !== confirmPassword) {
        errorMessage.textContent = 'Passwords do not match!';
        return false;
    }

    

    return true;
}
</script>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color: red;'>Please enter a valid email address.</p>";
        exit;
    }

    // Password validation
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
        echo "<p style='color: red;'>Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, and one number.</p>";
        exit;
    }

    // Password match validation
    if ($password !== $confirm_password) {
        echo "<p style='color: red;'>Passwords do not match.</p>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = 'user'; 

    try {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $hashed_password, $role]);
        echo "Registration successful!";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

