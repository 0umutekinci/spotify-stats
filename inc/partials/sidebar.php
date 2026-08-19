<?php
$navItems = [
    ['id' => 'overview',  'label' => t('nav.overview'),  'icon' => 'fa-house'],
    ['id' => 'artists',   'label' => t('nav.artists'),   'icon' => 'fa-microphone'],
    ['id' => 'tracks',    'label' => t('nav.tracks'),    'icon' => 'fa-music'],
    ['id' => 'mood',      'label' => t('nav.mood'),      'icon' => 'fa-face-smile'],
    ['id' => 'history',   'label' => t('nav.history'),   'icon' => 'fa-clock-rotate-left'],
    ['id' => 'library',   'label' => t('nav.library'),   'icon' => 'fa-book'],
    ['id' => 'playlists', 'label' => t('nav.playlists'), 'icon' => 'fa-list-ul'],
    ['id' => 'following', 'label' => t('nav.following'), 'icon' => 'fa-user-check'],
    ['id' => 'playback',  'label' => t('nav.playback'),  'icon' => 'fa-compact-disc'],
];
?>
<nav id="sidebar" class="flex flex-row md:flex-col gap-1 overflow-x-auto md:overflow-visible pb-2 md:pb-0 md:w-56 shrink-0 md:sticky md:top-24 md:h-fit">
    <?php foreach ($navItems as $item): ?>
        <button type="button"
                data-tab="<?= $item['id'] ?>"
                class="nav-btn shrink-0 flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold text-neutral-400 hover:text-white hover:bg-neutral-900 transition whitespace-nowrap <?= $item['id'] === 'overview' ? 'nav-btn-active' : '' ?>">
            <i class="fa-solid <?= $item['icon'] ?> w-4 text-center"></i>
            <span><?= $item['label'] ?></span>
        </button>
    <?php endforeach; ?>
</nav>
