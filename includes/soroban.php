<?php
/** Reusable Realistic Walnut Soroban Abacus Component */
$rods = [
    ['p' => 1000, 'l' => 'হাজার', 'dot' => true],
    ['p' => 100,  'l' => 'শতক',   'dot' => false],
    ['p' => 10,   'l' => 'দশক',   'dot' => false],
    ['p' => 1,    'l' => 'একক',   'dot' => true],
];
?>
<div class="soroban" id="sorobanWidget" aria-label="Interactive Walnut Soroban Abacus">
    <div class="soro-top">
        <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
            <span class="soro-num" id="sorobanReadout">০০০০</span>
            <span class="soro-target" id="sorobanTargetBadge" hidden></span>
        </div>
        <div style="display:flex;gap:0.35rem;">
            <button type="button" class="soro-btn" id="sorobanSoundBtn">🔊 Voice</button>
            <button type="button" class="soro-btn" id="sorobanReset">↺ রিসেট</button>
        </div>
    </div>

    <div class="soro-formula" aria-live="polite">
        <span id="sorobanFormulaExpr">০ · বিডস ক্লিক করে গুনুন</span>
        <small>উপরে ৫ · নিচে ১</small>
    </div>

    <div class="soro-board">
        <?php foreach ($rods as $r): ?>
            <div class="rod" data-place="<?= $r['p'] ?>">
                <div class="heaven">
                    <button type="button" class="bead top" aria-label="5 bead <?= $r['p'] ?>" aria-pressed="false"></button>
                </div>
                <div class="beam" aria-hidden="true"><?= $r['dot'] ? '<i></i>' : '' ?></div>
                <div class="earth">
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <button type="button" class="bead bot" aria-label="1 bead <?= $i ?> for <?= $r['p'] ?>" aria-pressed="false"></button>
                    <?php endfor; ?>
                </div>
                <div class="rod-foot">
                    <span class="rod-val">০</span>
                    <span class="rod-lbl"><?= $r['l'] ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
