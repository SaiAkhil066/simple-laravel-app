FROM php:8.2-apache

# Enable Apache modules
RUN a2enmod rewrite
RUN a2enmod headers

# Install required PHP extensions
RUN apt-get update && apt-get install -y \
    libpq-dev \
    git \
    curl \
    && docker-php-ext-install pdo pdo_mysql

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html

# Install PHP dependencies
RUN composer install --no-interaction --prefer-dist

# Set Apache DocumentRoot to public directory
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/s|AllowOverride None|AllowOverride All|g' /etc/apache2/apache2.conf

# Create .env file
RUN cp .env.example .env 2>/dev/null || echo 'APP_KEY=' > .env && \
    echo 'APP_NAME=Laravel' >> .env && \
    echo 'APP_ENV=local' >> .env && \
    echo 'APP_DEBUG=true' >> .env && \
    echo 'APP_URL=http://localhost' >> .env && \
    echo 'DB_CONNECTION=sqlite' >> .env && \
    echo 'DB_DATABASE=/var/www/html/database/database.sqlite' >> .env

# Generate app key
RUN php artisan key:generate --env=local 2>/dev/null || true

# Create SQLite database
RUN touch database/database.sqlite

# Expose port
EXPOSE 80

CMD ["apache2-foreground"]
