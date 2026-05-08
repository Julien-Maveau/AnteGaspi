@echo off
title Ante Gaspi - Installation

echo.
echo  ============================================
echo   ANTE GASPI - Installation Windows
echo  ============================================
echo.

cd /d "%~dp0"
echo Dossier : %~dp0
echo.

REM -- Verifier le dossier ante-gaspi --
if not exist "ante-gaspi\" (
    echo ERREUR : Le dossier "ante-gaspi\" est introuvable !
    echo.
    echo Votre dossier doit ressembler a ceci :
    echo.
    echo   MonDossier\
    echo   - install.bat       ^<-- ce fichier
    echo   - ante-gaspi\       ^<-- ce dossier extrait du ZIP
    echo.
    echo Contenu actuel de ce dossier :
    dir /b
    echo.
    goto :erreur
)
echo [OK] Dossier ante-gaspi trouve
echo.

REM -- Verifier PHP --
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERREUR : PHP non trouve.
    echo Installez Laragon depuis https://laragon.org ^(recommande^)
    echo ou PHP depuis https://windows.php.net/download/
    goto :erreur
)
echo [OK] PHP trouve
echo.

REM -- Verifier Composer --
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERREUR : Composer non trouve.
    echo Installez depuis https://getcomposer.org/Composer-Setup.exe
    goto :erreur
)
echo [OK] Composer trouve
echo.

REM -- Creer le projet Laravel --
echo [1/6] Creation du projet Laravel...
echo Cette etape peut prendre 2 a 5 minutes.
echo.

if exist "ante-gaspi-app\" (
    echo Suppression de l'ancien dossier ante-gaspi-app...
    rmdir /s /q "ante-gaspi-app"
)

composer create-project laravel/laravel ante-gaspi-app --prefer-dist
if %errorlevel% neq 0 (
    echo ERREUR lors de la creation Laravel.
    echo Verifiez votre connexion internet.
    goto :erreur
)
echo.
echo [OK] Laravel cree dans ante-gaspi-app\
echo.

REM -- Copier les fichiers Ante Gaspi --
echo [2/6] Copie des fichiers Ante Gaspi...

robocopy "ante-gaspi\app"              "ante-gaspi-app\app"              /E /NFL /NDL /NJH /NJS >nul
robocopy "ante-gaspi\database"         "ante-gaspi-app\database"         /E /NFL /NDL /NJH /NJS >nul
robocopy "ante-gaspi\resources\views"  "ante-gaspi-app\resources\views"  /E /NFL /NDL /NJH /NJS >nul
robocopy "ante-gaspi\resources\lang"   "ante-gaspi-app\resources\lang"   /E /NFL /NDL /NJH /NJS >nul
robocopy "ante-gaspi\routes"           "ante-gaspi-app\routes"           /E /NFL /NDL /NJH /NJS >nul
robocopy "ante-gaspi\public\css"       "ante-gaspi-app\public\css"       /E /NFL /NDL /NJH /NJS >nul
robocopy "ante-gaspi\public\templates" "ante-gaspi-app\public\templates" /E /NFL /NDL /NJH /NJS >nul
robocopy "ante-gaspi\ai_service"       "ante-gaspi-app\ai_service"       /E /NFL /NDL /NJH /NJS >nul

copy /Y "ante-gaspi\bootstrap\app.php"    "ante-gaspi-app\bootstrap\app.php"   >nul
copy /Y "ante-gaspi\config\services.php"  "ante-gaspi-app\config\services.php" >nul
copy /Y "ante-gaspi\.env.example"         "ante-gaspi-app\.env.example"        >nul

echo [OK] Fichiers copies
echo.

REM -- Installer les dependances --
echo [3/6] Installation des dependances PHP...
echo Cette etape peut prendre 1 a 3 minutes.
echo.
cd ante-gaspi-app

composer require spatie/laravel-permission:^6.0
if %errorlevel% neq 0 (
    echo ERREUR : spatie/laravel-permission
    goto :erreur
)

composer require maatwebsite/excel:^3.1
if %errorlevel% neq 0 (
    echo ERREUR : maatwebsite/excel
    goto :erreur
)

composer require guzzlehttp/guzzle:^7.0
if %errorlevel% neq 0 (
    echo ERREUR : guzzlehttp/guzzle
    goto :erreur
)

echo [OK] Dependances installees
echo.

REM -- Configurer .env --
echo [4/6] Configuration...
copy /Y .env.example .env >nul
php artisan key:generate
if %errorlevel% neq 0 (
    echo ERREUR : key:generate
    goto :erreur
)
echo [OK] Cle generee
echo.

REM -- Base de donnees --
echo [5/6] Base de donnees
echo ============================================
echo.
echo  Ouvrez le fichier : ante-gaspi-app\.env
echo  Modifiez ces 3 lignes :
echo.
echo    DB_USERNAME=postgres
echo    DB_PASSWORD=VOTRE_MOT_DE_PASSE
echo    DB_DATABASE=ante_gaspi
echo.
echo  Puis dans pgAdmin, executez :
echo    CREATE DATABASE ante_gaspi;
echo.
echo  Appuyez sur une touche quand c'est fait...
pause >nul
echo.

REM -- Migrations --
echo [6/6] Creation des tables...
echo.

php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
if %errorlevel% neq 0 (
    echo ERREUR : vendor:publish
    goto :erreur
)

php artisan migrate --seed --force
if %errorlevel% neq 0 (
    echo ERREUR : migrate --seed
    echo Verifiez que :
    echo  1. La base ante_gaspi existe dans PostgreSQL
    echo  2. Le mot de passe dans .env est correct
    echo  3. PostgreSQL est demarre
    goto :erreur
)

REM -- Succes --
echo.
echo  ============================================
echo   INSTALLATION TERMINEE !
echo  ============================================
echo.
echo  Lancez le serveur avec :
echo    cd ante-gaspi-app
echo    php artisan serve
echo.
echo  Puis ouvrez : http://localhost:8000
echo.
echo  Comptes de demo :
echo    superadmin@antegaspi.fr   / Password123!
echo    admin@antegaspi.fr        / Password123!
echo    gestionnaire@antegaspi.fr / Password123!
echo.
goto :fin

:erreur
echo.
echo  ============================================
echo   ERREUR - Lisez le message ci-dessus
echo  ============================================
echo.

:fin
echo Appuyez sur une touche pour fermer...
pause >nul
