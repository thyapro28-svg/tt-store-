<?php
$storeName = "T.T STORE";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($storeName) ?> | Gaming Top-Up</title>
<style>
:root{--bg:#0b1020;--panel:#141d35;--panel2:#1b2745;--purple:#9b7bff;--cyan:#67e8f9;--muted:#aab5ce;--text:#f7f8ff}
*{box-sizing:border-box}body{margin:0;background:radial-gradient(circle at top right,#252052 0,transparent 34%),var(--bg);color:var(--text);font-family:Arial,sans-serif}
header{display:flex;align-items:center;justify-content:space-between;padding:18px max(5%,calc((100% - 1120px)/2));background:#0b1020dd;border-bottom:1px solid #ffffff18;position:sticky;top:0;backdrop-filter:blur(12px);z-index:5}
.logo{font-weight:900;font-size:22px;color:#c4b5fd}.logo span{color:var(--cyan)}
nav{display:flex;gap:20px}nav a{color:var(--muted);text-decoration:none;font-size:14px}nav a:hover{color:white}
select{background:var(--panel);color:white;border:1px solid #465276;border-radius:9px;padding:10px}
main{max-width:1120px;margin:auto;padding:0 20px}
.hero{padding:78px 0 58px;text-align:center}.tag{display:inline-block;padding:8px 13px;border:1px solid #8b75e766;border-radius:30px;color:#d5caff;background:#8b75e71a;font-size:13px}
h1{font-size:clamp(38px,7vw,64px);margin:20px 0 12px;letter-spacing:-2px}h1 em{font-style:normal;color:var(--purple)}
.hero p{color:var(--muted);font-size:17px;line-height:1.6;max-width:570px;margin:0 auto 26px}
.btn{display:inline-block;background:linear-gradient(110deg,#8b5cf6,#6366f1);padding:14px 23px;border-radius:11px;color:white;text-decoration:none;font-weight:bold;box-shadow:0 8px 28px #6d4bce44}
section{padding:28px 0 48px}.section-head{text-align:center;margin-bottom:25px}.section-head h2{font-size:29px;margin:0 0 9px}.section-head p{color:var(--muted);margin:0}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:17px}
.card{background:linear-gradient(145deg,var(--panel2),var(--panel));border:1px solid #ffffff18;border-radius:17px;padding:22px;transition:.2s}
.card:hover{transform:translateY(-4px);border-color:#9b7bff88}.game-icon{font-size:34px;margin-bottom:14px}.card h3{margin:0 0 8px}.card p{color:var(--muted);line-height:1.5;font-size:14px;margin:0 0 15px}
.price{font-size:22px;font-weight:800;color:#d8ccff}.small{font-size:12px;color:var(--muted);margin-top:5px}
.note{background:#18233c;border:1px solid #67e8f933;border-radius:13px;padding:17px;color:var(--muted);line-height:1.6;text-align:center}
footer{border-top:1px solid #ffffff18;padding:28px 20px;text-align:center;color:var(--muted);font-size:13px;margin-top:25px}
@media(max-width:600px){header{padding:14px 16px}nav{display:none}.hero{padding:58px 0 38px}}
</style>
</head>
<body>
<header>
  <div class="logo">✨ T.T <span>STORE</span></div>
  <nav><a href="#games">Games</a><a href="#packages">Packages</a><a href="#how">How to order</a><a href="auth/login.php">Log in</a><a href="auth/register.php">Sign up</a></nav>
  <select id="currency" aria-label="Currency">
    <option value="USD">USD ($)</option><option value="KHR">KHR (៛)</option>
  </select>
</header>
<main>
  <div class="hero">
    <span class="tag">🎮 YOUR GAMING TOP-UP STORE</span>
    <h1>Level up with <em>T.T STORE</em></h1>
    <p>Your gaming top-up destination. Choose a game, check the available packages, and contact our store to place an order.</p>
    <a class="btn" href="#games">Explore games ↓</a>
  </div>
  <section id="games">
    <div class="section-head"><h2>🎮 Choose your game</h2><p>More games and packages can be added later.</p></div>
    <div class="grid">
      <article class="card"><div class="game-icon">🟩</div><h3>Roblox</h3><p>Robux packages</p><a class="btn" href="#packages">View packages</a></article>
      <article class="card"><div class="game-icon">⚔️</div><h3>Mobile Legends</h3><p>Diamonds top-up</p><span class="small">Coming soon</span></article>
      <article class="card"><div class="game-icon">🔥</div><h3>Free Fire</h3><p>Diamonds top-up</p><span class="small">Coming soon</span></article>
    </div>
  </section>
  <section id="packages">
    <div class="section-head"><h2>💎 Roblox packages</h2><p>Prices shown in your selected currency.</p></div>
    <div class="grid">
      <article class="card"><h3>90 Robux</h3><div class="price" data-usd="1.40">$1.40</div><div class="small">Roblox package</div></article>
      <article class="card"><h3>190 Robux</h3><div class="price" data-usd="2.40">$2.40</div><div class="small">Roblox package</div></article>
      <article class="card"><h3>400 Robux</h3><div class="price" data-usd="5.00">$5.00</div><div class="small">Roblox package</div></article>
    </div>
  </section>
  <section id="how">
    <div class="section-head"><h2>📦 How to order</h2></div>
    <div class="note">Select a game and package, then contact T.T STORE through our official Telegram channel to confirm availability and payment instructions. Orders are handled manually for now. Never share your game password.</div>
  </section>
</main>
<footer>© 2026 T.T STORE · Gaming Top-Up</footer>
<script>
const currency = document.getElementById('currency');
currency.addEventListener('change', () => {
  const isKHR = currency.value === 'KHR';
  document.querySelectorAll('[data-usd]').forEach(el => {
    const usd = Number(el.dataset.usd);
    el.textContent = isKHR ? '៛' + Math.round(usd * 4100).toLocaleString('en-US') : '$' + usd.toFixed(2);
  });
});
</script>
</body>
</html>
