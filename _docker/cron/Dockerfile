FROM php:8.2-cli-alpine

RUN echo '* * * * * cd /var/www/html && /usr/local/bin/php artisan schedule:run >> /proc/1/fd/1 2>>/proc/1/fd/2' > /etc/crontabs/root \
    && echo '' >> /etc/crontabs/root


ENV TZ=Europe/Moscow
ENV DB_CONNECTION=pgsql
ENV DB_HOST=postgres
ENV DB_PORT=5432
ENV DB_DATABASE=postgresql
ENV DB_USERNAME=postgresql
ENV DB_PASSWORD=6666


CMD ["crond", "-f"]