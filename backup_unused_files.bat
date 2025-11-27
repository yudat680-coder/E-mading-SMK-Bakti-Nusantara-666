@echo off
echo ========================================
echo BACKUP FILE TIDAK TERPAKAI
echo ========================================
echo.
echo Script ini akan memindahkan file yang tidak terpakai ke folder backup
echo.
pause

cd /d "%~dp0"
php backup_unused_files.php

echo.
echo ========================================
echo SELESAI
echo ========================================
pause
