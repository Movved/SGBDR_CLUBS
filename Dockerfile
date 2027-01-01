FROM php:8.4-cli

RUN apt-get update \
 && apt-get install -y --no-install-recommends git unzip libpq-dev libzip-dev postgresql-client \
 && docker-php-ext-install pdo_pgsql zip bcmath pcntl \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY src/ /var/www/html/
COPY docker/start-render.sh /usr/local/bin/start-render.sh

RUN sed -i 's/\r$//' /usr/local/bin/start-render.sh \
 && chmod +x /usr/local/bin/start-render.sh \
 && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
 && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache public/uploads/avatars public/uploads/affiches \
 && chmod -R 775 storage bootstrap/cache public/uploads

EXPOSE 10000

CMD ["/usr/local/bin/start-render.sh"]
