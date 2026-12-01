@echo off
title Connect Phone over USB Cable
color 0B
cls
echo ======================================================================
echo           CONNECT ANDROID PHONE VIA USB CABLE
echo ======================================================================
echo.

set ADB_PATH="%LOCALAPPDATA%\Android\Sdk\platform-tools\adb.exe"

if exist %ADB_PATH% (
    echo Forwarding port 8000 through USB cable to your phone...
    %ADB_PATH% reverse tcp:8000 tcp:8000
    echo.
    echo Done! Your phone can now talk directly to the PC server via USB!
) else (
    echo Note: ADB platform-tools not found at default location.
    echo Please make sure your phone is connected to the same Wi-Fi as your PC.
)

echo.
pause
