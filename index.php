<?php
session_start();

// Logout
if(isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Already logged in → go home
if(isset($_SESSION['scholar_name'])) {
    header('Location: home.php');
    exit;
}

$error   = '';
$success = '';

if(isset($_POST['scan'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    if(!preg_match("/^[a-zA-Z ]*$/", $name) || empty($name)) {
        $error = "Forbidden symbols detected. Use alphabetic runes only.";
    } else {
        $_SESSION['scholar_name'] = $name;
        $_SESSION['scholar_rank'] = (strtolower($name) === 'headmaster') ? 'Archmage' : 'Apprentice';
        $_SESSION['scholar_type'] = gettype($name);
        $_SESSION['login_time']   = date("Y-m-d H:i:s");
        header('Location: home.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Archmage's Ledger — Enter</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="_styles.css">
    <style>
        body { padding-top: 0; }
        .login-wrap {
            background-image: url('background.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .login-wrap::before {
            content: '';
            position: absolute; inset: 0;
            background: rgba(0,0,0,0.72);
            backdrop-filter: blur(2px);
        }
        .login-box { position: relative; z-index: 1; }
        .login-hint { margin-top: 1.25rem; text-align: center; font-size: 0.82rem; color: var(--text-dim); font-style: italic; }
    </style>
</head>
<body>

<div class="login-wrap">
    <div class="login-box">
        <span class="login-icon">🧬</span>
        <h2>Soul Signature Scanner</h2>
        <p class="login-sub">Identify yourself to enter the Ledger</p>

        <?php if($error): ?>
            <div class="alert-warning" style="margin-bottom:1rem;"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">True Name</label>
                <input type="text" name="name" class="form-control" placeholder="Speak your name..." required autofocus>
            </div>
            <button class="btn-magic w-100" name="scan">Commune with Spirits</button>
        </form>

        <p class="login-hint">Enter 'HeadMaster' to gain Archmage rank.</p>
    </div>
</div>

</body>
</html>
