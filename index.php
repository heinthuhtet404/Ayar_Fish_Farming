<?php $page = ['t' => 'Ayar Fish Farming | ငါးမွေးမြူရေးဗဟုသုတ', 'd' => 'Ayar Fish Farming — ငါးမွေးမြူရေးဆိုင်ရာ လက်တွေ့အသုံးချဗဟုသုတ။', 'raw' => true];
require __DIR__ . '/includes/header.php';
$species = species_all();
$steps_href = ['pond-site-selection.php', 'pond-construction.php', 'fertilizer.php', 'fish-species.php', 'feeding.php', 'fish-health-breeding.php', 'market.php']; ?>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg">
        <img src="<?= h(IMG('intro_img')) ?>" <?= edimg('intro_img') ?> alt="" loading="eager">
    </div>
    <div class="wrap">
        <span class="hero-badge">
            <?= icon('waves', 14) ?>
            Aquaculture Knowledge
        </span>
        <h1<?= ed('hero_title') ?>><?= h(T('hero_title')) ?></h1>
        <p<?= ed('hero_text') ?>><?= nl2br(h(T('hero_text'))) ?></p>
        <div class="acts">
            <a class="btn olive" href="#path" <?= ed('hero_btn1') ?>>
                <?= h(T('hero_btn1')) ?>
                <?= icon('arrow-right', 16) ?>
            </a>
            <a class="btn alt" href="fish-species.php" <?= ed('hero_btn2') ?>>
                <?= icon('fish', 16) ?>
                <?= h(T('hero_btn2')) ?>
            </a>
        </div>
        <form class="hsearch" role="search" id="pageSearchForm">
            <span class="hsearch-icon"><?= icon('search', 18) ?></span>
            <input id="q" type="search" placeholder="<?= h(T('hero_search_ph')) ?>" aria-label="<?= h(T('hero_search_ph')) ?>">
            <button class="btn olive" type="submit" <?= ed('hero_search_btn') ?>><?= h(T('hero_search_btn')) ?></button>
        </form>
    </div>
    <!-- <div class="scroll-cue">
        <span>Scroll</span>
        <div class="scroll-cue-line"></div>
    </div> -->
</section>

<!-- PATH -->
<section class="sec" id="path">
    <div class="wrap">
        <div class="sec-h rv">
            <div>
                <span class="eyebrow"><?= icon('book', 14) ?> Guide</span>
                <h2<?= ed('path_title') ?>><?= h(T('path_title')) ?></h2>
                <p<?= ed('path_sub') ?>><?= h(T('path_sub')) ?></p>
            </div>
        </div>
        <ol class="path rv-stagger">
            <?php foreach ($steps_href as $i => $href): ?>
                <li>
                    <a href="<?= h($href) ?>">
                        <b<?= ed("st{$i}_t") ?>><?= h(T("st{$i}_t")) ?></b>
                        <span<?= ed("st{$i}_d") ?>><?= h(T("st{$i}_d")) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- LIBRARY -->
<section class="sec tint" id="library">
    <div class="wrap">
        <div class="sec-h rv">
            <div>
                <span class="eyebrow"><?= icon('layers', 14) ?> Library</span>
                <h2<?= ed('lib_title') ?>><?= h(T('lib_title')) ?></h2>
                <p<?= ed('lib_sub') ?>><?= h(T('lib_sub')) ?></p>
            </div>
            <?php if ($adm): ?>
                <a class="btn line" href="admin/index.php?s=cats">
                    <?= icon('settings', 14) ?>
                    အမျိုးအစားများ စီမံရန်
                </a>
            <?php endif; ?>
        </div>
        <div class="cats rv-stagger">
            <?php foreach (($CATS ?? []) as $i => $c): ?>
                <div class="cat" id="c<?= $i ?>">
                    <!-- <div class="ic"><?= h($c['icon']) ?></div> -->
                    <h3><?= h($c['title']) ?></h3>
                    <p><?= h($c['desc']) ?></p>
                    <ul>
                        <?php foreach ($c['items'] as $it): ?>
                            <li><a href="<?= h($it[1]) ?>"><?= h($it[0]) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SPECIES -->
<section class="sec" id="species">
    <div class="wrap">
        <div class="sec-h rv">
            <div>
                <span class="eyebrow"><?= icon('fish', 14) ?> Species</span>
                <h2<?= ed('species_title') ?>><?= h(T('species_title')) ?></h2>
            </div>
            <a class="btn line" href="fish-species.php" <?= ed('species_more') ?>>
                <?= h(T('species_more')) ?>
                <?= icon('arrow-right', 14) ?>
            </a>
        </div>
        <div class="sp rv-stagger">
            <?php foreach ($species as $s): ?>
                <a href="<?= h($s['page'] ?: 'fish-species.php') ?>">
                    <div class="ph">
                        <?php if (!empty($s['img'])): ?>
                            <img src="<?= h($s['img']) ?>" alt="<?= h($s['name']) ?>" loading="lazy">
                        <?php else: ?>
                            <span class="no-img"><?= icon('fish', 48) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="tx">
                        <b><?= h($s['name']) ?></b>
                        <small><?= h($s['en']) ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="sec tint">
    <div class="wrap">
        <div class="about-split rv">
            <div class="about-left">
                <span class="eyebrow"><?= icon('info', 14) ?> About</span>
                <h2<?= ed('intro_title') ?>><?= h(T('intro_title')) ?></h2>
                <p<?= ed('intro_text') ?>><?= nl2br(h(T('intro_text'))) ?></p>
                <a class="btn" href="about.php" <?= ed('intro_btn') ?>>
                    <?= h(T('intro_btn')) ?>
                    <?= icon('arrow-right', 14) ?>
                </a>
            </div>
            <div class="about-right">
                <div class="about-stat">
                    <span class="num"><?= count($species) ?>+</span>
                    <span class="lbl"><b>ငါးမျိုးစိတ်</b>မြန်မာနိုင်ငံတွင် မွေးမြူသော ငါးအမျိုးအစားများ</span>
                </div>
                <div class="about-stat">
                    <span class="num">07</span>
                    <span class="lbl"><b>လမ်းညွှန် အဆင့်</b>ကန်ရွေးချယ်ခြင်းမှ ဈေးကွက်အထိ</span>
                </div>
                <div class="about-stat">
                    <span class="num">24/7</span>
                    <span class="lbl"><b>အချိန်မရွေး ဖတ်ရှု</b>ဖုန်း၊ Laptop မှ အလွယ်တကူ ဝင်ရောက်နိုင်</span>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    var hd = document.querySelector('.hd');
    if (hd) {
        var onScroll = function() {
            if (window.scrollY > 20) hd.classList.add('scrolled');
            else hd.classList.remove('scrolled');
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    var rv = document.querySelectorAll('.rv, .rv-stagger');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -80px 0px' });
        rv.forEach(function(el) { io.observe(el); });
    } else {
        rv.forEach(function(el) { el.classList.add('in'); });
    }

    var form = document.getElementById('pageSearchForm');
    if (!form) return;
    var input = document.getElementById('q');
    if (!input) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var query = input.value.trim().toLowerCase();
        if (!query) { showMessage('ရှာဖွေလိုသော စာသားကို ရိုက်ထည့်ပါ။', 'info'); return; }
        clearHighlights();
        var targets = document.querySelectorAll('.path li, .cats .cat, .sp a, section h2, section p, section h3');
        var matched = [];
        targets.forEach(function(el) {
            if (el.textContent.toLowerCase().includes(query)) matched.push(el);
        });
        if (matched.length === 0) { showMessage('"' + input.value.trim() + '" မတွေ့ပါ။', 'err'); return; }
        showMessage('ရလဒ် ' + matched.length + ' ခု တွေ့ပါသည်။', 'ok');
        matched.forEach(function(el) { el.classList.add('search-highlight'); });
        matched[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(clearHighlights, 5000);
    });

    function clearHighlights() {
        document.querySelectorAll('.search-highlight').forEach(function(el) { el.classList.remove('search-highlight'); });
    }

    function showMessage(text, type) {
        var msg = document.getElementById('search-message');
        if (!msg) {
            msg = document.createElement('div');
            msg.id = 'search-message';
            msg.className = 'search-msg';
            document.body.appendChild(msg);
        }
        msg.className = 'search-msg ' + (type || 'info');
        msg.textContent = text;
        clearTimeout(window._searchMsgTimer);
        window._searchMsgTimer = setTimeout(function() {
            msg.classList.add('hide');
            setTimeout(function() { if (msg.parentNode) msg.parentNode.removeChild(msg); }, 300);
        }, 3000);
    }
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>