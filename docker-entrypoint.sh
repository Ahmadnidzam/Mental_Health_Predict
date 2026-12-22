#!/bin/bash
# Entrypoint script - jalan setiap kali container start
set -e

cd /var/www/html

# APP_KEY wajib. Idealnya di-set via environment di Coolify (persisten).
# Kalau kosong, generate fallback SEBELUM config:cache (cache membekukan APP_KEY).
if [ -z "$APP_KEY" ]; then
    echo "==> APP_KEY kosong — generate fallback (disarankan set di environment Coolify)."
    [ -f .env ] || cp .env.production.example .env
    php artisan key:generate --force
fi

echo "==> Caching config..."
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

echo "==> Menunggu database siap..."
# Retry connect ke MySQL maksimum 30 detik
for i in $(seq 1 30); do
    if php artisan migrate:status >/dev/null 2>&1; then
        echo "    Database tersambung."
        break
    fi
    echo "    [$i/30] Database belum siap, tunggu 1 detik..."
    sleep 1
done

echo "==> Menjalankan migration..."
php artisan migrate --force

echo "==> Seed akun admin (ADMIN_* di environment)..."
php artisan db:seed --force

chown -R www-data:www-data storage/models /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true

# Training model di background agar web langsung bisa diakses.
# models:seed-base tidak melakukan apa-apa bila sudah ada versi model aktif.
# Training penuh (semua baris) butuh puluhan menit; pantau di storage/logs/seed-base.log.
echo "==> Cek/latih model ML di background (log: storage/logs/seed-base.log)..."
su -s /bin/bash www-data -c "php artisan models:seed-base >> storage/logs/seed-base.log 2>&1" &

echo "==> Starting supervisor (Apache + queue worker)..."
exec "$@"
