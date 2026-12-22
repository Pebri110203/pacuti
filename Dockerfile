FROM php:8.2-apache

# Install system dependencies and PHP extensions required by CodeIgniter 4 + MySQL SSL
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    git \
    libicu-dev \
    libzip-dev \
    unzip \
    zip \
    && docker-php-ext-configure intl \
    && docker-php-ext-install -j$(nproc) \
        intl \
        mysqli \
        opcache \
        pdo_mysql \
        zip \
    && update-ca-certificates \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache to serve CodeIgniter's public/ directory
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
    && sed -ri -e "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername \
    && printf 'ServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-available/security-hardening.conf \
    && a2enconf security-hardening

# Production PHP configuration
RUN { \
    echo "expose_php=Off"; \
    echo "memory_limit=256M"; \
    echo "upload_max_filesize=10M"; \
    echo "post_max_size=12M"; \
    echo "max_execution_time=60"; \
    echo "date.timezone=Asia/Pontianak"; \
    echo "opcache.enable=1"; \
    echo "opcache.enable_cli=0"; \
    echo "opcache.memory_consumption=128"; \
    echo "opcache.interned_strings_buffer=8"; \
    echo "opcache.max_accelerated_files=10000"; \
    echo "opcache.validate_timestamps=0"; \
} > /usr/local/etc/php/conf.d/pacuti-prod.ini

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies first (better Docker layer caching)
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --prefer-dist \
    --optimize-autoloader \
    --no-interaction \
    --no-scripts

# Copy application source
COPY . .

# Optimize autoloader and prepare writable directories
RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && mkdir -p writable/cache writable/logs writable/session writable/debugbar writable/uploads/surat_dokter \
    && chown -R www-data:www-data writable \
    && chmod -R 775 writable

# Configure entrypoint (normalize line endings in case committed from Windows)
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh

ENV PORT=8080
ENV CI_ENVIRONMENT=production
EXPOSE 8080

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
