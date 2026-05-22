@echo off
REM ========================================
REM Script de build des assets frontend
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
REM Build des assets frontend (Vite)
echo ========================================
echo.

REM Verifier que node est installe
echo [1/3] Verification de Node.js...
where node >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR : Node.js n'est pas installe !
    echo Veuillez installer Node.js depuis https://nodejs.org/
    pause
    exit /b 1
)
echo OK : Node.js installe
echo.

REM Installer les dependances si necessaire
echo [2/3] Installation des dependances Node.js...
call npm install --no-audit
if %ERRORLEVEL% NEQ 0 (
    echo WARNING : Echec de npm install
    pause
    exit /b 1
)
echo OK : Dependance Node.js installees
echo.

REM Lancer le build
echo [3/3] Build des assets...
call npm run build
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ========================================
    echo ERREUR : Le build a echoue !
    echo ========================================
    echo.
    pause
    exit /b 1
)
echo OK : Assets build avec succes
echo.

REM Optimiser les assets (optionnel)
set /p OPTIMIZE "Optimiser les assets ? (O/N) : "
if /i "%OPTIMIZE%"=="O" (
    echo.
    echo Optimisation des assets...
    call npm run optimize
)

echo.
echo ========================================
REM Build terminee !
echo ========================================
echo.
echo Vos assets frontend sont optimises et ready pour la production.
echo.
pause
