@echo off
setlocal

:: MySQL credentials
set USER=root
set PASSWORD=
set DATABASE=esurv

:: Get the current date in YYYYMMDD format
for /f "tokens=2 delims==" %%I in ('wmic os get localdatetime /value') do set datetime=%%I
set CURRENT_DATE=%datetime:~0,8%
set CURRENT_DATE=%CURRENT_DATE:~0,4%-%CURRENT_DATE:~4,2%-%CURRENT_DATE:~6,2%

:: Calculate the next partition date
for /f "tokens=1-3 delims=-" %%a in ("%CURRENT_DATE%") do set NEXT_DATE=%%a-%%b-%%c
set /a NEXT_DATE_NUM=%NEXT_DATE:~0,4%*10000+%NEXT_DATE:~5,2%*100+%NEXT_DATE:~8,2%+1
set NEXT_DATE=%NEXT_DATE:~0,4%-%NEXT_DATE:~5,2%-%NEXT_DATE:~8,2%

:: Display the calculated dates
echo CURRENT_DATE: %CURRENT_DATE%
echo NEXT_DATE: %NEXT_DATE%

:: Create partition SQL command
set SQL_COMMAND=ALTER TABLE `alerts` ADD PARTITION (PARTITION p%CURRENT_DATE% VALUES LESS THAN (TO_DAYS('%NEXT_DATE%')));

:: Display the SQL command
echo SQL_COMMAND: %SQL_COMMAND%

:: Execute the SQL command and redirect output to a log file
if "%PASSWORD%"=="" (
    echo %SQL_COMMAND% | "C:\wamp\bin\mysql\mysql8.0.29\bin\mysql.exe" -u%USER% %DATABASE% > output.log 2>&1
) else (
    echo %SQL_COMMAND% | "C:\wamp\bin\mysql\mysql8.0.29\bin\mysql.exe" -u%USER% -p%PASSWORD% %DATABASE% > output.log 2>&1
)

:: Check for errors
if %ERRORLEVEL% neq 0 (
    echo There was an error executing the SQL command. Check output.log for details.
) else (
    echo SQL command executed successfully.
)

pause
endlocal
