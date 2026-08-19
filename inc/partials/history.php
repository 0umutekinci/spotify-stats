<section id="tab-history" class="tab-panel space-y-6 hidden">

    <div>
        <h2 class="text-xl font-black tracking-tight"><?= t('history.title') ?></h2>
        <p class="text-neutral-400 text-xs mt-0.5"><?= t('history.subtitle', count($recentlyPlayed['items'] ?? [])) ?></p>
    </div>

    <!-- Gerçek Dinleme Sayaçları -->
    <div class="bg-[#121215] border border-emerald-500/20 p-5 rounded-2xl space-y-4">
        <div class="flex items-start justify-between flex-wrap gap-2">
            <div class="text-xs font-bold text-neutral-200 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-chart-column text-emerald-400"></i> <?= t('history.realCounters') ?>
            </div>
            <?php if (!empty($listeningStats['trackingSince'])): ?>
                <span class="text-[11px] text-neutral-500"><?= t('history.trackingSince', htmlspecialchars(date('d.m.Y H:i', strtotime($listeningStats['trackingSince'])))) ?></span>
            <?php endif; ?>
        </div>
        <p class="text-[11px] text-neutral-500 leading-relaxed">
            <?= htmlspecialchars(t('history.explain')) ?>
        </p>

        <?php if (!empty($listeningStats) && $listeningStats['totalPlays'] > 0): ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <div class="bg-neutral-900 border border-neutral-800 p-3 rounded-xl">
                    <div class="text-[10px] text-neutral-500 font-medium mb-1"><?= t('history.savedPlays') ?></div>
                    <div class="text-xl font-black text-white"><?= number_format($listeningStats['totalPlays']) ?></div>
                </div>
                <div class="bg-neutral-900 border border-neutral-800 p-3 rounded-xl">
                    <div class="text-[10px] text-neutral-500 font-medium mb-1"><?= t('history.totalTime') ?></div>
                    <div class="text-xl font-black text-emerald-400"><?= htmlspecialchars(fmtMsLong($listeningStats['totalMs'])) ?></div>
                </div>
                <div class="bg-neutral-900 border border-neutral-800 p-3 rounded-xl">
                    <div class="text-[10px] text-neutral-500 font-medium mb-1"><?= t('history.uniqueTracks') ?></div>
                    <div class="text-xl font-black text-purple-400"><?= number_format(count($listeningStats['playCountByTrackId'])) ?></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-2">
                <div class="space-y-2">
                    <div class="text-[11px] font-bold text-neutral-400 uppercase tracking-wider"><?= t('history.topTracksCounter') ?></div>
                    <?php foreach ($listeningStats['topTracks'] as $i => $t): ?>
                        <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-neutral-900 transition">
                            <span class="w-4 text-center text-[11px] font-bold text-neutral-600"><?= $i + 1 ?></span>
                            <img src="<?= htmlspecialchars($t['image_url'] ?? '') ?>" class="w-8 h-8 rounded-lg object-cover shrink-0">
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-neutral-200 truncate"><?= htmlspecialchars($t['track_name']) ?></div>
                                <div class="text-[10px] text-neutral-500 truncate"><?= htmlspecialchars($t['artist_name']) ?></div>
                            </div>
                            <span class="text-[10px] font-mono bg-neutral-900 border border-neutral-800 px-2 py-0.5 rounded-full text-emerald-400 shrink-0"><?= $t['play_count'] ?>× </span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="space-y-2">
                    <div class="text-[11px] font-bold text-neutral-400 uppercase tracking-wider"><?= t('history.topArtistsCounter') ?></div>
                    <?php foreach ($listeningStats['topArtists'] as $i => $a): ?>
                        <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-neutral-900 transition">
                            <span class="w-4 text-center text-[11px] font-bold text-neutral-600"><?= $i + 1 ?></span>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-neutral-200 truncate"><?= htmlspecialchars($a['artist_name']) ?></div>
                                <div class="text-[10px] text-neutral-500"><?= t('history.listenedFor', htmlspecialchars(fmtMsLong($a['total_ms']))) ?></div>
                            </div>
                            <span class="text-[10px] font-mono bg-neutral-900 border border-neutral-800 px-2 py-0.5 rounded-full text-purple-400 shrink-0"><?= $a['play_count'] ?>× </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="text-sm text-neutral-500 text-center py-6"><?= t('history.noCountsYet') ?></div>
        <?php endif; ?>
    </div>

    <div class="bg-[#121215] border border-neutral-800/80 p-5 rounded-2xl">
        <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider mb-4"><?= t('history.hourlyTitle') ?></div>
        <?php if (!empty($recentlyPlayed['items'])): ?>
            <div class="h-56"><canvas id="chart-hourly"></canvas></div>
        <?php else: ?>
            <div class="text-sm text-neutral-500 text-center py-10"><?= t('common.noData') ?></div>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <?php if (!empty($recentlyPlayed['items'])): ?>
            <?php foreach ($recentlyPlayed['items'] as $recent): ?>
                <div class="flex items-center gap-3 p-3 bg-[#121215] border border-neutral-800/80 rounded-2xl hover:border-emerald-500/30 transition">
                    <img src="<?= htmlspecialchars($recent['track']['album']['images'][0]['url'] ?? '') ?>" class="w-11 h-11 rounded-lg object-cover shrink-0">
                    <div class="truncate flex-1">
                        <a href="<?= htmlspecialchars($recent['track']['external_urls']['spotify'] ?? '#') ?>" target="_blank" class="font-bold text-xs text-neutral-200 truncate hover:text-emerald-400 transition block">
                            <?= htmlspecialchars($recent['track']['name'] ?? '') ?>
                        </a>
                        <div class="text-[11px] text-neutral-500 truncate"><?= htmlspecialchars($recent['track']['artists'][0]['name'] ?? '') ?></div>
                    </div>
                    <div class="text-[10px] text-neutral-600 font-mono shrink-0"><?= htmlspecialchars(timeAgo($recent['played_at'] ?? null)) ?></div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-2 p-6 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('common.noData') ?></div>
        <?php endif; ?>
    </div>

</section>
