FROM php:8.2-cli

# 1. Instalamos dependencias del sistema y SQLite
RUN apt-get update -y && apt-get install -y openssl zip unzip git sqlite3 libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

# 2. Instalamos Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 3. Configuramos el directorio de trabajo
WORKDIR /app
COPY . .

# 4. Instalamos las dependencias de Laravel
RUN composer install --no-dev

# 5. Exponemos el puerto de Render
EXPOSE 10000

# 6. Comando final: Crea la base de datos, ejecuta migraciones y enciende el servidor
CMD touch database/database.sqlite && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}