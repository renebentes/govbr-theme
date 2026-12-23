#!/usr/bin/env bash
set -euo pipefail

USERNAME="vscode"
BASE_DIR=$(pwd)
WEB_DIR=/var/www/html
JOOMLA_CLI="${WEB_DIR}/cli/joomla.php"

echo "--> Waiting for MariaDB server to be available..."
while ! mariadb-admin ping -h"db" --skip-ssl -u root -p"$JOOMLA_DB_PASSWORD" --silent; do
    sleep 1
done
echo "✅ MariaDB server is ready."

echo "--> Installing Composer and NPM dependencies..."
composer install
npm install
echo "✅ Dependencies installed."

echo "--> Installing Joomla using the official package downloaded..."
sudo php "${WEB_DIR}/installation/joomla.php" install \
    --site-name="${JOOMLA_SITE_NAME}" \
    --admin-user="${JOOMLA_ADMIN_USER}" \
    --admin-username="${JOOMLA_ADMIN_USERNAME}" \
    --admin-password="${JOOMLA_ADMIN_PASSWORD}" \
    --admin-email="${JOOMLA_ADMIN_EMAIL}" \
    --db-type="mysqli" \
    --db-host="db" \
    --db-name="${JOOMLA_DB_NAME}" \
    --db-user="${JOOMLA_DB_USER}" \
    --db-pass="${JOOMLA_DB_PASSWORD}" \
    --db-prefix="gov_" \
    --db-encryption="0" \
    --public-folder=""
echo "✅ Joomla installed."

echo "--> Building assets and template package..."
npm run package
echo "✅ Package built."

echo "--> Installing GovBR template from built package..."
sudo php "${JOOMLA_CLI}" extension:install --path="${BASE_DIR}/build/tpl_govbr.zip"
echo "✅ GovBR template installed."

echo "--> Replacing installed files with symbolic links for live development..."
sudo rm -rf "${WEB_DIR}/templates/govbr" "${WEB_DIR}/media/templates/site/govbr"
sudo ln -snf "${BASE_DIR}/src/templates/govbr" "${WEB_DIR}/templates/govbr"
sudo ln -snf "${BASE_DIR}/src/media/templates/site/govbr" "${WEB_DIR}/media/templates/site/govbr"

sudo mkdir -p "${WEB_DIR}/plugins/console"
sudo ln -snf "${BASE_DIR}/tools/plugins/console/govbr" "${WEB_DIR}/plugins/console/govbr"
sudo php "${JOOMLA_CLI}" extension:discover
sudo php "${JOOMLA_CLI}" extension:discover:install
echo "✅ Symbolic links and dev CLI ready."

echo "--> Configuring the GovBR template..."
sudo php "${JOOMLA_CLI}" govbr:template:configure
echo "✅ GovBR template configured."

echo "--> Applying development settings..."
sudo php "${JOOMLA_CLI}" config:set debug=true
sudo php "${JOOMLA_CLI}" config:set error_reporting=maximum
echo "✅ Development settings applied."

echo "--> Setting group ownership and permissions..."
chmod a+x "${BASE_DIR}"
chmod -R u=rwX,go=rX "${BASE_DIR}/src" "${BASE_DIR}/tools"

sudo chown -Rh "${USERNAME}":www-data "${WEB_DIR}"
sudo chmod -R g+rwX "${WEB_DIR}"
echo "✅ Permissions applied."

echo "✅ Done!"
