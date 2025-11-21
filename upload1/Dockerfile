FROM php:8.3-apache

RUN a2enmod rewrite \
    && mkdir -p /var/www/html/uploads

COPY index.php /var/www/html/
COPY flag.txt /flag.txt

RUN chown -R root:www-data /var/www/html \
    && chmod -R 750 /var/www/html \
    && chmod -R 730 /var/www/html/uploads \
    && chown root:www-data /flag.txt \
    && chmod 640 /flag.txt

EXPOSE 80

USER www-data

CMD ["apache2-foreground"]
