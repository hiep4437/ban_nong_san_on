@echo off
title Nong San Xanh - PHP + Oracle (FREEPDB1)
cd /d "%~dp0"
echo Dang khoi dong may chu PHP tai http://127.0.0.1:8000 ...
echo Nhan Ctrl+C de dung.
"D:\xampp\php\php.exe" -d extension=pdo_odbc -S 127.0.0.1:8000
pause
