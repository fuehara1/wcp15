@echo off

:: Nombre del contenedor (Verificar en el docker-compose.yml)
set CONTAINER_NAME=mi_correo_container

:: Host y puerto del proyecto en el contenedor (Verificar en el docker-compose.yml)
set url="http://localhost:8080"

:: Levantar el contenedor en segundo plano y esperar a que esté listo
docker-compose up --build -d || (
    echo Error: Fallo al iniciar Docker Compose.
    pause
    exit /b 1
)

:: Esperar a que el contenedor esté en estado "running"
:wait_for_container
timeout /t 1 >nul
for /f "tokens=*" %%i in ('docker inspect -f "{{.State.Status}}" %CONTAINER_NAME%') do set STATUS=%%i
if not "%STATUS%"=="running" (
    goto wait_for_container
)

:: Renombrar el .env.example a .env
ren src\.env.example .env

:: Ejecutar el comando en el contenedor
docker exec -it %CONTAINER_NAME% composer update

:: Abrir el navegador
start "" "%url%"

:: Mantener la consola abierta después de ejecutar el comando
pause