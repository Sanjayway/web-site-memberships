#!/usr/bin/env bash
# AutoBenefits connects to an external MySQL database (DB_HOST/DB_NAME/DB_USER/DB_PASSWORD
# come from the environment — see wp-config.php and .env.example). This entrypoint waits for
# that database to be reachable, makes sure the AutoBenefits theme is active, and hands off
# to Apache. It does NOT run `wp core install` — the external database already has WordPress
# installed (migrated data), so installing over it would be destructive.
set -Eeuo pipefail

SITE_URL="${SITE_URL:-http://localhost:8080}"

cd /var/www/html

# wp-config.php reads the WordPress keys and salts from the environment (like DB_*) and
# refuses to load without them. Check up front, so a missing one stops the container at once
# with a clear message instead of after the database wait, behind a later wp-cli call.
# One value per line, to catch two keys set to the same value.
seen=$'\n'
for var in AUTH_KEY SECURE_AUTH_KEY LOGGED_IN_KEY NONCE_KEY AUTH_SALT SECURE_AUTH_SALT LOGGED_IN_SALT NONCE_SALT; do
	value="${!var:-}"
	if [ "${#value}" -lt 32 ]; then
		echo >&2 "[entrypoint] $var is not set or shorter than 32 characters — wp-config.php needs all eight WordPress keys and salts in the environment"
		exit 1
	fi
	case "$seen" in
		*$'\n'"$value"$'\n'*)
			echo >&2 "[entrypoint] $var is the same as another key — wp-config.php needs eight different WordPress keys and salts"
			exit 1
			;;
	esac
	seen="$seen$value"$'\n'
done
unset seen value

echo >&2 "[entrypoint] waiting for external database to be reachable"
for i in $(seq 1 30); do
	php /usr/local/bin/auto-benefits-wait-for-db.php 2>/dev/null && break
	if [ "$i" -eq 30 ]; then
		echo >&2 "[entrypoint] database never became reachable — check DB_HOST/DB_NAME/DB_USER/DB_PASSWORD"
		php /usr/local/bin/auto-benefits-wait-for-db.php
		exit 1
	fi
	sleep 2
done

# Idempotent, non-destructive: makes sure the theme/permalink structure this image ships
# match what's active in the (already-populated) database, without touching content or users.
echo >&2 "[entrypoint] activating autobenefits theme"
wp theme activate autobenefits --allow-root --path=/var/www/html
wp rewrite structure '/%postname%/' --allow-root --path=/var/www/html
wp rewrite flush --hard --allow-root --path=/var/www/html

# `wp rewrite flush` runs under WP-CLI's own PHP SAPI, which WordPress can't identify as
# Apache, so it skips writing .htaccess (logs "Regenerating a .htaccess file requires
# special configuration"). That's fine — the committed .htaccess already ships the correct
# root-install rewrite block (relative index.php target, no RewriteBase; see its own header
# comment for why), and gets copied into the image as-is. Don't regenerate it here.

# The wp commands above run as root and load every active plugin. Anything that calls
# wp_upload_dir() then creates wp-content/uploads/<year>/<month> owned by root (the R2 offload
# plugin's logger does this on init), so Apache (www-data) can't write there and media uploads
# fail with "The uploaded file could not be moved to wp-content/uploads/...". Hand uploads
# back to the web user after the last wp command, as wayadvantage's entrypoint does.
mkdir -p /var/www/html/wp-content/uploads
chown -R www-data:www-data /var/www/html/wp-content/uploads 2>/dev/null || true

# This container is plain HTTP internally; TLS is terminated upstream (edge nginx → Traefik).
# WordPress's home/siteurl is set to SITE_URL's scheme, and its canonical-redirect logic
# force-redirects any request whose scheme doesn't match that — but PHP's is_ssl() only ever
# sees plain HTTP here, so if SITE_URL is https every single request gets redirected to the
# exact URL it's already at: an infinite loop ("too many redirects" in the browser). The
# upstream Traefik entrypoint isn't configured to forward X-Forwarded-Proto from the edge
# nginx, so we can't rely on that header — instead, since this container's own SITE_URL
# already declares its scheme, force it directly: if SITE_URL is https, every request handled
# by this container is by definition arriving through that TLS-terminating path.
if [[ "$SITE_URL" == https://* ]]; then
	echo >&2 "[entrypoint] SITE_URL is https — forcing HTTPS=on so WordPress doesn't loop redirecting to itself"
	echo 'SetEnv HTTPS on' > /etc/apache2/conf-enabled/z-auto-benefits-https.conf
fi

echo >&2 "[entrypoint] handing off to apache"
exec docker-entrypoint.sh apache2-foreground
