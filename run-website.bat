@echo off
setlocal
cd /d "%~dp0"

for %%I in ("%~dp0..\..") do set "LARAGON_ROOT=%%~fI"

set "PHP_DIR="
for /d %%D in ("%LARAGON_ROOT%\bin\php\php-*") do (
    if exist "%%D\php.exe" set "PHP_DIR=%%D"
)

set "NODE_DIR="
for /d %%D in ("%LARAGON_ROOT%\bin\nodejs\node-*") do (
    if exist "%%D\npm.cmd" set "NODE_DIR=%%D"
)

if not defined PHP_DIR (
    echo Could not find PHP in "%LARAGON_ROOT%\bin\php".
    pause
    exit /b 1
)

if not defined NODE_DIR (
    echo Could not find Node.js in "%LARAGON_ROOT%\bin\nodejs".
    pause
    exit /b 1
)

if not exist "%~dp0node_modules\concurrently\dist\bin\index.js" (
    echo Frontend dependencies are missing. Run npm install first.
    pause
    exit /b 1
)

if not exist "%~dp0vendor\autoload.php" (
    echo Laravel dependencies are missing. Run composer install first.
    pause
    exit /b 1
)

if not exist "%~dp0.env" (
    echo The .env file is missing. Configure the application first.
    pause
    exit /b 1
)

set "PATH=%PHP_DIR%;%NODE_DIR%;%PATH%"

findstr /r "^REVERB_APP_KEY=." "%~dp0.env" >nul
if errorlevel 1 goto configure_reverb
findstr /x "BROADCAST_CONNECTION=reverb" "%~dp0.env" >nul
if errorlevel 1 goto configure_reverb
goto reverb_configured

:configure_reverb
echo Configuring Laravel Reverb for real-time chat. Please wait...
set "BROADCAST_CONNECTION=log"
call php artisan reverb:install --no-interaction
set "REVERB_INSTALL_EXIT_CODE=%ERRORLEVEL%"
set "BROADCAST_CONNECTION="
if not "%REVERB_INSTALL_EXIT_CODE%"=="0" (
    echo Reverb setup failed. Check the errors above.
    pause
    exit /b 1
)

:reverb_configured
echo Building website CSS and JavaScript. Please wait...
call npm.cmd run build
if errorlevel 1 (
    echo Frontend build failed. Check the errors above.
    pause
    exit /b 1
)

rem Use built assets so the website also works without a Vite dev server.
if exist "%~dp0public\hot" del /q "%~dp0public\hot"
if exist "%~dp0public\hot" (
    echo Could not remove public\hot. Close the Vite dev server and try again.
    pause
    exit /b 1
)

curl.exe --fail --silent --output NUL --max-time 5 http://127.0.0.1:8000
if not errorlevel 1 goto check_reverb

start "Laravel website - close this window to stop" /D "%~dp0" "%ComSpec%" /d /k node node_modules/concurrently/dist/bin/index.js --kill-others --names=server,queue,reverb,scheduler "php artisan serve --host=127.0.0.1 --port=8000 --tries=1 --no-interaction" "php artisan queue:listen --tries=1 --timeout=0 --no-interaction" "php artisan reverb:start --host=127.0.0.1 --port=8080 --no-interaction" "php artisan schedule:work --no-interaction"

set /a WAIT_COUNT=0
:wait_for_server
curl.exe --fail --silent --output NUL --max-time 2 http://127.0.0.1:8000
if not errorlevel 1 goto website_ready

set /a WAIT_COUNT+=1
if %WAIT_COUNT% geq 30 goto server_timeout
powershell.exe -NoLogo -NoProfile -NonInteractive -Command "Start-Sleep -Seconds 1"
goto wait_for_server

:server_timeout
echo Could not reach http://127.0.0.1:8000 within 30 seconds.
echo Check the Laravel development server window for errors.
pause
exit /b 1

:check_reverb
powershell.exe -NoLogo -NoProfile -NonInteractive -Command "if (Test-NetConnection -ComputerName '127.0.0.1' -Port 8080 -InformationLevel Quiet) { exit 0 } else { exit 1 }"
if not errorlevel 1 goto website_ready

start "Laravel Reverb - close this window to stop" /D "%~dp0" "%ComSpec%" /d /k php artisan reverb:start --host=127.0.0.1 --port=8080 --no-interaction
goto website_ready

:website_ready
start "" http://127.0.0.1:8000
echo Website opened at http://127.0.0.1:8000
exit /b 0
