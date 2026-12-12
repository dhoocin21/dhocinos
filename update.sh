#!/bin/bash
echo "=== Memulai Pembaruan Website Hyundai Surabaya ==="
git checkout -- .
git pull origin main

# Pastikan konfigurasi .env server produksi aman
if [ -f ".env" ]; then
    php -r '
        $env = file_get_contents(".env");
        $updates = [
            "APP_ENV" => "production",
            "APP_DEBUG" => "false",
            "APP_URL" => "https://hyundaisurabaya.com",
        ];
        foreach ($updates as $key => $val) {
            if (preg_match("/^{$key}=.*/m", $env)) {
                $env = preg_replace("/^{$key}=.*/m", "{$key}={$val}", $env);
            } else {
                $env = rtrim($env) . PHP_EOL . "{$key}={$val}" . PHP_EOL;
            }
        }
        file_put_contents(".env", $env);
    '
    echo "âœ… .env produksi diterapkan (APP_ENV=production, APP_DEBUG=false, APP_URL=https://hyundaisurabaya.com)"
fi

# Pastikan folder livewire-tmp ada
mkdir -p storage/app/livewire-tmp

# Buat symlink storage jika belum ada
if [ ! -e "public/storage" ]; then
    php artisan storage:link || cp -r storage/app/public public/storage
fi

# Bersihkan cache Laravel
php artisan optimize:clear

# Update database seeder
php artisan db:seed --class=ProjectSeeder --force

echo "=== Pembaruan Selesai! Website Siap Digunakan ==="
