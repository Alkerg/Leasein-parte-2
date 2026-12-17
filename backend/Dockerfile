FROM php:8.3-cli

RUN docker-php-ext-install pdo_mysql

WORKDIR /app
COPY . .

ENV PORT=8000
EXPOSE 8000

CMD php -S 0.0.0.0:${PORT} router.php
