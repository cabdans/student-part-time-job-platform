@echo off
setlocal
cd /d "%~dp0"
set "PHP=php"
if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"
echo Membuat akun admin KingCahya (pastikan MySQL di XAMPP sudah Start) ...
"%PHP%" artisan sptjp:buat-admin --nama=KingCahya --email=kingcahya@sptjp.test --sandi=password123
echo.
pause
