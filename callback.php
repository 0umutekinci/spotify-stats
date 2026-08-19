<?php
require_once 'config.php';

if (!isset($_GET['code'])) {
    header('Location: index.php?error=access_denied');
    exit;
}

$code = $_GET['code'];

$ch = curl_init(SPOTIFY_TOKEN_URL);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'grant_type' => 'authorization_code',
        'code' => $code,
        'redirect_uri' => SPOTIFY_REDIRECT_URI,
    ]),
    CURLOPT_HTTPHEADER => [
        'Authorization: Basic ' . base64_encode(SPOTIFY_CLIENT_ID . ':' . SPOTIFY_CLIENT_SECRET),
        'Content-Type: application/x-www-form-urlencoded'
    ],
]);

$response = curl_exec($ch);
curl_close($ch);

$tokenData = json_decode($response, true);

if (isset($tokenData['access_token'])) {
    $_SESSION['spotify_access_token'] = $tokenData['access_token'];
    $_SESSION['spotify_refresh_token'] = $tokenData['refresh_token'] ?? null;
    $_SESSION['spotify_expires_at'] = time() + $tokenData['expires_in'];
    
    header('Location: dashboard.php');
    exit;
} else {
    header('Location: index.php?error=token_failed');
    exit;
}