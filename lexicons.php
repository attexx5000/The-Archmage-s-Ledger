<?php
session_start();
if(!isset($_SESSION['scholar_name'])) { header('Location: index.php'); exit; }

$lex_result = '';
if(isset($_POST['analyze'])) {
    $text = $_POST['text'];
    $word = $_POST['find'];

    $lex_result  = "<div class='result-box'>";
    $lex_result .= "<h6>Linguistic Analysis</h6>";
    $lex_result .= "Length: <strong>" . strlen($text) . "</strong> chars &nbsp;|&nbsp; Words: <strong>" . str_word_count($text) . "</strong><br>";

    if(!empty($word)){
        $pos = strpos($text, $word);
        $lex_result .= ($pos !== false)
            ? "<br>Keyword '<strong>" . htmlspecialchars($word) . "</strong>' found at position <strong>$pos</strong>."
            : "<br>Keyword '<strong>" . htmlspecialchars($word) . "</strong>' not found in the prophecy.";
    }

    $lex_result .= "<hr><strong style='color:var(--blue-bright)'>CSV Tokens:</strong><br>";
    $terms = str_getcsv($text);
    foreach($terms as $t){
        if(!empty($t)) $lex_result .= "<span class='badge' style='margin:2px;'>" . htmlspecialchars(trim($t)) . "</span>";
    }
    $lex_result .= "</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamber of Lexicons — The Archmage's Ledger</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="_styles.css">
</head>
<body>

<?php include '_nav.php'; ?>

<?php include '_rites.php'; ?>

<div class="container" style="max-width:960px; margin:0 auto; padding: 0 1.5rem 3rem;">

    <div class="page-header">
        <h1>📖 Chamber of Lexicons</h1>
        <p>Linguistic deconstruction and the search for hidden patterns</p>
    </div>

    <div class="row">

        <!-- Input form -->
        <div class="col-half">
            <div class="card">
                <h4>📖 Decipher a Prophecy</h4>
                <p class="sub">Deconstruct strings of text to find hidden patterns or specific words within a prophecy.</p>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Full Prophecy</label>
                        <input type="text" name="text" class="form-control" placeholder="Enter the full prophecy text..." required
                               value="<?= isset($_POST['text']) ? htmlspecialchars($_POST['text']) : '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keyword to Find</label>
                        <input type="text" name="find" class="form-control" placeholder="Keyword to locate..."
                               value="<?= isset($_POST['find']) ? htmlspecialchars($_POST['find']) : '' ?>">
                    </div>
                    <button class="btn-magic w-100" name="analyze">Decipher Text</button>
                </form>
                <?= $lex_result ?>
            </div>
        </div>

        <!-- Guide -->
        <div class="col-half">
            <div class="card" style="background:#0e0e0e;">
                <h4 style="color:var(--text-dim); font-size:0.85rem;">Lexicon Disciplines</h4>
                <div style="margin-top:0.75rem;">
                    <div style="padding:0.75rem 0; border-bottom:1px solid var(--border-dim);">
                        <p style="color:var(--blue-bright);font-family:'Cinzel',serif;font-size:0.78rem;letter-spacing:0.05em;margin-bottom:0.25rem;">LENGTH RECKONING</p>
                        <p style="color:var(--text-dim);font-size:0.9rem;">Counts the total characters in your prophecy using the <code style="color:#aaa;">strlen()</code> incantation.</p>
                    </div>
                    <div style="padding:0.75rem 0; border-bottom:1px solid var(--border-dim);">
                        <p style="color:var(--blue-bright);font-family:'Cinzel',serif;font-size:0.78rem;letter-spacing:0.05em;margin-bottom:0.25rem;">WORD COUNT ORACLE</p>
                        <p style="color:var(--text-dim);font-size:0.9rem;">Tallies the number of words via <code style="color:#aaa;">str_word_count()</code>, separating mortal words from void.</p>
                    </div>
                    <div style="padding:0.75rem 0; border-bottom:1px solid var(--border-dim);">
                        <p style="color:var(--blue-bright);font-family:'Cinzel',serif;font-size:0.78rem;letter-spacing:0.05em;margin-bottom:0.25rem;">KEYWORD LOCATOR</p>
                        <p style="color:var(--text-dim);font-size:0.9rem;">Finds the first occurrence of your keyword and returns its position using <code style="color:#aaa;">strpos()</code>.</p>
                    </div>
                    <div style="padding:0.75rem 0;">
                        <p style="color:var(--blue-bright);font-family:'Cinzel',serif;font-size:0.78rem;letter-spacing:0.05em;margin-bottom:0.25rem;">CSV TOKEN PARSER</p>
                        <p style="color:var(--text-dim);font-size:0.9rem;">Splits comma-separated text into individual rune-tokens using <code style="color:#aaa;">str_getcsv()</code>.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
