#!/usr/bin/env bash
# Prépare une archive prête à envoyer sur l'hébergement cPanel :
# dépendances PHP sans les outils de dev + fichiers CSS/JS compilés.
set -euo pipefail
cd "$(dirname "$0")/.."

npm ci --ignore-scripts
npm run build
composer install --no-dev --optimize-autoloader --no-interaction

rm -f fenou-higbe-deploiement.zip
zip -rq fenou-higbe-deploiement.zip . \
    -x '.git/*' 'node_modules/*' 'tests/*' '.env' 'storage/logs/*.log' \
       'storage/framework/cache/data/*' 'storage/framework/sessions/*' 'storage/framework/views/*.php' \
       'fenou-higbe-deploiement.zip'

# Remet les outils de dev pour continuer à travailler en local.
composer install --no-interaction >/dev/null
echo "Archive prête : fenou-higbe-deploiement.zip"
