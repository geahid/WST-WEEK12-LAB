# Week 12 · Lesson 1 — Discussion

## What protects data behind an API?

The server must enforce the rules. A caller can send an HTTP request without using my page, so the endpoint must validate every value, use prepared statements, handle database constraints, and return only the data the caller is allowed to receive. For a real application, it also needs authentication and authorization, rate limits where appropriate, HTTPS, and careful logging. Lesson 2 adds an API key exercise, but a key placed in browser JavaScript is visible to every visitor and is not a safe secret for a public frontend.

## Why is “only my JavaScript calls it” dangerous?

JavaScript in the browser is not a security boundary. Anyone can open DevTools, copy the endpoint URL, and send a request with curl, Postman, or their own script. CORS controls whether another web page can read a response in a browser; it does not stop direct HTTP requests or prove who the caller is. Therefore, the PHP endpoint must treat all incoming data as untrusted.

## Why prepared statements if only the page calls it?

Because the server receives values from the HTTP request, not from a trusted copy of the JavaScript. A caller can replace the request body with SQL-looking text. Prepared statements keep those values separate from SQL syntax, so the database treats them as data. They also make the insert consistent and protect against SQL injection.
