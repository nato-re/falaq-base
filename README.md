# FalaQ - Projeto Laravel (Sprints 01 a 08)

## Como rodar (Windows)
1. Instale o Laragon Full: https://laragon.org/download/
2. Abra o Laragon > clique com o botao direito > **Terminal**.
3. Entre na pasta do projeto e execute: `instalar-e-rodar.bat`

O script instala as dependencias, compila o visual, cria o banco SQLite com dados de teste e abre o site.
Login de teste: `nato-re` / `12341234`.

## Manual (opcional)
```sh
composer install
npm install
npm run build
php artisan migrate:fresh --seed
php artisan serve
```
