<?php $page = ['t' => 'ငါးမျိုးစိတ်များ', 'd' => 'မြန်မာနိုင်ငံတွင် အများဆုံးမွေးမြူသော ငါးအမျိုးအစားများ', 'raw' => true];
require __DIR__ . '/includes/header.php';
$species = species_all(); ?>
<div class="wrap pg">
    <h1<?= ed('species_h1') ?>><?= h(T('species_h1')) ?></h1>
        <p class="sub" <?= ed('species_sub') ?>><?= h(T('species_sub')) ?></p>
        <div class="sp"><?php foreach ($species as $s): $t = $s['page'] ? 'a' : 'div'; ?><div class="spw">
                    <<?= $t ?> <?= $s['page'] ? 'href="' . h($s['page']) . '"' : 'class="nolink"' ?>>
                        <div class="ph"><?php if (!empty($s['img'])): ?><img src="<?= h($s['img']) ?>" alt="<?= h($s['name']) ?>" loading="lazy"><?php else: ?><span style="font-size:48px">🐟</span><?php endif; ?></div>
                        <div class="tx"><b><?= h($s['name']) ?></b><small>အင်္ဂလိပ်အမည် - <?= h($s['en']) ?></small><small>သိပ္ပံအမည် - <em><?= h($s['sci']) ?></em></small><?php if ($s['page']): ?><em>ပိုမိုသိရှိရန် နှိပ်ပါ</em><?php endif; ?></div>
                    </<?= $t ?>>
                    <?php if ($adm): ?><div class="adm-ov"><button type="button" data-a="sp-edit" data-row="<?= h(json_encode($s, JSON_UNESCAPED_UNICODE)) ?>" title="ပြင်မည်">✏️</button><button type="button" data-a="sp-move" data-id="<?= h($s['id']) ?>" data-d="-1" title="ရှေ့သို့">◀</button><button type="button" data-a="sp-move" data-id="<?= h($s['id']) ?>" data-d="1" title="နောက်သို့">▶</button><button type="button" data-a="sp-del" data-id="<?= h($s['id']) ?>" title="ဖျက်မည်">🗑</button></div><?php endif; ?>
                </div><?php endforeach; ?>
            <?php if ($adm): ?><button type="button" class="spadd" data-a="sp-edit" data-row="{}">＋ ငါးမျိုးစိတ်အသစ်</button><?php endif; ?></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>