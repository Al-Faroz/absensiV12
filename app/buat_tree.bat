@echo off
title Tree Generator V-9
echo Sedang memproses struktur folder dan file...
echo =========================================== > struktur_project.txt
echo STRUKTUR PROJECT - %date% %time% >> struktur_project.txt
echo =========================================== >> struktur_project.txt
echo. >> struktur_project.txt

:: Perintah Tree /F untuk menyertakan file, /A untuk garis standar (ascii)
tree /f /a >> struktur_project.txt

echo.
echo BERHASIL! Cek file: struktur_project.txt
echo ===========================================
pause