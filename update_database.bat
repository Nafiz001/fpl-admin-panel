@echo off
echo.
echo ================================================
echo           FPL Database Update Tool
echo ================================================
echo.
echo Available update options:
echo.
echo 1. Full Update (All data)
echo 2. Fresh Import (Clear and reimport all)
echo 3. Teams only
echo 4. Players only
echo 5. Player Stats only
echo 6. Fixtures only
echo 7. Specific Gameweek
echo 8. Exit
echo.

set /p choice="Enter your choice (1-8): "

if "%choice%"=="1" (
    echo Running full update...
    php update_fpl_database.php --all
) else if "%choice%"=="2" (
    echo Running fresh import...
    php update_fpl_database.php --fresh
) else if "%choice%"=="3" (
    echo Updating teams...
    php update_fpl_database.php --teams
) else if "%choice%"=="4" (
    echo Updating players...
    php update_fpl_database.php --players
) else if "%choice%"=="5" (
    echo Updating player stats...
    php update_fpl_database.php --stats
) else if "%choice%"=="6" (
    echo Updating fixtures...
    php update_fpl_database.php --fixtures
) else if "%choice%"=="7" (
    set /p gw="Enter gameweek number: "
    echo Updating gameweek %gw%...
    php update_fpl_database.php --gameweek=%gw%
) else if "%choice%"=="8" (
    echo Goodbye!
    exit
) else (
    echo Invalid choice. Please try again.
    pause
    goto :start
)

echo.
echo Update completed!
pause
