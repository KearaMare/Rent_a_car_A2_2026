@echo off
REM ========================================
REM Script d'execution des tests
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
REM Exécution des tests
echo ========================================
echo.

REM Lancer les tests PHPUnit
echo [1/2] Lancement des tests PHPUnit...
call php artisan test
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ========================================
    echo Tests terminee avec des echecs
    echo ========================================
    echo.
    echo Consultez le rapport de test pour les details
    echo.
    pause
) else (
    echo.
    echo ========================================
    echo Tests terminee avec succes !
    echo ========================================
    echo.
    pause
)
