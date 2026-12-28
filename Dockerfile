FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock* ./
RUN if [ -f composer.json ]; then \
      composer install --no-interaction --no-progress --prefer-dist --no-scripts; \
    fi

FROM php:8.4-cli-alpine AS runtime
WORKDIR /app

RUN apk add --no-cache sqlite-dev sqlite-libs \
    && docker-php-ext-install pdo_sqlite \
    && apk del sqlite-dev

COPY --from=vendor /app/vendor ./vendor
COPY composer.json ./
COPY public ./public
COPY src ./src
COPY tests ./tests

RUN mkdir -p /data && chown -R www-data:www-data /app /data
USER www-data

ENV PHP_NOTES_DB=/data/notes.sqlite
EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]