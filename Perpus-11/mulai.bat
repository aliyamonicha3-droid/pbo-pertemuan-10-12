@echo off
setlocal
cd /d "%~dp0"
where php >nul 2>nul
if errorlevel 1 (
 echo Buka Terminal Laragon lalu jalankan mulai.bat dari folder ini.
 pause
 exit /b 1
)
set "PERPUS_DEMO=0"
if /I "%~1"=="demo" set "PERPUS_DEMO=1"
php siapkan.php
if errorlevel 1 goto gagal
php tests/cek.php
if errorlevel 1 goto gagal
echo Buka http://127.0.0.1:8011/ di browser. Tekan Ctrl+C untuk berhenti.
php -d "session.save_path=%TEMP%" -S 127.0.0.1:8011
exit /b
:gagal
echo Periksa pesan di atas. Panduan ada dalam README.md.
pause
exit /b 1
