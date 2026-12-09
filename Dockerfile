# ==============================================================================
# Stage 1: Build Frontend Assets (Vite + Tailwind CSS + Alpine.js + Three.js)
# ==============================================================================
FROM node:22-alpine AS frontend-builder

WORKDIR /tmp/frontend/app
COPY package.json package-lock.json* ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# ==============================================================================
# Stage 2: Unified Runtime (PHP 8.3-FPM + Nginx + Python FastAPI ML Service)
# Compatible with Hugging Face Spaces Free (port 7860, uid 1000) & Render Free
# ==============================================================================
FROM php:8.3-fpm-bookworm

ENV DEBIAN_FRONTEND=noninteractive \
    PYTHONDONTWRITEBYTECODE=1 \
    PYTHONUNBUFFERED=1 \
    PORT=7860

RUN apt-get update && apt-get install -y --no-install-recommends \
        nginx \
        python3 \
        python3-venv \
        python3-pip \
        libgomp1 \
        curl \
        unzip \
        git \
        ca-certificates \
    && docker-php-ext-install bcmath opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Create non-root user (uid 1000) required by Hugging Face Spaces
RUN useradd -m -u 1000 ovara

WORKDIR /app

# 1. Install Python ML dependencies in isolated virtualenv
COPY ml-service/requirements.txt /app/ml-service/requirements.txt
RUN python3 -m venv /opt/ml-venv \
    && /opt/ml-venv/bin/pip install --no-cache-dir --upgrade pip \
    && /opt/ml-venv/bin/pip install --no-cache-dir -r /app/ml-service/requirements.txt

# 2. Install PHP Composer dependencies
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# 3. Copy application files & built Vite frontend assets
COPY . /app
COPY --from=frontend-builder /tmp/frontend/app/public/build /app/public/build

RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && sed -i 's/\r$//' /app/docker/start.sh \
    && chmod +x /app/docker/start.sh \
    && mkdir -p /app/storage/framework/cache/data \
                /app/storage/framework/sessions \
                /app/storage/framework/views \
                /app/storage/logs \
                /app/bootstrap/cache \
    && chown -R 1000:1000 /app /opt/ml-venv /var/log/nginx /var/lib/nginx \
    && chmod -R 775 /app/storage /app/bootstrap/cache

USER 1000

EXPOSE 7860

CMD ["/app/docker/start.sh"]
