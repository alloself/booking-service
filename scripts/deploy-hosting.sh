#!/bin/sh
set -eu

if [ $# -ne 3 ]; then
    echo "Использование: $0 user@host папка-сайта release.tar" >&2
    exit 2
fi

server=$1
site=$2
archive=$3

scp -qC "$archive" "$server:$site/release.tar"

ssh "$server" "site='$site' sh -s" <<'REMOTE'
set -eu
cd "$site"

rm -rf release-new
mkdir -p release-new app
tar -xf release.tar -C release-new
rm release.tar

if [ ! -d app/storage ]; then
    cp -R release-new/storage app/storage
fi

rsync -a --delete --exclude=/.env --exclude=/storage --exclude=/public/crm/.htaccess release-new/ app/
rm -rf release-new

cd app

if [ ! -f .env ]; then
    echo "Заполните $site/app/.env по образцу .env.hosting.example и запустите скрипт ещё раз" >&2
    exit 1
fi

php8.5 artisan config:cache
php8.5 artisan view:cache
php8.5 artisan migrate --force
php8.5 artisan queue:restart
REMOTE
