<?php
/** Reusable Clean Rounded Soroban Abacus Component (FB Blue + Natural Wood) */
$rods = [
    ['p' => 1000, 'bn' => 'হাজার', 'en' => '1000s', 'dot' => true],
    ['p' => 100,  'bn' => 'শতক',   'en' => '100s',  'dot' => false],
    ['p' => 10,   'bn' => 'দশক',   'en' => '10s',   'dot' => false],
    ['p' => 1,    'bn' => 'একক',   'en' => '1s',    'dot' => true],
];
$initLang = fbedu_lang();
?>
<div class="soroban" id="sorobanWidget" aria-label="Interactive Rounded Soroban Abacus">
    <div class="soro-top">
        <div class="soro-top-left">
            <span class="soro-num" id="sorobanReadout"><?= $initLang === 'bn' ? '০০০০' : '0000' ?></span>
            <span class="soro-target" id="sorobanTargetBadge" hidden></span>
        </div>
        <div class="soro-controls">
            <div class="ab-lang-pill" role="group" aria-label="Abacus language">
                <button type="button" class="ab-lang-opt<?= $initLang === 'bn' ? ' active' : '' ?>" data-ab-lang="bn">বাংলা</button>
                <button type="button" class="ab-lang-opt<?= $initLang === 'en' ? ' active' : '' ?>" data-ab-lang="en">EN</button>
            </div>
            <button type="button" class="soro-btn" id="sorobanSoundBtn" data-sound-btn>🔊 Voice</button>
            <button type="button" class="soro-btn" id="sorobanReset" title="Reset">↺</button>
        </div>
    </div>

    <div class="soro-formula" aria-live="polite">
        <span id="sorobanFormulaExpr"><?= $initLang === 'bn' ? '০ · বিডস ট্যাপ করুন বা ডেমো প্লে করুন' : '0 · Tap beads or play a demo' ?></span>
        <small id="sorobanRuleHint"><?= $initLang === 'bn' ? 'উপরে ৫ · নিচে ১' : 'Top 5 · Bottom 1' ?></small>
    </div>

    <div class="soro-board" id="soroban2dBoard">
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
                    <span class="rod-val"><?= $initLang === 'bn' ? '০' : '0' ?></span>
                    <span class="rod-lbl" data-bn="<?= e($r['bn']) ?>" data-en="<?= e($r['en']) ?>"><?= e($r[$initLang]) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
