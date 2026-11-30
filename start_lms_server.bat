@echo off
title EDUfisika LMS - Server Laravel
color 0A
cls
echo =====================================================================
echo                 EDUFISIKA LMS - SERVER LOKAL
echo =====================================================================
echo Menjalankan server Laravel di http://127.0.0.1:8080 ...
echo Jangan tutup jendela ini selama teman sedang mereview!
echo =====================================================================
echo.

php artisan serve --host=0.0.0.0 --port=8080

pause
