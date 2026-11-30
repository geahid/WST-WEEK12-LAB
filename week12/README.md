# Week 12 · Lesson 1 — REST & JSON APIs

## Set up in XAMPP

1. Start Apache and MySQL.
2. Extract the `week12` folder into `C:\xampp\htdocs\` so the files are at `C:\xampp\htdocs\week12\`.
3. Copy `config.example.php` to `config.php` in the `week12` folder. Put in the same database username and password you used for Week 10. The example uses the Week 10 least-privilege account `wst_app`; if your Week 10 `config.php` uses another account, copy those actual values instead. Do not overwrite your existing Week 10 config.
4. Confirm `wst_school.students` exists and has `id`, `name`, `email`, and `year_level` columns. The Week 10 form requires a name (up to 100 characters), a valid email, and a year level from 1 to 5. Week 10's unique index on `students.email` must be present for the duplicate-email test.
5. Open `http://localhost/week12/app.html` — do not open the file directly from Windows Explorer.

The API uses the same PDO settings as Week 10, including exceptions, associative fetches, and `PDO::ATTR_EMULATE_PREPARES => false`. It connects to `wst_school`, not the unrelated `wst_demo` database from the earlier API exercise.

If you want to verify the columns and unique index in phpMyAdmin, run:

```sql
USE wst_school;
SHOW COLUMNS FROM students;
SHOW INDEX FROM students;
```

Look for `id`, `name`, `email`, `year_level`, and a unique index on `email` (Week 10 names it `uq_students_email`). Do not run the Week 10 schema changes again unless you are rebuilding the database; the unique index is already part of your Week 10 setup.

## Task 1 — Read API

- Open `http://localhost/week12/api/students.php`. It should return a JSON array, including `[]` if the table is empty.
- Open `http://localhost/week12/api/student.php?id=1` using an ID that exists. It should return one JSON object.
- Open `http://localhost/week12/api/student.php?id=99999`. Expected: HTTP `404` and `{"error":"Student not found."}`.
- Open DevTools → Network → select each request → Headers. Confirm `Content-Type: application/json; charset=utf-8` and the expected status.
- `api/student.php` returns `400` for a missing, non-numeric, or non-positive ID.

## Task 2 — Consume API

- Open `http://localhost/week12/app.html`; the list should load.
- In phpMyAdmin, select `wst_school` → SQL and run:

  ```sql
  INSERT INTO students (name, email, year_level)
  VALUES ('<b>Test</b>', 'week12-xss-test@example.test', 1);
  ```

  If that email is already present, choose another unused email. Reload the app. The literal `<b>Test</b>` must appear as text, not bold. The list uses `textContent`, never `innerHTML`.
- Stop MySQL in XAMPP and click Reload list. The page should show the friendly error message. Start MySQL again.

## Task 3 — POST and failure tests

- Use the form to create a student. The response should be HTTP `201`; the new record should appear in the list.
- Click **Test missing-name 400**. It deliberately sends `{}` and should display HTTP `400` with `Name is required.`
- For duplicate email, submit a new student using an email already in `students.email`. Expected: HTTP `409` and `That email is already registered.` The endpoint catches SQLSTATE `23000` from the Week 10 unique constraint.
- To see why PHP warnings corrupt JSON, temporarily add this line immediately after `require __DIR__ . '/bootstrap.php';` in `api/students.php`:

  ```php
  trigger_error('Temporary warning test', E_USER_WARNING);
  ```

  Reload the GET endpoint and inspect the response. The warning is logged and converted to a clean JSON `500` error, rather than being printed into the JSON body. Remove the temporary line afterwards and reload; the endpoint should return to a valid JSON response. `bootstrap.php` keeps `display_errors` off and logs server details instead of exposing them.

## Useful direct checks (PowerShell)

```powershell
# GET all
curl.exe -i http://localhost/week12/api/students.php

# GET one (replace 1 with a real id)
curl.exe -i "http://localhost/week12/api/student.php?id=1"

# Missing name: expected 400
curl.exe -i -X POST http://localhost/week12/api/students.php -H "Content-Type: application/json" -d "{}"

# Create: change email to one not already used; expected 201
curl.exe -i -X POST http://localhost/week12/api/students.php -H "Content-Type: application/json" -d '{"name":"API Test Student","email":"api-test@example.test","year_level":1}'
```

## Why prepared statements still matter

An API endpoint is a public HTTP entry point, not a private function called only by this page. Anyone able to reach the URL can send their own request with different JSON. Prepared statements keep user-supplied values separate from SQL, so a crafted name or email cannot become part of the SQL command. The browser's CORS rules do not authenticate callers and do not protect the database.

## Files

- `api/bootstrap.php` — JSON response setup, safe error handling, and the shared PDO connection.
- `api/students.php` — GET all students and POST a new student.
- `api/student.php` — GET one student by ID.
- `app.html` — fetch-based interface, safe text rendering, loading/error states, and test for missing-name validation.
- `config.example.php` — safe template; copy to the ignored `config.php` and set your own credentials.

Do not upload your real `config.php` or database password to GitHub.

## Discussion answer

See `DISCUSSION.md` for a concise class-ready explanation: CORS is not API authentication, browser JavaScript is visible and can be bypassed, and server-side validation plus prepared statements are required for every request.

## Completion checklist

- [x] GET all students returns a JSON array.
- [x] GET one student returns JSON; a missing ID returns a JSON `404`.
- [x] Responses set `Content-Type: application/json; charset=utf-8`.
- [x] Frontend checks `response.ok`, shows loading and friendly error states, and renders values with `textContent`.
- [x] POST validates input, uses a PDO prepared statement, and returns `201` with the inserted row.
- [x] Missing name returns `400`; duplicate email / SQLSTATE `23000` returns `409` with JSON.
- [x] API warning/exception details are logged, not printed into the JSON response.
- [x] Discussion questions are answered in `DISCUSSION.md`.

**Testing note:** PHP syntax checks were run on all three PHP files. Live database behavior, browser Network-panel evidence, the XSS text display, and the MySQL-stop test must be verified on your own XAMPP installation because this workspace does not contain your running `wst_school` database.
