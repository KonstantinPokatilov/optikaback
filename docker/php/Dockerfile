FROM php:8.2-fpm AS php_upstream
FROM mlocati/php-extension-installer:2 AS php_extension_installer_upstream
FROM composer/composer:2-bin AS composer_upstream

FROM php_upstream AS php_base

WORKDIR /var/www/html/app

RUN apt update && apt install -y \
    git \
    unzip \
    wget \
    libicu-dev \
    && docker-php-ext-install intl \
    && rm -rf /var/lib/apt/lists/* \
    ;

COPY --from=php_extension_installer_upstream --link /usr/bin/install-php-extensions /usr/local/bin/

RUN set -eux; \
    install-php-extensions \
        excimer \
        gd \
		memcached \
        mysqli \
        opcache \
        pdo_mysql \
        zip \
        gmp \
    ;

ENV COMPOSER_ALLOW_SUPERUSER=1

ENV PATH="${PATH}:/root/.composer/vendor/bin"
COPY --from=composer_upstream --link /composer /usr/bin/composer

COPY --link docker/php/php-fpm.conf /usr/local/etc/php-fpm.d/zzz-custom.conf
COPY --link docker/php/php.common.ini /usr/local/etc/php/conf.d/custom.iniFROM php:8.2-fpm