<?php
// require_once __DIR__ . '/../lib.php';
require __DIR__ . '/../includes/admin.php';
require_admin();
$s = $_GET['s'] ?? 'pages';
$cats = cats_all();
$pg = pages_all();
$sp = species_all();
$msgs = array_reverse(read_jsonl('messages'), true);
$mem = read_jsonl('members');
$up = glob(ROOT . '/assets/uploads/*.*') ?: [];
$cnt = array_count_values(array_column($pg, 'cat'));
$tabs = [
    'pages'    => ['စာမျက်နှာများ', 'file'],
    'cats'     => ['အမျိုးအစားများ', 'folder'],
    'species'  => ['ငါးမျိုးစိတ်', 'fish'],
    'msgs'     => ['စာများ', 'mail'],
    'members'  => ['စာရင်းသွင်းသူများ', 'users'],
    'media'    => ['ပုံများ', 'image'],
    'settings' => ['Settings', 'settings'],
];

function icon($name, $size = 20)
{
    $paths = [
        'file'     => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>',
        'folder'   => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
        'fish'     => '<path d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6Z"/><path d="M18 12v.5"/><path d="M16 17.93a9.77 9.77 0 0 1 0-11.86"/><path d="M7 10.67C7 8 5.58 5.97 2.73 5.5c-1 1.5-1 5 .23 6.5-1.24 1.5-1.24 5-.23 6.5C5.58 18.03 7 16 7 13.33"/>',
        'mail'     => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
        'users'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'image'    => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
        'plus'     => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'up'       => '<polyline points="18 15 12 9 6 15"/>',
        'down'     => '<polyline points="6 9 12 15 18 9"/>',
        'eye'      => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'edit'     => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
        'trash'    => '<polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/>',
        'globe'    => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'upload'   => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>',
        'copy'     => '<rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'home'     => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'compass'  => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
        'book'     => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        'layers'   => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
        'info'     => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
        'wrench'   => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        'save'     => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>',
        'lock'     => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'mail-sm'  => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
    ];
    $d = $paths[$name] ?? '';
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}
?>
<!doctype html>
<html lang="my">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="csrf" content="<?= h(admin_csrf()) ?>">
    <meta name="base" content="../">
    <title>Dashboard | Ayar Fish Farming</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Myanmar:wght@400;500;600;700&family=Noto+Serif+Myanmar:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <script src="../assets/js/admin.js" defer></script>
    <script>
        window.APAGES = <?= json_encode(array_values(array_map(fn($d) => [($d['label'] ?? '') ?: $d['title'], page_url($d)], $pg)), JSON_UNESCAPED_UNICODE) ?>;
        window.ACATS = <?= json_encode(array_map(fn($c) => [$c['id'], $c['icon'] . ' ' . $c['title']], $cats), JSON_UNESCAPED_UNICODE) ?>;
        window.SSPECIES = <?= json_encode(array_values($sp), JSON_UNESCAPED_UNICODE) ?>;
    </script>
</head>

<body class="dash">
    <aside class="side"><a class="brand" href="../index.php"><span>Ayar<small>ADMIN</small></span></a>
        <nav><?php foreach ($tabs as $k => $t): ?><a href="?s=<?= $k ?>" <?= $s === $k ? ' class="on"' : '' ?>><span class="icon-wrap"><?= icon($t[1]) ?></span><?= h($t[0]) ?><?php if ($k === 'msgs' && $msgs): ?><em><?= count($msgs) ?></em><?php endif; ?></a><?php endforeach; ?></nav>
        <a class="vw" href="../index.php"><?= icon('globe', 18) ?> Website ကို ကြည့်ပြီး ပြင်မည်</a><a class="lo" href="logout.php"><?= icon('logout', 18) ?> Logout</a>
    </aside>
    <main class="dmain">
        <div class="dtop">
            <h1><span class="dtop-icon"><?= icon($tabs[$s][1] ?? 'file', 26) ?></span> <?= h($tabs[$s][0] ?? '') ?></h1>
            <?php if ($s === 'pages'): ?><button class="btn" data-a="page-new"><?= icon('plus', 16) ?> စာမျက်နှာအသစ်</button><?php elseif ($s === 'cats'): ?><button class="btn" data-a="cat-edit" data-row="{}"><?= icon('plus', 16) ?> အမျိုးအစားအသစ်</button><?php elseif ($s === 'species'): ?><button class="btn" data-a="sp-edit" data-row="{}"><?= icon('plus', 16) ?> ငါးမျိုးစိတ်အသစ်</button><?php elseif ($s === 'media'): ?><label class="btn"><?= icon('upload', 16) ?> ပုံတင်မည်<input type="file" accept="image/*" hidden data-a="media-up"></label><?php endif; ?>
        </div>
        <?php if ($s === 'pages'): ?>
            <div class="stats">
                <div><b><?= count($pg) ?></b>စာမျက်နှာ</div>
                <div><b><?= count($cats) ?></b>အမျိုးအစား</div>
                <div><b><?= count($sp) ?></b>ငါးမျိုးစိတ်</div>
                <div><b><?= count($msgs) ?></b>ရောက်လာသောစာ</div>
            </div>
            <?php foreach (array_merge($cats, [['id' => '', 'icon' => '📎', 'title' => 'မီနူးထဲမပါသော စာမျက်နှာများ']]) as $c): $g = array_filter($pg, fn($d) => ($d['cat'] ?? '') === $c['id']);
                if (!$g && $c['id'] === '') continue;
                usort($g, fn($a, $b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0)); ?>
                <section class="card2">
                    <h2><?= h($c['icon'] ?? '') ?> <?= h($c['title']) ?> <small><?= count($g) ?></small></h2>
                    <table><?php foreach ($g as $d): $u = page_url($d); ?><tr>
                                <td class="t"><a href="../<?= h($u . (strpos($u, '?') ? '&' : '?') . 'edit=1') ?>"><?= h(($d['label'] ?? '') ?: $d['title']) ?></a><small><?= h($u) ?><?= !empty($d['updated']) ? ' · ' . date('Y-m-d H:i', $d['updated']) : '' ?></small></td>
                                <td class="ac"><button title="အပေါ်" data-a="page-move" data-id="<?= h($d['slug']) ?>" data-d="-1"><?= icon('up', 16) ?></button><button title="အောက်" data-a="page-move" data-id="<?= h($d['slug']) ?>" data-d="1"><?= icon('down', 16) ?></button><a class="ib" title="ကြည့်မည်" href="../<?= h($u) ?>"><?= icon('eye', 16) ?></a><a class="ib" title="ပြင်မည်" href="../<?= h($u . (strpos($u, '?') ? '&' : '?') . 'edit=1') ?>"><?= icon('edit', 16) ?></a><?php if (empty($d['url'])): ?><button title="ဖျက်မည်" data-a="page-del" data-id="<?= h($d['slug']) ?>"><?= icon('trash', 16) ?></button><?php endif; ?></td>
                            </tr><?php endforeach; ?></table>
                </section><?php endforeach; ?>
        <?php elseif ($s === 'cats'): ?><section class="card2">
                <table><?php foreach ($cats as $c): ?><tr>
                            <td class="t"><span class="big"><?= h($c['icon']) ?></span> <b><?= h($c['title']) ?></b><small><?= h($c['desc']) ?> · စာမျက်နှာ <?= $cnt[$c['id']] ?? 0 ?> ခု</small></td>
                            <td class="ac"><button data-a="cat-move" data-id="<?= h($c['id']) ?>" data-d="-1"><?= icon('up', 16) ?></button><button data-a="cat-move" data-id="<?= h($c['id']) ?>" data-d="1"><?= icon('down', 16) ?></button><button data-a="cat-edit" data-row="<?= h(json_encode($c, JSON_UNESCAPED_UNICODE)) ?>"><?= icon('edit', 16) ?></button><button data-a="cat-del" data-id="<?= h($c['id']) ?>"><?= icon('trash', 16) ?></button></td>
                        </tr><?php endforeach; ?></table>
            </section>
        <?php elseif ($s === 'species'): ?><section class="card2">
                <table><?php foreach ($sp as $x): ?><tr>
                            <td class="t"><?php if (!empty($x['img'])): ?><img class="th" src="../<?= h($x['img']) ?>" alt=""><?php endif; ?><b><?= h($x['name']) ?></b><small><?= h($x['en']) ?> · <em><?= h($x['sci']) ?></em></small></td>
                            <td class="ac"><button data-a="sp-move" data-id="<?= h($x['id']) ?>" data-d="-1"><?= icon('up', 16) ?></button><button data-a="sp-move" data-id="<?= h($x['id']) ?>" data-d="1"><?= icon('down', 16) ?></button><button data-a="sp-edit" data-row="<?= h(json_encode($x, JSON_UNESCAPED_UNICODE)) ?>"><?= icon('edit', 16) ?></button><button data-a="sp-del" data-id="<?= h($x['id']) ?>"><?= icon('trash', 16) ?></button></td>
                        </tr><?php endforeach; ?></table>
            </section>
            <?php elseif ($s === 'msgs'): ?><?php if (!$msgs): ?><p class="empty">ရောက်လာသော စာ မရှိသေးပါ။</p><?php endif;
                                                                                                            foreach ($msgs as $i => $m): ?><section class="card2 msg">
                <div class="mh"><b><?= h($m['name'] ?? '') ?></b><small><?= h($m['time'] ?? '') ?></small><button data-a="msg-del" data-file="messages" data-idx="<?= $i ?>"><?= icon('trash', 16) ?></button></div>
                <p><?= nl2br(h($m['message'] ?? '')) ?></p><small><?= h($m['phone'] ?? '') ?> <?= h($m['email'] ?? '') ?></small>
            </section><?php endforeach; ?>
        <?php elseif ($s === 'members'): ?><?php if (!$mem): ?><p class="empty">စာရင်းသွင်းသူ မရှိသေးပါ။</p><?php else: ?><section class="card2">
            <table><?php foreach ($mem as $i => $m): ?><tr>
                        <td class="t"><b><?= h($m['name'] ?? '') ?></b><small><?= h($m['email'] ?? '') ?> · <?= h($m['phone'] ?? '') ?> · <?= h($m['address'] ?? '') ?></small></td>
                        <td class="ac"><button data-a="msg-del" data-file="members" data-idx="<?= $i ?>"><?= icon('trash', 16) ?></button></td>
                    </tr><?php endforeach; ?></table>
        </section><?php endif; ?>
    <?php elseif ($s === 'media'): ?><?php if (!$up): ?><p class="empty">တင်ထားသော ပုံ မရှိသေးပါ။ ပုံကို စာမျက်နှာထဲတွင် တိုက်ရိုက်ထည့်နိုင်ပါသည်။</p><?php endif; ?><div class="mg"><?php foreach ($up as $f): $n = basename($f); ?><figure><img src="../assets/uploads/<?= h($n) ?>" alt="" loading="lazy">
            <figcaption><button data-a="media-copy" data-url="assets/uploads/<?= h($n) ?>"><?= icon('copy', 14) ?> Copy URL</button><button data-a="media-del" data-name="<?= h($n) ?>"><?= icon('trash', 14) ?></button></figcaption>
        </figure><?php endforeach; ?></div>
<?php else: ?>
    <?php
    $settingLabels = $LABELS ?? [];
    if (!$settingLabels) {
        $settingKeys = array_keys(($DEF ?? []) + ($DEF_IMG ?? []));
        $settingLabels = array_combine($settingKeys, array_map(fn($key) => ucwords(str_replace('_', ' ', $key)), $settingKeys)) ?: [];
    }

    $groups = [
        'hero' => ['label' => 'ပင်မ', 'icon' => 'home', 'keys' => ['hero_title', 'hero_text', 'hero_btn1', 'hero_btn2', 'hero_search_btn', 'hero_search_ph']],
        'nav' => ['label' => 'မီနူး', 'icon' => 'compass', 'keys' => ['nav_home', 'nav_learn', 'nav_species', 'nav_gallery', 'nav_about', 'nav_contact', 'brand_name', 'brand_sub']],
        'content' => ['label' => 'အကြောင်းအရာ', 'icon' => 'book', 'keys' => ['lib_title', 'lib_sub', 'path_title', 'path_sub', 'species_title', 'species_more', 'intro_title', 'intro_text', 'intro_btn', 'intro_img', 'logo']],
        'footer' => ['label' => 'Footer', 'icon' => 'layers', 'keys' => ['footer_desc', 'footer_col1', 'footer_col2', 'footer_col3', 'footer_species', 'footer_gallery', 'footer_about', 'footer_contact', 'footer_signin', 'copy_name']],
        'contact' => ['label' => 'ဆက်သွယ်ရန်', 'icon' => 'mail-sm', 'keys' => ['contact_h1', 'contact_sub', 'contact_btn', 'contact_ok', 'signin_h1', 'signin_sub', 'signin_btn', 'signin_ok', 'contact_l_name', 'contact_l_phone', 'contact_l_email', 'contact_l_msg', 'si_l_name', 'si_l_phone', 'si_l_email', 'si_l_addr', 'si_l_dob', 'si_l_gender', 'si_l_pw', 'si_l_comment', 'email', 'phone', 'address', 'notify_email']],
        'steps' => ['label' => 'အဆင့်များ', 'icon' => 'layers', 'keys' => []],
        'misc' => ['label' => 'အခြား', 'icon' => 'wrench', 'keys' => ['nf_h1', 'nf_sub', 'nf_btn', 'species_h1', 'species_sub', 'gallery_h1', 'rel_suffix', 'prev_lbl', 'next_lbl', 'crumb_home', 'skip_link']],
    ];

    for ($i = 0; $i < 7; $i++) {
        $groups['steps']['keys'][] = "st{$i}_t";
        $groups['steps']['keys'][] = "st{$i}_d";
    }

    $assigned = [];
    foreach ($groups as $g) foreach ($g['keys'] as $k) $assigned[$k] = 1;
    $rest = array_diff(array_keys($settingLabels), array_keys($assigned));
    if ($rest) $groups['misc']['keys'] = array_merge($groups['misc']['keys'], array_values($rest));

    $firstGroup = 'hero';
    ?>

    <div class="settings">
        <div class="settings-tabs" role="tablist">
            <?php foreach ($groups as $gid => $g):
                $count = count(array_filter($g['keys'], fn($k) => isset($settingLabels[$k])));
                if (!$count) continue;
            ?>
                <button type="button"
                    class="settings-tab<?= $gid === $firstGroup ? ' active' : '' ?>"
                    data-target="sg-<?= h($gid) ?>"
                    role="tab">
                    <span class="settings-tab-icon"><?= icon($g['icon'], 18) ?></span>
                    <span class="settings-tab-label"><?= h($g['label']) ?></span>
                    <span class="settings-tab-count"><?= $count ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <form class="form settings-form" id="sf">
            <?php foreach ($groups as $gid => $g):
                $count = count(array_filter($g['keys'], fn($k) => isset($settingLabels[$k])));
                if (!$count) continue;
            ?>
                <div class="settings-panel<?= $gid === $firstGroup ? ' active' : '' ?>" id="sg-<?= h($gid) ?>" role="tabpanel">
                    <div class="settings-panel-head">
                        <h2><span class="settings-panel-icon"><?= icon($g['icon'], 22) ?></span> <?= h($g['label']) ?></h2>
                        <p class="hint">ဤအုပ်စုရှိ စာသားများကို ပြင်ဆင်နိုင်ပါသည်။</p>
                    </div>
                    <div class="settings-fields">
                        <?php foreach ($g['keys'] as $k):
                            if (!isset($settingLabels[$k])) continue;
                            $l = $settingLabels[$k];
                            $v = S($k, $DEF[$k] ?? $DEF_IMG[$k] ?? '');
                        ?>
                            <div class="settings-field">
                                <label for="sf-<?= h($k) ?>"><?= h($l) ?></label>
                                <?php if (isset($DEF_IMG[$k])): ?>
                                    <div class="imgf">
                                        <input id="sf-<?= h($k) ?>" name="<?= h($k) ?>" value="<?= h($v) ?>" placeholder="assets/... သို့မဟုတ် https://">
                                        <?php if ($v !== ''): ?><img src="../<?= h($v) ?>" style="height:40px;border-radius:6px" alt=""><?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <input id="sf-<?= h($k) ?>" name="<?= h($k) ?>" value="<?= h($v) ?>">
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="settings-savebar">
                <span class="settings-savebar-note"><?= icon('info', 16) ?> ပြင်ဆင်ပြီးရင် သိမ်းရန် မမေ့ပါနဲ့</span>
                <button class="btn" type="button" data-a="settings-save"><?= icon('save', 16) ?> သိမ်းမည်</button>
            </div>
        </form>

        <form class="form wide" id="pf">
            <h2><span class="settings-panel-icon"><?= icon('lock', 22) ?></span> စကားဝှက် ပြောင်းရန်</h2>
            <label>လက်ရှိ စကားဝှက်</label><input name="cur" type="password" autocomplete="current-password">
            <label>စကားဝှက်အသစ် (၈ လုံးအထက်)</label><input name="new" type="password" autocomplete="new-password">
            <button class="btn" type="button" data-a="pw-save"><?= icon('save', 16) ?> ပြောင်းမည်</button>
        </form>
    </div>
<?php endif; ?>
    </main>
</body>

</html>