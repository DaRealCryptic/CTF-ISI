FROM php:8.1-apache

# Optionally install sqlite3 CLI tools for debugging inside the container
RUN apt-get update \
    && apt-get install -y --no-install-recommends sqlite3 \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite

WORKDIR /var/www/html
