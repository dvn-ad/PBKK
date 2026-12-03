#!/usr/bin/env bash
# Menjalankan MySQL + tiga aplikasi CodeIgniter 4.
set -euo pipefail
cd "$(dirname "$0")"

if ! docker info >/dev/null 2>&1; then
  echo "Docker tidak berjalan. Nyalakan Docker terlebih dahulu." >&2
  exit 1
fi

echo "==> Menyalakan MySQL..."
docker compose up -d

echo "==> Menunggu MySQL siap..."
for i in $(seq 1 30); do
  if docker exec pbkk9-mysql mysqladmin ping -uroot -proot >/dev/null 2>&1; then
    break
  fi
  sleep 1
done

echo "==> Mengimpor skema (idempoten, aman diulang)..."
for f in db/latihan1.sql db/siakad.sql db/toko.sql; do
  [ -f "$f" ] && docker exec -i pbkk9-mysql mysql -uroot -proot < "$f"
done

start_app() {
  local dir="$1" port="$2"
  echo "==> $dir  -> http://localhost:$port"
  ( cd "$dir" && php spark serve --host 127.0.0.1 --port "$port" > "/tmp/pbkk9-$dir.log" 2>&1 & )
}

start_app latihan1   8081
start_app latihan2-1 8082
start_app latihan2-2 8083

echo
echo "Aplikasi berjalan:"
echo "  Latihan 1    http://localhost:8081"
echo "  SIAKAD       http://localhost:8082"
echo "  Toko Online  http://localhost:8083"
echo "Log server ada di /tmp/pbkk9-*.log"
