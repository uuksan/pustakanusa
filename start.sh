#!/bin/bash
# Jalankan PustakaNusa Laravel di port 8000 (satu-satunya port; tunnel OpenTunnel
# route "elib" meneruskan ke 127.0.0.1:8000).
# Pastikan dependensi sudah terpasang (lihat README.md) dan DB sudah di-seed:
#   php artisan migrate --seed --force
cd "$(dirname "$0")"
exec php artisan serve --host=127.0.0.1 --port=8000
