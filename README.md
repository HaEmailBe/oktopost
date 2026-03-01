# Set up

1. `docker-compose build --no-cache && docker-compose up --remove-orphans`
2. `SSH into php container`
3. `cd /var/www/html/oktopost`
4. `git pull origin main`
5. `chown -R www-data:www-data /var/www/html/oktopost`
6. `.env` setup:
    - `cp .env.example .env`
    - `php artisan key:generate`
    - `APP_NAME=Oktopost`
    - `APP_ENV=local`
    - `APP_KEY=`
    - `APP_DEBUG=false`
    - `APP_URL=http://dev.oktopost.com`
    - `APP_TIMEZONE=Asia/Jerusalem`
    - `DB_CONNECTION=mysql`
    - `...`
    - `BROADCAST_CONNECTION=reverb`
    - `REVERB_APP_ID=997546`
    - `REVERB_APP_KEY=ilift1nbblkiuhtxejri`
    - `REVERB_APP_SECRET=paudlmpqbhrpmw1tqmgz`
    - `REVERB_HOST=0.0.0.0`
    - `REVERB_PORT=8080`
    - `REVERB_SCHEME=http`
    - `VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"`
    - `VITE_REVERB_HOST="${REVERB_HOST}"`
    - `VITE_REVERB_PORT="localhost"`
    - `VITE_REVERB_SCHEME="${REVERB_SCHEME}"`
7. `composer install && composer dump-autoload`
8. `php artisan storage:link`
9. `php artisan migrate:fresh --step --seed`
10. `php artisan optimize:clear`
11. `php artisan reverb:start --debug`
12. `cd react && npm run build`

---

## Time Tracking

| Task               | Planned | Actual  |
| ------------------ | ------- | ------- |
| Planning           | 4h      | 4h      |
| Docker             | 8h      | 6h      |
| API                | 8h      | 8h      |
| GIT                | 2h      | 2h      |
| DB                 | 3h      | 6h      |
| Auth(JWT) + CORS   | 4h      | 6h      |
| Websocket          | 8h      | 8h      |
| Redux              | 0h      | 6h      |
| Laravel async jobs | 3h      | 7h      |
| React              | 32h     | 32h     |
| Stats              | 1h      | 5h      |
| **Total**          | **73h** | **90h** |

## Git commands

- git tag -a v1.0.0 -m "Release version 1.0.0"
