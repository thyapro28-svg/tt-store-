<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_customer();

$packages = [
  'roblox_90' => ['game' => 'Roblox', 'name' => '90 Robux', 'price' => 1.40],
  'roblox_190' => ['game' => 'Roblox', 'name' => '190 Robux', 'price' => 2.40],
  'roblox_400' => ['game' => 'Roblox', 'name' => '400 Robux', 'price' => 5.00],
];
if (empty($_SESSION['order_csrf'])) $_SESSION['order_csrf'] = bin2hex(random_bytes(32));
$error = '';
$success = false;
$orderId = null;
$selectedPackage = $_POST['package'] ?? ($_GET['package'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    $packageKey = $_POST['package'] ?? '';
    $playerId = trim($_POST['player_id'] ?? '');
    if (!hash_equals($_SESSION['order_csrf'], $token)) {
        $error = 'Your session expired. Please refresh and try again.';
    } elseif (!isset($packages[$packageKey])) {
        $error = 'Please choose an available package.';
    } elseif ($playerId === '' || strlen($playerId) > 100 || !preg_match('/^[a-zA-Z0-9 _.-]+$/', $playerId)) {
        $error = 'Please enter a valid in-game username or Player ID.';
    } else {
        $item = $packages[$packageKey];
        try {
            $stmt = db()->prepare('INSERT INTO orders (customer_id, game, package_name, player_id, price_usd) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$_SESSION['customer_id'], $item['game'], $item['name'], $playerId, $item['price']]);
            $orderId = (int) db()->lastInsertId();
            $success = true;
            $_SESSION['order_csrf'] = bin2hex(random_bytes(32));
        } catch (Throwable $e) {
            $error = 'The order could not be saved. Please check that the database has been installed and configured.';
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Place an order | T.T STORE TOPUP</title><style>
*{box-sizing:border-box}body{margin:0;background:#090b18;color:#f8f8ff;font:15px/1.5 Arial,sans-serif;min-height:100vh;padding:24px}.wrap{max-width:650px;margin:35px auto}.panel{background:#14182b;border:1px solid #ffffff20;border-radius:20px;padding:26px}h1{margin-top:0;color:#c4b5fd}p,.muted{color:#a5abc2}label{display:block;margin:17px 0 7px;font-weight:bold}input,select{width:100%;padding:13px;border-radius:10px;border:1px solid #465276;background:#090b18;color:white;font-size:15px}.btn{width:100%;margin-top:22px;padding:14px;border:0;border-radius:10px;background:linear-gradient(110deg,#8b5cf6,#6366f1);color:white;font-weight:bold;font-size:15px;cursor:pointer}.msg{padding:13px;border-radius:10px;margin:15px 0}.error{background:#51252f;color:#ffd5dc}.success{background:#123c30;color:#bbf7d0}.hint{font-size:13px;color:#a5abc2;margin-top:7px}.links{display:flex;justify-content:space-between;gap:15px;margin-top:20px;flex-wrap:wrap}a{color:#c4b5fd}
</style></head><body><main class="wrap"><section class="panel"><h1>🛒 Place your order</h1><p>Choose a package and enter your Roblox username or Player ID.</p>
<?php if ($error): ?><div class="msg error"><?= h($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="msg success"><strong>Order #<?= (int)$orderId ?> saved!</strong><br>Your order is pending. T.T STORE TOPUP will confirm availability and send payment instructions. Do not pay until the order is confirmed.</div><p><a href="customer/dashboard.php">View your order history →</a></p>
<?php else: ?>
<form method="post">
<input type="hidden" name="csrf" value="<?= h($_SESSION['order_csrf']) ?>">
<label for="package">Choose package</label><select id="package" name="package" required><option value="">Select a Roblox package</option><?php foreach ($packages as $key => $item): ?><option value="<?= h($key) ?>" <?= ($selectedPackage === $key) ? 'selected' : '' ?>><?= h($item['name']) ?> — $<?= number_format($item['price'], 2) ?></option><?php endforeach; ?></select>
<label for="player_id">Roblox username / Player ID</label><input id="player_id" name="player_id" maxlength="100" required value="<?= h($_POST['player_id'] ?? '') ?>" placeholder="Enter your in-game username or ID"><div class="hint">Never enter or share your Roblox password.</div>
<button class="btn" type="submit">Submit order</button>
</form><?php endif; ?>
<div class="links"><a href="index.php">← Back to store</a><a href="auth/logout.php">Log out</a></div>
</section></main></body></html>
