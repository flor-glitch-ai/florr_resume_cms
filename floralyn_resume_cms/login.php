
<?php
session_start();
require_once __DIR__ . '/database.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $db = (new Database())->connect();

    $stmt = $db->prepare(
        "SELECT id, username, password_hash
         FROM admin_users WHERE username = ? LIMIT 1"
    );

    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header('Location: admin.php');
        exit;
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login | Resume Portfolio</title>
<link rel="stylesheet" href="assets/admin.css">
</head>
<body>

<div class="wrap">
    <section>
        <h2>Administrator Login</h2>
        <p>Sign in to manage your portfolio information.</p>

        <?php if ($error): ?>
            <div class="ok" style="background:#fee2e2;color:#991b1b">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label>
                Username
                <input type="text" name="username" required>
            </label>

            <label>
                Password
                <input type="password" name="password" required>
            </label>

            <button type="submit">Sign In</button>
        </form>

        <p style="margin-top:20px;text-align:center">
            <a href="index.php">Back to Portfolio</a>
        </p>
    </section>
</div>

</body>
</html>
