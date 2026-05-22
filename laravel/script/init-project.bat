@echo off
REM ========================================
REM Script d'initialisation du projet Laravel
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
echo Initialisation du projet Laravel
echo ========================================
echo.

REM Verifier que composer est installe
echo [1/7] Verification de Composer...
where composer >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR : Composer n'est pas installe !
    echo Veuillez installer Composer depuis https://getcomposer.org/download/
    pause
    exit /b 1
)
echo OK : Composer est installe
echo.

REM Installer les dependances PHP
echo [2/7] Supression du dossier vendor et du composer.lock...
rmdir /s /q vendor 2>nul
del composer.lock 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR : Echec de la suppression du dossier vendor ou du fichier composer.lock
    pause
    exit /b 1
)
echo OK : Dependance PHP installees
echo.

REM Installer les dependances PHP
echo [2/7] Installation des dependances PHP (composer install)...
composer install --no-interaction --no-suggest
if %ERRORLEVEL% NEQ 0 (
    echo ERROR : Echec de l'installation des dependances PHP
    pause
    exit /b 1
)
echo OK : Dependance PHP installees
echo.

REM Installer les dependances Node.js
echo [3/7] Installation des dependances Node.js (npm install)...
where node >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo WARNING : Node.js n'est pas installe, sauter npm install
) else (
    call npm install --no-optional --no-audit
    if %ERRORLEVEL% NEQ 0 (
        echo WARNING : Echec de npm install (peut etre ignorable)
    ) else (
        echo OK : Dependance Node.js installees
    )
)
echo.

REM Configurer le lien de stockage
echo [4/7] Creation du lien de stockage...
call php artisan storage:link
if %ERRORLEVEL% NEQ 0 (
    echo WARNING : Echec de creation du lien de stockage
) else (
    echo OK : Lien de stockage cree
)
echo.

REM Generer les cles
echo [5/7] Generation de la clef d'application...
call php artisan key:generate
echo OK : Clef d'application generatee
echo.

REM Configurer les permissions (si sur serveur Linux)
echo [6/7] Configuration des permissions...
if exist storage (
    if exist storage\app\public (
        call rmdir /s /q storage\app\public\sym 2>nul
        call mkdir storage\app\public\sym
        call mklink /J storage\app\public\sym storage\app\public
        echo OK : Permissions configurees
    )
)
echo.

REM Lancer le developpement (optionnel)
set /p DEV_MODE "Lancer le serveur de developpement ? (O/N) : "
if /i "%DEV_MODE%"=="O" (
    echo.
    echo Lancement du serveur de developpement...
    call php artisan serve --host=127.0.0.1 --port=8000
)

echo.
echo ========================================
echo Initialisation terminee avec succes !
echo ========================================
echo.
echo Prochaines etapes :
echo 1. Modifiez le fichier .env avec vos configurations
echo 2. Lancez : php artisan migrate
echo 3. Lancez : npm run dev (pour le developpement frontend)
echo.
pause
