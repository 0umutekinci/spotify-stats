<?php
/**
 * Minimal i18n layer — no external dependency. Language is stored in the
 * session and switched via a `?lang=tr|en` link (see langSwitchUrl()).
 */

function currentLang() {
    static $lang = null;
    if ($lang !== null) return $lang;

    if (isset($_GET['lang']) && in_array($_GET['lang'], ['tr', 'en'], true)) {
        $_SESSION['lang'] = $_GET['lang'];
    }

    $lang = $_SESSION['lang'] ?? 'tr';
    return $lang;
}

/**
 * Builds a URL that keeps all current query params but switches ?lang=.
 */
function langSwitchUrl($targetLang) {
    $params = $_GET;
    $params['lang'] = $targetLang;
    return '?' . http_build_query($params);
}

/**
 * Translates $key for the current language. Extra args are applied with vsprintf,
 * so translation strings can use %s / %d / %1$s style placeholders.
 */
function t($key, ...$args) {
    $lang = currentLang();
    $dict = $GLOBALS['I18N_DICT'];
    $str = $dict[$lang][$key] ?? $dict['en'][$key] ?? $key;

    return empty($args) ? $str : vsprintf($str, $args);
}

/**
 * Subset of strings needed by client-side JS (live playback, reveal-more).
 */
function jsTranslations() {
    return [
        'playing'      => t('js.playing'),
        'paused'       => t('js.paused'),
        'queueEmpty'   => t('js.queueEmpty'),
        'devicesEmpty' => t('js.devicesEmpty'),
        'active'       => t('js.active'),
        'showLess'     => t('common.showLess'),
    ];
}

$GLOBALS['I18N_DICT'] = [
    'tr' => [
        'login.pageTitle'   => 'Spotify Stats - Giriş',
        'login.title'       => 'Spotify İstatistiklerin',
        'login.subtitle'    => 'En çok dinlediğin sanatçıları, favori parçalarını ve müzik zevkini tüm detaylarıyla keşfet.',
        'login.error'       => 'Bağlantı sırasında bir hata oluştu veya yetki verilmedi.',
        'login.connect'     => 'Spotify ile Bağlan',
        'login.secure'      => 'Resmi Spotify Web API protokolü ile güvenli bağlantı',

        'header.logout'     => 'Çıkış Yap',

        'nav.overview'      => 'Genel Bakış',
        'nav.artists'       => 'Sanatçılar',
        'nav.tracks'        => 'Şarkılar',
        'nav.mood'          => 'Tür & Ruh Hali',
        'nav.history'       => 'Geçmiş',
        'nav.library'       => 'Kütüphane',
        'nav.playlists'     => 'Çalma Listeleri',
        'nav.following'     => 'Takip Edilenler',
        'nav.playback'      => 'Çalma Durumu',

        'range.4weeks'      => 'Son 4 Hafta',
        'range.6months'     => 'Son 6 Ay',
        'range.alltime'     => 'Tüm Zamanlar',

        'overview.openProfile'       => 'Spotify Profilini Aç',
        'overview.followers'         => 'Takipçi',
        'overview.following'         => 'Takip Edilen',
        'overview.likedSongs'        => 'Beğenilen Şarkı',
        'overview.savedAlbums'       => 'Kayıtlı Albüm',
        'overview.podcasts'          => 'Podcast',
        'overview.playlistsCount'    => 'Çalma Listesi',
        'overview.topGenres'         => 'En Çok Dinlediğin Müzik Türleri',
        'overview.genreDistribution' => 'Tür Dağılımı',
        'overview.decadeDistribution'=> 'On Yıllara Göre Şarkılar',
        'overview.funFacts'          => 'İlginç Gerçekler',

        'funfacts.oldestTrack'         => 'En Eski Top Şarkın',
        'funfacts.newestTrack'         => 'En Yeni Top Şarkın',
        'funfacts.totalDuration'       => 'Top 50 Toplam Süre',
        'funfacts.avgPerTrack'         => 'ortalama %s/şarkı',
        'funfacts.longestTrack'        => 'En Uzun Top Şarkı',
        'funfacts.mostPopularArtist'   => 'En Popüler Top Sanatçın',
        'funfacts.popularity'          => 'popülerlik',
        'funfacts.hiddenGem'           => 'Gizli Hazinen',
        'funfacts.hiddenGemSub'        => 'az bilinen bir zevk',
        'funfacts.mostPlayedRecent'    => 'Son Zamanlarda En Çok Dinlediğin',
        'funfacts.mostPlayedRecentSub' => 'son %1$d dinlemede %2$d kez',

        'artists.title'    => 'En Çok Dinlenen Sanatçılar',
        'artists.subtitle' => '%1$d sanatçı arasından — %2$d tanesi listeleniyor',
        'artists.noGenreInfo' => 'Tür bilgisi yok',
        'artists.popularityDistribution' => 'Popülerlik Dağılımı',

        'tracks.title'    => 'En Çok Dinlenen Şarkılar',
        'tracks.subtitle' => '%1$d şarkı arasından — %2$d tanesi listeleniyor',
        'tracks.energy'   => 'Enerji',
        'tracks.dance'    => 'Dans',
        'tracks.valence'  => 'Pozitiflik',

        'mood.title'            => 'Tür & Ruh Hali Analizi',
        'mood.subtitle'         => "Top şarkılarının ses özelliklerine dayalı analiz",
        'mood.genreDistTitle'   => 'Tür Dağılımı (Top 12)',
        'mood.noGenreData'      => 'Tür verisi bulunamadı.',
        'mood.profileTitle'     => 'Müzik Ruh Hali Profili',
        'mood.avgTempo'         => 'Ortalama Tempo',
        'mood.noMoodData'       => 'Ses özellikleri (audio-features) bu hesap için şu anda alınamadı.',
        'mood.noMoodDataSub'    => 'Spotify bu uca erişimi bazı geliştirici uygulamaları için kısıtlamış olabilir.',
        'mood.yearDistTitle'    => 'Şarkıların Yayın Yılına Göre Dağılımı',
        'mood.allGenres'        => 'Tüm Türler (%d)',

        'feat.danceability'     => 'Dans Edilebilirlik',
        'feat.energy'           => 'Enerji',
        'feat.valence'          => 'Pozitiflik (Valence)',
        'feat.acousticness'     => 'Akustiklik',
        'feat.instrumentalness' => 'Enstrümantallik',
        'feat.liveness'         => 'Canlılık',
        'feat.speechiness'      => 'Konuşma Yoğunluğu',

        'history.title'             => 'Dinleme Geçmişi',
        'history.subtitle'          => 'Son %d dinleme kaydı',
        'history.realCounters'      => 'Gerçek Dinleme Sayaçların',
        'history.trackingSince'     => 'İzlemeye başlama: %s',
        'history.explain'           => "Spotify'ın API'si geçmişe dönük tam çalma sayısı ya da toplam dinleme süresi sunmuyor (Top Şarkılar/Sanatçılar listesi Spotify'ın kendi algoritmik sıralamasıdır, gerçek sayı değildir). Bu bölümdeki sayılar, bu özelliğin devreye girdiği andan itibaren her ziyaretinizde son dinlemelerinizi kaydederek bu tarayıcıdaki uygulama tarafından biriktirilmektedir — ne kadar çok kullanırsanız o kadar doğru bir tablo oluşur.",
        'history.savedPlays'        => 'Kaydedilen Dinleme',
        'history.totalTime'         => 'Toplam Süre',
        'history.uniqueTracks'      => 'Farklı Şarkı',
        'history.topTracksCounter'  => 'En Çok Dinlenen Şarkılar (Sayaç)',
        'history.topArtistsCounter' => 'En Çok Dinlenen Sanatçılar (Sayaç)',
        'history.listenedFor'       => '%s dinlendi',
        'history.noCountsYet'       => 'Henüz kayıt yok — sayaç, uygulamayı kullandıkça (özellikle canlı çalma ekranı açıkken) dolmaya başlayacak.',
        'history.hourlyTitle'       => 'Günün Hangi Saatinde Dinliyorsun?',

        'library.title'       => 'Kütüphanen',
        'library.subtitle'    => 'Beğendiğin şarkılar, kayıtlı albümler ve podcastler',
        'library.likedSongs'  => 'Beğenilen Şarkılar',
        'library.totalSuffix' => '%s toplam',
        'library.savedAlbums' => 'Kayıtlı Albümler',
        'library.podcasts'    => 'Podcastlerin',
        'library.noLiked'     => 'Beğenilen şarkı bulunamadı.',
        'library.noAlbums'    => 'Kayıtlı albüm bulunamadı.',
        'library.noPodcasts'  => 'Kayıtlı podcast bulunamadı.',

        'playlists.title'       => 'Çalma Listelerin',
        'playlists.subtitle'    => '%s çalma listesi',
        'playlists.collab'      => 'ORTAK',
        'playlists.private'     => 'GİZLİ',
        'playlists.tracksSuffix'=> 'parça',
        'playlists.noData'      => 'Çalma listesi bulunamadı.',

        'following.title'        => 'Takip Ettiklerin',
        'following.subtitle'     => '%s sanatçı takip ediyorsun',
        'following.showingFirst' => '— ilk %d tanesi gösteriliyor',
        'following.noData'       => 'Takip edilen sanatçı bulunamadı.',

        'playback.title'          => 'Çalma Durumu & Cihazlar',
        'playback.subtitle'       => 'Anlık oynatma bilgisi, sıradaki parçalar ve bağlı cihazlar',
        'playback.live'           => 'Canlı',
        'playback.shuffleTitle'   => 'Karışık',
        'playback.repeatTitle'    => 'Tekrar',
        'playback.nothingPlaying' => 'Şu anda çalan bir şey yok.',
        'playback.queue'          => 'Sırada',
        'playback.devices'        => 'Bağlı Cihazlar',

        'diag.title'   => 'Tanılama (API İstek Kayıtları)',
        'diag.noLogs'  => 'Kayıt yok.',
        'diag.explain' => '403/401 kodları genelde Spotify\'ın bu uygulama için ilgili uca erişimi kısıtladığı anlamına gelir (örn. audio-features, related-artists, recommendations — Kasım 2024 sonrası yeni kayıtlı uygulamalar için sınırlandı). 200 dönüp veri boşsa (ör. tür listesi), Spotify o kayıt için veriyi hiç doldurmamış demektir.',

        'common.noData'         => 'Veri bulunamadı.',
        'common.showMore'       => 'Daha Fazla Göster (%d tane daha)',
        'common.showLess'       => 'Daha Az Göster',
        'common.device'         => 'Cihaz',
        'common.vol'            => 'Ses',
        'common.counterTooltip' => 'Sayaç: kaydedilen gerçek dinleme',

        'units.unknown' => 'Bilinmiyor',

        'time.justNow'  => 'az önce',
        'time.minAgo'   => '%d dk önce',
        'time.hourAgo'  => '%d sa önce',
        'time.dayAgo'   => '%d gün önce',
        'time.monthAgo' => '%d ay önce',
        'time.yearAgo'  => '%d yıl önce',

        'js.playing'      => 'Şu An Çalıyor',
        'js.paused'       => 'Duraklatıldı',
        'js.queueEmpty'   => 'Sırada parça yok.',
        'js.devicesEmpty' => 'Bağlı cihaz bulunamadı.',
        'js.active'       => 'AKTİF',
    ],

    'en' => [
        'login.pageTitle'   => 'Spotify Stats - Login',
        'login.title'       => 'Your Spotify Stats',
        'login.subtitle'    => 'Explore your top artists, favorite tracks, and music taste in full detail.',
        'login.error'       => 'Something went wrong during the connection, or access was not granted.',
        'login.connect'     => 'Connect with Spotify',
        'login.secure'      => 'Secure connection via the official Spotify Web API',

        'header.logout'     => 'Log Out',

        'nav.overview'      => 'Overview',
        'nav.artists'       => 'Artists',
        'nav.tracks'        => 'Tracks',
        'nav.mood'          => 'Genre & Mood',
        'nav.history'       => 'History',
        'nav.library'       => 'Library',
        'nav.playlists'     => 'Playlists',
        'nav.following'     => 'Following',
        'nav.playback'      => 'Playback',

        'range.4weeks'      => 'Last 4 Weeks',
        'range.6months'     => 'Last 6 Months',
        'range.alltime'     => 'All Time',

        'overview.openProfile'       => 'Open Spotify Profile',
        'overview.followers'         => 'Followers',
        'overview.following'         => 'Following',
        'overview.likedSongs'        => 'Liked Songs',
        'overview.savedAlbums'       => 'Saved Albums',
        'overview.podcasts'          => 'Podcasts',
        'overview.playlistsCount'    => 'Playlists',
        'overview.topGenres'         => 'Your Most Listened Genres',
        'overview.genreDistribution' => 'Genre Distribution',
        'overview.decadeDistribution'=> 'Tracks by Decade',
        'overview.funFacts'          => 'Fun Facts',

        'funfacts.oldestTrack'         => 'Your Oldest Top Track',
        'funfacts.newestTrack'         => 'Your Newest Top Track',
        'funfacts.totalDuration'       => 'Top 50 Total Duration',
        'funfacts.avgPerTrack'         => 'avg %s/track',
        'funfacts.longestTrack'        => 'Longest Top Track',
        'funfacts.mostPopularArtist'   => 'Your Most Popular Top Artist',
        'funfacts.popularity'          => 'popularity',
        'funfacts.hiddenGem'           => 'Your Hidden Gem',
        'funfacts.hiddenGemSub'        => 'a lesser-known taste',
        'funfacts.mostPlayedRecent'    => 'Your Most Played Recently',
        'funfacts.mostPlayedRecentSub' => 'played %2$d times in your last %1$d plays',

        'artists.title'    => 'Your Top Artists',
        'artists.subtitle' => 'Showing %2$d of %1$d artists',
        'artists.noGenreInfo' => 'No genre info',
        'artists.popularityDistribution' => 'Popularity Distribution',

        'tracks.title'    => 'Your Top Tracks',
        'tracks.subtitle' => 'Showing %2$d of %1$d tracks',
        'tracks.energy'   => 'Energy',
        'tracks.dance'    => 'Dance',
        'tracks.valence'  => 'Positivity',

        'mood.title'            => 'Genre & Mood Analysis',
        'mood.subtitle'         => "Analysis based on your top tracks' audio features",
        'mood.genreDistTitle'   => 'Genre Distribution (Top 12)',
        'mood.noGenreData'      => 'No genre data found.',
        'mood.profileTitle'     => 'Music Mood Profile',
        'mood.avgTempo'         => 'Average Tempo',
        'mood.noMoodData'       => 'Audio features could not be retrieved for this account right now.',
        'mood.noMoodDataSub'    => 'Spotify may have restricted access to this endpoint for some developer apps.',
        'mood.yearDistTitle'    => 'Tracks by Release Year',
        'mood.allGenres'        => 'All Genres (%d)',

        'feat.danceability'     => 'Danceability',
        'feat.energy'           => 'Energy',
        'feat.valence'          => 'Valence',
        'feat.acousticness'     => 'Acousticness',
        'feat.instrumentalness' => 'Instrumentalness',
        'feat.liveness'         => 'Liveness',
        'feat.speechiness'      => 'Speechiness',

        'history.title'             => 'Listening History',
        'history.subtitle'          => 'Last %d listens',
        'history.realCounters'      => 'Your Real Play Counts',
        'history.trackingSince'     => 'Tracking since: %s',
        'history.explain'           => "Spotify's API does not provide historical play counts or total listening time (the Top Tracks/Artists list is Spotify's own algorithmic ranking, not a real count). The numbers in this section are collected by this app, on this browser, from the moment this feature was turned on — logging your recent listens on every visit. The more you use it, the more accurate it gets.",
        'history.savedPlays'        => 'Logged Plays',
        'history.totalTime'         => 'Total Time',
        'history.uniqueTracks'      => 'Unique Tracks',
        'history.topTracksCounter'  => 'Most Played Tracks (Counter)',
        'history.topArtistsCounter' => 'Most Played Artists (Counter)',
        'history.listenedFor'       => 'listened %s',
        'history.noCountsYet'       => 'No data yet — the counter fills in as you use the app (especially while the live playback screen is open).',
        'history.hourlyTitle'       => 'What Time of Day Do You Listen?',

        'library.title'       => 'Your Library',
        'library.subtitle'    => 'Your liked songs, saved albums and podcasts',
        'library.likedSongs'  => 'Liked Songs',
        'library.totalSuffix' => '%s total',
        'library.savedAlbums' => 'Saved Albums',
        'library.podcasts'    => 'Your Podcasts',
        'library.noLiked'     => 'No liked songs found.',
        'library.noAlbums'    => 'No saved albums found.',
        'library.noPodcasts'  => 'No saved podcasts found.',

        'playlists.title'       => 'Your Playlists',
        'playlists.subtitle'    => '%s playlists',
        'playlists.collab'      => 'COLLAB',
        'playlists.private'     => 'PRIVATE',
        'playlists.tracksSuffix'=> 'tracks',
        'playlists.noData'      => 'No playlists found.',

        'following.title'        => 'Artists You Follow',
        'following.subtitle'     => 'You follow %s artists',
        'following.showingFirst' => '— showing the first %d',
        'following.noData'       => 'No followed artists found.',

        'playback.title'          => 'Playback & Devices',
        'playback.subtitle'       => 'Live playback info, up-next tracks and connected devices',
        'playback.live'           => 'Live',
        'playback.shuffleTitle'   => 'Shuffle',
        'playback.repeatTitle'    => 'Repeat',
        'playback.nothingPlaying' => 'Nothing is playing right now.',
        'playback.queue'          => 'Up Next',
        'playback.devices'        => 'Connected Devices',

        'diag.title'   => 'Diagnostics (API Request Log)',
        'diag.noLogs'  => 'No records.',
        'diag.explain' => "403/401 codes usually mean Spotify has restricted this app's access to that endpoint (e.g. audio-features, related-artists, recommendations — limited for newly registered apps since November 2024). A 200 with empty data (e.g. the genre list) means Spotify simply never populated that field.",

        'common.noData'         => 'No data found.',
        'common.showMore'       => 'Show More (%d more)',
        'common.showLess'       => 'Show Less',
        'common.device'         => 'Device',
        'common.vol'            => 'Vol',
        'common.counterTooltip' => 'Counter: logged real play',

        'units.unknown' => 'Unknown',

        'time.justNow'  => 'just now',
        'time.minAgo'   => '%d min ago',
        'time.hourAgo'  => '%d h ago',
        'time.dayAgo'   => '%d d ago',
        'time.monthAgo' => '%d mo ago',
        'time.yearAgo'  => '%d y ago',

        'js.playing'      => 'Now Playing',
        'js.paused'       => 'Paused',
        'js.queueEmpty'   => 'Nothing in queue.',
        'js.devicesEmpty' => 'No connected devices found.',
        'js.active'       => 'ACTIVE',
    ],
];
