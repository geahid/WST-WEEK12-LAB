$files = @(
  "C:\xampp\apache\conf\httpd.conf",
  "C:\xampp\apache\conf\extra\httpd-vhosts.conf",
  "C:\xampp\php\php.ini"
)
foreach ($f in $files) { Copy-Item $f "$f.bak" -Force; Write-Host "Backed up $f" }
