FROM php:8.5-fpm

# システムパッケージと Node.js (22.x) のインストール
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    zip \
    sqlite3 \
    libsqlite3-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libicu-dev \
    libonig-dev \
    libxml2-dev \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        pdo_sqlite \
        zip \
        gd \
        bcmath \
        intl \
        pcntl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Composer のインストール
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 作業用ユーザー dev の作成
ARG UID=1000
ARG GID=1000
RUN groupadd -g ${GID} dev \
    && useradd -u ${UID} -g dev -m -s /bin/bash dev \
    && mkdir -p /var/www/html \
    && chown -R dev:dev /var/www/html

WORKDIR /var/www/html

USER dev
