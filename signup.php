<?php
require 'db.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    $emailValid = filter_var($email, FILTER_VALIDATE_EMAIL);
    $passwordValid = !empty($password) && strlen($password) >= 8;

    if (!$emailValid) {
        $message = 'Please enter a valid email address.';
    } elseif (!$passwordValid) {
        $message = 'Password must be at least 8 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
        try {
            $stmt->execute([$email, $hash]);
            $message = 'Account created. You can now login.';
            $success = true;
        } catch (PDOException $e) {
            $message = 'An account with this email already exists.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
</head>
<body>
    <h1>Sign Up</h1>
    <?php if ($message): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Email: <input type="email" name="email" required value="<?= isset($email) ? htmlspecialchars($email, ENT_QUOTES, 'UTF-8') : '' ?>"></label><br>
        <label>Password: <input type="password" name="password" required minlength="8"></label><br>
        <button type="submit">Sign Up</button>
    </form>
    <p><a href="login.php">Already have an account? Login</a></p>
</body>
</html>
