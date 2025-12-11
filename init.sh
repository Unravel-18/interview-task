#! /bin/bash

cp .env.example .env
cp .env.testing.example .env.testing
docker build --file .docker/base/Dockerfile --tag prod/api-base:latest .
docker compose build
docker compose up -d
docker compose exec app composer install

chmod -R 755 storage
chmod -R 755 bootstrap
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap
