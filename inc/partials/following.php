<section id="tab-following" class="tab-panel space-y-6 hidden">

    <div>
        <h2 class="text-xl font-black tracking-tight"><?= t('following.title') ?></h2>
        <p class="text-neutral-400 text-xs mt-0.5">
            <?= t('following.subtitle', number_format($followedArtists['artists']['total'] ?? 0)) ?>
            <?php if (($followedArtists['artists']['total'] ?? 0) > count($followedArtists['artists']['items'] ?? [])): ?>
                <?= t('following.showingFirst', count($followedArtists['artists']['items'])) ?>
            <?php endif; ?>
        </p>
    </div>

    <?php if (!empty($followedArtists['artists']['items'])): ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <?php foreach ($followedArtists['artists']['items'] as $artist): ?>
                <a href="<?= htmlspecialchars($artist['external_urls']['spotify'] ?? '#') ?>" target="_blank" class="group block text-center">
                    <img src="<?= htmlspecialchars($artist['images'][0]['url'] ?? '') ?>" class="w-full aspect-square rounded-full object-cover border border-neutral-800 group-hover:border-emerald-400/50 transition">
                    <div class="mt-2 text-xs font-semibold text-neutral-200 truncate"><?= htmlspecialchars($artist['name'] ?? '') ?></div>
                    <div class="text-[11px] text-neutral-500 truncate capitalize"><?= htmlspecialchars(implode(', ', array_slice($artist['genres'] ?? [], 0, 1))) ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="p-6 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('following.noData') ?></div>
    <?php endif; ?>

</section>
