# Run in one window for access log; open another for the error log
Get-Content C:\xampp\apache\logs\access.log -Tail 20 -Wait
# Error log: Get-Content C:\xampp\apache\logs\error.log -Tail 20 -Wait
