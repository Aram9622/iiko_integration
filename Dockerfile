FROM php:8.1-fpm
USER root
ENV APP_ENV=development
# Copy composer.lock and composer.json
COPY composer.lock composer.json /var/www/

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
    vim \
    unzip \
    git \
    curl \
    nginx \
    nodejs \
    npm \
    libexif-dev

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) gd exif

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install extensions
RUN docker-php-ext-install pdo pdo_mysql sockets

# Install composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

#RUN composer install

# Copy existing application directory contents
COPY docker/nginx.conf /etc/nginx/sites-enabled/default
COPY . /var/www
WORKDIR /var/www/ws
RUN npm install
WORKDIR /var/www
#test static
# Copy existing application directory permissions
COPY --chown=www-data:www-data . /var
COPY run.sh /var/www/run.sh
RUN chmod +x /var/www/run.sh

CMD bash run.sh

