# Week 12 - test commands and record sheet

Replace KEY with your key. On Windows use curl.exe in cmd/PowerShell (PowerShell: `curl.exe`, and use "double quotes" with \" inside).
Base: http://localhost/week12/api

## LESSON 1 (set $GUARD_ENABLED = false in api/guard.php while doing these)

### Task 1 - read API
| Request | Expected | Status I got | Content-Type | Notes |
|---|---|---|---|---|
| GET /students.php | 200, JSON object with data[] | <<< >>> | application/json | |
| GET /student.php?id=1 | 200, one student | <<< >>> | application/json | |
| GET /student.php?id=99999 | 404 `{"error":"Student not found."}` (JSON, not HTML) | <<< >>> | application/json | |
Paste the raw JSON for id=1 and the 404 body: <<< >>>

### Task 2 - consume it
- Insert in phpMyAdmin: `INSERT INTO students (name,email,year_level) VALUES ('<b>Test</b>','bold@example.test',1);`
- app.html shows `<b>Test</b>` as literal text, not bold: <<< yes/no, screenshot >>>
- Stop MySQL in XAMPP, reload: page shows "Can't reach the server..." or "Database unavailable." (not a broken page): <<< >>>
  (With MySQL stopped the API sends a JSON 500 - that goes through the `!res.ok` branch.)

### Task 3 - write endpoint + breaking it
```
curl.exe -i -X POST http://localhost/week12/api/students.php -H "Content-Type: application/json" -d "{\"name\":\"Ana\",\"email\":\"ana@example.test\"}"
```
-> 201 + record: <<< >>>
(a) no name:    `-d "{\"email\":\"x@example.test\"}"` -> 400 JSON: <<< >>>
(b) duplicate email: send the Ana request again -> 409 JSON "already registered" (caught PDO error 1062 / SQLSTATE 23000): <<< >>>
(c) JSON broken by a Warning: in api/students.php temporarily add `echo $undefinedVariable;` after the require lines AND
    temporarily set `ini_set('display_errors','1');` at the top of bootstrap.php. Open GET /students.php: the body now starts with
    "Warning: Undefined variable..." so `res.json()` fails (SyntaxError). Fix = remove the echo and keep display_errors off,
    errors go to the log (bootstrap.php already does this).  Observed: <<< >>>
Why prepared statements when "only my JS calls it": anyone can send the endpoint any bytes (curl, scripts, a stranger).
Browser-side checks and my front end's good manners do not bind them; only the server's own binding/validation does. A name like
`x'); DROP TABLE students;--` must be just data.

## LESSON 2 (set $GUARD_ENABLED = true)

### Task 1 - lock the door
```
curl.exe -i http://localhost/week12/api/students.php
curl.exe -i http://localhost/week12/api/students.php -H "Authorization: Bearer 0000000000000000000000000000000000000000000000000000000000000000"
curl.exe -i http://localhost/week12/api/students.php -H "Authorization: Bearer KEY"
```
no header -> <<< 401 >>>   wrong key -> <<< 401 >>>   right key -> <<< 200 + data >>>
401 body is only `{"error":"Unauthorized"}` - no student records: <<< confirmed >>>

### Task 2 - paging
- `?page=1&per_page=10` vs `?page=2&per_page=10`: different ids, no repeats: <<< >>>
- totals correct (`total`, `total_pages`): <<< >>>
- `?per_page=999999` -> `per_page` in response is 100: <<< >>>
- Remove ORDER BY (temporarily) and compare pages: <<< could you see a repeat/skip? Without ORDER BY the order is not guaranteed by SQL.
  It usually looks fine on a small table, which is exactly why it is dangerous. Put ORDER BY back. >>>

### Task 3 - live page
- Open live.html, paste key, Start. In phpMyAdmin: `INSERT INTO messages (body) VALUES ('hello from phpMyAdmin');`
- Appears within 5 s without reload: <<< >>>
- Network panel: one small request per tick (`messages.php?since=N`), small response: <<< >>>
- Switch tabs: requests stop; come back: they resume: <<< >>>
- Stop MySQL: red "Connection problem" message; start MySQL: it recovers by itself: <<< >>>

## Discussions
**L1 - what actually protects a public API?** CORS only stops OTHER WEB PAGES from reading responses in a browser. curl, scripts and
servers ignore it. Real protection is on the server: authentication (who are you), authorisation (what may you do), input validation,
prepared statements, rate limiting, HTTPS, and not returning more than needed. "Only my JavaScript calls it" is dangerous because
anyone can read the JS, copy the request and replay it with any input they like.

**L2 - key in front-end JS?** Anyone can see it with Ctrl+U/DevTools, so the key only identifies "someone who loaded the page", it is not a
secret. What the key bought: it stops casual, unauthenticated scraping and lets me revoke one key and rate-limit per key.
For a public page to call a protected API safely, the secret must live on the SERVER: user logs in (session cookie, Week 16), the
server-side code calls the API or checks the session, and per-user permissions + rate limits apply. Never ship a powerful key to the browser.
