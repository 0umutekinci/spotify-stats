<section id="tab-overview" class="tab-panel space-y-6">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profil Kartı -->
        <div class="lg:col-span-1 bg-[#121215] border border-neutral-800/80 rounded-3xl p-6 flex flex-col items-center text-center space-y-4 relative overflow-hidden">
            <div class="absolute -top-16 -right-16 w-40 h-40 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <?php if (!empty($user['images'][0]['url'])): ?>
                <img src="<?= htmlspecialchars($user['images'][0]['url']) ?>" class="w-24 h-24 rounded-full object-cover ring-4 ring-emerald-500/20 relative">
            <?php else: ?>
                <div class="w-24 h-24 rounded-full bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-3xl font-black ring-4 ring-emerald-500/20 relative">
                    <?= htmlspecialchars(initialOf($user['display_name'] ?? 'U')) ?>
                </div>
            <?php endif; ?>
            <div class="relative">
                <div class="font-black text-xl text-white"><?= htmlspecialchars($user['display_name'] ?? '') ?></div>
                <div class="text-xs text-neutral-500 mt-0.5"><?= htmlspecialchars($user['email'] ?? '') ?></div>
            </div>
            <div class="flex items-center gap-2 relative">
                <span class="px-3 py-1 rounded-full text-[11px] font-bold capitalize <?= ($user['product'] ?? '') === 'premium' ? 'bg-emerald-500/15 text-emerald-400 ring-1 ring-emerald-500/30' : 'bg-neutral-800 text-neutral-300' ?>">
                    <?= htmlspecialchars($user['product'] ?? 'free') ?>
                </span>
                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-neutral-800 text-neutral-300">
                    <?= htmlspecialchars($user['country'] ?? '—') ?>
                </span>
            </div>
            <?php if (!empty($user['external_urls']['spotify'])): ?>
                <a href="<?= htmlspecialchars($user['external_urls']['spotify']) ?>" target="_blank" class="relative text-xs font-semibold text-emerald-400 hover:text-emerald-300 flex items-center gap-1.5">
                    <?= t('overview.openProfile') ?> <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            <?php endif; ?>
        </div>

        <!-- İstatistik Grid -->
        <div class="lg:col-span-2 grid grid-cols-2 sm:grid-cols-3 gap-4 content-start">
            <?php
            $stats = [
                ['label' => t('overview.followers'), 'value' => number_format($user['followers']['total'] ?? 0), 'color' => 'text-white', 'icon' => 'fa-users'],
                ['label' => t('overview.following'), 'value' => number_format($followedArtists['artists']['total'] ?? 0), 'color' => 'text-white', 'icon' => 'fa-user-check'],
                ['label' => t('overview.likedSongs'), 'value' => number_format($savedTracks['total'] ?? 0), 'color' => 'text-emerald-400', 'icon' => 'fa-heart'],
                ['label' => t('overview.savedAlbums'), 'value' => number_format($savedAlbums['total'] ?? 0), 'color' => 'text-purple-400', 'icon' => 'fa-record-vinyl'],
                ['label' => t('overview.podcasts'), 'value' => number_format($savedShows['total'] ?? 0), 'color' => 'text-orange-400', 'icon' => 'fa-podcast'],
                ['label' => t('overview.playlistsCount'), 'value' => number_format($playlists['total'] ?? 0), 'color' => 'text-blue-400', 'icon' => 'fa-list-ul'],
            ];
            foreach ($stats as $s): ?>
                <div class="bg-[#121215] border border-neutral-800/80 p-4 rounded-2xl hover:border-neutral-700 transition">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-neutral-400 font-medium"><?= $s['label'] ?></span>
                        <i class="fa-solid <?= $s['icon'] ?> text-neutral-600 text-xs"></i>
                    </div>
                    <div class="text-2xl font-black <?= $s['color'] ?>"><?= $s['value'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Şu An Çalıyor (canlı) -->
    <?php
        $ovProgress = $currentPlayback['progress_ms'] ?? 0;
        $ovDuration = $currentPlayback['item']['duration_ms'] ?? 1;
        $ovPct = $ovDuration > 0 ? min(100, round(($ovProgress / $ovDuration) * 100)) : 0;
    ?>
    <div class="js-now-playing bg-gradient-to-r from-emerald-950/40 to-neutral-900 border border-emerald-500/30 p-4 rounded-2xl <?= empty($currentPlayback['item']) ? 'hidden' : '' ?>" data-np-root>
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-4 min-w-0">
                <div class="relative shrink-0">
                    <img data-np-image src="<?= htmlspecialchars($currentPlayback['item']['album']['images'][0]['url'] ?? '') ?>" class="w-14 h-14 rounded-xl object-cover">
                    <span class="absolute -bottom-1 -right-1 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-400" data-np-status><?= t('js.playing') ?></div>
                    <a data-np-title href="<?= htmlspecialchars($currentPlayback['item']['external_urls']['spotify'] ?? '#') ?>" target="_blank" class="font-bold text-sm text-white hover:text-emerald-400 transition truncate block"><?= htmlspecialchars($currentPlayback['item']['name'] ?? '') ?></a>
                    <div data-np-artist class="text-xs text-neutral-400 truncate"><?= htmlspecialchars($currentPlayback['item']['artists'][0]['name'] ?? '') ?></div>
                </div>
            </div>
            <div class="text-xs text-neutral-400 font-mono shrink-0">
                <?= t('common.device') ?>: <span data-np-device><?= htmlspecialchars($currentPlayback['device']['name'] ?? t('units.unknown')) ?></span> (%<span data-np-volume><?= $currentPlayback['device']['volume_percent'] ?? 0 ?></span> <?= t('common.vol') ?>)
            </div>
        </div>
        <div class="mt-3 space-y-1">
            <div class="h-1 bg-neutral-800 rounded-full overflow-hidden">
                <div data-np-progress-bar class="h-full bg-emerald-500 rounded-full" style="width: <?= $ovPct ?>%"></div>
            </div>
            <div class="flex justify-between text-[10px] font-mono text-neutral-500">
                <span data-np-progress-text><?= fmtDuration($ovProgress) ?></span>
                <span data-np-duration-text><?= fmtDuration($ovDuration) ?></span>
            </div>
        </div>
    </div>

    <!-- Tür Rozetleri -->
    <?php if (!empty($genreCounts)): ?>
        <div class="bg-[#121215] border border-neutral-800/80 p-5 rounded-2xl space-y-3">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider"><?= t('overview.topGenres') ?></div>
            <div class="flex flex-wrap gap-2">
                <?php foreach (array_slice($genreCounts, 0, 12, true) as $genre => $count): ?>
                    <span class="px-3 py-1.5 rounded-xl bg-neutral-900 border border-neutral-800 text-xs font-semibold text-neutral-300 capitalize flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <?= htmlspecialchars($genre) ?>
                        <span class="text-neutral-600">×<?= $count ?></span>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Mini Grafikler -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-[#121215] border border-neutral-800/80 p-5 rounded-2xl">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider mb-4"><?= t('overview.genreDistribution') ?></div>
            <div class="h-64"><canvas id="chart-genre-overview"></canvas></div>
        </div>
        <div class="bg-[#121215] border border-neutral-800/80 p-5 rounded-2xl">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider mb-4"><?= t('overview.decadeDistribution') ?></div>
            <div class="h-64"><canvas id="chart-decade-overview"></canvas></div>
        </div>
    </div>

    <!-- İlginç Gerçekler -->
    <?php if (!empty($funFacts)): ?>
        <div class="space-y-3">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider"><?= t('overview.funFacts') ?></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <?php foreach ($funFacts as $fact): ?>
                    <div class="bg-[#121215] border border-neutral-800/80 p-4 rounded-2xl flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid <?= $fact['icon'] ?>"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold text-neutral-500 uppercase tracking-wider"><?= htmlspecialchars($fact['label']) ?></div>
                            <div class="text-sm font-bold text-white truncate"><?= htmlspecialchars($fact['value']) ?></div>
                            <div class="text-[11px] text-neutral-500 truncate"><?= htmlspecialchars($fact['sub']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

</section>
