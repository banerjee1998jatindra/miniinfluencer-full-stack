git clone <repo-url>
cd miniinfluencer

cp .env.example .env
composer install
npm install

php artisan key:generate

# Configure DB + Redis + API KEY

php artisan migrate --seed

php artisan queue:work
php artisan serve
npm run dev