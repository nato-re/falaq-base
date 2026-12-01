@echo off
chcp 65001 >nul
title FalaQ - Instalacao automatica
cd /d "%~dp0"

echo ==================================================
echo   FalaQ - preparando o projeto (so na 1a vez)
echo ==================================================

where php >nul 2>nul || goto :sem_php
where composer >nul 2>nul || goto :sem_composer
where npm >nul 2>nul || goto :sem_node

if not exist vendor (
    echo.
    echo [1/4] Instalando dependencias PHP...
    call composer install --no-interaction
    if errorlevel 1 goto :erro
)

if not exist node_modules (
    echo.
    echo [2/4] Instalando dependencias JavaScript...
    call npm install
    if errorlevel 1 goto :erro
)

if not exist public\build\manifest.json (
    echo.
    echo [3/4] Compilando o visual ^(Tailwind/Vite^)...
    call npm run build
    if errorlevel 1 goto :erro
)

if not exist .env copy .env.example .env >nul
findstr /b /c:"APP_KEY=base64" .env >nul || call php artisan key:generate --force
if not exist database\database.sqlite type nul > database\database.sqlite

if not exist database\.seeded (
    echo.
    echo [4/4] Criando o banco de dados com os dados de teste ^(pode levar um minuto^)...
    call php artisan migrate:fresh --seed --force
    if errorlevel 1 goto :erro
    echo ok> database\.seeded
)

echo.
echo ==================================================
echo   Pronto! Abrindo http://127.0.0.1:8000
echo   Login de teste: nato-re  /  senha: 12341234
echo   Para encerrar, feche esta janela.
echo ==================================================
start "" http://127.0.0.1:8000
call php artisan serve
goto :fim

:sem_php
echo ERRO: PHP nao encontrado. Instale o Laragon ^(https://laragon.org/download/^), abra o terminal dele e execute este arquivo la.
goto :fim
:sem_composer
echo ERRO: Composer nao encontrado. Use o terminal do Laragon ^(ele ja vem com Composer^).
goto :fim
:sem_node
echo ERRO: Node/npm nao encontrado. Use o terminal do Laragon ^(ele ja vem com Node^).
goto :fim
:erro
echo.
echo ERRO durante a instalacao. Copie a mensagem acima e me envie.
:fim
pause
