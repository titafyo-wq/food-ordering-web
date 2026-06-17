<?php session_start();
$host = 'localhost'; $dbname = 'gurshago'; $username = 'root'; $password = '';
$conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if($admin && password_verify($pass, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid admin credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Login</title><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/admin.css"></head>
<body class="admin-bg">
    <div class="auth-card"><h2>Admin <span class="highlight">Login</span></h2>
        <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>
        <form method="POST"><input type="email" name="email" placeholder="Admin Email" required><input type="password" name="password" placeholder="Password" required><button type="submit" class="btn btn-primary w-100">Login</button></form>
    </div>
</body>
</html>