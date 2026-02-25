#!/bin/bash

# ========================================
# ALIAS PARA LARAVEL CON DOCKER
# ========================================

# Comandos Docker básicos
alias dup='docker compose up -d'
alias ddown='docker compose down'
alias drestart='docker compose restart'
alias dlogs='docker compose logs -f'
alias dps='docker compose ps'

# Acceso a contenedores
alias dapp='docker compose exec app bash'
alias ddb='docker compose exec db mysql -ularavel -plaravel laravel'

# Artisan (lo más usado)
alias artisan='docker compose exec app php artisan'
alias art='docker compose exec app php artisan'
alias migrate='docker compose exec app php artisan migrate'
alias mfs='docker compose exec app php artisan migrate:fresh --seed'
alias seed='docker compose exec app php artisan db:seed'
alias tinker='docker compose exec app php artisan tinker'

# Composer
alias composer='docker compose exec app composer'
alias ci='docker compose exec app composer install'
alias cu='docker compose exec app composer update'
alias cr='docker compose exec app composer require'

# NPM
alias npm='docker compose exec app npm'
alias npmi='docker compose exec app npm install'
alias npmd='docker compose exec app npm run dev'
alias npmb='docker compose exec app npm run build'
alias npmw='docker compose exec app npm run watch'

# Testing
alias test='docker compose exec app php artisan test'
alias ptest='docker compose exec app ./vendor/bin/pest'
alias phpunit='docker compose exec app ./vendor/bin/phpunit'

# Cache y optimización
alias cc='docker compose exec app php artisan cache:clear'
alias config-clear='docker compose exec app php artisan config:clear'
alias route-clear='docker compose exec app php artisan route:clear'
alias view-clear='docker compose exec app php artisan view:clear'
alias optimize='docker compose exec app php artisan optimize'

# Queue
alias queue='docker compose exec app php artisan queue:work'
alias queue-listen='docker compose exec app php artisan queue:listen'

echo "✅ Alias cargados correctamente!"
echo "Usa 'dup' para levantar los contenedores"
