FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends \
      libreoffice-writer libreoffice-calc libreoffice-impress libreoffice-draw \
      qpdf ghostscript fonts-dejavu fonts-liberation fonts-noto-cjk libzip-dev libonig-dev \
 && docker-php-ext-install zip mbstring pdo_mysql \
 && rm -rf /var/lib/apt/lists/*
COPY . /var/www/app
RUN sed -ri 's!/var/www/html!/var/www/app/public!g' /etc/apache2/sites-available/000-default.conf \
 && printf '<Directory /var/www/app/public>\n AllowOverride All\n Require all granted\n</Directory>\n' > /etc/apache2/conf-enabled/app.conf \
 && printf 'upload_max_filesize=100M\npost_max_size=110M\nmemory_limit=256M\n' > /usr/local/etc/php/conf.d/uploads.ini \
 && mkdir -p /var/www/app/storage && chown -R www-data:www-data /var/www/app/storage
