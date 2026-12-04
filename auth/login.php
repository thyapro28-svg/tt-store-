<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if (!empty($_SESSION['customer_id'])) {
    header('Location: ../customer/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    try {
        $stmt = db()->prepare('SELECT id, username, password_hash FROM customers WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $customer = $stmt->fetch();
        if ($customer && password_verify($password, $customer['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['customer_id'] = (int) $customer['id'];
            $_SESSION['customer_name'] = $customer['username'];
            header('Location: ../customer/dashboard.php');
            exit;
        }
        $error = 'Email or password is incorrect.';
    } catch (RuntimeException $e) {
        $error = $e->getMessage();
    } catch (PDOException $e) {
        $error = 'Could not connect to the database yet. Please try again later.';
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Log in | T.T STORE TOPUP</title><style>
*{box-sizing:border-box}body{margin:0;background:#0b1020;color:#f7f8ff;font-family:Arial,sans-serif;min-height:100vh;display:grid;place-items:center;padding:20px}.panel{width:min(100%,430px);background:#141d35;border:1px solid #ffffff20;border-radius:18px;padding:28px}h1{color:#c4b5fd;margin-top:0}p{color:#aab5ce}label{display:block;margin:16px 0 7px}input{width:100%;padding:13px;border-radius:9px;border:1px solid #465276;background:#0b1020;color:white}button{margin-top:20px;width:100%;padding:14px;border:0;border-radius:9px;background:#8b5cf6;color:white;font-weight:bold;cursor:pointer}.error{background:#51252f;padding:12px;border-radius:8px;color:#ffd5dc}.link{color:#c4b5fd}
</style></head><body><main class="panel"><h1>Welcome back!</h1><p>Log in to your T.T STORE TOPUP account.</p>
<?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>
<form method="post" autocomplete="on"><label>Email</label><input type="email" name="email" required autocomplete="email"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button type="submit">Log in</button></form>
<p>New here? <a class="link" href="register.php">Create an account</a></p><p><a class="link" href="../index.php">← Back to store</a></p></main></body></html>
