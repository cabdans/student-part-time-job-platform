@echo off
setlocal
cd /d "%~dp0"
title Student Part-Time Job Platform - Setup
set "PHP=php"
where php >nul 2>nul
if errorlevel 1 set "PHP=C:\xampp\php\php.exe"
"%PHP%" -v >nul 2>nul
if errorlevel 1 (
  echo [X] PHP tidak ditemukan. Instal XAMPP dengan PHP 8.2+ atau tambahkan folder php ke PATH.
  pause
  exit /b 1
)
if not exist ".env" (
  copy ".env.example" ".env" >nul
  "%PHP%" artisan key:generate --force
)
echo.
echo PERHATIAN: setup akan MENGHAPUS semua data di database "sptjp" lalu mengisi ulang data demo.
choice /M "Lanjutkan"
if errorlevel 2 exit /b 0
echo [1/3] Membuat tabel dan data demo ...
"%PHP%" artisan migrate:fresh --seed --force
if errorlevel 1 (
  echo.
  echo [X] Gagal. Pastikan MySQL di XAMPP sudah Start dan database "sptjp" sudah dibuat.
  echo     Periksa juga DB_USERNAME / DB_PASSWORD di file .env
  pause
  exit /b 1
)
echo [2/3] Membersihkan cache ...
"%PHP%" artisan optimize:clear >nul
echo [3/3] Server berjalan di http://127.0.0.1:8000  -  tutup jendela ini untuk berhenti.
start "" /min cmd /c "timeout /t 4 /nobreak >nul & start http://127.0.0.1:8000"
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
echo.
echo [X] Server berhenti. Baca pesan di atas (mis. port 8000 sudah dipakai).
pause
