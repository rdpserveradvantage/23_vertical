@echo off
setlocal

REM Set MySQL credentials
set HOST=localhost
set USER=root
set PASS=
set DBNAME=esurv

REM Path to the SQL script
set SQL_SCRIPT=create_daily_partition.sql

REM Path to the MySQL executable
set MYSQL_PATH=C:\wamp64\bin\mysql\mysql5.7.19\bin\mysql.exe

REM Run the SQL script and capture output
echo Running SQL script...
"%MYSQL_PATH%" -h %HOST% -u %USER% -p%PASS% %DBNAME% < %SQL_SCRIPT% > output.log 2>&1

REM Check if the command was successful
if %ERRORLEVEL% neq 0 (
    echo Error executing the SQL script. Check output.log for details.
    type output.log
    pause
    exit /b %ERRORLEVEL%
)

echo Partitioning completed successfully
pause

endlocal
