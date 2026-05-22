@echo off
REM ========================================
REM Script de sauvegarde du projet
REM ========================================

setlocal enabledelayedexpansion

echo ========================================
REM Sauvegarde du projet Laravel
echo ========================================
echo.

REM Parametres de sauvegarde
set "BACKUP_DIR=..\..\..\backups"
set "PROJECT_NAME=EdneSchool-RentACar-laravel"
set "DATE=%date:~-4%%date:~3,2%%date:~0,2%"

REM Créer le dossier de sauvegarde s'il n'existe pas
if not exist "%BACKUP_DIR%" mkdir "%BACKUP_DIR%"

REM Nom du fichier de sauvegarde
set "BACKUP_FILE=%BACKUP_DIR%\%PROJECT_NAME%_%DATE%.zip"

echo [1/3] Creation du dossier de sauvegarde...
echo Dossier : %BACKUP_DIR%
echo.

REM Lancer la sauvegarde (exclure les fichiers inutiles)
echo [2/3] Sauvegarde du projet...
echo Fichiers exclus :
echo   - .env (secrets)
echo   - vendor/ (dependances)
echo   - node_modules/ (dependances npm)
echo   - storage/ (donnees dynamiques)
echo   - .git (version control)
echo.

REM Utiliser tar pour compresser (plus rapide que zip)
powershell -Command "Compress-Archive -Path '%cd%' -DestinationPath '%BACKUP_FILE%' -Exclude '.env,*.env,*.key,vendor,*.lock,node_modules,storage,*.git,*.md' -Force"

if %ERRORLEVEL% EQU 0 (
    echo OK : Sauvegarde creee avec succes !
    echo Fichier : %BACKUP_FILE%
    echo.
) else (
    echo WARNING : Sauvegarde echouee, essayez avec zip...
    powershell -Command "Compress-Archive -Path '%cd%' -DestinationPath '%BACKUP_FILE%' -Force"
    if %ERRORLEVEL% EQU 0 (
        echo OK : Sauvegarde creee avec zip !
        echo Fichier : %BACKUP_FILE%
        echo.
    ) else (
        echo ERROR : Echec de la sauvegarde
        echo.
    )
)

REM Afficher la taille du fichier de sauvegarde
if exist "%BACKUP_FILE%" (
    for %%F in ("%BACKUP_FILE%") do (
        echo Taille : %%~zF octets
    )
)

echo.
echo ========================================
REM Sauvegarde terminee !
echo ========================================
echo.
pause
