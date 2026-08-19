<?php
/**
 * Spotify Web API geçmişe dönük "kaç kere dinledim / toplam süre" bilgisi vermez
 * (top tracks yalnızca Spotify'ın algoritmik sıralamasıdır, gerçek sayı değildir;
 * recently-played ise yalnızca son 50 dinlemeyi tutar). Bu yüzden her dashboard
 * yüklemesinde ve canlı yenilemede recently-played'i yerel bir SQLite veritabanına
 * kaydedip zamanla gerçek çalma sayılarını kendimiz biriktiriyoruz.
 * Sayaçlar yalnızca bu özelliğin devreye girdiği andan itibaren geçerlidir.
 */

function getHistoryDb() {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $pdo = new PDO('sqlite:' . $dir . '/listening_history.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('CREATE TABLE IF NOT EXISTS plays (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id TEXT NOT NULL,
        track_id TEXT,
        track_name TEXT,
        artist_id TEXT,
        artist_name TEXT,
        album_name TEXT,
        image_url TEXT,
        duration_ms INTEGER,
        played_at TEXT NOT NULL,
        logged_at INTEGER,
        UNIQUE(user_id, played_at)
    )');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_plays_user_track ON plays(user_id, track_id)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_plays_user_artist ON plays(user_id, artist_id)');

    return $pdo;
}

/**
 * Recently-played listesindeki yeni kayıtları (daha önce görülmemişse) veritabanına ekler.
 */
function logRecentPlays($userId, $recentlyPlayedItems) {
    if (empty($userId) || empty($recentlyPlayedItems)) return;

    $pdo = getHistoryDb();
    $stmt = $pdo->prepare('INSERT OR IGNORE INTO plays
        (user_id, track_id, track_name, artist_id, artist_name, album_name, image_url, duration_ms, played_at, logged_at)
        VALUES (:user_id, :track_id, :track_name, :artist_id, :artist_name, :album_name, :image_url, :duration_ms, :played_at, :logged_at)');

    foreach ($recentlyPlayedItems as $item) {
        $t = $item['track'] ?? null;
        if (!$t || empty($item['played_at'])) continue;

        $stmt->execute([
            ':user_id'     => $userId,
            ':track_id'    => $t['id'] ?? null,
            ':track_name'  => $t['name'] ?? '',
            ':artist_id'   => $t['artists'][0]['id'] ?? null,
            ':artist_name' => $t['artists'][0]['name'] ?? '',
            ':album_name'  => $t['album']['name'] ?? '',
            ':image_url'   => $t['album']['images'][0]['url'] ?? '',
            ':duration_ms' => $t['duration_ms'] ?? 0,
            ':played_at'   => $item['played_at'],
            ':logged_at'   => time(),
        ]);
    }
}

/**
 * Kendi biriktirdiğimiz gerçek çalma sayılarından özet istatistik üretir.
 */
function getListeningStats($userId, $limit = 10) {
    $pdo = getHistoryDb();

    $totalsStmt = $pdo->prepare('SELECT COUNT(*) as cnt, COALESCE(SUM(duration_ms),0) as total_ms, MIN(played_at) as first_at
        FROM plays WHERE user_id = :uid');
    $totalsStmt->execute([':uid' => $userId]);
    $totals = $totalsStmt->fetch(PDO::FETCH_ASSOC);

    $trackStmt = $pdo->prepare('SELECT track_id, track_name, artist_name, image_url, COUNT(*) as play_count, SUM(duration_ms) as total_ms
        FROM plays WHERE user_id = :uid AND track_id IS NOT NULL
        GROUP BY track_id ORDER BY play_count DESC, total_ms DESC LIMIT :lim');
    $trackStmt->bindValue(':uid', $userId);
    $trackStmt->bindValue(':lim', (int) $limit, PDO::PARAM_INT);
    $trackStmt->execute();
    $topTracks = $trackStmt->fetchAll(PDO::FETCH_ASSOC);

    $artistStmt = $pdo->prepare('SELECT artist_id, artist_name, COUNT(*) as play_count, SUM(duration_ms) as total_ms
        FROM plays WHERE user_id = :uid AND artist_id IS NOT NULL
        GROUP BY artist_id ORDER BY play_count DESC, total_ms DESC LIMIT :lim');
    $artistStmt->bindValue(':uid', $userId);
    $artistStmt->bindValue(':lim', (int) $limit, PDO::PARAM_INT);
    $artistStmt->execute();
    $topArtists = $artistStmt->fetchAll(PDO::FETCH_ASSOC);

    // Hızlı arama için lookup haritaları (mevcut top tracks/artists listelerinde rozet göstermek için)
    $playCountByTrackId = [];
    $trackCountStmt = $pdo->prepare('SELECT track_id, COUNT(*) as c FROM plays WHERE user_id = :uid AND track_id IS NOT NULL GROUP BY track_id');
    $trackCountStmt->execute([':uid' => $userId]);
    foreach ($trackCountStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $playCountByTrackId[$row['track_id']] = (int) $row['c'];
    }

    $playCountByArtistId = [];
    $artistCountStmt = $pdo->prepare('SELECT artist_id, COUNT(*) as c FROM plays WHERE user_id = :uid AND artist_id IS NOT NULL GROUP BY artist_id');
    $artistCountStmt->execute([':uid' => $userId]);
    foreach ($artistCountStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $playCountByArtistId[$row['artist_id']] = (int) $row['c'];
    }

    return [
        'totalPlays'          => (int) ($totals['cnt'] ?? 0),
        'totalMs'             => (int) ($totals['total_ms'] ?? 0),
        'trackingSince'       => $totals['first_at'] ?? null,
        'topTracks'           => $topTracks,
        'topArtists'          => $topArtists,
        'playCountByTrackId'  => $playCountByTrackId,
        'playCountByArtistId' => $playCountByArtistId,
    ];
}
