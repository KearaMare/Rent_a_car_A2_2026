@echo off
REM ========================================
REM Script de nettoyage du cache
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
REM Nettoyage du cache Laravel
echo ========================================
echo.

REM Nettoyer le cache de configuration
echo [1/4] Nettoyage du cache de configuration...
call php artisan config:clear
echo OK

REM Nettoyer le cache de routes
echo [2/4] Nettoyage du cache de routes...
call php artisan route:clear
echo OK

REM Nettoyer le cache des views
echo [3/4] Nettoyage du cache des views...
call php artisan view:clear
echo OK

REM Nettoyer le cache de l'optimisation
echo [4/4] Nettoyage du cache d'optimisation...
call php artisan optimize:clear
echo OK

echo.
echo ========================================
REM Cache nettoye !
echo ========================================
echo.
echo Cache de configuration : Nettoye
echo Cache de routes : Nettoye
echo Cache des views : Nettoye
echo Cache d'optimisation : Nettoye
echo.
pause
