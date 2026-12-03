#!/bin/sh
set -e

PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ -z "${APP_KEY}" ]; then
  echo "ERRO: falta a variável APP_KEY no Render (gerar com: php artisan key:generate --show)."
  exit 1
fi

php artisan storage:link --force || true
php artisan config:cache

tentativas=0
until php artisan migrate --force; do
  tentativas=$((tentativas + 1))
  if [ "$tentativas" -ge 6 ]; then
    echo "ERRO: não foi possível ligar à base de dados (confirmar que o serviço Aiven está Running e as variáveis DB_*)."
    exit 1
  fi
  echo "Base de dados indisponível, nova tentativa em 10 s ($tentativas/6)..."
  sleep 10
done

if [ "${RUN_SEED}" = "true" ]; then
  php artisan db:seed --force
fi

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
