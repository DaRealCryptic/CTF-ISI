FROM php:8.1-apache
# copy website files are bind-mounted by docker-compose; we can add mysqli ext
RUN docker-php-ext-install mysqli
# enable mod_rewrite if you want later
RUN a2enmod rewrite
WORKDIR /var/www/html

