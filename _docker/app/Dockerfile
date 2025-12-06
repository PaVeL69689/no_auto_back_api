FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    git \
    curl \
    ca-certificates \
    librdkafka-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libpq-dev \
    zip \
    unzip \
    libxml2 \
    gcc \
    g++ \
    make \
    autoconf \
    libltdl-dev \
    pkg-config \
    libssl-dev \
    libsasl2-dev \
    cron \
    supervisor \
    && docker-php-ext-install sockets \
    && rm -rf /var/lib/apt/lists/*

RUN echo '* * * * * cd /var/www/html && /usr/local/bin/php artisan schedule:run >> /proc/1/fd/1 2>>/proc/1/fd/2' > /etc/cron.d/laravel-cron \
    && chmod 0644 /etc/cron.d/laravel-cron \
    && crontab /etc/cron.d/laravel-cron  

RUN ln -fs /usr/share/zoneinfo/Europe/Moscow /etc/localtime \
    && dpkg-reconfigure --frontend noninteractive tzdata

RUN git clone --depth 1 -b v2.3.0 https://github.com/edenhill/librdkafka.git /tmp/librdkafka \
    && cd /tmp/librdkafka \
    && ./configure \
    && make \
    && make install \
    && ldconfig

RUN pecl install rdkafka \
    && docker-php-ext-enable rdkafka


RUN docker-php-ext-install pdo pdo_pgsql mbstring exif pcntl bcmath gd

RUN docker-php-ext-install dom xml


COPY --from=composer:latest /usr/bin/composer /usr/bin/composer


RUN mkdir -p /var/log/supervisor && \
    mkdir -p /var/run/supervisor && \
    chmod 755 /var/run/supervisor

COPY _docker/app/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

WORKDIR /var/www/html

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf", "-n"]

