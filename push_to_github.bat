@echo off
title EDUfisika LMS - Upload ke GitHub
color 0B
cls
echo =====================================================================
echo                EDUFISIKA LMS - UPLOAD KE GITHUB
echo =====================================================================
echo Target Repository:
echo https://github.com/resturamadhan1200-debug/edufisika-lms
echo.
echo Sedang menyiapkan commit dan mengunggah (push) seluruh proyek ke branch main...
echo Jika jendela browser/login GitHub muncul, silakan klik 'Sign in with your browser' / 'Authorize'.
echo =====================================================================
echo.

"%~dp0.git_bin\cmd\git.exe" add -A
"%~dp0.git_bin\cmd\git.exe" commit -m "update: sinkronisasi rak modul guru & siswa serta 14 modul fisika lengkap"
"%~dp0.git_bin\cmd\git.exe" push -u origin main

echo.
if %ERRORLEVEL% EQU 0 (
    color 0A
    echo =====================================================================
    echo   BERHASIL! Proyek EDUfisika telah terunggah ke GitHub!
    echo   Buka link: https://github.com/resturamadhan1200-debug/edufisika-lms
    echo =====================================================================
) else (
    color 0C
    echo =====================================================================
    echo   Gagal mengunggah. Pastikan:
    echo   1. Anda sudah membuat repo 'edufisika-lms' di https://github.com/new
    echo   2. Akun GitHub Anda (resturamadhan1200-debug) sudah terverifikasi.
    echo =====================================================================
)

pause
