#!/bin/sh
set -eu

# Port dinamis Railway (fallback default 8080)
PORT="${PORT:-8080}"
case "$PORT" in
  ''|*[!0-9]*)
    echo "[entrypoint] PORT tidak valid ('${PORT}'), menggunakan default 8080."
    PORT="8080"
    ;;
esac

# Pastikan Apache mendengar di semua interface (0.0.0.0) pada PORT dinamis
echo "Listen 0.0.0.0:${PORT}" > /etc/apache2/ports.conf
sed -ri -e "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Selaraskan APP_DEBUG <-> CI_ENVIRONMENT bila CI_ENVIRONMENT tidak diset eksplisit
APP_DEBUG_LOWER="$(printf '%s' "${APP_DEBUG:-false}" | tr '[:upper:]' '[:lower:]')"
if [ -z "${CI_ENVIRONMENT:-}" ]; then
  if [ "$APP_DEBUG_LOWER" = "true" ] || [ "$APP_DEBUG_LOWER" = "1" ]; then
    export CI_ENVIRONMENT="development"
  else
    export CI_ENVIRONMENT="production"
  fi
fi

# Pastikan direktori writable selalu ada & bisa ditulis oleh Apache (www-data)
mkdir -p \
  /var/www/html/writable/cache \
  /var/www/html/writable/logs \
  /var/www/html/writable/session \
  /var/www/html/writable/debugbar \
  /var/www/html/writable/uploads/surat_dokter
chown -R www-data:www-data /var/www/html/writable
chmod -R 775 /var/www/html/writable

# Tentukan flag auto-migrate & auto-seed
AUTO_MIGRATE_LOWER="$(printf '%s' "${AUTO_MIGRATE:-false}" | tr '[:upper:]' '[:lower:]')"
AUTO_SEED_LOWER="$(printf '%s' "${AUTO_SEED:-false}" | tr '[:upper:]' '[:lower:]')"

run_with_retry() {
  label="$1"
  shift
  max_attempts="${DB_MIGRATE_RETRIES:-10}"
  sleep_seconds="${DB_MIGRATE_RETRY_DELAY:-3}"
  attempt=1

  while [ "$attempt" -le "$max_attempts" ]; do
    echo "[entrypoint] Menjalankan ${label} (percobaan ${attempt}/${max_attempts})..."
    if "$@"; then
      echo "[entrypoint] ${label} selesai."
      return 0
    fi
    if [ "$attempt" -eq "$max_attempts" ]; then
      echo "[entrypoint] ERROR: ${label} gagal setelah ${max_attempts} percobaan." >&2
      return 1
    fi
    echo "[entrypoint] Database belum siap, mencoba lagi dalam ${sleep_seconds} detik..."
    sleep "$sleep_seconds"
    attempt=$((attempt + 1))
  done
}

if [ "$AUTO_MIGRATE_LOWER" = "true" ] || [ "$AUTO_MIGRATE_LOWER" = "1" ]; then
  run_with_retry "migrasi database (php spark migrate --all)" php /var/www/html/spark migrate --all
fi

if [ "$AUTO_SEED_LOWER" = "true" ] || [ "$AUTO_SEED_LOWER" = "1" ]; then
  SEEDER_CLASS="${SEEDER_CLASS:-PegawaiSeeder}"
  run_with_retry "seeder database (php spark db:seed ${SEEDER_CLASS})" php /var/www/html/spark db:seed "$SEEDER_CLASS"
fi

# Pastikan kepemilikan writable tetap benar setelah perintah CLI spark dijalankan
chown -R www-data:www-data /var/www/html/writable

echo "[entrypoint] Menjalankan PACUTI (CI_ENVIRONMENT=${CI_ENVIRONMENT}) di 0.0.0.0:${PORT}"
exec "$@"
