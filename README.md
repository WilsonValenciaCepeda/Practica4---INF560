Wilson Valencia Cepeda

INF-560
Practica 4

# Instalacion y detalles
gitclone https://github.com/WilsonValenciaCepeda/Practica4---INF560.git

composer install
php artisan key:generate

# configuracion .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=prac4560
DB_USERNAME=postgres
DB_PASSWORD=valencia

CREATE DATABASE prac4560;

# Ejecutar migracion y seeder
php artisan migrate --seed

# Iniciar servidor
php artisan serve

http://127.0.0.1:8000/notas
