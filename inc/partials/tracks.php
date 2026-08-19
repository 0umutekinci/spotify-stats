<section id="tab-tracks" class="tab-panel space-y-6 hidden">

    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-black tracking-tight"><?= t('tracks.title') ?></h2>
            <p class="text-neutral-400 text-xs mt-0.5"><?= t('tracks.subtitle', $topTracks['total'] ?? 0, count($topTracks['items'] ?? [])) ?></p>
        </div>
        <?php require __DIR__ . '/_range_switcher.php'; ?>
    </div>

    <?php if (!empty($topTracks['items'])): ?>
        <div class="space-y-2" id="tracks-list">
            <?php foreach ($topTracks['items'] as $index => $track): ?>
                <?php
                    $feat = $audioFeaturesById[$track['id']] ?? null;
                    $extraClass = $index >= 10 ? 'reveal-more hidden' : '';
                ?>
                <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-[#121215] border border-neutral-800/80 hover:border-emerald-500/30 transition <?= $extraClass ?>" data-group="tracks">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <span class="w-5 text-center font-black text-neutral-600 text-sm shrink-0"><?= $index + 1 ?></span>
                        <img src="<?= htmlspecialchars($track['album']['images'][0]['url'] ?? '') ?>" class="w-11 h-11 rounded-xl object-cover shrink-0">
                        <div class="truncate">
                            <a href="<?= htmlspecialchars($track['external_urls']['spotify'] ?? '#') ?>" target="_blank" class="font-bold text-sm hover:text-emerald-400 transition block truncate"><?= htmlspecialchars($track['name'] ?? '') ?></a>
                            <div class="text-xs text-neutral-500 truncate"><?= htmlspecialchars($track['artists'][0]['name'] ?? '') ?> • <?= htmlspecialchars($track['album']['name'] ?? '') ?></div>
                        </div>
                    </div>

                    <?php if ($feat): ?>
                        <div class="hidden md:flex items-center gap-3 shrink-0 px-3">
                            <div class="w-16 text-center">
                                <div class="h-1.5 bg-neutral-800 rounded-full overflow-hidden"><div class="h-full bg-pink-400" style="width: <?= round($feat['energy'] * 100) ?>%"></div></div>
                                <div class="text-[9px] text-neutral-600 mt-1 font-mono"><?= t('tracks.energy') ?></div>
                            </div>
                            <div class="w-16 text-center">
                                <div class="h-1.5 bg-neutral-800 rounded-full overflow-hidden"><div class="h-full bg-amber-400" style="width: <?= round($feat['danceability'] * 100) ?>%"></div></div>
                                <div class="text-[9px] text-neutral-600 mt-1 font-mono"><?= t('tracks.dance') ?></div>
                            </div>
                            <div class="w-16 text-center">
                                <div class="h-1.5 bg-neutral-800 rounded-full overflow-hidden"><div class="h-full bg-sky-400" style="width: <?= round($feat['valence'] * 100) ?>%"></div></div>
                                <div class="text-[9px] text-neutral-600 mt-1 font-mono"><?= t('tracks.valence') ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="flex items-center gap-3 shrink-0">
                        <?php $playCount = $listeningStats['playCountByTrackId'][$track['id']] ?? 0; if ($playCount > 0): ?>
                            <span class="text-xs font-mono bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-1 rounded-full text-emerald-400" title="<?= t('common.counterTooltip') ?>"><?= $playCount ?>×</span>
                        <?php endif; ?>
                        <span class="text-xs font-mono bg-neutral-900 border border-neutral-800 px-2.5 py-1 rounded-full text-neutral-400">%<?= $track['popularity'] ?? 0 ?></span>
                        <div class="text-xs font-mono text-neutral-400 w-10 text-right"><?= fmtDuration($track['duration_ms'] ?? 0) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (count($topTracks['items']) > 10): ?>
            <button type="button" class="reveal-toggle w-full py-3 rounded-2xl bg-neutral-900 border border-neutral-800 hover:border-emerald-500/40 text-sm font-semibold text-neutral-300 transition" data-target-group="tracks">
                <?= t('common.showMore', count($topTracks['items']) - 10) ?>
            </button>
        <?php endif; ?>
    <?php else: ?>
        <div class="p-6 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('common.noData') ?></div>
    <?php endif; ?>

</section>
