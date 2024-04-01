#!/bin/bash

#Создание .env
#mv .env.example .env
touch .env

# Установка зависимостей Composer
composer install

# Миграция базы данных
php artisan migrate

# Проверка наличия записей в таблице oauth_clients
oauthClientsCount=$(php artisan db:query "SELECT COUNT(*) FROM oauth_clients" --no-ansi | grep -Eo '[0-9]+')
if [ "$oauthClientsCount" == "0" ]; then
    # Установка пакета Passport
    php artisan passport:install
fi

# Проверка наличия записей в таблице tariffs
tariffsCount=$(php artisan db:query "SELECT COUNT(*) FROM tariffs" --no-ansi | grep -Eo '[0-9]+')
if [ "$tariffsCount" == "0" ]; then
    # Заполнение таблицы tariffs сидами
    php artisan db:seed
fi

# Генерация ключа приложения
php artisan key:generate

# Создание символической ссылки для хранилища
php artisan storage:link

# Даем права группе и пользователю root на папку /var/www/storage
chmod -R 777 storage
chown -R www-data:www-data storage

# Запуск Nginx
nginx &

# Запуск PHP-FPM
php-fpm
