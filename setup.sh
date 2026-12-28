#!/usr/bin/env bash
# Installation complète : bash setup.sh   (à lancer depuis Ubuntu/WSL ou Linux/Mac)
set -euo pipefail
cd "$(dirname "$0")"

export UID_HOST="$(id -u)" GID_HOST="$(id -g)"
dc() { docker compose "$@"; }

command -v docker >/dev/null || { echo "Docker introuvable. Lance Docker Desktop et active l'intégration WSL."; exit 1; }

[ -f .env ] || { cp .env.example .env; echo "==> .env créé depuis .env.example"; }

echo "==> Construction de l'image PHP"
dc build

if [ ! -f src/artisan ]; then
  echo "==> Création du projet Laravel dans src/ (première fois seulement)"
  rm -f src/.gitkeep
  dc run --rm --no-deps app composer create-project laravel/laravel . --prefer-dist --no-interaction --no-scripts
fi

if [ -d src-overlay ]; then
  echo "==> Ajout des migrations, modèles, seeders et de l'authentification"
  cp -a src-overlay/. src/
  rm -f src/database/migrations/*_create_users_table.php
  rm -rf src-overlay
fi

echo "==> Installation des dépendances PHP"
dc run --rm --no-deps app composer install --no-interaction --prefer-dist

[ -f src/.env ] || cp .env src/.env
if ! grep -q '^APP_KEY=base64' src/.env; then
  dc run --rm --no-deps app php artisan key:generate --force
fi

echo "==> Démarrage des conteneurs"
dc up -d --wait

echo "==> Migrations et données de démonstration"
dc exec -T app php artisan migrate --seed --force
dc exec -T db psql -U "${DB_USERNAME:-clubs}" -d "${DB_DATABASE:-clubs}" -tc "SELECT 1 FROM pg_database WHERE datname = 'clubs_test'" | grep -q 1 \
  || dc exec -T db psql -U "${DB_USERNAME:-clubs}" -d "${DB_DATABASE:-clubs}" -c "CREATE DATABASE clubs_test;"

APP_PORT_VALUE="$(grep -E '^APP_PORT=' .env | cut -d= -f2)"
cat <<MSG

Application prête : http://localhost:${APP_PORT_VALUE:-8000}
Compte administrateur : admin@enset.ma / password
Les autres comptes de test sont listés dans le README (mot de passe : password).
MSG
