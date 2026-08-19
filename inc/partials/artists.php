<section id="tab-artists" class="tab-panel space-y-6 hidden">

    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-black tracking-tight"><?= t('artists.title') ?></h2>
            <p class="text-neutral-400 text-xs mt-0.5"><?= t('artists.subtitle', $topArtists['total'] ?? 0, count($topArtists['items'] ?? [])) ?></p>
        </div>
        <?php require __DIR__ . '/_range_switcher.php'; ?>
    </div>

    <?php if (!empty($topArtists['items'])): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3" id="artists-grid">
            <?php foreach ($topArtists['items'] as $index => $artist): ?>
                <?php
                    $artistGenres = !empty($artist['genres']) ? implode(', ', array_slice($artist['genres'], 0, 3)) : t('artists.noGenreInfo');
                    $extraClass = $index >= 10 ? 'reveal-more hidden' : '';
                ?>
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-[#121215] border border-neutral-800/80 hover:border-emerald-500/30 transition <?= $extraClass ?>" data-group="artists">
                    <span class="w-6 text-center font-black text-neutral-600 text-sm shrink-0"><?= $index + 1 ?></span>
                    <img src="<?= htmlspecialchars($artist['images'][0]['url'] ?? '') ?>" class="w-14 h-14 rounded-full object-cover border border-neutral-700 shrink-0">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <a href="<?= htmlspecialchars($artist['external_urls']['spotify'] ?? '#') ?>" target="_blank" class="font-bold text-sm hover:text-emerald-400 transition truncate"><?= htmlspecialchars($artist['name'] ?? '') ?></a>
                            <?php $artistPlayCount = $listeningStats['playCountByArtistId'][$artist['id']] ?? 0; if ($artistPlayCount > 0): ?>
                                <span class="text-[10px] font-mono bg-emerald-500/10 border border-emerald-500/20 px-1.5 py-0.5 rounded-full text-emerald-400 shrink-0" title="<?= t('common.counterTooltip') ?>"><?= $artistPlayCount ?>×</span>
                            <?php endif; ?>
                        </div>
                        <div class="text-[11px] text-neutral-500 capitalize truncate"><?= htmlspecialchars($artistGenres) ?></div>
                        <div class="mt-1.5 flex items-center gap-2">
                            <div class="h-1.5 flex-1 bg-neutral-800 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: <?= (int)($artist['popularity'] ?? 0) ?>%"></div>
                            </div>
                            <span class="text-[10px] font-mono text-neutral-500 shrink-0">%<?= $artist['popularity'] ?? 0 ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (count($topArtists['items']) > 10): ?>
            <button type="button" class="reveal-toggle w-full py-3 rounded-2xl bg-neutral-900 border border-neutral-800 hover:border-emerald-500/40 text-sm font-semibold text-neutral-300 transition" data-target-group="artists">
                <?= t('common.showMore', count($topArtists['items']) - 10) ?>
            </button>
        <?php endif; ?>

        <div class="bg-[#121215] border border-neutral-800/80 p-5 rounded-2xl">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider mb-4"><?= t('artists.popularityDistribution') ?></div>
            <div class="h-56"><canvas id="chart-popularity"></canvas></div>
        </div>
    <?php else: ?>
        <div class="p-6 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('common.noData') ?></div>
    <?php endif; ?>

</section>
