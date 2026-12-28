# Muser v2

A music rating and review web app, inspired by Letterboxd. Visitors browse songs,
albums and artists. Members rate and review what they listen to, make lists and see
their stats. Admins manage the catalogue.

![The Muser home page, with the top rated song of the week and recommendations](docs/screenshots/home.png)

## Features

- **Needle rating:** drop the needle on a record to rate a song or album, from 0.5 to 5 in half points
- **Reviews:** add a few words to a rating, or leave only the score
- **Discovery:** song recommendations based on what you rate highly, popular songs and trending artists
- **Search and filters:** find songs, albums and artists, and filter songs by genre, artist or decade
- **Lists:** collect albums in your own order and share them with a link
- **Profiles:** a username, picture, bio and four favorite songs
- **Stats:** your top genres, most rated artists, and ratings by month and year
- **Real music:** admins find songs online and add them, or whole albums, with genres, covers and artist photos
- **Admin area:** manage songs, albums, artists, genres, users and messages

## Screenshots

| Drop the needle to rate a song | Songs, top rated first |
| --- | --- |
| ![A song page with the record used for rating, and reviews](docs/screenshots/song.png) | ![The songs page with filters and scores](docs/screenshots/songs.png) |
| **A public profile with favorite songs** | **Your listening stats** |
| ![A profile with a bio and four favorite songs](docs/screenshots/profile.png) | ![The stats page with ratings by month](docs/screenshots/stats.png) |

<img src="docs/screenshots/phone.png" alt="The home page on a phone" width="280">

The artists, songs and listeners in these pictures are made up. Muser draws a cover
for any album that doesn't have one.

## Built with

Laravel 13, PHP 8.3+, SQLite, Blade, Tailwind CSS and Alpine.js

## Running it

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm install
npm run build
php artisan serve
```

Answer yes if `migrate` offers to create the SQLite file. Then open http://localhost:8000.

To use the admin area, sign up in the app and make that account an admin:

```
php artisan muser:make-admin you@example.com
```

## Main pages

| Page | URL |
| --- | --- |
| Home | `/` |
| Songs | `/songs` |
| Albums | `/albums` |
| Lists | `/lists` |
| Your stats | `/stats` |
| Admin area | `/admin` |

## Tests

```
php artisan test
```

## Real songs, covers and photos

Admins can open **Find Music** (`/admin/music`), search for a song and add it with
its artist, album, genres and cover, or add its whole album with every track. The details come from
[MusicBrainz](https://musicbrainz.org) through ListenBrainz, and covers from the
[Cover Art Archive](https://coverartarchive.org). No key is needed. Covers still belong
to their artists and labels.

New artists get a free photo from [Wikimedia Commons](https://commons.wikimedia.org) if
there is one, with its photographer and license named on the artist's page. For artists
that are already there, use **Find missing pictures** in Manage Artists.

On a live site, set `MUSIC_USER_AGENT` in `.env` to
your site's name and address.

## About this version

This is a Laravel rebuild of the original [Muser](https://github.com/GGN1111/muser),
which was written in ASP.NET MVC.

## License

All rights reserved. Commercial use, redistribution and derivative works are not
allowed without written permission. See [LICENSE](LICENSE).

All artists, songs, albums and pictures belong to their respective owners.
