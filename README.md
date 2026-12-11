#how to install

Note: requires PHP 8.3+ (Laravel 13, Livewire 4)

- composer install

- copy .env.example and rename it to .env

- create database "mr_and_ms_uep" (MySQL), or point `DB_DATABASE` at a SQLite file

- php artisan key:generate

# migrate tables and initialize everything

- php artisan migrate:fresh --seed

After a rehearsal, `php artisan scores:clear` deletes every score, lock and finalist mark and closes all segments, keeping candidates and accounts.

- npm install && npm run build

# running it for the event (tablets on the venue WLAN, no internet)

1. In `.env`, set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_TIMEZONE` to the venue's timezone (for example `APP_TIMEZONE=Asia/Manila`) so printed sheets show the right time, then run `php artisan optimize` (run it again after any `.env` change).
2. Run `npm run build` whenever the app is updated. Do not use `npm run dev` at the event: it points pages at a dev server the tablets can't reach.
3. Start the server:

- php artisan event:serve

It makes web-sized copies of the candidate photos (`php artisan candidates:photos`, about 80 KB each instead of 2 MB), starts 4 PHP workers so judges don't wait on each other, and prints the address to open on the tablets (for example `http://192.168.1.10`).

If port 80 is already used (Herd, XAMPP, IIS), stop that program or pick another port: `php artisan event:serve --port=8080`, then open `http://<ip>:8080` on the tablets. On Windows, PHP's built-in server runs one worker only.

The app loads nothing from the internet: fonts and icons are bundled by `npm run build`, and photos, CSS and JS are cached by the tablets after the first load.

# Scoring

The rules live in `config/pageant.php`.

- Round 1 (out of 100): Talent 15 (judged out of 100: Skills 50 + Performance 50, counted at 15%) and Festival costume 15 are scored at the pre-pageant; Swim wear 15, Formal wear / long gown 15, Beauty of face, poise, bearing & personality 20, and Wit & verbal ability (Q&A) 20 are scored on pageant night. Each stage has its own panel of 3 judges.
- Each segment's result is the average of its judges' totals, counted at its weight (Talent's average out of 100 counts 15%). The Round 1 total adds the six, out of 100, and the highest total wins. A tie goes to the higher Beauty of face average, then Q&A. Each Round 1 segment's own winner is its highest average.
- The top 5 of each division go to Round 2, scored fresh by the 3 judges: Beauty of face, poise, grace & overall impression 50 and Intelligence 50. The judges' totals are averaged and the highest average wins.
- Casual wear is a separate award for every candidate, scored by the 3 pageant night judges out of 15: Style, creativity & appropriateness of attire 5, Confidence & stage presence 5, and Poise, bearing & projection 5. The highest average wins. It never counts toward Round 1 or Round 2.
- Tied candidates share a rank and are flagged for the board to decide.

On the night: open a segment on **Scoring control** when it starts on stage, and close it when every judge has locked in. After Round 1, save each division's finalists on its **Round 1** results page before opening Round 2.

Saving finalists also draws the order the emcee calls them in: random, never the ranking and never the candidate numbers. **Print announcement sheet** (on either Round 1 page) prints both divisions' top 5 in that order, with no scores. The order stays the same on reprints until you press **Reshuffle**.

# Accounts

Sign in with a username. Each rehearsal password is the same as the username; change them on the Judges page before the event.

- Admins: `admin1`, `admin2`
- Pre-pageant judges: `prejudge1`, `prejudge2`, `prejudge3` (Talent and Festival costume)
- Pageant night judges: `judge1`, `judge2`, `judge3` (the rest of Round 1, Round 2 and Casual wear)

# Logo and artwork

Each image shows up once its file is in place; until then its spot stays empty.

- `public/assets/img/logo.png`: the organizer's mark, beside the event name in the sidebar and judge header, above the sign-in form, and at the top left of every printed sheet.
- `public/assets/img/event-art.jpg`: the event key art beside the sign-in form. Without it, the panel shows "Mr. & Ms. UEP 2026" as text.
- `public/assets/img/event-art-print.jpg`: a small copy of the key art (about 640 px wide) for the top right of printed sheets.
- `public/favicon.ico`, `public/apple-touch-icon.png` (180 px) and `public/assets/img/icon-192.png`: browser and tablet icons.

The event name and division labels ("Ms. UEP", "Mr. UEP") are set in `config/pageant.php`. Printed score sheets are signed by the judges and the Tabulator.

# Candidates

Each college or department sends one Ms. and one Mr. candidate with the same number. `php artisan migrate:fresh --seed` adds 14 candidates per division: UEP Catarman's 11 colleges as No. 1 to 11, and Nos. 12 to 14 with no college yet (`database/seeders/CandidateSeeder.php`); edit that list or the Candidates page to match the actual entries. The college shows on the Candidates page and printed results, never to judges.

# Candidate photos

JPEG files named by candidate number (eg. 1.jpg). After adding or replacing photos, `php artisan event:serve` (or `php artisan candidates:photos`) makes the small copies in `web/`; until then the app falls back to the original file.

- public/assets/img/mr
- public/assets/img/ms
