<?php
session_start();
if(!isset($_SESSION['scholar_name'])) { header('Location: index.php'); exit; }

// Arithmancy logic
$arith_result = '';
if(isset($_POST['spell'])) {
    $a = (int)$_POST['num'];
    $b = (int)$_POST['num2'];

    function calculate_complexity($n){
        if($n < 0) return "Undefined in mortal realms";
        $r=1; $i=1;
        while($i <= $n){ $r *= $i; $i++; }
        return $r;
    }

    $arith_result  = "<div class='result-box'>";
    $arith_result .= "<h6>Calculations Complete</h6>";
    $arith_result .= "Merged Power (Sum): <strong>" . ($a + $b) . "</strong><br>";
    $arith_result .= "Void Flux (Diff): <strong>" . ($a - $b) . "</strong><br>";
    $arith_result .= "Amplified Magnitude (Prod): <strong>" . ($a * $b) . "</strong><br>";
    $arith_result .= "Factorial Echo: <strong>" . calculate_complexity($a) . "</strong>";
    $arith_result .= "</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arcane Arts — The Archmage's Ledger</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="_styles.css">
</head>
<body>

<?php include '_nav.php'; ?>

<?php include '_rites.php'; ?>

<div class="container" style="max-width:960px; margin:0 auto; padding: 0 1.5rem 3rem;">

    <div class="page-header">
        <h1>🔮 Arcane Arts</h1>
        <p>Mathematical resonance and the casting of fate</p>
    </div>

    <div class="row">

        <!-- Arithmancy -->
        <div class="col-half">
            <div class="card">
                <h4>🔮 Arithmancy Engine</h4>
                <p class="sub">Input two integers to calculate their sum, difference, product, and the factorial of the primary source.</p>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Primary Source</label>
                        <input type="number" name="num" class="form-control" placeholder="e.g. 5" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Secondary Source</label>
                        <input type="number" name="num2" class="form-control" placeholder="e.g. 10" required>
                    </div>
                    <button class="btn-magic w-100" name="spell">Invoke Resonance</button>
                </form>
                <?= $arith_result ?>
            </div>
        </div>

        <!-- Info panel -->
        <div class="col-half">
            <div class="card" style="height:100%; background: #0e0e0e;">
                <h4 style="color:var(--text-dim); font-size:0.85rem;">About Arithmancy</h4>
                <p class="sub" style="margin-top:0.5rem;">
                    Arithmancy is the ancient art of divination through numbers. The Engine accepts two integer sources and reveals their resonant properties through four mystical operations:
                </p>
                <ul style="color:var(--text-dim); font-size:0.9rem; padding-left:1.2rem; line-height:2;">
                    <li><strong style="color:var(--blue-bright);">Merged Power</strong> — the union of both sources</li>
                    <li><strong style="color:var(--blue-bright);">Void Flux</strong> — the difference between realms</li>
                    <li><strong style="color:var(--blue-bright);">Amplified Magnitude</strong> — their combined force</li>
                    <li><strong style="color:var(--blue-bright);">Factorial Echo</strong> — the resonance of the primary source</li>
                </ul>
            </div>
        </div>

    </div>

    <!-- Dice Oracle -->
    <div class="section-divider"><span>⚄ The Dice Oracle</span></div>

    <div id="dice-roller">
        <h4>🎲 The Dice Oracle</h4>
        <p>Select your dice and cast fate. Click a die to reroll individually, or roll all at once.</p>

        <div class="dice-stage" id="diceStage">
            <span style="color:var(--text-dim);font-style:italic;font-size:0.9rem;">Select a die below to begin rolling...</span>
            <div class="dice-total-box" id="totalBox" style="display:none">Total <span id="totalVal">0</span></div>
        </div>

        <div class="die-selector">
            <button class="die-btn" data-sides="4"   onclick="addDie(4)">d4</button>
            <button class="die-btn" data-sides="6"   onclick="addDie(6)">d6</button>
            <button class="die-btn" data-sides="8"   onclick="addDie(8)">d8</button>
            <button class="die-btn" data-sides="10"  onclick="addDie(10)">d10</button>
            <button class="die-btn" data-sides="12"  onclick="addDie(12)">d12</button>
            <button class="die-btn" data-sides="20"  onclick="addDie(20)">d20</button>
            <button class="die-btn" data-sides="100" onclick="addDie(100)">d%</button>
            <span style="color:var(--border);margin:0 0.2rem;">|</span>
            <button class="die-add-btn" title="Add another die of same type" onclick="addDieOfLast()">＋</button>
        </div>

        <div class="dice-roll-controls">
            <button class="btn-roll" onclick="rollAll()">Roll</button>
            <button class="btn-clear" onclick="clearDice()">Clear</button>
        </div>
    </div>

</div>

<script src="_dice.js"></script>
<script>renderDice();</script>
</body>
</html>
