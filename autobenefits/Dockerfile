# AutoBenefits marketing site — WordPress path.
# WordPress core + the AutoBenefits theme are committed flat at the repo root (no wordpress/
# subdir). wp-config.php reads DB_HOST/DB_NAME/DB_USER/DB_PASSWORD from the environment (see
# docker-compose.yml + .env.example) and connects to an external MySQL instance — this image
# does not run a database itself. The entrypoint waits for that database to be reachable,
# activates the theme, and hands off to Apache.
FROM wordpress:php8.3-apache

LABEL org.opencontainers.image.title="auto-benefits-wordpress" \
      org.opencontainers.image.description="AutoBenefits marketing site (WordPress, external MySQL)" \
      org.opencontainers.image.vendor="Way.com"

RUN curl -fsSL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar -o /usr/local/bin/wp \
    && chmod +x /usr/local/bin/wp \
    && wp --info --allow-root

COPY docker/entrypoint.sh /usr/local/bin/auto-benefits-entrypoint.sh
COPY docker/wait-for-db.php /usr/local/bin/auto-benefits-wait-for-db.php
RUN chmod +x /usr/local/bin/auto-benefits-entrypoint.sh

COPY --chown=www-data:www-data . /var/www/html/
RUN rm -rf /var/www/html/docker

EXPOSE 80

# Confirms the site actually renders (not just that Apache answers) — once the external
# database is reachable and theme activation succeeds, "/" should 200.
HEALTHCHECK --interval=30s --timeout=3s --start-period=60s --retries=5 \
  CMD curl -fsS http://127.0.0.1:80/ -o /dev/null || exit 1

ENTRYPOINT ["auto-benefits-entrypoint.sh"]
