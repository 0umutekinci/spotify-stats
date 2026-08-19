<?php
require_once 'config.php';
header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['spotify_access_token'])) {
    http_response_code(401);
    echo json_encode(['error' => 'unauthenticated']);
    exit;
}

$token = getValidAccessToken();
if (!$token) {
    http_response_code(401);
    echo json_encode(['error' => 'unauthenticated']);
    exit;
}

$playback = spotifyRequest('/me/player', $token, [], true, 'liveNowPlaying');

if (empty($playback) || empty($playback['item'])) {
    echo json_encode(['playing' => false, 'server_time' => (int) (microtime(true) * 1000)]);
    exit;
}

$item = $playback['item'];
$isEpisode = ($item['type'] ?? 'track') === 'episode';

echo json_encode([
    'playing'        => true,
    'is_playing'     => (bool) ($playback['is_playing'] ?? false),
    'progress_ms'    => (int) ($playback['progress_ms'] ?? 0),
    'duration_ms'    => (int) ($item['duration_ms'] ?? 0),
    'id'             => $item['id'] ?? null,
    'name'           => $item['name'] ?? '',
    'artist'         => $isEpisode ? ($item['show']['name'] ?? 'Podcast') : ($item['artists'][0]['name'] ?? ''),
    'album'          => $isEpisode ? ($item['show']['publisher'] ?? '') : ($item['album']['name'] ?? ''),
    'image'          => $isEpisode ? ($item['images'][0]['url'] ?? '') : ($item['album']['images'][0]['url'] ?? ''),
    'url'            => $item['external_urls']['spotify'] ?? '#',
    'shuffle'        => (bool) ($playback['shuffle_state'] ?? false),
    'repeat'         => $playback['repeat_state'] ?? 'off',
    'device_name'    => $playback['device']['name'] ?? '',
    'volume_percent' => (int) ($playback['device']['volume_percent'] ?? 0),
    'server_time'    => (int) (microtime(true) * 1000),
]);
