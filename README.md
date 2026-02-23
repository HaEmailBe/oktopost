[Step 1] Install Laravel

- composer create-project laravel/laravel .
- git init
- git branch -m main
- git remote add origin git@bitbucket.org:\_miscellaneous/oktopost.git
- git add .
- git commit -m "Initial commit" .
- git push -uf origin main
- composer install
- composer require laravel/passport
- php artisan install:api --passport
- php artisan passport:client --personal [client name: oktopost]
- php artisan key:generate
- php artisan config:publish cors
- chown -R www-data:www-data ./oktopost/
- php artisan storage:link
- composer dump-autoload
- php artisan optimize:clear
- php artisan install:broadcasting --reverb
- php artisan reverb:start --debug

[Step 2] - Git

- git tag -a v1.0.0 -m "Release version 1.0.0"

[Step 3] - migration and seeders

- php artisan migrate:fresh --step --seed

[Step 4] - Install React

- npm create vite@latest react
- npm install antd @ant-design/icons
- npm install axios
- npm install react-router-dom
- npm install @reduxjs/toolkit react-redux
- npm install date-fns
