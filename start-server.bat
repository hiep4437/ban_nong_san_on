@echo off
net session >nul 2>&1
if errorlevel 1 (
	echo Vui long chay script bang quyen Administrator.
	pause
	exit /b 1
)
title Nong San Xanh - PHP + Oracle (FREEPDB1)
cd /d "%~dp0"
echo Chon ho so dang su dung:
echo 1. Hiep (PHP XAMPP)
echo 2. Giang (PHP Laragon)
choice /c 12 /n /m "Lua chon (1/2): "
if errorlevel 2 (
	set "PHP_EXE=D:\Program\x64\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe"
) else (
	set "PHP_EXE=D:\xampp\php\php.exe"
)
if not exist "%PHP_EXE%" (
	echo Khong tim thay PHP: "%PHP_EXE%"
	pause
	exit /b 1
)
echo Dang khoi dong may chu PHP tai http://127.0.0.1:8000 ...
echo Nhan Ctrl+C de dung.
"%PHP_EXE%" -d extension=pdo_odbc -S 127.0.0.1:8000
pause
