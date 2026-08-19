<?php
require_once 'config.php';
require_once 'inc/helpers.php';
require_once 'inc/history_store.php';
require_once 'inc/data.php';

if (empty($_SESSION['spotify_access_token'])) {
    header('Location: index.php');
    exit;
}

$token = getValidAccessToken();
if (!$token) {
    header('Location: logout.php');
    exit;
}

$timeRange = in_array($_GET['range'] ?? '', ['short_term', 'medium_term', 'long_term'])
    ? $_GET['range']
    : 'medium_term';

$data = loadDashboardData($token, $timeRange);

if (empty($data['user'])) {
    header('Location: logout.php');
    exit;
}

extract($data);

// --- Chart.js için JSON veri paketleri ---
$chartPayload = [
    'genre' => !empty($genreCounts) ? [
        'labels' => array_map('ucfirst', array_keys($genreCounts)),
        'values' => array_values($genreCounts),
    ] : null,
    'decade' => !empty($decadeCounts) ? [
        'labels' => array_keys($decadeCounts),
        'values' => array_values($decadeCounts),
    ] : null,
    'mood' => $avgFeatures ? [
        'labels' => array_values(audioFeatureLabels()),
        'values' => array_map(function ($k) use ($avgFeatures) { return $avgFeatures[$k]; }, array_keys(audioFeatureLabels())),
    ] : null,
    'hourly' => [
        'labels' => array_map(function ($h) { return sprintf('%02d:00', $h); }, range(0, 23)),
        'values' => array_values($hourlyPlayCounts),
    ],
    'popularity' => [
        'labels' => array_map(function ($i) { return ($i * 10) . '-' . ($i * 10 + 9); }, range(0, 9)),
        'values' => array_values($popularityBuckets),
    ],
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(currentLang()) ?>" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($user['display_name'] ?? '') ?> - Vvuzy Spotify Stats</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
</head>
<body class="bg-[#09090b] text-neutral-100 min-h-screen selection:bg-emerald-500 selection:text-black">

    <!-- Navbar -->
    <header class="border-b border-neutral-800/80 bg-[#121215]/80 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <i class="fa-brands fa-spotify text-emerald-400 text-3xl"></i>
                <span class="font-black text-xl tracking-tight">Vvuzy <span class="text-emerald-400">Spotify Stats</span></span>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center bg-neutral-900 border border-neutral-800 rounded-full p-0.5 text-xs font-bold">
                    <a href="<?= htmlspecialchars(langSwitchUrl('tr')) ?>" class="px-2.5 py-1 rounded-full transition <?= currentLang() === 'tr' ? 'bg-emerald-500 text-black' : 'text-neutral-400 hover:text-white' ?>">TR</a>
                    <a href="<?= htmlspecialchars(langSwitchUrl('en')) ?>" class="px-2.5 py-1 rounded-full transition <?= currentLang() === 'en' ? 'bg-emerald-500 text-black' : 'text-neutral-400 hover:text-white' ?>">EN</a>
                </div>
                <div class="flex items-center gap-3 bg-neutral-900 border border-neutral-800 py-1.5 px-3 rounded-full">
                    <?php if (!empty($user['images'][0]['url'])): ?>
                        <img src="<?= htmlspecialchars($user['images'][0]['url']) ?>" class="w-7 h-7 rounded-full object-cover border border-emerald-500/50">
                    <?php else: ?>
                        <div class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">
                            <?= htmlspecialchars(initialOf($user['display_name'] ?? 'U')) ?>
                        </div>
                    <?php endif; ?>
                    <span class="font-semibold text-sm"><?= htmlspecialchars($user['display_name'] ?? '') ?></span>
                </div>
                <a href="logout.php" class="p-2.5 bg-neutral-900 hover:bg-neutral-800 border border-neutral-800 text-neutral-400 hover:text-red-400 rounded-xl transition text-sm" title="<?= t('header.logout') ?>">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </a>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row gap-6 lg:gap-8">
        <?php require __DIR__ . '/inc/partials/sidebar.php'; ?>

        <main class="flex-1 min-w-0">
            <?php
            require __DIR__ . '/inc/partials/overview.php';
            require __DIR__ . '/inc/partials/artists.php';
            require __DIR__ . '/inc/partials/tracks.php';
            require __DIR__ . '/inc/partials/mood.php';
            require __DIR__ . '/inc/partials/history.php';
            require __DIR__ . '/inc/partials/library.php';
            require __DIR__ . '/inc/partials/playlists.php';
            require __DIR__ . '/inc/partials/following.php';
            require __DIR__ . '/inc/partials/playback.php';
            ?>

            <details class="mt-8 bg-[#121215] border border-neutral-800/80 rounded-2xl p-4 text-xs">
                <summary class="cursor-pointer font-bold text-neutral-400 uppercase tracking-wider select-none">
                    <?= t('diag.title') ?>
                </summary>
                <div class="mt-3 space-y-1 font-mono">
                    <?php foreach (($GLOBALS['spotify_debug_log'] ?? []) as $log): ?>
                        <div class="flex items-center justify-between gap-3 py-1 border-b border-neutral-900">
                            <span class="text-neutral-400 truncate"><?= htmlspecialchars($log['label']) ?> <span class="text-neutral-600"><?= htmlspecialchars($log['endpoint']) ?></span></span>
                            <span class="shrink-0 px-2 py-0.5 rounded-full <?= $log['ok'] ? 'bg-emerald-500/15 text-emerald-400' : 'bg-red-500/15 text-red-400' ?>"><?= $log['code'] ?></span>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($GLOBALS['spotify_debug_log'])): ?>
                        <div class="text-neutral-600"><?= t('diag.noLogs') ?></div>
                    <?php endif; ?>
                </div>
                <p class="mt-3 text-neutral-600 leading-relaxed">
                    <?= htmlspecialchars(t('diag.explain')) ?>
                </p>
            </details>
        </main>
    </div>

    <script>
        window.DASHBOARD_DATA = <?= json_encode($chartPayload, JSON_UNESCAPED_UNICODE) ?>;
        window.I18N = <?= json_encode(jsTranslations(), JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="assets/js/dashboard.js"></script>
    <script src="assets/js/live-playback.js"></script>
</body>
</html>
