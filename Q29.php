<?php
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // a. Username min 8 characters
    if (strlen($username) < 8) {
        $errors[] = "Username must be at least 8 characters long.";
    }

    // b. Valid email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // c. Validate date of birth (must be a real date, not in the future)
    $dobDate = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$dobDate || $dobDate->format('Y-m-d') !== $dob) {
        $errors[] = "Please enter a valid date of birth (YYYY-MM-DD).";
    } elseif ($dobDate > new DateTime()) {
        $errors[] = "Date of birth cannot be in the future.";
    }

    // d. Valid phone length (assuming 10 digits, adjust as needed)
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = "Phone number must be exactly 10 digits.";
    }

    if (empty($errors)) {
        $success = true;
        // Here you would insert into database, e.g.:
        // $stmt = $pdo->prepare("INSERT INTO users (username, email, dob, phone) VALUES (?, ?, ?, ?)");
        // $stmt->execute([$username, $email, $dob, $phone]);
    }
}
?>
<!DOCTYPE html>
<html>
<body>
    <h3>Register</h3>
    <?php if ($success): ?>
        <p style="color:green;">Registration successful!</p>
    <?php endif; ?>
    <?php foreach ($errors as $err): ?>
        <p style="color:red;"><?= htmlspecialchars($err) ?></p>
    <?php endforeach; ?>
    <form method="POST" action="">
        Username: <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"><br><br>
        Email: <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"><br><br>
        Date of Birth: <input type="date" name="dob" value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>"><br><br>
        Phone: <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"><br><br>
        <input type="submit" value="Register">
    </form>
</body>
</html>