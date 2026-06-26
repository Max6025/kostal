FROM php:8.2-cli-alpine

RUN apk add --no-cache curl composer unzip

WORKDIR /app

COPY kostal.php /app/kostal.php
COPY composer.json /app/composer.json

RUN composer install --no-interaction --prefer-dist --no-dev

RUN sed -i "s|require.*[Ll]ib\.php.*|require __DIR__ . '/vendor/autoload.php';|" /app/kostal.php || true

COPY run.sh /run.sh
RUN chmod +x /run.sh

CMD ["/run.sh"]
