# ============================================
# متجري | Matjari - PHP/Laravel Docker Image
# مخصص لتشغيل Bagisto مع كل المتطلبات
# ============================================

FROM php:8.2-fpm

# معلومات الصورة
LABEL maintainer="Matjari Platform"
LABEL description="PHP 8.2 image for Bagisto/Matjari platform"

# المنطقة الزمنية: بغداد
ENV TZ=Asia/Baghdad
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

# تحديث وتثبيت الحزم الأساسية
RUN apt-get update && apt-get install -y \
    git \
    curl \
    wget \
    unzip \
    zip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libwebp-dev \
    libicu-dev \
    libxslt-dev \
    libssl-dev \
    libcurl4-openssl-dev \
    libmagickwand-dev \
    libgmp-dev \
    default-mysql-client \
    nano \
    vim \
    locales \
    && rm -rf /var/lib/apt/lists/*

# إضافة دعم اللغة العربية UTF-8
RUN sed -i '/ar_IQ.UTF-8/s/^# //g' /etc/locale.gen || echo "ar_IQ.UTF-8 UTF-8" >> /etc/locale.gen \
    && sed -i '/en_US.UTF-8/s/^# //g' /etc/locale.gen \
    && locale-gen \
    && update-locale LANG=ar_IQ.UTF-8

ENV LANG=ar_IQ.UTF-8 \
    LANGUAGE=ar_IQ:ar \
    LC_ALL=ar_IQ.UTF-8

# تثبيت إضافات PHP المطلوبة لـ Bagisto
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        mysqli \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        intl \
        zip \
        xml \
        xsl \
        gmp \
        opcache \
        sockets

# تثبيت Redis Extension
RUN pecl install redis && docker-php-ext-enable redis

# تثبيت Imagick Extension
RUN pecl install imagick && docker-php-ext-enable imagick

# تثبيت Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# تثبيت Node.js 20 و npm
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && npm install -g npm@latest

# إنشاء مستخدم للتطبيق
ARG UID=1000
ARG GID=1000
RUN groupadd -g ${GID} matjari || true \
    && useradd -u ${UID} -g ${GID} -m -s /bin/bash matjari || true

# تعيين مجلد العمل
WORKDIR /var/www/html

# تعيين الصلاحيات
RUN chown -R matjari:matjari /var/www/html

# نسخ ملف PHP-FPM config (اختياري)
COPY php-fpm.conf /usr/local/etc/php-fpm.d/www.conf

EXPOSE 9000

CMD ["php-fpm"]
