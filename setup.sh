#!/usr/bin/env bash
set -euo pipefail
HERE="$(cd "$(dirname "$0")" && pwd)"
APP="$HERE/../pasada-app"
[ -e "$APP" ] && { echo "pasada-app already exists."; exit 1; }
composer create-project "laravel/laravel:10.*" "$APP"
cd "$APP"
composer require laravel/framework:10.50.3 filament/filament:3.3.0 livewire/livewire:3.8.11 "barryvdh/laravel-dompdf:2.*" "phpoffice/phpword:1.*" "openspout/openspout:4.*" "simplesoftwareio/simple-qrcode:4.*" -W
composer require --dev "pestphp/pest:2.*" "pestphp/pest-plugin-laravel:2.*" -W
rm -f tests/Feature/ExampleTest.php tests/Unit/ExampleTest.php
cp -R "$HERE/overlay/." "$APP/"
php "$HERE/configure-env.php" "$APP/.env"
php artisan filament:assets
php artisan optimize:clear
echo "Done. Create the 'pasada' database, then: php artisan migrate --seed && php artisan serve"
