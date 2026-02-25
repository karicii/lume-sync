FROM php:8.2-apache

# ── Apache modules ──────────────────────────────────────────────────────────
RUN a2enmod rewrite headers expires

# ── System deps + PHP extensions ────────────────────────────────────────────
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo pdo_mysql gd mbstring exif fileinfo zip opcache \
    && apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false \
    && rm -rf /var/lib/apt/lists/*

# ── PHP security config ────────────────────────────────────────────────────
RUN { \
    echo "session.cookie_httponly = 1"; \
    echo "session.cookie_samesite = Strict"; \
    echo "session.use_strict_mode = 1"; \
    echo "session.sid_length = 48"; \
    echo "session.sid_bits_per_character = 6"; \
    echo "expose_php = Off"; \
    } > /usr/local/etc/php/conf.d/security.ini

# ── Upload limits ───────────────────────────────────────────────────────────
RUN { \
    echo "upload_max_filesize = 2M"; \
    echo "post_max_size = 3M"; \
    echo "max_file_uploads = 5"; \
    } > /usr/local/etc/php/conf.d/uploads.ini

# ── OPcache (significant performance boost) ─────────────────────────────────
RUN { \
    echo "opcache.enable=1"; \
    echo "opcache.memory_consumption=128"; \
    echo "opcache.interned_strings_buffer=16"; \
    echo "opcache.max_accelerated_files=10000"; \
    echo "opcache.revalidate_freq=0"; \
    echo "opcache.validate_timestamps=1"; \
    } > /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /var/www/html
