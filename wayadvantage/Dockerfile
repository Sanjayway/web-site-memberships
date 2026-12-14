# WayAdvantage marketing site - WordPress path.
#
# Same shape as driveassure/: WordPress core + the theme are committed flat at this
# directory's root, wp-config.php reads DB_* from the container environment, and the
# entrypoint waits for the external MySQL instance before handing off to Apache. This
# image never runs a database itself.
#
# Unlike driveassure/, the entrypoint DOES run "wp core install" - once - when it finds a
# blank database, because WayAdvantage is a new site with no migrated data. It is guarded
# by "wp core is-installed", so it never runs against an already-populated database.
FROM wordpress:php8.3-apache

LABEL org.opencontainers.image.title="wayadvantage-wordpress" \
      org.opencontainers.image.description="WayAdvantage marketing site (WordPress, external MySQL)" \
      org.opencontainers.image.vendor="Way.com"

RUN curl -fsSL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar -o /usr/local/bin/wp \
    && chmod +x /usr/local/bin/wp \
    && wp --info --allow-root

COPY docker/entrypoint.sh /usr/local/bin/wayadvantage-entrypoint.sh
COPY docker/wait-for-db.php /usr/local/bin/wayadvantage-wait-for-db.php
RUN chmod +x /usr/local/bin/wayadvantage-entrypoint.sh

COPY --chown=www-data:www-data . /var/www/html/
RUN rm -rf /var/www/html/docker

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=3s --start-period=60s --retries=5 \
  CMD curl -fsS http://127.0.0.1:80/ -o /dev/null || exit 1

ENTRYPOINT ["wayadvantage-entrypoint.sh"]
