#!/usr/bin/env bash
set -e

cd /app

LISTEN_PORT="${PORT:-7860}"

# Prepare runtime .env if absent
if [ ! -f /app/.env ]; then
    cp /app/.env.example /app/.env
fi

# Ensure safe production defaults in container runtime
export APP_NAME="${APP_NAME:-Ovara}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export SESSION_DRIVER="${SESSION_DRIVER:-file}"
export CACHE_STORE="${CACHE_STORE:-file}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
export ML_SERVICE_URL="${ML_SERVICE_URL:-http://127.0.0.1:8001}"
export GEMINI_MODEL="${GEMINI_MODEL:-gemini-flash-latest}"

# Auto-generate ephemeral APP_KEY if user has not set APP_KEY in platform secrets
if [ -z "${APP_KEY}" ]; then
    GENERATED_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    export APP_KEY="${GENERATED_KEY}"
fi

mkdir -p /app/storage/framework/cache/data \
         /app/storage/framework/sessions \
         /app/storage/framework/views \
         /app/storage/logs \
         /app/bootstrap/cache

php artisan config:clear >/dev/null 2>&1 || true
php artisan view:clear >/dev/null 2>&1 || true

# 1. Start Python FastAPI ML Service on internal loopback 127.0.0.1:8001
echo "[Ovara] Starting FastAPI ML Service on 127.0.0.1:8001..."
(
    cd /app/ml-service
    exec /opt/ml-venv/bin/uvicorn app:app --host 127.0.0.1 --port 8001 --workers 1
) &
ML_PID=$!

# Wait briefly for FastAPI model startup
for i in $(seq 1 25); do
    if curl -fsS http://127.0.0.1:8001/health >/dev/null 2>&1; then
        echo "[Ovara] FastAPI ML Service is healthy."
        break
    fi
    sleep 1
done

# 2. Start PHP-FPM on 127.0.0.1:9000
echo "[Ovara] Starting PHP-FPM..."
php-fpm --fpm-config /app/docker/php-fpm.conf &

# 3. Render Nginx port and run in foreground
sed "s/__PORT__/${LISTEN_PORT}/g" /app/docker/nginx.conf.template > /tmp/nginx.conf
echo "[Ovara] Starting Nginx on port ${LISTEN_PORT}..."
exec nginx -e /dev/stderr -c /tmp/nginx.conf -g "daemon off;"
