# Task 2 - Trigger and diagnose errors (Core)
(a) Folder with no index
- XAMPP htdocs allows listings by default, so you will likely see a listing.
- For a 403: put "Options -Indexes" in a .htaccess in that folder (see configs/).
- error.log shows "Cannot serve directory".

(b) PHP 500
- XAMPP ships with display_errors=On, so errors may print with a 200.
- To mimic production: in php.ini set display_errors=Off, restart Apache.
- Break a line (e.g. remove a semicolon). Expect a blank page or 500.
- Find file + line in C:\xampp\php\logs\php_error_log (often also apache\logs\error.log).
- Why production shows nothing: messages leak paths, code structure and DB details,
  so they go to a log instead of the visitor.
- Remember to set display_errors back to On afterwards.

(c) Renamed CSS
- Rename the file. Network panel shows it red with a 404; access.log has the line.
