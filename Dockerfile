FROM dunglas/frankenphp:php8.4

RUN install-php-extensions pdo_mysql mysqli

WORKDIR /app
COPY . /app

CMD ["frankenphp", "php-server", "--root", "/app", "--listen", ":8080"]
