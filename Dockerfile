FROM php:7.4-fpm

WORKDIR /var/www

# Cài đặt các gói hệ thống và PHP extensions cần thiết
RUN apt-get update && apt-get install -y --no-install-recommends \
    nano \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_mysql mbstring zip pcntl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Cài đặt NodeJS (phiên bản 14) và npm để build assets cho VueJS
RUN curl -fsSL https://deb.nodesource.com/setup_14.x | bash - \
    && apt-get install -y nodejs

# Cài đặt Composer từ image Composer chính thức
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Copy toàn bộ mã nguồn dự án vào container (đảm bảo file artisan, bootstrap, config, … có sẵn)
COPY . /var/www

# Tạo thư mục database/seeders nếu chưa có
RUN mkdir -p database/seeders
RUN composer dump-autoload
# Chạy composer install bỏ qua các scripts (ví dụ, để tránh lỗi Debugbar)
RUN composer install --optimize-autoloader --no-dev --no-scripts

# Nếu cần, bạn có thể chạy thủ công package:discover (nếu các provider khác đã ổn)
# RUN php artisan package:discover --ansi || true

# Build assets cho VueJS
RUN npm install && npm run production

# Cấp quyền cho thư mục storage và bootstrap/cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
RUN chmod -R 775 /var/www/storage /var/www/bootstrap/cache
RUN mkdir -p storage/logs/mpdf && chmod -R 0777 storage/logs/mpdf
EXPOSE 9000

CMD ["php-fpm"]
