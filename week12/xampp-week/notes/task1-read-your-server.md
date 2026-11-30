# Task 1 - Read your own server (Core)
1. Open a page from an earlier week. F12 -> Network, tick "Disable cache", reload.
2. Click the main document and two assets. Record status, Content-Type, size
   (Headers tab; size is in the Size column).
3. Access log: C:\xampp\apache\logs\access.log
   Live view: scripts/tail-logs.ps1
   Line format: IP - - [time] "GET /path HTTP/1.1" status bytes
   Note: log bytes = body only; DevTools may show transfer size incl. headers/compression.
4. Visit /nope.html -> 404 in the browser and a 404 line in access.log.
   error.log also says "File does not exist".
Success: a three-request table + the same requests found in the log by hand.
