@echo off
:: ===========================================================
:: SCRIPT DE RESPALDO AUTOMATIZADO — UTEDE ASCEND
:: ===========================================================
:: Autor: Sistema UTEDE Ascend
:: Fecha: %date% %time%
:: Descripción: Realiza copia completa de la base de datos MySQL
:: y la guarda con nombre versionado (fecha actual)
:: ===========================================================

set FECHA=%date:~-4%%date:~3,2%%date:~0,2%
set HORA=%time:~0,2%%time:~3,2%
set BACKUP_DIR=C:\xampp\htdocs\UTEDE_ASCEND\backups
set DB_NAME=utede_ascend
set DB_USER=root
set DB_PASS=
set FILE_NAME=%BACKUP_DIR%\backup_%DB_NAME%_%FECHA%_%HORA%.sql

echo Creando respaldo completo de %DB_NAME%...
"C:\xampp\mysql\bin\mysqldump.exe" -u %DB_USER% %DB_NAME% > "%FILE_NAME%"

echo Respaldo completado: %FILE_NAME%

:: Comprimir el respaldo
"C:\Program Files\WinRAR\WinRAR.exe" a "%FILE_NAME%.zip" "%FILE_NAME%"

:: Eliminar el archivo .sql después de comprimir
del "%FILE_NAME%"

echo Respaldo comprimido correctamente.
pause
