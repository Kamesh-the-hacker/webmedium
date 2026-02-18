FROM php:8.2-apache

# Install MariaDB + mysqli
RUN apt-get update && \
    apt-get install -y mariadb-server && \
    docker-php-ext-install mysqli

# Copy project files
WORKDIR /var/www/html
COPY . .

# Initialize database
RUN service mariadb start && \
    mysql -e "ALTER USER 'root'@'localhost' IDENTIFIED BY 'root';" && \
    mysql -uroot -proot < init.sql

# Enable Apache rewrite
RUN a2enmod rewrite

# Render dynamic PORT support
RUN sed -i 's/80/${PORT}/g' /etc/apache2/ports.conf \
    && sed -i 's/:80/:${PORT}/g' /etc/apache2/sites-available/000-default.conf

EXPOSE 10000

CMD service mariadb start && apache2-foreground
