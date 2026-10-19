<?php
$page = [
    't' => 'PDF စာကြည့်တိုက်',
    'd' => 'ငါးမွေးမြူရေး ဆိုင်ရာ PDF ဖိုင်များ ဒေါင်းလုဒ်ဆွဲရန်',
    'raw' => true
];
require __DIR__ . '/includes/header.php';

// Load PDF list
$pdfFile = __DIR__ . '/data/pdfs.json';
$pdfs = [];
if (file_exists($pdfFile)) {
    $json = file_get_contents($pdfFile);
    $pdfs = json_decode($json, true) ?: [];
}

// Sort by date (newest first)
usort($pdfs, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));

// Group by category
$categories = [];
foreach ($pdfs as $p) {
    $cat = $p['category'] ?? 'အခြား';
    $categories[$cat][] = $p;
}
?>

<div class="wrap pg">
    <h1><?= h($page['t']) ?></h1>
    <p class="sub"><?= h($page['d']) ?></p>

    <?php if (empty($pdfs)): ?>
        <!-- ========== EMPTY STATE ========== -->
        <div class="pdf-empty">
            <div class="pdf-empty-ic">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                     stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="15" x2="15" y2="15"/>
                    <line x1="9" y1="18" x2="13" y2="18"/>
                </svg>
            </div>
            <h2>PDF ဖိုင်များ မရှိသေးပါ</h2>
            <p>မကြာမီ PDF ဖိုင်များ ထည့်သွင်းပေးပါမည်။ ပြန်လည်ကြည့်ရှုပေးပါ။</p>
            <a href="/" class="btn olive">
                ပင်မစာမျက်နှာသို့ ပြန်သွားရန်
            </a>
        </div>
    <?php else: ?>

        <!-- ========== FILTER BAR ========== -->
        <div class="pdf-filter" role="tablist" aria-label="PDF အမျိုးအစား စစ်ထုတ်ရန်">
            <button type="button" class="pdf-chip on" data-cat="all" role="tab" aria-selected="true">
                အားလုံး <span class="pdf-count"><?= count($pdfs) ?></span>
            </button>
            <?php foreach ($categories as $cat => $items): ?>
                <button type="button" class="pdf-chip" data-cat="<?= h($cat) ?>" role="tab" aria-selected="false">
                    <?= h($cat) ?> <span class="pdf-count"><?= count($items) ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- ========== PDF GRID ========== -->
        <div class="pdf-grid">
            <?php foreach ($pdfs as $p): ?>
                <article class="pdf-card" data-cat="<?= h($p['category'] ?? 'အခြား') ?>">

                    <!-- Cover / Icon -->
                    <div class="pdf-cover">
                        <?php if (!empty($p['cover']) && file_exists(__DIR__ . '/' . $p['cover'])): ?>
                            <img src="<?= h($p['cover']) ?>" alt="<?= h($p['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="pdf-cover-ph">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                     stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                                <span>PDF</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Body -->
                    <div class="pdf-body">
                        <div class="pdf-meta">
                            <span class="pdf-tag"><?= h($p['category'] ?? 'အခြား') ?></span>
                            <?php if (!empty($p['size'])): ?>
                                <span class="pdf-size"><?= h($p['size']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($p['pages'])): ?>
                                <span class="pdf-pages"><?= (int)$p['pages'] ?> မျက်နှာ</span>
                            <?php endif; ?>
                        </div>

                        <h3 class="pdf-title"><?= h($p['title']) ?></h3>
                        <p class="pdf-desc"><?= h($p['desc'] ?? '') ?></p>

                        <div class="pdf-foot">
                            <time class="pdf-date" datetime="<?= h($p['date'] ?? '') ?>">
                                <?= !empty($p['date']) ? date('M j, Y', strtotime($p['date'])) : '' ?>
                            </time>

                            <div class="pdf-actions">
                                <?php if (!empty($p['file']) && file_exists(__DIR__ . '/' . $p['file'])): ?>
                                    <a href="<?= h($p['file']) ?>" target="_blank" rel="noopener"
                                       class="pdf-btn pdf-btn-view" title="ကြည့်ရန်">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round" aria-hidden="true">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        ကြည့်ရန်
                                    </a>
                                    <a href="<?= h($p['file']) ?>" download
                                       class="pdf-btn pdf-btn-dl" title="ဒေါင်းလုဒ်">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="7 10 12 15 17 10"/>
                                            <line x1="12" y1="15" x2="12" y2="3"/>
                                        </svg>
                                        ဒေါင်းလုဒ်
                                    </a>
                                <?php else: ?>
                                    <span class="pdf-btn pdf-btn-na" title="ဖိုင် မရှိသေးပါ">
                                        မကြာမီ
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="pdf-none-msg" hidden>ဒီအမျိုးအစားအတွက် PDF မရှိပါ။</p>
    <?php endif; ?>
</div>

<script>
(function () {
    'use strict';
    const chips = document.querySelectorAll('.pdf-chip');
    const cards = document.querySelectorAll('.pdf-card');
    const none  = document.querySelector('.pdf-none-msg');
    if (!chips.length) return;

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            const cat = chip.dataset.cat;
            chips.forEach(c => {
                c.classList.toggle('on', c === chip);
                c.setAttribute('aria-selected', c === chip);
            });
            let shown = 0;
            cards.forEach(card => {
                const match = cat === 'all' || card.dataset.cat === cat;
                card.hidden = !match;
                if (match) shown++;
            });
            if (none) none.hidden = shown > 0;
        });
    });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>