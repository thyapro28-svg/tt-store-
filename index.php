<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$isLoggedIn = !empty($_SESSION["customer_id"]);
$storeName = "T.T STORE TOPUP";
$telegram = "https://t.me/TethyaXD";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#090b18">
<title><?= htmlspecialchars($storeName) ?> — Gaming Top-ups</title>
<style>
:root{--bg:#090b18;--panel:#14182b;--panel2:#1b2038;--line:#ffffff18;--muted:#a5abc2;--white:#f8f8ff;--violet:#a78bfa;--pink:#f0abfc;--cyan:#67e8f9}
*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:radial-gradient(ellipse at 75% -10%,#382568 0,transparent 40%),var(--bg);color:var(--white);font:15px/1.5 Inter,system-ui,Arial,sans-serif}
a{color:inherit;text-decoration:none}.wrap{width:min(1120px,92%);margin:auto}
header{position:sticky;top:0;z-index:10;background:#090b18eF;backdrop-filter:blur(16px);border-bottom:1px solid var(--line)}
.nav{height:72px;display:flex;align-items:center;justify-content:space-between;gap:20px}.brand{font-size:22px;font-weight:900;letter-spacing:-1px}.brand b{color:var(--violet)}.links{display:flex;gap:24px;color:var(--muted);font-size:14px}.links a:hover{color:white}
.actions{display:flex;align-items:center;gap:10px}.currency{background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:9px;color:white}
.btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:11px;padding:12px 18px;background:linear-gradient(110deg,#8b5cf6,#6366f1);color:white;font-weight:800;cursor:pointer;box-shadow:0 8px 26px #7655db40}.btn:hover{filter:brightness(1.12);transform:translateY(-1px)}.btn.ghost{background:#ffffff0b;border:1px solid var(--line);box-shadow:none}
.hero{padding:86px 0 65px;display:grid;grid-template-columns:1.2fr .8fr;align-items:center;gap:36px}.eyebrow{display:inline-block;border:1px solid #a78bfa55;background:#a78bfa14;color:#d8c9ff;padding:7px 12px;border-radius:30px;font-size:12px;font-weight:800;letter-spacing:1px}
h1{font-size:clamp(42px,6vw,68px);line-height:1.03;letter-spacing:-3px;margin:18px 0}h1 span{background:linear-gradient(90deg,var(--violet),var(--pink));background-clip:text;color:transparent}.lead{color:var(--muted);font-size:17px;max-width:550px}.hero-buttons{display:flex;gap:12px;flex-wrap:wrap;margin-top:26px}.hero-art{min-height:300px;border:1px solid var(--line);border-radius:28px;background:linear-gradient(145deg,#29234b,#151a31 70%);display:grid;place-items:center;position:relative;overflow:hidden}.orb{position:absolute;width:230px;height:230px;border-radius:50%;background:linear-gradient(135deg,#a78bfa,#ec4899);filter:blur(2px);opacity:.85}.controller{position:relative;font-size:112px;filter:drop-shadow(0 20px 20px #0008)}.float{position:absolute;background:#0b1025dd;border:1px solid var(--line);border-radius:14px;padding:12px 16px;font-weight:800}.f1{top:24px;left:20px}.f2{right:18px;bottom:25px}
section{padding:38px 0 55px}.section-top{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:22px}.section-top h2{font-size:29px;letter-spacing:-1px;margin:0}.section-top p{margin:5px 0 0;color:var(--muted)}
.games{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.game{border:1px solid var(--line);border-radius:20px;padding:22px;background:linear-gradient(145deg,var(--panel2),var(--panel));transition:.2s}.game:hover{transform:translateY(-4px);border-color:#a78bfa88}.game-icon{height:64px;width:64px;border-radius:17px;background:#ffffff10;display:grid;place-items:center;font-size:34px;margin-bottom:17px}.game h3{margin:0;font-size:20px}.game p{color:var(--muted);margin:5px 0 17px}.status{font-size:11px;color:#86efac;background:#14532d55;border:1px solid #22c55e44;padding:5px 9px;border-radius:30px}
.packages{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.package{background:var(--panel);border:1px solid var(--line);border-radius:17px;padding:20px}.package h3{margin:0 0 7px}.price{font-size:27px;font-weight:900;color:#d8c8ff}.sub{color:var(--muted);font-size:12px}.package .btn{width:100%;margin-top:16px}
.how{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.step{padding:20px;border:1px solid var(--line);border-radius:16px;background:#ffffff06}.num{font-size:13px;color:var(--violet);font-weight:900}.step h3{margin:7px 0}.step p{color:var(--muted);margin:0;font-size:14px}
.banner{margin:20px 0 65px;padding:27px;border:1px solid #a78bfa55;border-radius:20px;background:linear-gradient(100deg,#39276a88,#1b2038);display:flex;align-items:center;justify-content:space-between;gap:20px}.banner h2{margin:0 0 5px}.banner p{margin:0;color:var(--muted)}
footer{border-top:1px solid var(--line);padding:28px 0;color:var(--muted);font-size:13px}.foot{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap}
@media(max-width:760px){.links{display:none}.hero{grid-template-columns:1fr;padding:60px 0 35px}.hero-art{min-height:220px}.games,.packages,.how{grid-template-columns:1fr}.section-top{align-items:start;flex-direction:column}.banner{align-items:start;flex-direction:column}}
</style>
</head>
<body>
<header><div class="wrap nav">
<a class="brand" href="#">✨ T.T <b>STORE</b></a>
<nav class="links"><a href="#games">Games</a><a href="#topups">Top-ups</a><a href="#how">How it works</a></nav>
<div class="actions"><select class="currency" id="currency" aria-label="Currency"><option value="USD">USD $</option><option value="KHR">KHR ៛</option></select><?php if ($isLoggedIn): ?><a class="btn ghost" href="customer/dashboard.php">My orders</a><?php else: ?><a class="btn ghost" href="auth/login.php">Log in</a><?php endif; ?></div>
</div></header>
<main class="wrap">
<div class="hero"><div><span class="eyebrow">🎮 YOUR GAMING TOP-UP STORE</span><h1>Power up your<br><span>next level.</span></h1><p class="lead">Welcome to T.T STORE TOPUP — your place to explore gaming top-ups and find the package you need. Simple ordering, friendly support.</p><div class="hero-buttons"><a class="btn" href="#games">Explore games&nbsp; →</a><a class="btn ghost" href="<?= htmlspecialchars($telegram) ?>" target="_blank" rel="noopener">Contact us</a></div></div>
<div class="hero-art"><div class="orb"></div><div class="controller">🎮</div><div class="float f1">✨ Fast support</div><div class="float f2">💎 Game top-ups</div></div></div>
<section id="games"><div class="section-top"><div><h2>Choose your game</h2><p>Pick a game to see available top-up options.</p></div></div>
<div class="games"><a class="game" href="#topups"><div class="game-icon">🟩</div><h3>Roblox</h3><p>Robux packages</p><span class="status">View packages ↓</span></a><article class="game"><div class="game-icon">⚔️</div><h3>Mobile Legends</h3><p>Diamonds top-up</p><span class="status" style="color:#fcd34d;background:#78350f55;border-color:#f59e0b44">Coming soon</span></article><article class="game"><div class="game-icon">🔥</div><h3>Free Fire</h3><p>Diamonds top-up</p><span class="status" style="color:#fcd34d;background:#78350f55;border-color:#f59e0b44">Coming soon</span></article></div>
</section>
<section id="topups"><div class="section-top"><div><h2>💎 Roblox top-ups</h2><p>Choose from the current sample packages.</p></div></div><div class="packages">
<article class="package"><h3>90 Robux</h3><div class="price" data-usd="1.40">$1.40</div><div class="sub">Roblox package</div><a class="btn" href="order.php?package=roblox_90">Order now</a></article>
<article class="package"><h3>190 Robux</h3><div class="price" data-usd="2.40">$2.40</div><div class="sub">Roblox package</div><a class="btn" href="order.php?package=roblox_190">Order now</a></article>
<article class="package"><h3>400 Robux</h3><div class="price" data-usd="5.00">$5.00</div><div class="sub">Roblox package</div><a class="btn" href="order.php?package=roblox_400">Order now</a></article>
</div></section>
<section id="how"><div class="section-top"><div><h2>How it works</h2><p>Easy steps to get started.</p></div></div><div class="how"><article class="step"><div class="num">STEP 01</div><h3>Choose a package</h3><p>Browse the available game and package options.</p></article><article class="step"><div class="num">STEP 02</div><h3>Submit your order</h3><p>Enter your Roblox username or Player ID and send your order request.</p></article><article class="step"><div class="num">STEP 03</div><h3>Wait for confirmation</h3><p>We'll confirm availability and share payment instructions before you pay.</p></article></div></section>
<div class="banner"><div><h2>Need help with an order?</h2><p>Message T.T STORE TOPUP and we'll help you.</p></div><a class="btn" href="<?= htmlspecialchars($telegram) ?>" target="_blank" rel="noopener">Chat on Telegram →</a></div>
</main>
<footer><div class="wrap foot"><span>© 2026 T.T STORE TOPUP. All rights reserved.</span><span>Gaming top-ups · Customer support: <a href="<?= htmlspecialchars($telegram) ?>">@TethyaXD</a></span></div></footer>
<script>
const currency=document.getElementById('currency');
currency.addEventListener('change',()=>{const khr=currency.value==='KHR';document.querySelectorAll('[data-usd]').forEach(el=>{const usd=Number(el.dataset.usd);el.textContent=khr?'៛'+Math.round(usd*4100).toLocaleString('en-US'):'$'+usd.toFixed(2)})});
</script>
</body></html>
