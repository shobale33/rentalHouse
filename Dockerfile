FROM dunglas/frankenphp:php8.4

RUN install-php-extensions pdo_mysql mysqli

ENV SERVER_NAME=:8080
WORKDIR /app
COPY . /app

CMD ["frankenphp", "php-server", "--root", "/app", "--listen", ":8080"]
