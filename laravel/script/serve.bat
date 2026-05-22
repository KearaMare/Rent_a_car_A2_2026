@echo off
REM ========================================
REM Script de lancement du serveur de developpement
REM ========================================

REM Changer dans le dossier racine du projet
cd ".." >nul 2>&1

REM Verifier qu'on est bien dans le bon dossier
dir composer.json >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR : Fichier composer.json non trouve !
    echo Veuillez executer ce script depuis le dossier racine du projet
    pause
    exit /b 1
)

echo ========================================
REM Lancement du serveur de developpement
echo ========================================
echo.

REM Lancer Vite/npm en arrière-plan dans une nouvelle fenêtre
echo [1/2] Lancement de npm run dev...
start "Vite Dev Server" cmd /k "npm run dev"
timeout /t 2 /nobreak >nul

REM Lancer le serveur PHP dans la fenêtre actuelle
echo [2/2] Lancement du serveur PHP...
echo.
echo ========================================
echo Serveur de developpement lance !
echo ========================================
echo.
echo URL du projet : http://127.0.0.1:8000
echo.
echo Fenetre "Vite Dev Server" : compilation assets en cours...
echo.
echo Appuyez sur Ctrl+C dans CETTE fenetre pour arreter le serveur PHP
echo (Pensez a fermer aussi la fenetre Vite pour tout arreter)
echo.
call php artisan serve --host=127.0.0.1 --port=8000
