@echo off
setlocal
cd /d "%~dp0"
title Student Part-Time Job Platform
set "PHP=php"
where php >nul 2>nul
if errorlevel 1 set "PHP=C:\xampp\php\php.exe"
echo Server berjalan di http://127.0.0.1:8000  -  tutup jendela ini untuk berhenti.
start "" /min cmd /c "timeout /t 4 /nobreak >nul & start http://127.0.0.1:8000"
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
echo.
echo [X] Server berhenti. Baca pesan di atas (mis. port 8000 sudah dipakai).
pause
