#!/usr/bin/env bash
# WayAdvantage connects to an external MySQL database (DB_HOST/DB_NAME/DB_USER/DB_PASSWORD
# come from the environment - see wp-config.php and .env.example). This entrypoint waits
# for that database to be reachable, installs WordPress on first boot if the database is
# still blank, makes sure the WayAdvantage theme is active, seeds the launch content, and
# hands off to Apache.
#
# Unlike driveassure/ and autobenefits/ - which point at a database that was migrated with
# real WordPress data and therefore must NEVER be installed over - WayAdvantage is a new
# site with no pre-existing content, so a blank database is the normal starting point. The
# "wp core is-installed" guard below makes the install a strict one-time operation: every
# redeploy after the first sees an installed database and skips it.
set -Eeuo pipefail

SITE_URL="${SITE_URL:-http://localhost:8080}"

cd /var/www/html

# wp-config.php reads the WordPress keys and salts from the environment (like DB_*) and
# refuses to load without them. Check up front: the "wp core is-installed" probe below hides
# wp-cli's errors, so a missing key would otherwise surface as a misleading install failure.
# One value per line, to catch two keys set to the same value.
seen=$'\n'
for var in AUTH_KEY SECURE_AUTH_KEY LOGGED_IN_KEY NONCE_KEY AUTH_SALT SECURE_AUTH_SALT LOGGED_IN_SALT NONCE_SALT; do
	value="${!var:-}"
	if [ "${#value}" -lt 32 ]; then
		echo >&2 "[entrypoint] $var is not set or shorter than 32 characters - wp-config.php needs all eight WordPress keys and salts in the environment"
		exit 1
	fi
	case "$seen" in
		*$'\n'"$value"$'\n'*)
			echo >&2 "[entrypoint] $var is the same as another key - wp-config.php needs eight different WordPress keys and salts"
			exit 1
			;;
	esac
	seen="$seen$value"$'\n'
done
unset seen value

# uploads is not in the image; where it is a fresh named volume or bind mount it can come
# up owned by root. Make sure it exists and Apache (www-data) can write to it, so both the
# media restore below and editor uploads work.
mkdir -p wp-content/uploads
chown www-data:www-data wp-content/uploads 2>/dev/null || true

echo >&2 "[entrypoint] waiting for external database to be reachable"
for i in $(seq 1 30); do
	php /usr/local/bin/wayadvantage-wait-for-db.php 2>/dev/null && break
	if [ "$i" -eq 30 ]; then
		echo >&2 "[entrypoint] database never became reachable - check DB_HOST/DB_NAME/DB_USER/DB_PASSWORD"
		php /usr/local/bin/wayadvantage-wait-for-db.php
		exit 1
	fi
	sleep 2
done

# First boot only: the external database is blank until WordPress is installed into it
# once. Guarded by "wp core is-installed", so this is a no-op on every subsequent deploy
# and never touches an already-populated database.
if ! wp core is-installed --allow-root --path=/var/www/html 2>/dev/null; then
	echo >&2 "[entrypoint] database has no WordPress tables - running one-time install"
	: "${WA_ADMIN_USER:?set WA_ADMIN_USER for the first-boot install}"
	: "${WA_ADMIN_PASSWORD:?set WA_ADMIN_PASSWORD for the first-boot install}"
	: "${WA_ADMIN_EMAIL:?set WA_ADMIN_EMAIL for the first-boot install}"
	wp core install --allow-root --path=/var/www/html \
		--url="$SITE_URL" \
		--title="${WA_SITE_TITLE:-WayAdvantage}" \
		--admin_user="$WA_ADMIN_USER" \
		--admin_password="$WA_ADMIN_PASSWORD" \
		--admin_email="$WA_ADMIN_EMAIL" \
		--skip-email
fi

# Refuse to touch a sister site's database. If this image is ever started with another
# site's DB_* settings (it once ran in the AutoBenefits service after an image-tag
# collision), activating our theme and seeding would rewrite that site.
CURRENT_HOME="$(wp option get home --allow-root --path=/var/www/html 2>/dev/null || true)"
# Fail closed: the database is reachable and installed by now, so an empty answer means
# something is wrong, and we cannot tell whose database this is.
if [ -z "$CURRENT_HOME" ]; then
	echo >&2 "[entrypoint] REFUSING TO START: could not read this database's home URL, so cannot confirm it belongs to WayAdvantage."
	echo >&2 "[entrypoint] Check this service's DB_* settings and the database."
	exit 1
fi
case "$CURRENT_HOME" in
	*autobenefits*|*driveassure*)
		echo >&2 "[entrypoint] REFUSING TO START: this database belongs to $CURRENT_HOME, not WayAdvantage."
		echo >&2 "[entrypoint] Check this service's image and DB_* settings."
		exit 1
		;;
esac

echo >&2 "[entrypoint] activating wayadvantage theme"
wp theme activate wayadvantage --allow-root --path=/var/www/html
wp rewrite structure '/%postname%/' --allow-root --path=/var/www/html
wp rewrite flush --hard --allow-root --path=/var/www/html

# First boot only: populate the dashboard with the approved launch content. The seeder is
# guarded by an option flag, so this is a no-op on every subsequent deploy and never
# overwrites what the marketing team has edited.
if [ "${WA_SEED_ON_BOOT:-true}" = "true" ]; then
	echo >&2 "[entrypoint] seeding WayAdvantage content (no-op if already seeded)"
	wp wayadvantage seed --allow-root --path=/var/www/html || \
		echo >&2 "[entrypoint] seeder reported nothing to do"
fi

# wp-content/uploads is excluded from the image and is not a persistent volume on every
# environment, so a redeployed container has the seeded Media Library rows (external DB)
# but an empty uploads directory - every image then 404s. Re-materialise the bundled
# launch images from the theme on every boot; a no-op once the files are present.
echo >&2 "[entrypoint] restoring bundled media if missing"
wp wayadvantage restore-media --allow-root --path=/var/www/html || \
	echo >&2 "[entrypoint] media restore reported nothing to do"

# restore-media runs as root, so hand anything it just wrote back to the web user.
chown -R www-data:www-data wp-content/uploads 2>/dev/null || true

# This container is plain HTTP internally; TLS is terminated upstream (edge nginx ->
# Traefik). If SITE_URL declares https, force HTTPS=on so WordPress's canonical-redirect
# logic does not loop redirecting every request to the URL it is already at.
if [[ "$SITE_URL" == https://* ]]; then
	echo >&2 "[entrypoint] SITE_URL is https - forcing HTTPS=on so WordPress does not loop redirecting to itself"
	echo 'SetEnv HTTPS on' > /etc/apache2/conf-enabled/z-wayadvantage-https.conf
fi

echo >&2 "[entrypoint] handing off to apache"
exec docker-entrypoint.sh apache2-foreground
