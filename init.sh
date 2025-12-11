#! /bin/bash

cp .env.example .env
cp .env.testing.example .env.testing
docker build --file .docker/base/Dockerfile --tag prod/api-base:latest .
docker compose build
docker compose up -d
docker compose exec app composer install

sudo chmod -R 755 storage
sudo chmod -R 755 bootstrap
sudo chown -R www-data:www-data storage
sudo chown -R www-data:www-data bootstrap
