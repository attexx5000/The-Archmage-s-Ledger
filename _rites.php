<?php
// _rites.php — Ancient Rites strip shown on all pages
$ritual = isset($_GET['rite']) ? $_GET['rite'] : 'dormant';
switch($ritual) {
    case 'ignite':
        $statusMsg = "The eternal flame is lit. Knowledge flows.";
        $omeCls = "text-success";
        break;
    case 'quench':
        $statusMsg = "The flame flickers. Dark forces approach.";
        $omeCls = "text-warning";
        break;
    default:
        $statusMsg = "The Sanctum is silent. Waiting for a spark.";
        $omeCls = "text-dim";
}
$currentPage = basename($_SERVER['PHP_SELF']);
$pageQuery   = $currentPage . '?rite=';
?>
<div class="rites-strip">
    <h6>🕯️ The Ritual of Preservation — Ancient Rites</h6>
    <div class="rites-inner">
        <div class="rites-col">
            <p><strong>Sanctum Resonance</strong></p>
            <p class="<?= $omeCls ?>">Current Omen: <?= $statusMsg ?></p>
            <div class="rites-actions">
                <a href="<?= $pageQuery ?>ignite" class="btn-rite btn-rite-ignite">Ignite Rite</a>
                <a href="<?= $pageQuery ?>quench" class="btn-rite btn-rite-quench">Quench Rite</a>
                <a href="<?= $currentPage ?>" class="btn-rite btn-rite-silence">Silence</a>
            </div>
        </div>
        <div class="rites-col">
            <p><strong>Etheric Pulses</strong></p>
            <p>Protection Sigils: <?php for($s=1;$s<=5;$s++) echo "<span class='sigil'>❂</span> "; ?></p>
            <p>Aetheric Binding: <?php $b=0; do { echo "<span class='chain'>⛓️</span> "; $b++; } while($b<3); ?></p>
        </div>
        <div class="rites-col">
            <p><strong>Deep Archive Manifest</strong></p>
            <a href="<?= $currentPage ?>?manifest=reveal" class="btn-magic" style="font-size:0.72rem;padding:0.35rem 0.9rem;">Unroll Master Scroll</a>
            <?php if(isset($_GET['manifest'])): ?>
            <div class="phpinfo-scroll">
                <strong>Warning: Raw fabric of the universe (Server Config).</strong><hr>
                <?php phpinfo(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
