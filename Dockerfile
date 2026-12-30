FROM php:8.5-cli-alpine3.25

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/

RUN apk add --no-cache tzdata \
    && install-php-extensions \
        gd intl opcache pdo_mysql sockets sysvsem zip
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/php.ini $PHP_INI_DIR/conf.d/zz-somda.ini

RUN curl -L "https://github.com/roadrunner-server/roadrunner/releases/download/v2025.1.15/roadrunner-2025.1.15-linux-amd64.tar.gz" \
    | tar -xz -C /usr/local/bin --strip-components=1 roadrunner-2025.1.15-linux-amd64/rr

WORKDIR /var/www

ENV TZ=Europe/Amsterdam
ENV COMPOSER_ALLOW_SUPERUSER=1

COPY .env.prod ./.env
COPY .rr.yaml ./
COPY composer.json ./
COPY composer.lock ./
COPY composer.phar ./
COPY symfony.lock ./
COPY bin bin/
COPY config config/
COPY html html/
COPY src src/
COPY templates templates/
COPY translations translations/

RUN mkdir -p var/cache var/log

RUN php composer.phar install --no-plugins --no-scripts
RUN php composer.phar dump-autoload --no-dev --classmap-authoritative
RUN php bin/console cache:clear --env=prod
RUN php bin/console assets:install html
RUN php bin/console cache:clear --env=prod

RUN chmod 777 -R var/cache/

RUN chown -R www-data:www-data *

CMD ["rr", "serve"]
