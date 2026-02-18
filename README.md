[Step 1]

- composer create-project laravel/laravel .
- git init
- git branch -m main
- git remote add origin git@bitbucket.org:\_miscellaneous/oktopost.git
- git add .
- git commit -m "Initial commit" .
- git push -uf origin main
- composer install
- composer dump-autoload
- php artisan key:generate
- php artisan install:api

[Step 2] - migration

- php artisan migrate --pretend
- php artisan migrate --step
