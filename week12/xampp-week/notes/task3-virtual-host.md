# Task 3 - A real virtual host (Challenge)
1. Notepad as Administrator -> C:\Windows\System32\drivers\etc\hosts
   Add:  127.0.0.1 carinderia.test
2. In httpd.conf make sure "Include conf/extra/httpd-vhosts.conf" is NOT commented out.
3. Use configs/httpd-vhosts.sample.conf in httpd-vhosts.conf. Keep the localhost
   vhost first: the first vhost becomes the default.
4. Restart Apache, open http://carinderia.test
5. Put configs/htaccess-no-indexes.txt contents in a .htaccess in a folder with no
   index page. If it has no effect, AllowOverride is not permitting it.
Why -Indexes is security: a listing hands visitors a map of your files, including
forgotten backups, .sql dumps and config files, so they need not guess names.
