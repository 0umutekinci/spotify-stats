# Vvuzy Spotify Stats

A self-hosted PHP dashboard that logs into your Spotify account and shows a deep, real-time breakdown of your listening habits — top artists and tracks, genre and mood analysis, real (self-tracked) play counts, live now-playing, your library, playlists, and more. Dark, modern UI available in Turkish and English.

## Features

- **Spotify OAuth login** with automatic access-token refresh
- **Top artists & top tracks** for 3 time ranges (last 4 weeks / 6 months / all time), with a "show more" toggle up to 50 items
- **Genre distribution** and **mood profile** (danceability, energy, valence, acousticness, instrumentalness, liveness, speechiness) as charts, built from your top tracks
- **Tracks-by-decade** and **artist-popularity** distribution charts
- **Real play counters** — Spotify's API never exposes historical play counts, so this app logs your recently-played tracks into a local SQLite database every time you use it, building up genuine "played N times" / "total listening time" stats over time (see [Known limitations](#known-limitations))
- **Live now-playing** — polls Spotify every few seconds and ticks the progress bar every second client-side, so the currently playing track, progress, device, volume, shuffle/repeat state stay in sync without reloading
- **Live queue & connected devices**, refreshed periodically
- **Library**: liked songs, saved albums, saved podcasts/shows
- **Playlists** grid with track counts, collaborative/private badges
- **Followed artists**
- **Fun facts**: oldest/newest top track, total top-50 duration, most popular artist, your "hidden gem" (lowest-popularity top artist), and more — all derived from data already fetched, at no extra API cost
- **Built-in diagnostics panel** showing the HTTP status of every Spotify API call, so you can tell at a glance whether a missing section is a bug or a Spotify-side restriction
- **Turkish / English UI**, switchable at any time, no reload of your data required
- Responsive, dark-themed interface (Tailwind CSS + Chart.js)

## Known limitations

These are Spotify platform limitations, not bugs in this app:

- **Audio features / genres may be unavailable.** Since November 2024, Spotify restricts endpoints like `audio-features`, `recommendations`, and `related-artists` to apps with "Extended Quota Mode" access. Newly registered apps get `403 Forbidden` on these calls. When that happens, this app shows an explanatory message instead of the chart — check the Diagnostics panel at the bottom of the dashboard to confirm.
- **No true historical play counts.** Spotify's Top Tracks/Artists endpoints return an algorithmic ranking, not a literal play count, and `recently-played` only returns your last 50 listens. The "real play counters" feature in this app works around that by logging new listens locally every time you open the dashboard (or while the live playback view is open) — accuracy improves the more you use it, but it cannot retroactively know what you listened to before you started using the app.

## Tech stack

- PHP 8+ (no framework, no Composer dependency)
- SQLite via PDO (`pdo_sqlite`) for the local listening-history log
- Vanilla JavaScript (tab navigation, live polling, chart rendering)
- [Chart.js](https://www.chartjs.org/) via CDN
- Tailwind CSS via the Play CDN (fine for personal/local use; swap for a build step if you deploy this publicly)

## Requirements

- PHP 8.0+ with the `curl` and `pdo_sqlite` extensions enabled
- A [Spotify Developer](https://developer.spotify.com/dashboard) account and an app (free to create)

## Setup

1. **Clone the repo**

   ```bash
   git clone https://github.com/0umutekinci/vvuzy-spotify-stats.git
   cd vvuzy-spotify-stats
   ```

2. **Create a Spotify app**

   Go to the [Spotify Developer Dashboard](https://developer.spotify.com/dashboard), create an app, and add a Redirect URI that matches where you'll run this (e.g. `http://127.0.0.1:8000/callback.php`).

3. **Configure environment variables**

   ```bash
   cp .env.example .env
   ```

   Fill in `SPOTIFY_CLIENT_ID`, `SPOTIFY_CLIENT_SECRET`, and `SPOTIFY_REDIRECT_URI` (must exactly match what you set in the Spotify dashboard).

4. **Run it**

   ```bash
   php -S 127.0.0.1:8000
   ```

   Visit `http://127.0.0.1:8000` and click **Connect with Spotify**.

No database setup is required — the SQLite file for the listening-history log is created automatically under `data/` on first use.

## Spotify scopes used

```
user-read-private
user-read-email
user-top-read
user-read-recently-played
user-library-read
user-follow-read
user-read-playback-state
user-read-currently-playing
user-read-playback-position
playlist-read-private
playlist-read-collaborative
```

This app is read-only — it never requests playback-control scopes and cannot play, pause, or change anything on your account.

## Project structure

```
config.php              Spotify OAuth config, API client, token refresh
inc/
  env.php                Minimal .env loader
  i18n.php                Translation dictionary + t() helper
  helpers.php              Formatting / derived-stat helpers
  history_store.php         Local SQLite play-count logger
  data.php                     Aggregates all dashboard data per request
  partials/                     One file per dashboard tab
assets/
  css/style.css           Small custom styles on top of Tailwind
  js/dashboard.js          Tab navigation, charts, reveal-more
  js/live-playback.js       Live now-playing / queue / devices polling
now_playing.php          AJAX endpoint: current playback snapshot
live_extra.php           AJAX endpoint: queue + devices + history sync
data/                    SQLite listening-history DB (gitignored)
```

## Privacy & data

Everything runs locally against your own Spotify account. The only persisted data is the SQLite file in `data/`, which stores your own listening history for the play-counter feature — it's excluded from version control via `.gitignore` and never leaves your machine.

## License

[MIT](LICENSE)
