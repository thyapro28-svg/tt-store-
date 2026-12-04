<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if (!empty($_SESSION['customer_id'])) {
    header('Location: ../customer/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-zA-Z0-9_]{3,40}$/', $username)) {
        $error = 'Username must be 3–40 characters using letters, numbers, or underscores.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO customers (username, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['customer_id'] = (int) db()->lastInsertId();
            $_SESSION['customer_name'] = $username;
            header('Location: ../customer/dashboard.php');
            exit;
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000' ? 'That username or email is already registered.' : 'Could not create your account. Please try again later.';
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create account | T.T STORE TOPUP</title><style>
*{box-sizing:border-box}body{margin:0;background:#0b1020;color:#f7f8ff;font-family:Arial,sans-serif;min-height:100vh;display:grid;place-items:center;padding:20px}.panel{width:min(100%,430px);background:#141d35;border:1px solid #ffffff20;border-radius:18px;padding:28px}h1{color:#c4b5fd;margin-top:0}p{color:#aab5ce}label{display:block;margin:16px 0 7px}input{width:100%;padding:13px;border-radius:9px;border:1px solid #465276;background:#0b1020;color:white}button{margin-top:20px;width:100%;padding:14px;border:0;border-radius:9px;background:#8b5cf6;color:white;font-weight:bold;cursor:pointer}.error{background:#51252f;padding:12px;border-radius:8px;color:#ffd5dc}.link{color:#c4b5fd}
</style></head><body><main class="panel"><h1>✨ Join T.T STORE TOPUP</h1><p>Create an account to view your orders.</p>
<?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>
<form method="post" autocomplete="on">
<label>Username</label><input name="username" required minlength="3" maxlength="40" autocomplete="username">
<label>Email</label><input type="email" name="email" required autocomplete="email">
<label>Password</label><input type="password" name="password" required minlength="8" autocomplete="new-password">
<button type="submit">Create account</button></form>
<p>Already registered? <a class="link" href="login.php">Log in</a></p><p><a class="link" href="../index.php">← Back to store</a></p></main></body></html>
