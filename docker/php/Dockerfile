FROM php:8.3-fpm

COPY php.ini /usr/local/etc/php/
COPY docker.conf /usr/local/etc/php-fpm.d/docker.conf
COPY .bashrc /root/

COPY Cert_SSL-Trusted-RootCA.crt /usr/local/share/ca-certificates/Cert_SSL-Trusted-RootCA.crt
RUN apt-get update && apt-get install -y ca-certificates && update-ca-certificates

# System packages
RUN apt-get update && apt-get install -y \
    build-essential \
    zlib1g-dev \
    curl \
    gnupg \
    procps \
    vim \
    git \
    unzip \
    libzip-dev \
    libicu-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev

# mysql driver
RUN docker-php-ext-install pdo pdo_mysql mbstring zip exif pcntl bcmath intl

# pcov
RUN pecl install pcov && docker-php-ext-enable pcov

# Composer
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
RUN php composer-setup.php
RUN php -r "unlink('composer-setup.php');"
RUN mv composer.phar /usr/local/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV COMPOSER_HOME=/composer
ENV PATH=$PATH:/composer/vendor/bin

RUN composer config --global process-timeout 3600
RUN composer global require "laravel/installer"

WORKDIR /root
RUN git clone https://github.com/seebi/dircolors-solarized

EXPOSE 9000
WORKDIR /var/www
