<section id="tab-playlists" class="tab-panel space-y-6 hidden">

    <div>
        <h2 class="text-xl font-black tracking-tight"><?= t('playlists.title') ?></h2>
        <p class="text-neutral-400 text-xs mt-0.5"><?= t('playlists.subtitle', number_format($playlists['total'] ?? 0)) ?></p>
    </div>

    <?php if (!empty($playlists['items'])): ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <?php foreach ($playlists['items'] as $pl): if (!$pl) continue; ?>
                <a href="<?= htmlspecialchars($pl['external_urls']['spotify'] ?? '#') ?>" target="_blank" class="group block">
                    <div class="relative">
                        <img src="<?= htmlspecialchars($pl['images'][0]['url'] ?? '') ?>" class="w-full aspect-square rounded-xl object-cover border border-neutral-800 group-hover:border-emerald-400/50 transition">
                        <?php if (!empty($pl['collaborative'])): ?>
                            <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded-md bg-black/70 text-[9px] font-bold text-emerald-400"><?= t('playlists.collab') ?></span>
                        <?php elseif (empty($pl['public'])): ?>
                            <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded-md bg-black/70 text-[9px] font-bold text-neutral-400"><?= t('playlists.private') ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="mt-1.5 text-xs font-semibold text-neutral-200 truncate"><?= htmlspecialchars($pl['name'] ?? '') ?></div>
                    <div class="text-[11px] text-neutral-500"><?= $pl['tracks']['total'] ?? 0 ?> <?= t('playlists.tracksSuffix') ?> • <?= htmlspecialchars($pl['owner']['display_name'] ?? '') ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="p-6 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('playlists.noData') ?></div>
    <?php endif; ?>

</section>
