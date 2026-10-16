<?php $page = ['t' => 'စာရင်းသွင်းရန် (Sign in)', 'd' => 'ငါးမွေးမြူရေး အသိုင်းအဝိုင်းသို့ စာရင်းသွင်းရန်', 'raw' => true];
require_once __DIR__ . '/includes/lib.php';
$msg = '';
$ok = false;
$tok = csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = fn($k) => trim((string)($_POST[$k] ?? ''));
    if (!csrf_ok() || !empty($_POST['website'])) {
        $msg = 'ပေးပို့၍မရပါ။ စာမျက်နှာကို refresh လုပ်ပြီး ထပ်ကြိုးစားပါ။';
    } elseif ($v('name') === '' || !filter_var($v('email'), FILTER_VALIDATE_EMAIL) || strlen($v('password')) < 6) {
        $msg = 'အမည်၊ မှန်ကန်သော အီးမေးလ်နှင့် စကားဝှက် (အနည်းဆုံး ၆ လုံး) ကို ဖြည့်ပေးပါ။';
    } else {
        $ok = save_submission('members', ['name' => $v('name'), 'phone' => $v('phone'), 'email' => $v('email'), 'address' => $v('address'), 'dob' => $v('dob'), 'gender' => $v('gender'), 'comment' => $v('comment'), 'password_hash' => password_hash($v('password'), PASSWORD_DEFAULT)]);
        if (!$ok) $msg = 'သိမ်းဆည်း၍မရပါ။ data ဖိုလ်ဒါကို write ခွင့်ပြုထားပါ။';
    }
}
require __DIR__ . '/includes/header.php'; ?>

<div class="wrap pg-signin">
    <div class="signin-split">

        <!-- ===== LEFT PANEL — Branded ===== -->
        <aside class="signin-hero">
            <div class="signin-hero-inner">
                <span class="signin-badge">Community</span>
                <h2>ငါးမွေးမြူရေး အသိုင်းအဝိုင်း</h2>
                <p>ဗဟုသုတ မျှဝေရန်၊ မေးခွန်းများ မေးရန်၊ နောက်ဆုံး update များ ရယူရန် စာရင်းသွင်းပါ။</p>
                <ul class="signin-features">
                    <li>အခမဲ့ ဗဟုသုတ ရယူနိုင်</li>
                    <li>မေးခွန်းများ မေးနိုင်၊ ဖြေနိုင်</li>
                    <li>နောက်ဆုံး update များ ရယူနိုင်</li>
                    <li>ငါးမွေးမြူရေး လုပ်ငန်းရှင်များနှင့် ချိတ်ဆက်နိုင်</li>
                </ul>
                <div class="signin-hero-foot">
                    <span>© <?= date('Y') ?> Ayar Fish Farming</span>
                </div>
            </div>
        </aside>

        <!-- ===== RIGHT PANEL — Form ===== -->
        <section class="signin-form-wrap">
            <h1<?= ed('signin_h1') ?>><?= h(T('signin_h1')) ?></h1>
            <p class="sub" <?= ed('signin_sub') ?>><?= h(T('signin_sub')) ?></p>

            <?php if ($ok): ?>
                <div class="note ok" <?= ed('signin_ok') ?>><?= h(T('signin_ok')) ?></div>
                <div class="signin-actions">
                    <a class="btn" href="index.php">ပင်မစာမျက်နှာသို့ →</a>
                </div>
            <?php else: ?>
                <?php if ($msg): ?><div class="note err"><?= h($msg) ?></div><?php endif; ?>

                <form class="form" method="post">
                    <input type="hidden" name="t" value="<?= h($tok) ?>">
                    <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <label for="n" <?= ed('si_l_name') ?>><?= h(T('si_l_name')) ?> *</label>
                    <input id="n" name="name" required maxlength="100" autocomplete="name">

                    <div class="row">
                        <div>
                            <label for="p" <?= ed('si_l_phone') ?>><?= h(T('si_l_phone')) ?></label>
                            <input id="p" name="phone" type="tel" maxlength="30" autocomplete="tel">
                        </div>
                        <div>
                            <label for="e" <?= ed('si_l_email') ?>><?= h(T('si_l_email')) ?> *</label>
                            <input id="e" name="email" type="email" required maxlength="120" autocomplete="email">
                        </div>
                    </div>

                    <label for="a" <?= ed('si_l_addr') ?>><?= h(T('si_l_addr')) ?></label>
                    <input id="a" name="address" maxlength="200" autocomplete="street-address">

                    <div class="row">
                        <div>
                            <label for="d" <?= ed('si_l_dob') ?>><?= h(T('si_l_dob')) ?></label>
                            <input id="d" name="dob" type="date">
                        </div>
                        <div>
                            <label for="g" <?= ed('si_l_gender') ?>><?= h(T('si_l_gender')) ?></label>
                            <select id="g" name="gender">
                                <option value="">— ရွေးပါ —</option>
                                <option value="female">အမျိုးသမီး</option>
                                <option value="male">အမျိုးသား</option>
                                <option value="other">အခြား</option>
                            </select>
                        </div>
                    </div>

                    <label for="pw" <?= ed('si_l_pw') ?>><?= h(T('si_l_pw')) ?> *</label>
                    <input id="pw" name="password" type="password" required minlength="6" autocomplete="new-password">
                    <small class="field-hint">အနည်းဆုံး ၆ လုံး</small>

                    <label for="c" <?= ed('si_l_comment') ?>><?= h(T('si_l_comment')) ?></label>
                    <textarea id="c" name="comment" rows="3" maxlength="1000" placeholder="သင့်အကြောင်း အနည်းငယ် ရေးပါ..."></textarea>

                    <button class="btn blue" type="submit" <?= ed('signin_btn') ?>>
                        <?= h(T('signin_btn')) ?>
                    </button>

                    <p class="form-foot">
                        စာရင်းသွင်းပြီးပါက <a href="index.php">ပင်မစာမျက်နှာ</a> သို့ ပြန်သွားပါ။
                    </p>
                </form>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>