@echo off
:: Run this file as Administrator once to enable pharmacy.test in the browser.
set HOSTS=%SystemRoot%\System32\drivers\etc\hosts
findstr /C:"pharmacy.test" "%HOSTS%" >nul 2>&1
if %errorlevel%==0 (
    echo pharmacy.test is already in hosts.
) else (
    echo 127.0.0.1      pharmacy.test         #laragon magic!>>"%HOSTS%"
    echo Added pharmacy.test to hosts file.
)
pause