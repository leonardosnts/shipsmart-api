# ShipSmart API - Backend Laravel

Backend da aplicação ShipSmart

## Início Rápido

```bash
# instalar dependências
composer install

# Configurar ambiente
cp .env.example .env

# Configurar banco de dados no .env
# DB_CONNECTION=sqlite
# DB_HOST=mysql
# DB_PORT=3306
# DB_DATABASE=/var/www/html/database/database.sqlite
# DB_USERNAME=sail
# DB_PASSWORD=password

touch database/database.sqlite
./vendor/bin/sail up -d --build
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan queue:work --queue=back_emails
```

Acesse: http://localhost

## Executar Testes

```bash
./vendor/bin/sail artisan test
```
