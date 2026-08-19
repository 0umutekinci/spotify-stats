<div class="flex bg-[#121215] p-1 rounded-xl border border-neutral-800 text-xs font-semibold">
    <a href="?range=short_term" class="range-link px-4 py-2 rounded-lg transition <?= $timeRange === 'short_term' ? 'bg-emerald-500 text-black font-bold' : 'text-neutral-400 hover:text-white' ?>"><?= t('range.4weeks') ?></a>
    <a href="?range=medium_term" class="range-link px-4 py-2 rounded-lg transition <?= $timeRange === 'medium_term' ? 'bg-emerald-500 text-black font-bold' : 'text-neutral-400 hover:text-white' ?>"><?= t('range.6months') ?></a>
    <a href="?range=long_term" class="range-link px-4 py-2 rounded-lg transition <?= $timeRange === 'long_term' ? 'bg-emerald-500 text-black font-bold' : 'text-neutral-400 hover:text-white' ?>"><?= t('range.alltime') ?></a>
</div>
