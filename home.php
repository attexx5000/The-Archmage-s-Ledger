<?php
session_start();
if(!isset($_SESSION['scholar_name'])) { header('Location: index.php'); exit; }
date_default_timezone_set("Asia/Manila");
$scholar  = $_SESSION['scholar_name'];
$rank     = $_SESSION['scholar_rank'];
$reagents = ["Nightshade", "Dragon Scale", "Mercury"];
$warden   = ["identity" => "Cyrus", "specialty" => "Forbidden Arts"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanctum — The Archmage's Ledger</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="_styles.css">
</head>
<body>

<?php include '_nav.php'; ?>

<div class="hero"></div>

<div class="container" style="max-width:960px; margin:0 auto; padding: 0 1.5rem 3rem;">

    <!-- Header -->
    <div class="page-header">
        <h1>📜 The Archmage's Ledger</h1>
        <p>A Compendium of Logic and Mystical Computations</p>
    </div>

    <!-- Welcome -->
    <div class="guide-box" style="margin-bottom:1.5rem;">
        <h5>🖋️ Scholar's Instructions</h5>
        <p>
            Welcome back, <strong><?= $scholar ?></strong> rank: <strong><?= $rank ?></strong>.
            This Ledger is divided into five disciplines:
            <strong>Arithmancy</strong> for mathematical constants,
            <strong>Soul Scanning</strong> for identity verification,
            <strong>Lexicons</strong> for linguistic deconstruction, the
            <strong>Dice Oracle</strong> for fate-casting, and the
            <strong>Chronometer</strong> for temporal awareness.
            Navigate using the bar above.
        </p>
    </div>

    <!-- Ancient Rites (always visible) -->
    <?php include '_rites.php'; ?>

    <!-- Chronometer -->
    <div class="section-divider"><span>⏳ Celestial Chronometer</span></div>

    <div class="row">
        <div class="col-half">
            <div class="card">
                <h4>⏳ The Celestial Chronometer</h4>
                <p class="sub">Real-time temporal data and the current Warden's status.</p>
                <div class="result-box" style="margin-top:0;">
                    <span style="color:var(--text-dim);font-size:0.85rem;">Current Alignment:</span><br>
                    <strong><?= date("l, F d, Y") ?></strong><br>
                    <span style="color:var(--blue-bright);"><?= date("h:i:s A") ?></span>
                </div>

                <div style="margin-top:1.25rem; font-size:0.92rem;">
                    <p style="color:var(--text-dim); margin-bottom:0.3rem;">Warden in Residence: <strong style="color:var(--text-main);"><?= $warden['identity'] ?></strong></p>
                    <p style="color:var(--text-dim); margin-bottom:0.75rem;">Primary Discipline: <span style="color:var(--blue-bright);"><?= $warden['specialty'] ?></span></p>
                    <p style="color:var(--text-dim); margin-bottom:0.4rem;">Active Reagents:</p>
                    <div><?php foreach($reagents as $r) echo "<span class='badge badge-secondary'>$r</span>"; ?></div>
                </div>
            </div>
        </div>

        <div class="col-half">
            <div class="card" style="height:100%;">
                <h4>🏛️ Quick Navigation</h4>
                <p class="sub">Jump to a discipline.</p>
                <div style="display:flex;flex-direction:column;gap:0.75rem;margin-top:0.5rem;">
                    <a href="arcane.php" class="btn-magic" style="text-align:center;">🔮 Arcane Arts &amp; Dice Oracle</a>
                    <a href="lexicons.php" class="btn-magic" style="text-align:center;background:var(--blue-dim);">📖 Chamber of Lexicons</a>
                    <a href="account.php" class="btn-outline-blue" style="text-align:center;">🧬 My Account</a>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
