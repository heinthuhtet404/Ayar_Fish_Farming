<?php $page = ['t' => 'ဆက်သွယ်ရန်', 'd' => 'မေးမြန်းလိုသည်များ၊ အကြံပြုချက်များကို ပေးပို့နိုင်ပါသည်။', 'raw' => true];
require_once __DIR__ . '/includes/lib.php';
$msg = '';
$ok = false;
$tok = csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = fn($k) => trim((string)($_POST[$k] ?? ''));
    if (!csrf_ok() || !empty($_POST['website'])) {
        $msg = 'ပေးပို့၍မရပါ။ စာမျက်နှာကို refresh လုပ်ပြီး ထပ်ကြိုးစားပါ။';
    } elseif ($v('name') === '' || $v('message') === '' || ($v('email') === '' && $v('phone') === '')) {
        $msg = 'အမည်၊ ဖုန်း သို့မဟုတ် အီးမေးလ်၊ စာသား တို့ကို ဖြည့်ပေးပါ။';
    } elseif ($v('email') !== '' && !filter_var($v('email'), FILTER_VALIDATE_EMAIL)) {
        $msg = 'အီးမေးလ်ပုံစံ မမှန်ပါ။';
    } else {
        $ok = save_submission('messages', ['name' => $v('name'), 'phone' => $v('phone'), 'email' => $v('email'), 'message' => $v('message')]);
        if (!$ok) $msg = 'သိမ်းဆည်း၍မရပါ။ data ဖိုလ်ဒါကို write ခွင့်ပြုထားပါ။';
    }
}
require __DIR__ . '/includes/header.php'; ?>

<div class="wrap pg-contact">
    <div class="contact-split">

        <!-- ===== LEFT — Info panel ===== -->
        <aside class="contact-hero">
            <div class="contact-hero-inner">
                <span class="contact-badge">Get in Touch</span>
                <h2>ကျွန်ုပ်တို့ကို ဆက်သွယ်ပါ</h2>
                <p>မေးခွန်းများ၊ အကြံပြုချက်များ၊ ပူးပေါင်းဆောင်ရွက်လိုသည်များကို ပေးပို့နိုင်ပါသည်။ ကျွန်ုပ်တို့အဖွဲ့မှ အမြန်ဆုံး ပြန်လည်ဖြေကြားပေးပါမည်။</p>

                <ul class="contact-info">
                    <li>
                        <span class="contact-info-ic">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="m22 6-10 7L2 6"/>
                            </svg>
                        </span>
                        <div>
                            <b>အီးမေးလ်</b>
                            <span><?= h($CFG['email'] ?: 'info@ayarfarming.com') ?></span>
                        </div>
                    </li>
                    <li>
                        <span class="contact-info-ic">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                        </span>
                        <div>
                            <b>ဖုန်း</b>
                            <span><?= h($CFG['phone'] ?: '+95 9 xxx xxx xxx') ?></span>
                        </div>
                    </li>
                    <li>
                        <span class="contact-info-ic">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </span>
                        <div>
                            <b>လိပ်စာ</b>
                            <span><?= h($CFG['address'] ?: 'ပုသိမ်မြို့၊ ဧရာဝတီတိုင်းဒေသကြီး') ?></span>
                        </div>
                    </li>
                </ul>

                <div class="contact-hero-foot">
                    <span>© <?= date('Y') ?> Ayar Fish Farming</span>
                </div>
            </div>
        </aside>

        <!-- ===== RIGHT — Form ===== -->
        <section class="contact-form-wrap">
            <h1<?= ed('contact_h1') ?>><?= h(T('contact_h1')) ?></h1>
            <p class="sub" <?= ed('contact_sub') ?>><?= h(T('contact_sub')) ?></p>

            <?php if ($ok): ?>
                <div class="note ok" <?= ed('contact_ok') ?>><?= h(T('contact_ok')) ?></div>
                <div class="contact-actions">
                    <a class="btn" href="index.php">ပင်မစာမျက်နှာသို့ →</a>
                </div>
            <?php else: ?>
                <?php if ($msg): ?><div class="note err"><?= h($msg) ?></div><?php endif; ?>

                <form class="form" method="post">
                    <input type="hidden" name="t" value="<?= h($tok) ?>">
                    <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <label for="n" <?= ed('contact_l_name') ?>><?= h(T('contact_l_name')) ?> *</label>
                    <input id="n" name="name" required maxlength="100" value="<?= h($_POST['name'] ?? '') ?>" autocomplete="name">

                    <div class="row">
                        <div>
                            <label for="p" <?= ed('contact_l_phone') ?>><?= h(T('contact_l_phone')) ?></label>
                            <input id="p" name="phone" type="tel" maxlength="30" value="<?= h($_POST['phone'] ?? '') ?>" autocomplete="tel">
                        </div>
                        <div>
                            <label for="e" <?= ed('contact_l_email') ?>><?= h(T('contact_l_email')) ?></label>
                            <input id="e" name="email" type="email" maxlength="120" value="<?= h($_POST['email'] ?? '') ?>" autocomplete="email">
                        </div>
                    </div>

                    <label for="m" <?= ed('contact_l_msg') ?>><?= h(T('contact_l_msg')) ?> *</label>
                    <textarea id="m" name="message" rows="6" required maxlength="3000" placeholder="သင့်မေးခွန်း သို့မဟုတ် အကြံပြုချက်ကို ရေးပါ..."><?= h($_POST['message'] ?? '') ?></textarea>

                    <button class="btn blue" type="submit" <?= ed('contact_btn') ?>>
                        <?= h(T('contact_btn')) ?>
                    </button>

                    <p class="form-foot">
                        * အမှတ်အသားပါသော အချက်အလက်များကို ဖြည့်ရန် လိုအပ်ပါသည်။
                    </p>
                </form>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>