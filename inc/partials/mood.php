<section id="tab-mood" class="tab-panel space-y-6 hidden">

    <div>
        <h2 class="text-xl font-black tracking-tight"><?= t('mood.title') ?></h2>
        <p class="text-neutral-400 text-xs mt-0.5"><?= t('mood.subtitle') ?></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-[#121215] border border-neutral-800/80 p-5 rounded-2xl">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider mb-4"><?= t('mood.genreDistTitle') ?></div>
            <?php if (!empty($genreCounts)): ?>
                <div class="h-72"><canvas id="chart-genre-full"></canvas></div>
            <?php else: ?>
                <div class="text-sm text-neutral-500 text-center py-10"><?= t('mood.noGenreData') ?></div>
            <?php endif; ?>
        </div>

        <div class="bg-[#121215] border border-neutral-800/80 p-5 rounded-2xl">
            <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider mb-4"><?= t('mood.profileTitle') ?></div>
            <?php if ($avgFeatures): ?>
                <div class="h-72"><canvas id="chart-mood-radar"></canvas></div>
                <div class="mt-4 flex items-center justify-center gap-2 text-xs text-neutral-400">
                    <i class="fa-solid fa-gauge-high text-emerald-400"></i>
                    <?= t('mood.avgTempo') ?>: <span class="font-mono text-white font-bold"><?= $avgTempo ?></span> BPM
                </div>
            <?php else: ?>
                <div class="text-sm text-neutral-500 text-center py-10 leading-relaxed">
                    <?= htmlspecialchars(t('mood.noMoodData')) ?><br>
                    <span class="text-neutral-600 text-xs"><?= htmlspecialchars(t('mood.noMoodDataSub')) ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-[#121215] border border-neutral-800/80 p-5 rounded-2xl">
        <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider mb-4"><?= t('mood.yearDistTitle') ?></div>
        <?php if (!empty($decadeCounts)): ?>
            <div class="h-60"><canvas id="chart-decade-full"></canvas></div>
        <?php else: ?>
            <div class="text-sm text-neutral-500 text-center py-10"><?= t('common.noData') ?></div>
        <?php endif; ?>
    </div>

    <?php if (!empty($genreCounts)): ?>
    <div class="bg-[#121215] border border-neutral-800/80 p-5 rounded-2xl space-y-3">
        <div class="text-xs font-bold text-neutral-400 uppercase tracking-wider"><?= t('mood.allGenres', count($genreCounts)) ?></div>
        <div class="flex flex-wrap gap-2">
            <?php foreach ($genreCounts as $genre => $count): ?>
                <span class="px-3 py-1.5 rounded-xl bg-neutral-900 border border-neutral-800 text-xs font-semibold text-neutral-300 capitalize flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <?= htmlspecialchars($genre) ?>
                    <span class="text-neutral-600">×<?= $count ?></span>
                </span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</section>
