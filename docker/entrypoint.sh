#!/bin/bash
set -e

echo "=== Iniciando contenedor Ofitic Archivos ==="

# 1. Configurar archivo .env
if [ ! -f "/var/www/.env" ]; then
    echo "Archivo .env no encontrado. Copiando desde .env.example..."
    cp /var/www/.env.example /var/www/.env
fi

# Ajustar variables de entorno de base de datos en .env para Docker
sed -i "s/DB_HOST=.*/DB_HOST=${DB_HOST:-db}/" /var/www/.env
sed -i "s/DB_PORT=.*/DB_PORT=${DB_PORT:-3306}/" /var/www/.env
sed -i "s/DB_DATABASE=.*/DB_DATABASE=${DB_DATABASE:-ofitic_archivos}/" /var/www/.env
sed -i "s/DB_USERNAME=.*/DB_USERNAME=${DB_USERNAME:-ofitic_user}/" /var/www/.env
sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=${DB_PASSWORD:-ofitic_password}/" /var/www/.env

# 2. Instalar dependencias de Composer si no existen
if [ ! -f "/var/www/vendor/autoload.php" ]; then
    echo "Instalando dependencias de Composer..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# 3. Generar APP_KEY si no está establecida
if ! grep -q "^APP_KEY=base64:" /var/www/.env; then
    echo "Generando clave de la aplicación (APP_KEY)..."
    php artisan key:generate --force
fi

# 4. Esperar a que la base de datos esté lista
echo "Esperando a que el servicio de base de datos (${DB_HOST:-db}) esté listo..."
MAX_TRIES=30
COUNT=0
until php -r "
try {
    \$host = getenv('DB_HOST') ?: 'db';
    \$port = getenv('DB_PORT') ?: '3306';
    \$db   = getenv('DB_DATABASE') ?: 'ofitic_archivos';
    \$user = getenv('DB_USERNAME') ?: 'ofitic_user';
    \$pass = getenv('DB_PASSWORD') ?: 'ofitic_password';
    new PDO(\"mysql:host=\$host;port=\$port;dbname=\$db\", \$user, \$pass);
    exit(0);
} catch (Exception \$e) {
    exit(1);
}
"; do
    COUNT=$((COUNT+1))
    if [ $COUNT -ge $MAX_TRIES ]; then
        echo "Error: Tiempo de espera agotado para conectar a la base de datos."
        break
    fi
    echo "Esperando conexión a la base de datos... ($COUNT/$MAX_TRIES)"
    sleep 2
done

echo "Conexión con la base de datos establecida exitosamente."

# 5. Ejecutar migraciones
echo "Ejecutando migraciones de Laravel..."
php artisan migrate --force

# 6. Ejecutar seeders si no hay roles creados
echo "Verificando y ejecutando seeders iniciales..."
php -r "
require '/var/www/vendor/autoload.php';
\$app = require_once '/var/www/bootstrap/app.php';
\$kernel = \$app->make(Illuminate\Contracts\Console\Kernel::class);
\$kernel->bootstrap();
try {
    if (\Spatie\Permission\Models\Role::count() === 0) {
        echo 'Ejecutando db:seed inicial...' . PHP_EOL;
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
        echo \Illuminate\Support\Facades\Artisan::output();
    } else {
        echo 'Seeders ya aplicados previamente.' . PHP_EOL;
    }
} catch (\Throwable \$e) {
    echo 'Error en seeders: ' . \$e->getMessage() . PHP_EOL;
}
" || true

# 7. Crear enlace simbólico de almacenamiento
echo "Configurando enlace de almacenamiento público (storage:link)..."
php artisan storage:link || true

# 8. Compilar assets de frontend si no existen
if [ ! -d "/var/www/public/build" ]; then
    echo "Compilando assets de frontend con Vite..."
    if [ ! -d "/var/www/node_modules" ]; then
        npm install --no-audit
    fi
    npm run build || true
fi

# 9. Configurar permisos adecuados para Laravel
echo "Ajustando permisos de carpetas storage y bootstrap/cache..."
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

echo "=== Aplicación lista y en ejecución ==="

# Ejecutar el comando original del contenedor (php-fpm)
exec "$@"
