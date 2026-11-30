# Back up before you edit
Copy these first (or run scripts/backup-configs.ps1):
- C:\xampp\apache\conf\httpd.conf -> httpd.conf.bak
- C:\xampp\apache\conf\extra\httpd-vhosts.conf -> httpd-vhosts.conf.bak
- C:\xampp\php\php.ini -> php.ini.bak
If Apache won't start: restore the .bak, or run
  C:\xampp\apache\bin\httpd.exe -t
to find the syntax error.
