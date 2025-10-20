# WordPress Bedrock Dockerfile
FROM php:8.3-fpm-alpine

# Change www-data GID to match host (33) for proper volume permissions
RUN deluser --remove-home www-data 2>/dev/null || true && \
    addgroup -g 33 www-data && \
    adduser -D -u 82 -G www-data www-data

# Install system dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    bash \
    curl \
    git \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    zip \
    unzip \
    icu-dev \
    imagemagick-dev \
    imagemagick \
    mysql-client \
    && rm -rf /var/cache/apk/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    gd \
    mysqli \
    pdo \
    pdo_mysql \
    zip \
    opcache \
    exif \
    intl \
    bcmath

# Install imagick
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    && apk del .build-deps

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install WP-CLI
RUN curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar \
    && chmod +x wp-cli.phar \
    && mv wp-cli.phar /usr/local/bin/wp

# Configure PHP
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/php/php-fpm.conf /usr/local/etc/php-fpm.d/www.conf

# Configure Nginx
COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker/nginx/default.conf /etc/nginx/http.d/default.conf

# Configure Supervisor
COPY docker/supervisor/supervisord.conf /etc/supervisord.conf

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY --chown=www-data:www-data . /var/www/html

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Install theme PHP dependencies
WORKDIR /var/www/html/web/app/themes/aura-build-theme
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Initialize WP Acorn - Create cache directories
RUN mkdir -p /var/www/html/web/app/cache/acorn/framework/cache \
    && mkdir -p /var/www/html/web/app/cache/acorn/framework/views \
    && mkdir -p /var/www/html/web/app/cache/acorn/framework/sessions

# Run Acorn optimize to generate cached files
RUN php /var/www/html/web/app/themes/aura-build-theme/vendor/bin/acorn optimize 2>/dev/null || true

# Return to main working directory
WORKDIR /var/www/html

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && mkdir -p /var/www/html/web/app/uploads \
    && chown -R www-data:www-data /var/www/html/web/app/uploads \
    && mkdir -p /var/log/supervisor \
    && mkdir -p /run \
    && chmod -R 775 /var/www/html/web/app/cache \
    && chown -R www-data:www-data /var/www/html/web/app/cache

# Copy and set up startup script
COPY docker/startup.sh /usr/local/bin/startup.sh
RUN chmod +x /usr/local/bin/startup.sh

# Expose port 80
EXPOSE 80

# Start with our startup script
CMD ["/usr/local/bin/startup.sh"]
