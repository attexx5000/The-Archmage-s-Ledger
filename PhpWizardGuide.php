<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Archmage's Ledger</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="hero"></div>
    </div>

    <style>
    .hero {
        background-image: url('background.jpg');
        height: 300px; /* adjust height of cover */
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    /* 1. Main Background and Primary Text */
    body { 
        background-color: #0a0a0a; 
        color: #f8f9fa; /* Bright Off-White */
        font-family: 'Georgia', serif; 
    }

    /* 2. FIX: Brighten the "Too Dark" Secondary/Instructional Text */
    .text-secondary, .text-muted, .small { 
        color: #ced4da !important; /* Light Silver - much higher visibility */
    }

    /* 3. Card Styling */
    .card { 
        border: 1px solid #343a40; 
        background-color: #121212 !important; 
        transition: 0.3s; 
    }
    .card:hover { 
        border-color: #1b6ccf; 
        box-shadow: 0 0 15px rgba(27, 108, 207, 0.3); 
    }

    /* 4. Heading Highlights */
    .text-info { 
        color: #5fb0ff !important; /* Brightened Blue for better contrast */
        font-weight: bold;
    }

    /* 5. Inputs and Labels */
    .form-label {
        color: #ffffff !important; /* Pure White Labels */
        font-weight: bold;
    }
    .form-control {
        background-color: #1a1a1a !important;
        border: 1px solid #444 !important;
        color: #ffffff !important;
    }
    .form-control::placeholder {
        color: #888 !important; /* Muted but visible placeholder */
    }

    /* 6. The "Scholar's Instructions" Box */
    .guide-box { 
        border-left: 4px solid #1b6ccf; 
        background: #161616; 
        padding: 20px; 
        margin-bottom: 30px; 
        color: #f8f9fa; 
    }

    /* 7. Buttons and Accents */
    .btn-magic { 
        background-color: #1b6ccf; 
        color: white; 
        border: none; 
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn-magic:hover { background-color: #2482f3; }
    
    hr { border-top: 1px double #555; opacity: 1; }

    /* TARGETING THE PHP OUTPUT BOXES */
    .bg-black, .mt-3, .mt-4 {
        background-color: #000000 !important; /* Deep black background */
        border: 1px solid #444 !important; /* Visible border */
        color: #ffffff !important; /* FORCE ALL TEXT TO WHITE */
        padding: 15px;
    }

    /* SPECIFICALLY TARGETING THE LABELS LIKE "Length:", "Words:", etc. */
    .bg-black strong, .mt-4 strong {
        color: #5fb0ff !important; /* Bright Blue for the labels */
    }

    /* MAKING THE TIME ORACLE TEXT STAND OUT */
    .mb-3 strong {
        color: #ffffff !important; /* Pure white for the date */
        font-size: 1.1rem;
    }
    
    .text-info {
        color: #72bfff !important; /* Even brighter blue for the Time and Specialty */
    }

    /* BRIGHTENING THE REAGENT BADGES */
    .badge.bg-secondary {
        background-color: #444 !important;
        color: #ffffff !important;
        border: 1px solid #5fb0ff;
    }

    /* STYLING THE FORBIDDEN SYMBOLS ALERT */
    .alert-warning {
        background-color: #2a0a0a !important; /* Deep Blood Red background */
        border: 1px solid #ff4d4d !important; /* Glowing Red border */
        color: #ffffff !important;           /* Pure White text for visibility */
        font-weight: bold;
        text-shadow: 0 0 5px #000;           /* Shadow to make text pop */
    }

    /* FIXING THE SMALL WHITE BACKGROUNDS ON BADGES/TOKENS */
    .badge {
        background-color: #1b6ccf !important; /* Use your signature blue */
        color: #ffffff !important;            /* White text */
        border: 1px solid #5fb0ff !important;
    }
</style>

</head>
<body>

<div class="container py-5">
    <header class="text-center mb-5">
        <h1 class="display-4">📜 The Archmage's Ledger</h1>
        <p class="text-secondary font-italic">A Compendium of Logic and Mystical Computations</p>
    </header>

    <section class="guide-box rounded shadow-sm">
        <h5 class="text-info">🖋️ Scholar's Instructions</h5>
        <p class="small text-muted mb-0">
            Welcome to the Ledger. This interface is divided into four disciplines: 
            <strong>Arithmancy</strong> for mathematical constants, 
            <strong>Soul Scanning</strong> for identity verification, 
            <strong>Lexicons</strong> for linguistic deconstruction, and the 
            <strong>Chronometer</strong> for temporal awareness. 
            Simply input your data into the fields below and "Invoke" to witness the logic.
        </p>
    </section>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card p-4 h-100">
                <h4 class="text-info">🔮 Arithmancy Engine</h4>
                <p class="small text-muted">Input two integers to calculate their sum, difference, product, and the factorial of the primary source.</p>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Primary Source</label>
                        <input type="number" name="num" class="form-control bg-dark text-white border-secondary" placeholder="e.g. 5" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Secondary Source</label>
                        <input type="number" name="num2" class="form-control bg-dark text-white border-secondary" placeholder="e.g. 10" required>
                    </div>
                    <button class="btn btn-magic w-100 shadow-sm" name="spell">Invoke Resonance</button>
                </form>

                <?php
                if(isset($_POST['spell'])){
                    $a = (int)$_POST['num'];
                    $b = (int)$_POST['num2'];

                    function calculate_complexity($n){
                        if ($n < 0) return "Undefined in mortal realms";
                        $r=1; $i=1;
                        while($i <= $n){ $r *= $i; $i++; }
                        return $r;
                    }

                    echo "<div class='mt-4 p-3 bg-black rounded border border-secondary shadow-inner'>";
                    echo "<h6 class='text-info border-bottom border-secondary pb-1'>Calculations Complete</h6>";
                    echo "Merged Power (Sum): <strong>" . ($a + $b) . "</strong><br>";
                    echo "Void Flux (Diff): <strong>" . ($a - $b) . "</strong><br>";
                    echo "Amplified Magnitude (Prod): <strong>" . ($a * $b) . "</strong><br>";
                    echo "Factorial Echo: <strong>" . calculate_complexity($a) . "</strong>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 h-100">
                <h4 class="text-info">🧬 Soul Signature Scanner</h4>
                <p class="small text-muted">Identify your rank within the Council. Entering 'HeadMaster' reveals the Archmage credentials.</p>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label small text-secondary">True Name</label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" placeholder="Type your name here..." required>
                    </div>
                    <button class="btn btn-outline-info w-100" name="scan">Commune with Spirits</button>
                </form>

                <?php
                if(isset($_POST['scan'])){
                    $name = htmlspecialchars(trim($_POST['name']));
                    echo "<div class='mt-4'>";
                    if(!preg_match("/^[a-zA-Z ]*$/", $name)){
                        echo "<div class='alert alert-warning py-2 small'>Forbidden symbols detected. Use alphabetic runes only.</div>";
                    } else {
                        $rank = (strtolower($name) == "headmaster") ? "Archmage" : "Apprentice";
                        echo "<p class='mb-1 text-success'>Identity Confirmed: <strong>$name</strong></p>";
                        echo "<p class='mb-0'>Assigned Council Rank: <span class='badge bg-info text-dark'>$rank</span></p>";
                    }
                    echo "<hr><p class='mb-0 x-small text-muted italic' style='font-size: 0.75rem;'>System Note: Input confirmed as " . gettype($name) . ".</p>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 h-100">
                <h4 class="text-info">📖 Chamber of Lexicons</h4>
                <p class="small text-muted">Deconstruct strings of text to find hidden patterns or specific words within a prophecy.</p>
                <form method="post">
                    <input type="text" name="text" class="form-control bg-dark text-white border-secondary mb-2" placeholder="Full Prophecy..." required>
                    <input type="text" name="find" class="form-control bg-dark text-white border-secondary mb-2" placeholder="Keyword to find...">
                    <button class="btn btn-magic w-100" name="analyze">Decipher Text</button>
                </form>

                <?php
                if(isset($_POST['analyze'])){
                    $text = $_POST['text'];
                    $word = $_POST['find'];

                    echo "<div class='mt-4 p-3 bg-black rounded border border-secondary'>";
                    echo "<span class='small text-secondary'>Linguistic Analysis:</span><br>";
                    echo "Length: " . strlen($text) . " chars | Words: " . str_word_count($text) . "<br>";

                    if(!empty($word)){
                        $pos = strpos($text, $word);
                        echo ($pos !== false) ? "Keyword '$word' found at position <strong>$pos</strong>." : "Keyword '$word' not found.";
                    }

                    echo "<hr><strong>CSV Tokens:</strong><br>";
                    $terms = str_getcsv($text);
                    foreach($terms as $t){
                        if(!empty($t)) echo "<span class='badge border border-info m-1'>" . htmlspecialchars(trim($t)) . "</span>";
                    }
                    echo "</div>";
                }
                ?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 h-100 border-info border-opacity-25">
                <h4 class="text-info">⏳ The Celestial Chronometer</h4>
                <p class="small text-muted">Real-time temporal data and a snapshot of the current Warden's inventory and status.</p>

                <?php
                date_default_timezone_set("Asia/Manila");
                echo "<div class='bg-black p-3 rounded mb-3 border border-secondary'>";
                echo "<span class='text-secondary small'>Current Alignment:</span><br>";
                echo "<strong>" . date("l, F d, Y") . "</strong><br>";
                echo "<span class='text-info'>" . date("h:i:s A") . "</span>";
                echo "</div>";

                $reagents = ["Nightshade", "Dragon Scale", "Mercury"];
                $scholar = ["identity" => "Cyrus", "specialty" => "Forbidden Arts"];
                ?>

                <div class="small">
                    <p class="mb-1 text-secondary">Warden in Residence: <strong class="text-white"><?php echo $scholar['identity']; ?></strong></p>
                    <p class="mb-3 text-secondary">Primary Discipline: <span class="text-info"><?php echo $scholar['specialty']; ?></span></p>
                    
                    <p class="mb-1 text-secondary">Active Reagents:</p>
                    <ul class="list-unstyled d-flex flex-wrap">
                        <?php foreach($reagents as $r): ?>
                            <li class="badge bg-secondary m-1"><?php echo $r; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="col-md-12">
            <div class="card p-4 mt-4 border-info border-opacity-50 shadow-lg">
                <h4 class="text-info">🕯️ The Ritual of Preservation</h4>
                <p class="small text-muted font-italic">Ensuring the ancient ether remains stable through cyclic incantations.</p>

                <div class="row">
                    <div class="col-md-6 border-end border-secondary">
                        <h6 class="text-white mb-3">Sanctum Resonance</h6>
                        <?php 
                            // Event Driven: $_GET check (Requirement Met)
                            $ritual = isset($_GET['rite']) ? $_GET['rite'] : 'dormant';
                            
                            // Switch Statement logic (Requirement Met)
                            switch($ritual) {
                                case 'ignite':
                                    $statusMsg = "The eternal flame is lit. Knowledge flows.";
                                    $glow = "text-success";
                                    break;
                                case 'quench':
                                    $statusMsg = "The flame flickers. Dark forces approach.";
                                    $glow = "text-warning";
                                    break;
                                default:
                                    $statusMsg = "The Sanctum is silent. Waiting for a spark.";
                                    $glow = "text-secondary";
                            }
                            echo "<p class='small $glow font-weight-bold'>Current Omen: $statusMsg</p>";
                        ?>
                        <div class="d-flex gap-2 mb-3">
                            <a href="?rite=ignite" class="btn btn-sm btn-outline-info">Ignite Rite</a>
                            <a href="?rite=quench" class="btn btn-sm btn-outline-danger">Quench Rite</a>
                            <a href="?" class="btn btn-sm btn-outline-secondary">Silence</a>
                        </div>
                    </div>

                    <div class="col-md-6 px-4">
                        <h6 class="text-white mb-3">Etheric Pulses</h6>
                        <p class="small text-muted mb-1">Protection Sigils: 
                            <?php 
                                // For Loop Requirement (initialization; condition; increment)
                                for($s = 1; $s <= 5; $s++) {
                                    echo "<span class='text-info'>❂</span> "; 
                                }
                            ?>
                        </p>
                        <p class="small text-muted">Aetheric Binding: 
                            <?php 
                                // Do...While Loop Requirement
                                $binding = 0;
                                do {
                                    echo "<span class='text-secondary'>⛓️</span> ";
                                    $binding++;
                                } while ($binding < 3);
                            ?>
                        </p>
                    </div>
                </div>

                <hr class="border-secondary">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Deep Archive Manifest:</span>
                    <a href="?manifest=reveal" class="btn btn-sm btn-magic px-3">Unroll Master Scroll</a>
                </div>

                <?php 
                    // Logic to trigger phpinfo() (Requirement Met)
                    if(isset($_GET['manifest'])) {
                        echo "<div class='mt-3 p-3 bg-white text-dark rounded' style='height: 250px; overflow-y: scroll; font-family: monospace; font-size: 0.8rem;'>";
                        echo "<strong>Warning: This scroll contains the raw fabric of the universe (Server Config).</strong><hr>";
                        phpinfo(); 
                        echo "</div>";
                    }
                ?>
            </div>
        </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>