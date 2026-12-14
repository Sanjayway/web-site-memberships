<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
// Now backed by an external MySQL instance — DB_HOST/DB_NAME/DB_USER/DB_PASSWORD come from
// the container environment (see docker-compose.yml's env_file / .env.example) instead of
// being hardcoded here. No fallback values on purpose: if the environment isn't wired up,
// this should fail loudly rather than silently trying "localhost".
/** The name of the database for WordPress */
define( 'DB_NAME', getenv( 'DB_NAME' ) );

/** Database username */
define( 'DB_USER', getenv( 'DB_USER' ) );

/** Database password */
define( 'DB_PASSWORD', getenv( 'DB_PASSWORD' ) );

/** Database hostname */
define( 'DB_HOST', getenv( 'DB_HOST' ) );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Like the DB_* settings above, these come from the container environment (one variable per
 * constant, same name - see .env.example) instead of being committed here. Fail closed: if
 * one is missing, shorter than 32 characters or a copy of another, WordPress quietly falls
 * back to salts it generates and stores in the database (it treats "0" as unset, too), so
 * refuse to start instead.
 *
 * Changing any of them invalidates every login cookie and nonce, so all users are logged out.
 *
 * @since 2.6.0
 */
$wp_config_seen_secrets = array();
foreach ( array(
	'AUTH_KEY',
	'SECURE_AUTH_KEY',
	'LOGGED_IN_KEY',
	'NONCE_KEY',
	'AUTH_SALT',
	'SECURE_AUTH_SALT',
	'LOGGED_IN_SALT',
	'NONCE_SALT',
) as $wp_config_secret ) {
	$wp_config_secret_value = getenv( $wp_config_secret );
	if ( false === $wp_config_secret_value || strlen( $wp_config_secret_value ) < 32 || isset( $wp_config_seen_secrets[ $wp_config_secret_value ] ) ) {
		error_log( "wp-config.php: environment variable $wp_config_secret is missing, shorter than 32 characters or the same as another key - refusing to start." );
		if ( 'cli' === PHP_SAPI ) {
			exit( 1 );
		}
		http_response_code( 500 );
		exit( 'Site configuration error.' );
	}
	$wp_config_seen_secrets[ $wp_config_secret_value ] = true;
	define( $wp_config_secret, $wp_config_secret_value );
}
unset( $wp_config_seen_secrets, $wp_config_secret, $wp_config_secret_value );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
