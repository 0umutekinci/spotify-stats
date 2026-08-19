<?php
require_once 'config.php';

if (isset($_SESSION['spotify_access_token'])) {
    header('Location: dashboard.php');
    exit;
}

$authParams = [
    'client_id' => SPOTIFY_CLIENT_ID,
    'response_type' => 'code',
    'redirect_uri' => SPOTIFY_REDIRECT_URI,
    'scope' => SPOTIFY_SCOPES,
    'show_dialog' => 'true'
];
$loginUrl = SPOTIFY_AUTH_URL . '?' . http_build_query($authParams);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(currentLang()) ?>" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(t('login.pageTitle')) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#09090b] text-neutral-100 min-h-screen flex items-center justify-center p-4 selection:bg-emerald-500 selection:text-black">
    <div class="absolute top-4 right-4 flex items-center bg-neutral-900 border border-neutral-800 rounded-full p-0.5 text-xs font-bold">
        <a href="<?= htmlspecialchars(langSwitchUrl('tr')) ?>" class="px-2.5 py-1 rounded-full transition <?= currentLang() === 'tr' ? 'bg-emerald-500 text-black' : 'text-neutral-400 hover:text-white' ?>">TR</a>
        <a href="<?= htmlspecialchars(langSwitchUrl('en')) ?>" class="px-2.5 py-1 rounded-full transition <?= currentLang() === 'en' ? 'bg-emerald-500 text-black' : 'text-neutral-400 hover:text-white' ?>">EN</a>
    </div>

    <div class="max-w-md w-full text-center space-y-8 bg-[#121215] p-8 sm:p-10 rounded-3xl border border-neutral-800/80 shadow-2xl relative overflow-hidden">
        <!-- Arka plan glow efekti -->
        <div class="absolute -top-24 -left-24 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative space-y-4">
            <div class="inline-flex p-5 bg-emerald-500/10 rounded-2xl text-emerald-400 text-5xl ring-1 ring-emerald-500/20 shadow-inner">
                <i class="fa-brands fa-spotify"></i>
            </div>
            <h1 class="text-3xl font-black tracking-tight text-white"><?= htmlspecialchars(t('login.title')) ?></h1>
            <p class="text-neutral-400 text-sm leading-relaxed">
                <?= htmlspecialchars(t('login.subtitle')) ?>
            </p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-xs py-3 px-4 rounded-xl">
                <?= htmlspecialchars(t('login.error')) ?>
            </div>
        <?php endif; ?>

        <div class="relative pt-2">
            <a href="<?= htmlspecialchars($loginUrl) ?>" class="inline-flex items-center justify-center gap-3 w-full py-4 px-6 bg-emerald-500 hover:bg-emerald-400 text-black font-bold rounded-2xl transition-all duration-200 transform hover:-translate-y-0.5 shadow-lg shadow-emerald-500/20">
                <i class="fa-brands fa-spotify text-2xl"></i>
                <span><?= htmlspecialchars(t('login.connect')) ?></span>
            </a>
        </div>

        <div class="text-xs text-neutral-500 flex items-center justify-center gap-2">
            <i class="fa-solid fa-lock text-[10px]"></i>
            <span><?= htmlspecialchars(t('login.secure')) ?></span>
        </div>
    </div>
</body>
</html>
