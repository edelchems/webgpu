# 1. Gunakan base image PHP resmi yang sudah dilengkapi web server Apache
FROM php:8.5-apache

# 2. Install library sistem yang dibutuhkan oleh ekstensi PHP Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    curl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 3. Install ekstensi PHP yang wajib untuk Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# 4. Aktifkan modul URL Rewrite milik Apache (agar routing Laravel berfungsi)
RUN a2enmod rewrite

# 5. Tentukan lokasi kerja di dalam container
WORKDIR /var/www/html

# 6. Salin seluruh file proyek Anda ke dalam container
COPY . .

# 7. Install Composer langsung di dalam container
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader

# 8. Berikan hak akses (permission) ke folder yang butuh akses tulis
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# 9. Atur agar Apache membaca folder /public milik Laravel sebagai halaman utama
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 10. Konfigurasi Port agar dinamis mengikuti aturan Google Cloud Run
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf