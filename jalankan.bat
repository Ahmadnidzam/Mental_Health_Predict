@echo off
setlocal
rem Setup + jalankan aplikasi di Windows (XAMPP). Aman dijalankan berulang:
rem yang sudah terpasang (Composer, vendor, library Python, database, model) dipakai, tidak dipasang ulang.
cd /d "%~dp0"
title Knowledge-Sharing Classification

echo === 1/7 Cek PHP ===
set "PHP=php"
where php >nul 2>nul || set "PHP=C:\xampp\php\php.exe"
"%PHP%" -v >nul 2>nul || (echo PHP tidak ditemukan. Install XAMPP ^(PHP 8.2+^) di C:\xampp. & goto :fail)

echo === 2/7 Dependency PHP (composer) ===
if exist vendor\autoload.php (echo Folder vendor sudah ada, dilewati. & goto :python)
rem XAMPP mematikan ekstensi zip secara default; aktifkan sementara untuk Composer (php.ini tidak diubah).
set "ZIP="
"%PHP%" -m | findstr /i /x "zip" >nul || set "ZIP=-d extension=zip"
set "PHAR=%ProgramData%\ComposerSetup\bin\composer.phar"
if exist "%PHAR%" goto :composer_install
set "PHAR=composer.phar"
if exist "%PHAR%" goto :composer_install
where composer >nul 2>nul && (call composer install --no-interaction || goto :fail) && goto :python
echo Composer belum ada, mengunduh composer.phar ke folder proyek...
"%PHP%" -r "copy('https://getcomposer.org/installer','composer-setup.php');" || goto :fail
"%PHP%" composer-setup.php --quiet || goto :fail
del composer-setup.php
:composer_install
"%PHP%" %ZIP% "%PHAR%" install --no-interaction || goto :fail

:python
echo === 3/7 Python + library ML ===
if exist .venv\Scripts\python.exe (set "PYV=%CD%\.venv\Scripts\python.exe" & goto :env)
set "PY="
for /f "delims=" %%i in ('py -3 -c "import sys;print(sys.executable)" 2^>nul') do set "PY=%%i"
if not defined PY for /f "delims=" %%i in ('python -c "import sys;print(sys.executable)" 2^>nul') do set "PY=%%i"
if not defined PY (echo Python tidak ditemukan. Install Python 3.10+ dari python.org, centang "Add to PATH". & goto :fail)
"%PY%" -c "import sys;sys.exit(sys.version_info<(3,10))" || (echo Butuh Python 3.10+, ditemukan: %PY% & goto :fail)
rem shortcut: batas versi disalin dari storage\models\requirements.txt, ubah keduanya bila requirements berubah.
"%PY%" -c "from importlib.metadata import version as v;t=lambda p:tuple(int(x) for x in v(p).split('.')[:2]);import sys;sys.exit(not((1,3)<=t('scikit-learn')<(2,0) and (2,0)<=t('pandas')<(3,0) and (1,24)<=t('numpy')<(3,0) and (2,0)<=t('xgboost')<(4,0)))" 2>nul && (set "PYV=%PY%" & echo Library ML sudah terpasang di %PY%, tidak install ulang. & goto :env)
echo Library ML belum lengkap, dipasang ke folder .venv (Python sistem tidak diubah)...
"%PY%" -m venv .venv || goto :fail
.venv\Scripts\python.exe -m pip install --upgrade pip
.venv\Scripts\python.exe -m pip install -r storage\models\requirements.txt || goto :fail
set "PYV=%CD%\.venv\Scripts\python.exe"

:env
echo === 4/7 File .env ===
if not exist .env copy .env.example .env >nul
findstr /b /c:"APP_KEY=base64:" .env >nul || "%PHP%" artisan key:generate --force
set "PYV=%PYV:\=/%"
"%PHP%" -r "$f='.env'; file_put_contents($f, preg_replace('/^PYTHON_PATH=.*$/m', 'PYTHON_PATH='.chr(34).$argv[1].chr(34), file_get_contents($f)));" "%PYV%"

echo === 5/7 Database MySQL ===
"%PHP%" -r "$e=file_get_contents('.env'); $g=function($k)use($e){return preg_match('/^'.$k.'=(.*)$/m',$e,$m)?trim($m[1],chr(34).chr(39).chr(13).' '):'';}; try{(new PDO('mysql:host='.$g('DB_HOST').';port='.$g('DB_PORT'),$g('DB_USERNAME'),$g('DB_PASSWORD')))->exec('CREATE DATABASE IF NOT EXISTS `'.$g('DB_DATABASE').'`');}catch(Exception $x){fwrite(STDERR,$x->getMessage().PHP_EOL);exit(1);}" || (echo Gagal konek MySQL. Buka XAMPP Control Panel lalu Start MySQL, kemudian jalankan ulang. & goto :fail)
"%PHP%" artisan config:clear >nul
"%PHP%" artisan migrate --force || goto :fail
"%PHP%" artisan db:seed --force || goto :fail

echo === 6/7 Model ML (pertama kali melatih sekitar 2 menit; bila sudah ada, dilewati) ===
"%PHP%" artisan models:seed-base

if /i "%~1"=="--setup-only" exit /b 0

echo === 7/7 Menjalankan aplikasi ===
start "Queue worker (retrain) - jangan ditutup" "%PHP%" artisan queue:work
start "" http://127.0.0.1:8000
echo Aplikasi: http://127.0.0.1:8000   (tutup jendela ini untuk berhenti)
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
exit /b 0

:fail
echo.
echo SETUP GAGAL. Baca pesan error di atas.
pause
exit /b 1
