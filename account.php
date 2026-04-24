<?php
session_start();
if(!isset($_SESSION['scholar_name'])) { header('Location: index.php'); exit; }
date_default_timezone_set("Asia/Manila");
 
$scholar   = $_SESSION['scholar_name'];
$rank      = $_SESSION['scholar_rank'];
$type      = $_SESSION['scholar_type'];
$loginTime = $_SESSION['login_time'];
$isArch    = ($rank === 'Archmage');
 
// ── PORTRAIT UPLOAD ──
$portrait_msg   = '';
$portrait_error = '';
$portrait_shown = false;
 
if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['picture']['tmp_name'];
 
    $picture     = file_get_contents($file);
    $sourceImage = @imagecreatefromstring($picture);
 
    if ($sourceImage !== false) {
        $width    = imageSX($sourceImage);
        $height   = imageSY($sourceImage);
        $newheight = 400;
        $newwidth  = $newheight * ($width / $height);
        $newImage  = imagecreatetruecolor($newwidth, $newheight);
 
        imagecopyresampled(
            $newImage,
            $sourceImage,
            0, 0,
            ($width  * 0.125), ($height * 0.125),
            $newwidth,
            $newheight,
            $width  * 0.75,
            $height * 0.75
        );
 
        imagejpeg($newImage, "portrait.jpg");
        imagedestroy($sourceImage);
        imagedestroy($newImage);
 
        $portrait_shown = true;
        $portrait_msg   = "Portrait bound to your soul signature.";
    } else {
        $portrait_error = "Error: The uploaded file is not a valid image.";
    }
} elseif (isset($_FILES['picture']) && $_FILES['picture']['error'] !== UPLOAD_ERR_NO_FILE) {
    $portrait_error = "Upload failed. Please try again.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account — The Archmage's Ledger</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="_styles.css">
    <style>
        .upload-drop {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            border: 2px dashed var(--border);
            border-radius: 5px;
            padding: 1.1rem;
            text-align: center;
            cursor: pointer;
            position: relative;
            transition: border-color 0.2s, background 0.2s;
            background: #0d0d0d;
        }
        .upload-drop:hover {
            border-color: var(--blue-mid);
            background: rgba(27,108,207,0.05);
        }
        .upload-icon { font-size: 1.5rem; }
        .upload-text { font-size: 0.82rem; color: var(--text-dim); font-style: italic; }
    </style>
</head>
<body>
 
<?php include '_nav.php'; ?>
 
<?php include '_rites.php'; ?>
 
<div class="container" style="max-width:720px; margin:0 auto; padding: 0 1.5rem 3rem;">
 
    <div class="page-header">
        <h1>🧬 Soul Signature</h1>
        <p>Your identity within the Council</p>
    </div>
 
    <div class="row">
 
        <!-- Profile Card -->
        <div class="col-half">
            <div class="card" style="align-items:flex-start;">
                <h4>Council Record</h4>
 
                <!-- Portrait display -->
                <div style="margin-top:0.75rem; margin-bottom:0.5rem; text-align:center; width:100%;">
                    <?php if($portrait_shown || file_exists('portrait.jpg')): ?>
                        <img src="portrait.jpg?t=<?= time() ?>" alt="Scholar Portrait"
                             style="width:110px;height:110px;object-fit:cover;border-radius:50%;border:2px solid var(--blue-mid);box-shadow:0 0 14px var(--blue-glow);">
                    <?php else: ?>
                        <div class="account-avatar" style="margin:0 auto;">
                            <?= $isArch ? '🧙' : '🧑‍🎓' ?>
                        </div>
                    <?php endif; ?>
                </div>
 
                <div style="width:100%;">
                    <div class="account-field">
                        <label>True Name</label>
                        <span><?= $scholar ?></span>
                    </div>
                    <div class="account-field">
                        <label>Council Rank</label>
                        <span>
                            <span class="badge <?= $isArch ? '' : 'badge-secondary' ?>" style="font-size:0.9rem;">
                                <?= $rank ?>
                            </span>
                        </span>
                    </div>
                    <div class="account-field">
                        <label>Input Classification</label>
                        <span style="color:var(--text-dim);font-size:0.9rem;"><?= $type ?></span>
                    </div>
                    <div class="account-field">
                        <label>Session Commenced</label>
                        <span style="color:var(--text-dim);font-size:0.9rem;"><?= $loginTime ?></span>
                    </div>
                    <div class="account-field">
                        <label>Current Server Time</label>
                        <span style="color:var(--blue-bright);font-size:0.9rem;"><?= date("h:i:s A") ?></span>
                    </div>
                </div>
 
                <a href="index.php?logout=1" class="btn-magic w-100" style="margin-top:1.5rem;text-align:center;background:#5a1a1a;">
                    ⬡ Depart the Sanctum
                </a>
 
                <!-- Portrait Upload -->
                <div style="margin-top:1.5rem;width:100%;border-top:1px solid var(--border-dim);padding-top:1.25rem;">
                    <p style="font-family:'Cinzel',serif;font-size:0.78rem;color:var(--blue-bright);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:0.6rem;">🖼️ Soul Portrait</p>
                    <p style="font-size:0.85rem;color:var(--text-dim);margin-bottom:0.75rem;">Bind an image to your soul signature. It will be cropped and resized automatically.</p>
 
                    <?php if($portrait_msg): ?>
                        <div class="alert-success" style="margin-bottom:0.75rem;font-size:0.88rem;"><?= $portrait_msg ?></div>
                    <?php endif; ?>
                    <?php if($portrait_error): ?>
                        <div class="alert-warning" style="margin-bottom:0.75rem;font-size:0.88rem;"><?= $portrait_error ?></div>
                    <?php endif; ?>
 
                    <form method="post" enctype="multipart/form-data">
                        <label class="upload-drop" for="portrait-input" id="uploadLabel">
                            <span class="upload-icon">📤</span>
                            <span class="upload-text" id="uploadText">Click or drag an image here</span>
                            <input type="file" id="portrait-input" name="picture" accept="image/*" required
                                   style="position:absolute;inset:0;opacity:0;cursor:pointer;"
                                   onchange="document.getElementById('uploadText').textContent = this.files[0]?.name || 'Click or drag an image here'">
                        </label>
                        <button class="btn-magic w-100" type="submit" style="margin-top:0.6rem;">Bind Portrait</button>
                    </form>
                </div>
            </div>
        </div>
 
        <!-- Privileges -->
        <div class="col-half">
            <div class="card" style="background:#0e0e0e; height:100%;">
                <h4>Granted Disciplines</h4>
                <p class="sub">Powers available to your rank.</p>
 
                <?php
                $disciplines = [
                    ['🔮', 'Arithmancy Engine',      'arcane.php',   true],
                    ['🎲', 'The Dice Oracle',         'arcane.php',   true],
                    ['📖', 'Chamber of Lexicons',    'lexicons.php', true],
                    ['⏳', 'Celestial Chronometer',  'home.php',     true],
                    ['🕯️', 'Ritual of Preservation', 'home.php',     true],
                    ['📜', 'Master Scroll (phpinfo)','home.php',     $isArch],
                ];
                foreach($disciplines as [$icon, $name, $link, $allowed]):
                ?>
                <div style="display:flex;align-items:center;gap:0.75rem;padding:0.65rem 0;border-bottom:1px solid var(--border-dim);">
                    <span style="font-size:1.2rem;width:28px;text-align:center;"><?= $icon ?></span>
                    <div style="flex:1;">
                        <p style="color:var(--text-main);font-size:0.92rem;margin:0;"><?= $name ?></p>
                    </div>
                    <?php if($allowed): ?>
                        <a href="<?= $link ?>" style="font-family:'Cinzel',serif;font-size:0.68rem;color:var(--blue-bright);letter-spacing:0.05em;">Access ›</a>
                    <?php else: ?>
                        <span style="font-family:'Cinzel',serif;font-size:0.68rem;color:#555;letter-spacing:0.05em;">Locked</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
 
                <?php if($isArch): ?>
                <div class="result-box" style="margin-top:1rem;background:#0a1a0a;border-color:#2a5a2a;">
                    <span style="color:#5aaa5a;font-family:'Cinzel',serif;font-size:0.78rem;letter-spacing:0.08em;">✦ ARCHMAGE CLEARANCE</span><br>
                    <span style="color:var(--text-dim);font-size:0.88rem;">You hold full access to all disciplines, including the Master Scroll.</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
 
    </div>
</div>
 
</body>
</html>