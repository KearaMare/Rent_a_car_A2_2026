@echo off
REM ========================================
REM Script de migration de la base de données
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
REM Migration de la base de données
echo ========================================
echo.

REM Lancer les migrations
echo [1/2] Lancement des migrations de base de donnees...
call php artisan migrate:fresh --seed --force
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ========================================
    echo ERREUR : Les migrations ont echoue !
    echo ========================================
    echo.
    echo Essayez de verifier votre configuration .env
    echo Assurez-vous que les informations de connexion a la base de donnees sont correctes
    echo.
    pause
    exit /b 1
)

echo OK : Migrations terminee avec succes !
echo.

REM Lancer les seeders si necessaire
echo [2/2] Seeders de donnees initiales...
call php artisan db:seed
if %ERRORLEVEL% NEQ 0 (
    echo WARNING : Les seeders n'ont pas pu etre executes (ce n'est pas critique)
)
echo.

echo ========================================
REM Migration terminee !
echo ========================================
echo.
echo Votre base de donnees est maintenant configuree.
echo.
echo Prochaines etapes :
echo 1. Lancez le serveur : php artisan serve --host=127.0.0.1 --port=8000
echo 2. Ou accedez a : http://127.0.0.1:8000
echo.
pause
