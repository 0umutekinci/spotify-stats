<section id="tab-library" class="tab-panel space-y-8 hidden">

    <div>
        <h2 class="text-xl font-black tracking-tight"><?= t('library.title') ?></h2>
        <p class="text-neutral-400 text-xs mt-0.5"><?= t('library.subtitle') ?></p>
    </div>

    <!-- Beğenilen Şarkılar -->
    <section class="space-y-3">
        <h3 class="text-sm font-bold text-neutral-200 flex items-center gap-2">
            <i class="fa-solid fa-heart text-emerald-400"></i> <?= t('library.likedSongs') ?>
            <span class="text-neutral-500 font-normal text-xs">(<?= t('library.totalSuffix', number_format($savedTracks['total'] ?? 0)) ?>)</span>
        </h3>
        <?php if (!empty($savedTracks['items'])): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                <?php foreach (array_slice($savedTracks['items'], 0, 12) as $item): $t = $item['track'] ?? null; if (!$t) continue; ?>
                    <div class="flex items-center gap-3 p-2.5 bg-[#121215] border border-neutral-800/80 rounded-xl">
                        <img src="<?= htmlspecialchars($t['album']['images'][0]['url'] ?? '') ?>" class="w-10 h-10 rounded-lg object-cover shrink-0">
                        <div class="truncate">
                            <div class="font-semibold text-xs text-neutral-200 truncate"><?= htmlspecialchars($t['name'] ?? '') ?></div>
                            <div class="text-[11px] text-neutral-500 truncate"><?= htmlspecialchars($t['artists'][0]['name'] ?? '') ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-5 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('library.noLiked') ?></div>
        <?php endif; ?>
    </section>

    <!-- Kayıtlı Albümler -->
    <section class="space-y-3">
        <h3 class="text-sm font-bold text-neutral-200 flex items-center gap-2">
            <i class="fa-solid fa-record-vinyl text-purple-400"></i> <?= t('library.savedAlbums') ?>
            <span class="text-neutral-500 font-normal text-xs">(<?= t('library.totalSuffix', number_format($savedAlbums['total'] ?? 0)) ?>)</span>
        </h3>
        <?php if (!empty($savedAlbums['items'])): ?>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                <?php foreach ($savedAlbums['items'] as $item): $al = $item['album'] ?? null; if (!$al) continue; ?>
                    <a href="<?= htmlspecialchars($al['external_urls']['spotify'] ?? '#') ?>" target="_blank" class="group">
                        <img src="<?= htmlspecialchars($al['images'][0]['url'] ?? '') ?>" class="w-full aspect-square rounded-xl object-cover border border-neutral-800 group-hover:border-purple-400/50 transition">
                        <div class="mt-1.5 text-xs font-semibold text-neutral-200 truncate"><?= htmlspecialchars($al['name'] ?? '') ?></div>
                        <div class="text-[11px] text-neutral-500 truncate"><?= htmlspecialchars($al['artists'][0]['name'] ?? '') ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-5 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('library.noAlbums') ?></div>
        <?php endif; ?>
    </section>

    <!-- Podcastler -->
    <section class="space-y-3">
        <h3 class="text-sm font-bold text-neutral-200 flex items-center gap-2">
            <i class="fa-solid fa-podcast text-orange-400"></i> <?= t('library.podcasts') ?>
            <span class="text-neutral-500 font-normal text-xs">(<?= t('library.totalSuffix', number_format($savedShows['total'] ?? 0)) ?>)</span>
        </h3>
        <?php if (!empty($savedShows['items'])): ?>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                <?php foreach ($savedShows['items'] as $item): $sh = $item['show'] ?? null; if (!$sh) continue; ?>
                    <a href="<?= htmlspecialchars($sh['external_urls']['spotify'] ?? '#') ?>" target="_blank" class="group">
                        <img src="<?= htmlspecialchars($sh['images'][0]['url'] ?? '') ?>" class="w-full aspect-square rounded-xl object-cover border border-neutral-800 group-hover:border-orange-400/50 transition">
                        <div class="mt-1.5 text-xs font-semibold text-neutral-200 truncate"><?= htmlspecialchars($sh['name'] ?? '') ?></div>
                        <div class="text-[11px] text-neutral-500 truncate"><?= htmlspecialchars($sh['publisher'] ?? '') ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-5 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800"><?= t('library.noPodcasts') ?></div>
        <?php endif; ?>
    </section>

</section>
