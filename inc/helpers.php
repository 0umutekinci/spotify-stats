<?php
/**
 * UI'da tekrar tekrar kullanılan küçük formatlama / hesaplama yardımcıları.
 */

function fmtDuration($ms) {
    $totalSeconds = (int) round(($ms ?? 0) / 1000);
    $h = intdiv($totalSeconds, 3600);
    $m = intdiv($totalSeconds % 3600, 60);
    $s = $totalSeconds % 60;
    if ($h > 0) {
        return sprintf('%d:%02d:%02d', $h, $m, $s);
    }
    return sprintf('%d:%02d', $m, $s);
}

function fmtMsLong($ms) {
    $totalMinutes = intdiv((int) $ms, 60000);
    $days = intdiv($totalMinutes, 1440);
    $hours = intdiv($totalMinutes % 1440, 60);
    $minutes = $totalMinutes % 60;
    $units = currentLang() === 'en' ? ['d', 'h', 'm'] : [' gün', ' sa', ' dk'];

    $parts = [];
    if ($days > 0) $parts[] = $days . $units[0];
    if ($hours > 0) $parts[] = $hours . $units[1];
    if ($minutes > 0 || empty($parts)) $parts[] = $minutes . $units[2];

    return implode(' ', $parts);
}

function timeAgo($isoDate) {
    if (empty($isoDate)) return '';
    $then = strtotime($isoDate);
    $diff = time() - $then;

    if ($diff < 60) return t('time.justNow');
    if ($diff < 3600) return t('time.minAgo', floor($diff / 60));
    if ($diff < 86400) return t('time.hourAgo', floor($diff / 3600));
    if ($diff < 2592000) return t('time.dayAgo', floor($diff / 86400));
    if ($diff < 31536000) return t('time.monthAgo', floor($diff / 2592000));
    return t('time.yearAgo', floor($diff / 31536000));
}

function releaseYear($releaseDate) {
    if (empty($releaseDate)) return null;
    return (int) substr($releaseDate, 0, 4);
}

function decadeLabel($year) {
    if (!$year) return t('units.unknown');
    $decade = floor($year / 10) * 10;
    return currentLang() === 'en' ? $decade . 's' : $decade . "'ler";
}

/**
 * Spotify audio-features alanlarının çevrilebilir etiketleri (0-1 arası ölçekli olanlar).
 */
function audioFeatureLabels() {
    return [
        'danceability'     => t('feat.danceability'),
        'energy'           => t('feat.energy'),
        'valence'          => t('feat.valence'),
        'acousticness'     => t('feat.acousticness'),
        'instrumentalness' => t('feat.instrumentalness'),
        'liveness'         => t('feat.liveness'),
        'speechiness'      => t('feat.speechiness'),
    ];
}

/**
 * Bir dizi audio-features kaydından her özelliğin ortalamasını hesaplar.
 */
function averageAudioFeatures($featuresList) {
    $keys = array_keys(audioFeatureLabels());
    $sums = array_fill_keys($keys, 0);
    $count = 0;

    foreach ($featuresList as $f) {
        if (!$f) continue;
        $count++;
        foreach ($keys as $k) {
            $sums[$k] += $f[$k] ?? 0;
        }
    }

    if ($count === 0) return null;

    $avg = [];
    foreach ($keys as $k) {
        $avg[$k] = round($sums[$k] / $count, 3);
    }
    $avg['_count'] = $count;
    return $avg;
}

function avgTempo($featuresList) {
    $sum = 0; $count = 0;
    foreach ($featuresList as $f) {
        if (!$f || !isset($f['tempo'])) continue;
        $sum += $f['tempo'];
        $count++;
    }
    return $count > 0 ? round($sum / $count) : 0;
}

/**
 * Bir isim listesinden Türkçe uyumlu baş harf üretir.
 */
function initialOf($name) {
    $name = trim((string) $name);
    return $name === '' ? 'U' : mb_strtoupper(mb_substr($name, 0, 1), 'UTF-8');
}

/**
 * Zaten çekilmiş top artists/tracks/recently-played verisinden, ekstra API isteği
 * yapmadan türetilen "ilginç gerçekler" listesi üretir.
 */
function computeFunFacts($topArtists, $topTracks, $recentlyPlayed) {
    $facts = [];

    $tracks = $topTracks['items'] ?? [];
    if (!empty($tracks)) {
        $withYear = array_filter($tracks, function ($t) { return releaseYear($t['album']['release_date'] ?? null); });

        if (!empty($withYear)) {
            $oldest = null; $newest = null;
            foreach ($withYear as $t) {
                $y = releaseYear($t['album']['release_date']);
                if ($oldest === null || $y < releaseYear($oldest['album']['release_date'])) $oldest = $t;
                if ($newest === null || $y > releaseYear($newest['album']['release_date'])) $newest = $t;
            }
            $facts[] = ['icon' => 'fa-clock-rotate-left', 'label' => t('funfacts.oldestTrack'), 'value' => $oldest['name'], 'sub' => releaseYear($oldest['album']['release_date']) . ' • ' . ($oldest['artists'][0]['name'] ?? '')];
            $facts[] = ['icon' => 'fa-bolt', 'label' => t('funfacts.newestTrack'), 'value' => $newest['name'], 'sub' => releaseYear($newest['album']['release_date']) . ' • ' . ($newest['artists'][0]['name'] ?? '')];
        }

        $totalMs = array_sum(array_column($tracks, 'duration_ms'));
        $avgMs = $totalMs / count($tracks);
        $facts[] = ['icon' => 'fa-hourglass-half', 'label' => t('funfacts.totalDuration'), 'value' => fmtDuration($totalMs), 'sub' => t('funfacts.avgPerTrack', fmtDuration($avgMs))];

        $longest = $tracks[0]; $shortest = $tracks[0];
        foreach ($tracks as $t) {
            if (($t['duration_ms'] ?? 0) > ($longest['duration_ms'] ?? 0)) $longest = $t;
            if (($t['duration_ms'] ?? 0) < ($shortest['duration_ms'] ?? PHP_INT_MAX)) $shortest = $t;
        }
        $facts[] = ['icon' => 'fa-arrow-up-long', 'label' => t('funfacts.longestTrack'), 'value' => $longest['name'], 'sub' => fmtDuration($longest['duration_ms']) . ' • ' . ($longest['artists'][0]['name'] ?? '')];
    }

    $artists = $topArtists['items'] ?? [];
    if (!empty($artists)) {
        $mostPopular = $artists[0]; $leastPopular = $artists[0];
        foreach ($artists as $a) {
            if (($a['popularity'] ?? 0) > ($mostPopular['popularity'] ?? 0)) $mostPopular = $a;
            if (($a['popularity'] ?? 100) < ($leastPopular['popularity'] ?? 100)) $leastPopular = $a;
        }
        $facts[] = ['icon' => 'fa-star', 'label' => t('funfacts.mostPopularArtist'), 'value' => $mostPopular['name'], 'sub' => '%' . ($mostPopular['popularity'] ?? 0) . ' ' . t('funfacts.popularity')];
        $facts[] = ['icon' => 'fa-gem', 'label' => t('funfacts.hiddenGem'), 'value' => $leastPopular['name'], 'sub' => '%' . ($leastPopular['popularity'] ?? 0) . ' ' . t('funfacts.popularity') . ' — ' . t('funfacts.hiddenGemSub')];
    }

    $recent = $recentlyPlayed['items'] ?? [];
    if (!empty($recent)) {
        $counts = [];
        foreach ($recent as $r) {
            $name = $r['track']['artists'][0]['name'] ?? null;
            if (!$name) continue;
            $counts[$name] = ($counts[$name] ?? 0) + 1;
        }
        if (!empty($counts)) {
            arsort($counts);
            $topName = array_key_first($counts);
            $facts[] = ['icon' => 'fa-repeat', 'label' => t('funfacts.mostPlayedRecent'), 'value' => $topName, 'sub' => t('funfacts.mostPlayedRecentSub', count($recent), $counts[$topName])];
        }
    }

    return $facts;
}
