<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    if ($username === "admin" && $password === "admin123") {
        // Set session
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;

        // Set cookie if "remember me" checked (lasts 7 days)
        if ($remember) {
            setcookie("remembered_user", $username, time() + (7 * 24 * 60 * 60), "/");
        }

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials.";
    }
}

// Pre-fill username if cookie exists
$savedUser = $_COOKIE['remembered_user'] ?? '';
?>
<!DOCTYPE html>
<html>
<body>
    <h3>Login</h3>
    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        Username: <input type="text" name="username" value="<?= htmlspecialchars($savedUser) ?>"><br><br>
        Password: <input type="password" name="password"><br><br>
        <input type="checkbox" name="remember" <?= $savedUser ? 'checked' : '' ?>> Remember Me<br><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>