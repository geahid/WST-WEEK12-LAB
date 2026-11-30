# Week 12 — Complete Project (Lessons 1 & 2)

This folder combines your Lesson 1 REST/JSON API with Lesson 2 authentication, pagination, and live messages. It is intended for `C:\xampp\htdocs\week12\`.

## Before copying

1. Back up your existing `week12` folder.
2. Extract this folder into `C:\xampp\htdocs\`.
3. If you already have a working `config.php`, keep it. This package intentionally does not include `config.php`.
4. If this is a fresh setup, copy `config.example.php` to `config.php` and enter the same `wst_school` database credentials you used in Week 10. Never upload your real `config.php`.
5. Start Apache and MySQL in XAMPP.

## Lesson 2 setup

1. Open `http://localhost/phpmyadmin`.
2. Select the `wst_school` database, open the SQL tab, and run the complete contents of `sql/week12_lesson2.sql`. This creates `api_keys` and `messages`; it does not recreate or overwrite `students`.
3. Open `http://localhost/week12/create-api-key.php` once. The page returns JSON with a new `api_key`. Copy it immediately; the database stores only its SHA-256 hash.
4. Immediately delete `create-api-key.php` from `C:\xampp\htdocs\week12\`. Do not leave the generator available.
5. Open `http://localhost/week12/app.html`, paste the key, and click **Load students**.
6. Open `http://localhost/week12/live.html`, paste the same key, and click **Start live updates**.

## Lesson 1 — REST and JSON API

- `GET /api/students.php` — now protected and paginated in Lesson 2.
- `GET /api/student.php?id=1` — fetch one student; now protected.
- `POST /api/students.php` — create a student using JSON; now protected.
- `app.html` uses Fetch API, checks HTTP errors, and writes student values with `textContent`.

## Lesson 2, Task 1 — API key authentication

Both student endpoints require the `X-API-Key` header. Use PowerShell `curl.exe` (not the PowerShell `curl` alias). Replace `PASTE_KEY` with your copied key:

```powershell
curl.exe -i http://localhost/week12/api/students.php
curl.exe -i -H "X-API-Key: wrong-key" http://localhost/week12/api/students.php
curl.exe -i -H "X-API-Key: PASTE_KEY" http://localhost/week12/api/students.php

curl.exe -i "http://localhost/week12/api/student.php?id=1"
curl.exe -i -H "X-API-Key: wrong-key" "http://localhost/week12/api/student.php?id=1"
curl.exe -i -H "X-API-Key: PASTE_KEY" "http://localhost/week12/api/student.php?id=1"
```

Expected: no key and wrong key return HTTP `401` with a JSON `error` and no student data. The correct key returns the requested data.

## Lesson 2, Task 2 — Pagination

The list endpoint returns `data`, `page`, `per_page`, `total`, and `total_pages`. `per_page` defaults to 10 and is clamped to a maximum of 100. Results use `ORDER BY id ASC` for stable page boundaries.

```powershell
curl.exe -i -H "X-API-Key: PASTE_KEY" "http://localhost/week12/api/students.php?page=1&per_page=5"
curl.exe -i -H "X-API-Key: PASTE_KEY" "http://localhost/week12/api/students.php?page=2&per_page=5"
curl.exe -i -H "X-API-Key: PASTE_KEY" "http://localhost/week12/api/students.php?page=1&per_page=999999"
```

Compare IDs on pages 1 and 2; they should not repeat. The last request should return `per_page: 100`. For at least three pages with `per_page=5`, have at least 15 student records. Your Lesson 1 database may already have enough; check the `total` first. If you need more, insert rows with unique email addresses in phpMyAdmin. Do not remove `ORDER BY id ASC`; without deterministic ordering, rows can be skipped or repeated across pages.

## Lesson 2, Task 3 — Live messages

1. In phpMyAdmin, select `wst_school` → `messages` → Insert. Set `sender` to `Test User`, `body` to `Hello from phpMyAdmin`, and leave `created_at` at its default.
2. Open `http://localhost/week12/live.html`, enter your API key, and click **Start live updates**.
3. Add another row to `messages` in phpMyAdmin. It should appear within five seconds without reloading.
4. Open browser DevTools → Network. Observe one small `messages.php?since=...` request per tick, containing only newer rows.
5. Switch to another tab; polling should pause. Return to the page; polling resumes.
6. Stop MySQL in XAMPP, wait for a failed poll, restart MySQL, and confirm the next poll recovers without a page reload.

## Security notes

- The raw API key is generated with `random_bytes(32)` and only its SHA-256 hash is stored in `api_keys`.
- The key is sent in the `X-API-Key` header, not in the URL.
- A key entered into browser JavaScript is visible to that browser user. This is a classroom exercise, not a production authentication design.
- Revoke a key in phpMyAdmin with `UPDATE api_keys SET revoked_at = NOW() WHERE id = YOUR_KEY_ID;`.
- Delete `create-api-key.php` immediately after generating the key.
- Keep `config.php` and API keys out of GitHub and shared ZIP files.

## Important existing database details

The project expects `wst_school.students` with `id`, `name`, `email`, and `year_level`, including the unique index on `email` used by the duplicate-email test. The package does not include your local database or credentials.

## Completion checklist

- [ ] SQL tables created successfully.
- [ ] API key generated and generator deleted.
- [ ] Both student endpoints return `401` without a key and with a wrong key.
- [ ] Correct key returns data from both endpoints.
- [ ] Pagination pages show different IDs and correct totals.
- [ ] `per_page=999999` returns a maximum of 100.
- [ ] Live message appears without reloading.
- [ ] Polling pauses in a hidden tab and recovers after MySQL restarts.

Only check an item after observing it on your own XAMPP installation.
