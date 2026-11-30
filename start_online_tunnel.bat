@echo off
title EDUfisika LMS - Online Cloudflare Tunnel
color 0B
cls
echo =====================================================================
echo           EDUFISIKA LMS - AKSES ONLINE JARAK JAUH UNTUK TEMAN
echo =====================================================================
echo.
echo Sedang menghubungkan LMS lokal ke internet (Cloudflare Tunnel)...
echo.
echo PENTING:
echo 1. Pastikan server Laravel sedang berjalan di port 8080
echo 2. Cari baris yang bertuliskan:
echo    "https://xxxx-xxxx.trycloudflare.com"
echo 3. Salin link https tersebut dan kirimkan ke WhatsApp teman Anda!
echo.
echo =====================================================================
echo.

"C:\Program Files (x86)\cloudflared\cloudflared.exe" tunnel --url http://127.0.0.1:8080

pause
