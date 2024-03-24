# up-menu-ui

The back-end part of the "Up Menu" application.

## Getting started

To deploy the project, clone the repository and run the commands in this order:
- composer install
- php artisan migrate
- php artisan passport:install
- php artisan key:generate
- php artisan storage:link

For websockets to work, you need to deploy and run the server in the ws folder:
- npm i
- npm start
