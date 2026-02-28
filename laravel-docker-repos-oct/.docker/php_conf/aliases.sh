# aliases.sh

customer_path="/var/www/html/oktopost"
alias app='cd '"$customer_path"
alias aph="cd /var/www/html"
alias apl="cd /var/log/apache2/oktopost"
alias ar="php artisan"
alias aroc="php artisan optimize:clear"
alias dbc="mysql -h db -u root -pdev"
alias rdc="redis-cli -h redis"
alias cmo="composer dump-autoload --optimize"
alias gs="git status"