## UEFS API

📋 Sobre o Projeto

API RESTful desenvolvida em Laravel para gerenciamento de Usuários, Posts e Tags com relacionamentos muitos-para-muitos. A aplicação inclui CRUD completo e testes automatizados.

## COMO RODAR O PROJETO

### Criar um arquivo ".env" na raíz do projeto e colocar os dados abaixo:

```
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:AHslvZ9k5OqfECTeZBYyrNJEkmBrJcdar0D+YYi1EpA=
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
# APP_MAINTENANCE_STORE=database

# PHP_CLI_SERVER_WORKERS=4

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=password

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
# CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"

```

### Seguir os seguintes passos via terminal no diretório raíz do projeto:

<ol>
    <li>Executar o comando: "<b>composer install</b>"</li>
    <li>Executar o comando: "<b>docker compose up --build -d</b>"</li>
    <li>Executar o comando: "<b>docker compose exec app php artisan migrate</b>"</li>
</ol>

## COMO TESTAR

### Postman

Abra o postman e import o arquivo "<b>UEFS.postman_collection.json</b>" dentro do diretório "postman" na raíz do projeto.

### Testes unitário e de integração

#### => Todos os testes
- php artisan test

#### => Testes unitários específicos
- Executar o comando: "<b>php artisan test tests/Feature/UsuarioApiTest.php</b>"<br />
- Executar o comando: "<b>php artisan test tests/Feature/PostApiTest.php</b>"<br />
- Executar o comando: "<b>php artisan test tests/Feature/TagApiTest.php</b>"<br />

#### => Testes de integração
- Executar o comando: "<b>php artisan test tests/Feature/integration/FullSystemIntegrationTest.php</b>"<br />
- Executar o comando: "<b>php artisan test tests/Feature/integration/UsuarioCrudIntegrationTest.php</b>"<br />
- Executar o comando: "<b>php artisan test tests/Feature/integration/PostCrudIntegrationTest.php</b>"<br />
- Executar o comando: "<b>php artisan test tests/Feature/integration/TagCrudIntegrationTest.php</b>"
