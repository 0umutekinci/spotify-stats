<?php
require_once 'config.php';
require_once 'inc/history_store.php';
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

$result = spotifyRequestBatch([
    'queue'          => ['endpoint' => '/me/player/queue'],
    'devices'        => ['endpoint' => '/me/player/devices'],
    'user'           => ['endpoint' => '/me'],
    'recentlyPlayed' => ['endpoint' => '/me/player/recently-played', 'params' => ['limit' => 50]],
], $token);

if (!empty($result['user']['id'])) {
    logRecentPlays($result['user']['id'], $result['recentlyPlayed']['items'] ?? []);
}

$queueOut = [];
if (!empty($result['queue']['queue'])) {
    foreach (array_slice($result['queue']['queue'], 0, 10) as $q) {
        $queueOut[] = [
            'name'   => $q['name'] ?? '',
            'artist' => $q['artists'][0]['name'] ?? ($q['show']['name'] ?? ''),
            'image'  => $q['album']['images'][0]['url'] ?? ($q['images'][0]['url'] ?? ''),
        ];
    }
}

$devicesOut = [];
if (!empty($result['devices']['devices'])) {
    foreach ($result['devices']['devices'] as $d) {
        $devicesOut[] = [
            'name'      => $d['name'] ?? '',
            'type'      => $d['type'] ?? '',
            'is_active' => (bool) ($d['is_active'] ?? false),
            'volume'    => (int) ($d['volume_percent'] ?? 0),
        ];
    }
}

echo json_encode(['queue' => $queueOut, 'devices' => $devicesOut]);
