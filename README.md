# Muser v2

A music rating and review web app, inspired by Letterboxd. Visitors browse songs,
albums and artists. Members rate and review what they listen to, make lists and see
their stats. Admins manage the catalogue.

![The Muser home page, with the top rated song of the week and recommendations](docs/screenshots/home.png)

This is a Laravel rebuild of the original [Muser](https://github.com/GGN1111/muser),
which was written in ASP.NET MVC.

**Stack:** Laravel 13, PHP 8.3+, SQLite, Blade, Tailwind CSS, Alpine.js

## Screenshots

| Drop the needle to rate a song | Songs, top rated first |
| --- | --- |
| ![A song page with the record used for rating, and reviews](docs/screenshots/song.png) | ![The songs page with filters and scores](docs/screenshots/songs.png) |
| **A public profile with favorite songs** | **Your listening stats** |
| ![A profile with a bio and four favorite songs](docs/screenshots/profile.png) | ![The stats page with ratings by month](docs/screenshots/stats.png) |

<img src="docs/screenshots/phone.png" alt="The home page on a phone" width="280">

The artists, songs and listeners in these pictures are made up. Muser draws a cover
for any album that doesn't have one.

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

## Pages

| Page | URL |
| --- | --- |
| Home: top rated song, recommendations, popular songs and albums, fresh reviews | `/` |
| Albums, album details and reviews | `/albums` |
| Songs with filters, top rated songs, song ratings and reviews | `/songs` |
| Artists | `/artists` |
| Genres | `/genres` |
| Album lists | `/lists` |
| Your reviews and lists | `/dashboard` |
| Search albums, songs and artists | `/search` |
| A user's public profile | `/users/{username}` |
| Your stats: top genres, artists, ratings over time | `/stats` |
| Profile, picture and favorite songs | `/profile` |
| Contact | `/contact` |
| Admin dashboard, albums, songs, artists, genres, users, messages (admins only) | `/admin` |

## Real songs and covers

Admins can open **Find Music** (`/admin/music`), search for a song and add it with
its artist, album, genres and cover, or add its whole album with every track. The details come from
[MusicBrainz](https://musicbrainz.org) through ListenBrainz, and covers from the
[Cover Art Archive](https://coverartarchive.org). No key is needed. Covers still belong
to their artists and labels. On a live site, set `MUSIC_USER_AGENT` in `.env` to
your site's name and address.

## Tests

```
php artisan test
```

## Phases

- [x] **1. Login and access:** dashboards, account links, admin role
- [x] **2. Catalogue admin:** album delete, form errors, input kept after a mistake
- [x] **3. Reviews:** rate and review albums, edit, delete, averages
- [x] **4. Contact:** saved messages and an admin inbox
- [x] **5. Real data:** home page albums come from the database
- [x] **6. Lists:** create, order and share album lists
- [x] **7. Back from v1:** artists, genres, song ratings, top rated songs
- [x] **7b. Also from v1:** cover and artist image uploads, user management
- [x] **8. Listening stats:** top genres, most rated artists, ratings by month and year
- [x] **8b. Discovery:** song recommendations on the home page, trending artists
- [x] **9. Search and profiles:** search, usernames, bios, public profiles
- [x] **10. Needle rating:** drop the needle on a record to rate, in half points from 0.5 to 5
- [x] **11. Listening room look:** cover-colored pages, spinning records, drawn covers, animations, phone menu
- [x] **12. Profile extras:** profile pictures, four favorite songs, song filters, services on the home page
- [x] **13. Real music:** admins find songs online and add them, or whole albums, with genres and covers
