<?php
/**
 * Dashboard için gereken tüm Spotify verilerini toplar.
 * Bağımsız uçları paralel (curl_multi) çeker, audio-features gibi
 * top tracks'e bağlı olanları ikinci dalgada ister.
 *
 * @return array
 */
function loadDashboardData($token, $timeRange) {
    $GLOBALS['spotify_debug_log'] = [];

    $wave1 = spotifyRequestBatch([
        'user'             => ['endpoint' => '/me'],
        'topArtists'       => ['endpoint' => '/me/top/artists', 'params' => ['limit' => 50, 'time_range' => $timeRange]],
        'topTracks'        => ['endpoint' => '/me/top/tracks', 'params' => ['limit' => 50, 'time_range' => $timeRange]],
        'recentlyPlayed'   => ['endpoint' => '/me/player/recently-played', 'params' => ['limit' => 50]],
        'playlists'        => ['endpoint' => '/me/playlists', 'params' => ['limit' => 50]],
        'savedTracks'      => ['endpoint' => '/me/tracks', 'params' => ['limit' => 50]],
        'savedAlbums'      => ['endpoint' => '/me/albums', 'params' => ['limit' => 50]],
        'savedShows'       => ['endpoint' => '/me/shows', 'params' => ['limit' => 50]],
        'followedArtists'  => ['endpoint' => '/me/following', 'params' => ['type' => 'artist', 'limit' => 50]],
        'currentPlayback'  => ['endpoint' => '/me/player'],
        'queue'            => ['endpoint' => '/me/player/queue'],
        'devices'          => ['endpoint' => '/me/player/devices'],
    ], $token);

    $topTracks = $wave1['topTracks'];
    $trackIds = [];
    if (!empty($topTracks['items'])) {
        foreach ($topTracks['items'] as $t) {
            if (!empty($t['id'])) $trackIds[] = $t['id'];
        }
    }

    $audioFeatures = null;
    if (!empty($trackIds)) {
        $audioFeatures = spotifyRequest('/audio-features', $token, ['ids' => implode(',', $trackIds)], true, 'audioFeatures');
    }

    // --- Sanatçı türleri bazen /me/top/artists içinde boş dönüyor;
    //     bu durumda /artists?ids= ile tam sanatçı nesnelerini tekrar dene. ---
    $topArtists = $wave1['topArtists'];
    if (!empty($topArtists['items'])) {
        $hasAnyGenre = false;
        foreach ($topArtists['items'] as $a) {
            if (!empty($a['genres'])) { $hasAnyGenre = true; break; }
        }
        if (!$hasAnyGenre) {
            $artistIds = array_column($topArtists['items'], 'id');
            if (!empty($artistIds)) {
                $refetched = spotifyRequest('/artists', $token, ['ids' => implode(',', array_slice($artistIds, 0, 50))], true, 'artistsGenreRetry');
                if (!empty($refetched['artists'])) {
                    foreach ($refetched['artists'] as $idx => $a) {
                        if (!empty($a['genres'])) {
                            $topArtists['items'][$idx]['genres'] = $a['genres'];
                        }
                    }
                }
            }
        }
    }

    // --- Çalma listesi parça sayısı: /me/playlists bazı hesaplarda tracks.total=0 döndürüyor
    //     (bilinen Spotify API hatası), bu yüzden listedeki her playlist için gerçek sayıyı ayrıca çekiyoruz. ---
    $playlists = $wave1['playlists'];
    if (!empty($playlists['items'])) {
        $trackCountRequests = [];
        foreach ($playlists['items'] as $i => $pl) {
            if (empty($pl['id'])) continue;
            if (!empty($pl['tracks']['total'])) continue; // zaten doğru geldiyse tekrar sorma
            $trackCountRequests['plcount_' . $i] = [
                'endpoint' => '/playlists/' . $pl['id'],
                'params'   => ['fields' => 'tracks.total'],
            ];
        }
        if (!empty($trackCountRequests)) {
            $trackCountResults = spotifyRequestBatch($trackCountRequests, $token);
            foreach ($trackCountResults as $key => $res) {
                if (!isset($res['tracks']['total'])) continue;
                $idx = (int) substr($key, strlen('plcount_'));
                $playlists['items'][$idx]['tracks']['total'] = $res['tracks']['total'];
            }
        }
    }

    // --- Tür dağılımı (top sanatçılardan) ---
    $genreCounts = [];
    if (!empty($topArtists['items'])) {
        foreach ($topArtists['items'] as $artist) {
            foreach (($artist['genres'] ?? []) as $genre) {
                $genreCounts[$genre] = ($genreCounts[$genre] ?? 0) + 1;
            }
        }
        arsort($genreCounts);
    }

    // --- On yıl dağılımı (top şarkıların albüm çıkış tarihinden) ---
    $decadeCounts = [];
    if (!empty($topTracks['items'])) {
        foreach ($topTracks['items'] as $t) {
            $year = releaseYear($t['album']['release_date'] ?? null);
            $label = decadeLabel($year);
            $decadeCounts[$label] = ($decadeCounts[$label] ?? 0) + 1;
        }
        ksort($decadeCounts);
    }

    // --- Ruh hali / audio features ortalaması ---
    $avgFeatures = null;
    $avgTempoVal = 0;
    $audioFeaturesById = [];
    if (!empty($audioFeatures['audio_features'])) {
        $avgFeatures = averageAudioFeatures($audioFeatures['audio_features']);
        $avgTempoVal = avgTempo($audioFeatures['audio_features']);
        foreach ($audioFeatures['audio_features'] as $f) {
            if (!empty($f['id'])) $audioFeaturesById[$f['id']] = $f;
        }
    }

    // --- Saatlik dinleme yoğunluğu (son dinlenenler) ---
    $hourlyPlayCounts = array_fill(0, 24, 0);
    if (!empty($wave1['recentlyPlayed']['items'])) {
        foreach ($wave1['recentlyPlayed']['items'] as $item) {
            if (empty($item['played_at'])) continue;
            $hour = (int) date('G', strtotime($item['played_at']));
            $hourlyPlayCounts[$hour]++;
        }
    }

    // --- Popülerlik dağılımı (top sanatçılar, 10'luk dilimler) ---
    $popularityBuckets = array_fill(0, 10, 0); // 0-9,10-19,...,90-100
    if (!empty($topArtists['items'])) {
        foreach ($topArtists['items'] as $artist) {
            $p = min(99, max(0, (int) ($artist['popularity'] ?? 0)));
            $popularityBuckets[intdiv($p, 10)]++;
        }
    }

    $funFacts = computeFunFacts($topArtists, $topTracks, $wave1['recentlyPlayed']);

    // --- Gerçek çalma sayıları: recently-played'i yerel veritabanına işleyip
    //     kendi biriktirdiğimiz sayaçlardan istatistik üret. ---
    $userId = $wave1['user']['id'] ?? null;
    $listeningStats = null;
    if ($userId) {
        logRecentPlays($userId, $wave1['recentlyPlayed']['items'] ?? []);
        $listeningStats = getListeningStats($userId, 10);
    }

    return [
        'user'               => $wave1['user'],
        'funFacts'           => $funFacts,
        'listeningStats'     => $listeningStats,
        'topArtists'         => $topArtists,
        'topTracks'          => $topTracks,
        'recentlyPlayed'     => $wave1['recentlyPlayed'],
        'playlists'          => $playlists,
        'savedTracks'        => $wave1['savedTracks'],
        'savedAlbums'        => $wave1['savedAlbums'],
        'savedShows'         => $wave1['savedShows'],
        'followedArtists'    => $wave1['followedArtists'],
        'currentPlayback'    => $wave1['currentPlayback'],
        'queue'              => $wave1['queue'],
        'devices'            => $wave1['devices'],
        'audioFeatures'      => $audioFeatures,
        'genreCounts'        => $genreCounts,
        'decadeCounts'       => $decadeCounts,
        'avgFeatures'        => $avgFeatures,
        'avgTempo'           => $avgTempoVal,
        'audioFeaturesById'  => $audioFeaturesById,
        'hourlyPlayCounts'   => $hourlyPlayCounts,
        'popularityBuckets'  => $popularityBuckets,
    ];
}
