Step build project:
B1: Clone thư mục code

git clone ...
git checkout develop
B2: cd deployment

Run: docker compose up -d
B3: Run: docker exec -it php bash

「composer install」 or 「composer install --no-dev」
cp .env.example .env
php artisan key:generate && php artisan storage:link && php artisan optimize 
php artisan migrate
php artisan db:seed
chmod -R 775 bootstrap/cache
chmod -R 777 storage
 


 