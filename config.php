<?php
require_once __DIR__ . '/inc/env.php';
session_start();
require_once __DIR__ . '/inc/i18n.php';

// Spotify API credentials — set these in a local .env file (see .env.example).
// Never commit real credentials to version control.
define('SPOTIFY_CLIENT_ID', env('SPOTIFY_CLIENT_ID', ''));
define('SPOTIFY_CLIENT_SECRET', env('SPOTIFY_CLIENT_SECRET', ''));
define('SPOTIFY_REDIRECT_URI', env('SPOTIFY_REDIRECT_URI', 'http://127.0.0.1:8000/callback.php'));

if (SPOTIFY_CLIENT_ID === '' || SPOTIFY_CLIENT_SECRET === '') {
    http_response_code(500);
    die(
        'Missing Spotify API credentials. Copy .env.example to .env and fill in ' .
        'SPOTIFY_CLIENT_ID / SPOTIFY_CLIENT_SECRET from your Spotify Developer Dashboard app.'
    );
}

define('SPOTIFY_AUTH_URL', 'https://accounts.spotify.com/authorize');
define('SPOTIFY_TOKEN_URL', 'https://accounts.spotify.com/api/token');
define('SPOTIFY_API_URL', 'https://api.spotify.com/v1');

// Hesabın tüm detaylarına erişim izinleri
$scopes = [
    'user-read-private',
    'user-read-email',
    'user-top-read',
    'user-read-recently-played',
    'user-library-read',
    'user-follow-read',
    'user-read-playback-state',
    'user-read-currently-playing',
    'user-read-playback-position',
    'playlist-read-private',
    'playlist-read-collaborative',
];
define('SPOTIFY_SCOPES', implode(' ', $scopes));

/**
 * Refresh token akışıyla erişim tokenini yeniler ve session'ı günceller.
 */
function spotifyRefreshToken() {
    if (empty($_SESSION['spotify_refresh_token'])) {
        return false;
    }

    $ch = curl_init(SPOTIFY_TOKEN_URL);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'grant_type' => 'refresh_token',
            'refresh_token' => $_SESSION['spotify_refresh_token'],
        ]),
        CURLOPT_HTTPHEADER => [
            'Authorization: Basic ' . base64_encode(SPOTIFY_CLIENT_ID . ':' . SPOTIFY_CLIENT_SECRET),
            'Content-Type: application/x-www-form-urlencoded',
        ],
        CURLOPT_TIMEOUT => 10,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        return false;
    }

    $data = json_decode($response, true);
    if (empty($data['access_token'])) {
        return false;
    }

    $_SESSION['spotify_access_token'] = $data['access_token'];
    $_SESSION['spotify_expires_at'] = time() + ($data['expires_in'] ?? 3600);
    // Spotify bazen yeni bir refresh token da döndürür.
    if (!empty($data['refresh_token'])) {
        $_SESSION['spotify_refresh_token'] = $data['refresh_token'];
    }

    return $_SESSION['spotify_access_token'];
}

/**
 * Geçerli (süresi dolmamış) erişim tokenini döndürür, gerekirse yeniler.
 */
function getValidAccessToken() {
    if (empty($_SESSION['spotify_access_token'])) {
        return null;
    }

    $expiresAt = $_SESSION['spotify_expires_at'] ?? 0;
    if (time() >= ($expiresAt - 60)) {
        $refreshed = spotifyRefreshToken();
        if ($refreshed === false) {
            return null;
        }
    }

    return $_SESSION['spotify_access_token'];
}

/**
 * Her Spotify isteğinin uç noktasını ve HTTP durum kodunu tanılama paneli için kaydeder.
 */
function spotifyDebugLog($label, $endpoint, $httpCode) {
    if (!isset($GLOBALS['spotify_debug_log'])) {
        $GLOBALS['spotify_debug_log'] = [];
    }
    $GLOBALS['spotify_debug_log'][] = [
        'label'    => $label,
        'endpoint' => $endpoint,
        'code'     => $httpCode,
        'ok'       => $httpCode >= 200 && $httpCode < 300,
    ];
}

/**
 * Spotify Web API'ye GET isteği atar. 401 alırsa tokeni bir kez yenileyip tekrar dener.
 */
function spotifyRequest($endpoint, $token, $params = [], $retry = true, $label = null) {
    $url = SPOTIFY_API_URL . $endpoint;
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
        ],
        CURLOPT_TIMEOUT => 12,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 401 && $retry) {
        $newToken = spotifyRefreshToken();
        if ($newToken) {
            return spotifyRequest($endpoint, $newToken, $params, false, $label);
        }
        spotifyDebugLog($label ?? $endpoint, $endpoint, 401);
        return null;
    }

    spotifyDebugLog($label ?? $endpoint, $endpoint, $httpCode);

    if ($httpCode >= 200 && $httpCode < 300) {
        return json_decode($response, true);
    }

    // 403/404/429 vb. -> ilgili bölüm sessizce gizlenir (uygulama hesabına göre bazı uçlar kısıtlı olabilir).
    return null;
}

/**
 * Birden fazla GET isteğini curl_multi ile paralel çalıştırır.
 * $requests = ['anahtar' => ['endpoint' => '/me/top/artists', 'params' => [...]]]
 * Dönüş: ['anahtar' => decoded_json_or_null]
 */
function spotifyRequestBatch(array $requests, $token) {
    if (empty($requests)) return [];

    $mh = curl_multi_init();
    $handles = [];

    foreach ($requests as $key => $req) {
        $url = SPOTIFY_API_URL . $req['endpoint'];
        if (!empty($req['params'])) {
            $url .= '?' . http_build_query($req['params']);
        }
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT => 12,
        ]);
        curl_multi_add_handle($mh, $ch);
        $handles[$key] = $ch;
    }

    $running = null;
    do {
        $status = curl_multi_exec($mh, $running);
        if ($running > 0) {
            curl_multi_select($mh, 1.0);
        }
    } while ($running > 0 && $status === CURLM_OK);

    $results = [];
    $retryKeys = [];

    foreach ($handles as $key => $ch) {
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $body = curl_multi_getcontent($ch);

        if ($httpCode === 401) {
            $retryKeys[] = $key;
        } elseif ($httpCode >= 200 && $httpCode < 300) {
            $results[$key] = json_decode($body, true);
            spotifyDebugLog($key, $requests[$key]['endpoint'], $httpCode);
        } else {
            $results[$key] = null;
            spotifyDebugLog($key, $requests[$key]['endpoint'], $httpCode);
        }

        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);
    }
    curl_multi_close($mh);

    if (!empty($retryKeys)) {
        $newToken = spotifyRefreshToken();
        if ($newToken) {
            $retryRequests = array_intersect_key($requests, array_flip($retryKeys));
            $retryResults = spotifyRequestBatch($retryRequests, $newToken);
            foreach ($retryResults as $key => $val) {
                $results[$key] = $val;
            }
        } else {
            foreach ($retryKeys as $key) {
                $results[$key] = null;
            }
        }
    }

    return $results;
}
