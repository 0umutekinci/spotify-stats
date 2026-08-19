<section id="tab-playback" class="tab-panel space-y-6 hidden">

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-black tracking-tight"><?= t('playback.title') ?></h2>
            <p class="text-neutral-400 text-xs mt-0.5"><?= t('playback.subtitle') ?></p>
        </div>
        <div class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-400 uppercase tracking-wider">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            <?= t('playback.live') ?>
        </div>
    </div>

    <?php
        $item = $currentPlayback['item'] ?? null;
        $progress = $currentPlayback['progress_ms'] ?? 0;
        $duration = $item['duration_ms'] ?? 1;
        $pct = $duration > 0 ? min(100, round(($progress / $duration) * 100)) : 0;
    ?>

    <!-- Anlık Çalma (canlı) -->
    <div class="js-now-playing bg-gradient-to-r from-emerald-950/40 to-neutral-900 border border-emerald-500/30 p-5 rounded-2xl space-y-4 <?= empty($item) ? 'hidden' : '' ?>" data-np-root>
        <div class="flex items-center gap-4">
            <img data-np-image src="<?= htmlspecialchars($item['album']['images'][0]['url'] ?? '') ?>" class="w-20 h-20 rounded-xl object-cover shrink-0">
            <div class="min-w-0 flex-1">
                <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-400 flex items-center gap-2">
                    <span data-np-status><?= !empty($currentPlayback['is_playing']) ? t('js.playing') : t('js.paused') ?></span>
                    <i data-np-shuffle-icon class="fa-solid fa-shuffle text-neutral-500 <?= empty($currentPlayback['shuffle_state']) ? 'hidden' : '' ?>" title="<?= t('playback.shuffleTitle') ?>"></i>
                    <i data-np-repeat-icon class="fa-solid fa-repeat text-neutral-500 <?= (($currentPlayback['repeat_state'] ?? 'off') === 'off') ? 'hidden' : '' ?>" title="<?= t('playback.repeatTitle') ?>"></i>
                </div>
                <a data-np-title href="<?= htmlspecialchars($item['external_urls']['spotify'] ?? '#') ?>" target="_blank" class="font-bold text-white hover:text-emerald-400 transition truncate block"><?= htmlspecialchars($item['name'] ?? '') ?></a>
                <div class="text-xs text-neutral-400 truncate"><span data-np-artist><?= htmlspecialchars($item['artists'][0]['name'] ?? '') ?></span> • <span data-np-album><?= htmlspecialchars($item['album']['name'] ?? '') ?></span></div>
            </div>
            <div class="text-xs text-neutral-400 shrink-0 text-right">
                <div><i class="fa-solid fa-volume-high mr-1 text-neutral-600"></i><span data-np-volume><?= $currentPlayback['device']['volume_percent'] ?? 0 ?></span>%</div>
                <div class="mt-1 text-neutral-600" data-np-device><?= htmlspecialchars($currentPlayback['device']['name'] ?? '') ?></div>
            </div>
        </div>
        <div class="space-y-1">
            <div class="h-1.5 bg-neutral-800 rounded-full overflow-hidden">
                <div data-np-progress-bar class="h-full bg-emerald-500 rounded-full" style="width: <?= $pct ?>%"></div>
            </div>
            <div class="flex justify-between text-[10px] font-mono text-neutral-500">
                <span data-np-progress-text><?= fmtDuration($progress) ?></span>
                <span data-np-duration-text><?= fmtDuration($duration) ?></span>
            </div>
        </div>
    </div>
    <div class="js-now-playing-empty p-6 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800 <?= empty($item) ? '' : 'hidden' ?>"><?= t('playback.nothingPlaying') ?></div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Sıradaki Parçalar (canlı) -->
        <section class="space-y-3">
            <h3 class="text-sm font-bold text-neutral-200 flex items-center gap-2">
                <i class="fa-solid fa-list-ol text-emerald-400"></i> <?= t('playback.queue') ?>
            </h3>
            <div id="live-queue-list" class="space-y-2">
                <?php if (!empty($queue['queue'])): ?>
                    <?php foreach (array_slice($queue['queue'], 0, 10) as $q): ?>
                        <div class="flex items-center gap-3 p-2.5 bg-[#121215] border border-neutral-800/80 rounded-xl">
                            <img src="<?= htmlspecialchars($q['album']['images'][0]['url'] ?? '') ?>" class="w-9 h-9 rounded-lg object-cover shrink-0">
                            <div class="truncate">
                                <div class="text-xs font-semibold text-neutral-200 truncate"><?= htmlspecialchars($q['name'] ?? '') ?></div>
                                <div class="text-[11px] text-neutral-500 truncate"><?= htmlspecialchars($q['artists'][0]['name'] ?? '') ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-5 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('js.queueEmpty') ?></div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Cihazlar (canlı) -->
        <section class="space-y-3">
            <h3 class="text-sm font-bold text-neutral-200 flex items-center gap-2">
                <i class="fa-solid fa-tablet-screen-button text-blue-400"></i> <?= t('playback.devices') ?>
            </h3>
            <div id="live-devices-list" class="space-y-2">
                <?php if (!empty($devices['devices'])): ?>
                    <?php foreach ($devices['devices'] as $d): ?>
                        <div class="flex items-center justify-between p-3 bg-[#121215] border border-neutral-800/80 rounded-xl">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid <?= $d['type'] === 'Smartphone' ? 'fa-mobile-screen' : ($d['type'] === 'Computer' ? 'fa-laptop' : 'fa-speaker') ?> text-neutral-500"></i>
                                <div>
                                    <div class="text-xs font-semibold text-neutral-200"><?= htmlspecialchars($d['name'] ?? '') ?></div>
                                    <div class="text-[11px] text-neutral-500"><?= htmlspecialchars($d['type'] ?? '') ?></div>
                                </div>
                            </div>
                            <?php if (!empty($d['is_active'])): ?>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 ring-1 ring-emerald-500/30"><?= t('js.active') ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-5 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('js.devicesEmpty') ?></div>
                <?php endif; ?>
            </div>
        </section>
    </div>

</section>
