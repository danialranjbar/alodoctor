FROM php:8.2-fpm

#ENV http_proxy "http://10.218.216.34:3128"
#ENV https_proxy "http://10.218.216.34:3128"
#ENV HTTPS_PROXY "http://10.218.216.34:3128"
#ENV HTTP_PROXY "http://10.218.216.34:3128"

# Copy composer.lock and composer.json
COPY composer.lock composer.json /var/www/
COPY package-lock.json package.json /var/www/

# Set working directory
WORKDIR /var/www


# Install dependencies
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    nano \
    unzip \
    git \
    curl \
    libzip-dev

Run apt install -y wget \
    npm


#RUN wget -O phpunit.phar https://phar.phpunit.de/phpunit-10.phar
#RUN chmod +x phpunit.phar
#RUN mv phpunit.phar /usr/local/bin/phpunit

# Install extensions
RUN docker-php-ext-install pdo_mysql zip exif pcntl
RUN docker-php-ext-install gd

RUN apt-get install -y librdkafka-dev
RUN pecl install rdkafka \
    && docker-php-ext-enable rdkafka


# Install Xdebug
RUN pecl install xdebug && docker-php-ext-enable xdebug


# Install composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer


RUN apt-get install -y supervisor



# Add user for laravel application
RUN groupadd -g 1000 www
RUN useradd -u 1000 -ms /bin/bash -g www www


#Run npm install
#
#Run npm run build

# Copy existing application directory permissions
#COPY --chown=www:www . /var/www
RUN chown www:www /var/www -R

# Change current user to www
USER www

# Expose port 9000 and start php-fpm server
EXPOSE 9000
CMD ["php-fpm"]
