<?php
// _nav.php — shared navigation bar (include on every protected page)
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="archnav">
    <div class="archnav-brand">
        <span class="brand-rune">📜</span>
        <span class="brand-title">The Archmage's Ledger</span>
    </div>
    <ul class="archnav-links">
        <li><a href="home.php"     class="<?= $current==='home.php'     ? 'active':'' ?>">🏛️ Sanctum</a></li>
        <li><a href="arcane.php"   class="<?= $current==='arcane.php'   ? 'active':'' ?>">🔮 Arcane Arts</a></li>
        <li><a href="lexicons.php" class="<?= $current==='lexicons.php' ? 'active':'' ?>">📖 Lexicons</a></li>
        <li><a href="account.php"  class="<?= $current==='account.php'  ? 'active':'' ?>">🧬 Account</a></li>
        <li><a href="index.php?logout=1" class="nav-logout">⬡ Depart</a></li>
    </ul>
    <button class="nav-hamburger" onclick="document.querySelector('.archnav-links').classList.toggle('open')">☰</button>
</nav>
