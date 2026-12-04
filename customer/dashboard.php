<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_customer();

$orders = [];
$error = '';
try {
    $stmt = db()->prepare('SELECT id, game, package_name, player_id, price_usd, status, created_at FROM orders WHERE customer_id = ? ORDER BY id DESC LIMIT 30');
    $stmt->execute([$_SESSION['customer_id']]);
    $orders = $stmt->fetchAll();
} catch (Throwable $e) {
    $error = 'Order history will appear once the database is set up.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>My account | T.T STORE</title><style>
*{box-sizing:border-box}body{margin:0;background:#0b1020;color:#f7f8ff;font-family:Arial,sans-serif}header{padding:20px;background:#141d35;display:flex;justify-content:space-between;gap:12px;align-items:center}a{color:#c4b5fd}.wrap{max-width:900px;margin:auto;padding:28px 18px}.panel{background:#141d35;border:1px solid #ffffff20;border-radius:15px;padding:20px;margin:16px 0}.muted{color:#aab5ce}.pill{display:inline-block;padding:5px 10px;border-radius:20px;background:#28365a;font-size:12px}table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:12px;border-bottom:1px solid #ffffff18} .empty{padding:18px;color:#aab5ce}
</style></head><body><header><strong>✨ T.T STORE</strong><a href="../auth/logout.php">Log out</a></header><main class="wrap"><h1>Hello, <?= h($_SESSION['customer_name'] ?? 'Customer') ?>!</h1><p class="muted">Your customer dashboard</p>
<div class="panel"><h2>My orders</h2>
<?php if ($error): ?><p class="muted"><?= h($error) ?></p><?php elseif (!$orders): ?><p class="empty">You don't have any orders yet.</p><?php else: ?><div style="overflow-x:auto"><table><thead><tr><th>Order</th><th>Game</th><th>Package</th><th>Player ID</th><th>Price</th><th>Status</th><th>Date</th></tr></thead><tbody><?php foreach ($orders as $order): ?><tr><td>#<?= (int)$order['id'] ?></td><td><?= h($order['game']) ?></td><td><?= h($order['package_name']) ?></td><td><?= h($order['player_id'] ?? '') ?></td><td>$<?= number_format((float)$order['price_usd'],2) ?></td><td><span class="pill"><?= h(ucfirst($order['status'])) ?></span></td><td><?= h($order['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</div><p><a href="../index.php">← Back to store</a></p></main></body></html>
