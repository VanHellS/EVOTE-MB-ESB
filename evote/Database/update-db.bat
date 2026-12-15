@echo off
setlocal

set "DB_HOST=localhost"
set "DB_USER=root"
set "DB_PASS="
set "DB_NAME=evote"
set "OUT_DIR=C:\laragon\www\evote\Database"
set "OUT_FILE=%OUT_DIR%\evote.sql"
set "TMP_FILE=%TEMP%\evote_raw_dump.sql"

if not exist "%OUT_DIR%" (
    mkdir "%OUT_DIR%"
)

set "MYSQLDUMP_EXE="
for /f "delims=" %%i in ('where mysqldump 2^>nul') do (
    set "MYSQLDUMP_EXE=%%i"
    goto :found_dump
)

for /d %%d in ("C:\laragon\bin\mysql\mysql-*") do (
    if exist "%%d\bin\mysqldump.exe" (
        set "MYSQLDUMP_EXE=%%d\bin\mysqldump.exe"
        goto :found_dump
    )
)

:found_dump
if "%MYSQLDUMP_EXE%"=="" (
    echo [ERROR] mysqldump.exe tidak ditemukan. Pastikan MySQL di Laragon terpasang.
    pause
    exit /b 1
)

echo Mengekspor database '%DB_NAME%'...
if "%DB_PASS%"=="" (
    "%MYSQLDUMP_EXE%" -h %DB_HOST% -u %DB_USER% --routines --triggers --single-transaction "%DB_NAME%" > "%TMP_FILE%"
) else (
    "%MYSQLDUMP_EXE%" -h %DB_HOST% -u %DB_USER% -p"%DB_PASS%" --routines --triggers --single-transaction "%DB_NAME%" > "%TMP_FILE%"
)

if errorlevel 1 (
    if exist "%TMP_FILE%" del "%TMP_FILE%" >nul 2>&1
    echo [ERROR] Gagal mengekspor database.
    pause
    exit /b 1
)

(
    echo CREATE DATABASE IF NOT EXISTS `%DB_NAME%` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    echo USE `%DB_NAME%`;
    echo.
    type "%TMP_FILE%"
) > "%OUT_FILE%"

if exist "%TMP_FILE%" del "%TMP_FILE%" >nul 2>&1

echo [SUKSES] File berhasil di-overwrite ke: %OUT_FILE%
pause
endlocal