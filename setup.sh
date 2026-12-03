#!/usr/bin/env bash
set -e
PASTA="${1:-afinado-app}"
ORIGEM="$(cd "$(dirname "$0")" && pwd)"

composer create-project laravel/laravel "$PASTA"
cd "$PASTA"
composer require laravel/breeze --dev
php artisan breeze:install blade --no-interaction
composer require cloudinary/cloudinary_php

cp -R "$ORIGEM"/app "$ORIGEM"/config "$ORIGEM"/database "$ORIGEM"/lang "$ORIGEM"/public "$ORIGEM"/resources "$ORIGEM"/routes .
cp -R "$ORIGEM"/docker "$ORIGEM"/Dockerfile "$ORIGEM"/.dockerignore .

echo
echo ">> Falta só: juntar o conteúdo de env.afinado.txt ao .env e correr:"
echo "   php artisan key:generate   (se o .env for novo)"
echo "   php artisan migrate --seed"
echo "   php artisan storage:link"
echo "   npm install && npm run build"
echo "   php artisan serve"
