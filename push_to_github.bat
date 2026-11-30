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
"%~dp0.git_bin\cmd\git.exe" commit -m "feat: complete EDUfisika LMS platform - all modules, AI studio, virtual lab, item analysis, live sessions, and modern dialogs"
"%~dp0.git_bin\cmd\git.exe" branch -M main
"%~dp0.git_bin\cmd\git.exe" push -u origin main

echo.
if %ERRORLEVEL% EQU 0 (
    color 0A
    echo =====================================================================
    echo   BERHASIL! Seluruh proyek EDUfisika telah terunggah ke GitHub!
    echo   Lihat repositori Anda di:
    echo   https://github.com/resturamadhan1200-debug/edufisika-lms
    echo =====================================================================
) else (
    color 0C
    echo =====================================================================
    echo   Catatan jika push gagal:
    echo   1. Pastikan Anda sudah membuat repositori 'edufisika-lms' di:
    echo      https://github.com/new
    echo      (Pilih Public atau Private, biarkan kosong tanpa README)
    echo   2. Login akun GitHub Anda (resturamadhan1200-debug) jika diminta di browser.
    echo =====================================================================
)

pause
