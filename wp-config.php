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
/** The name of the database for WordPress */
define( 'DB_NAME', 'sql_staging_clg' );

/** Database username */
define( 'DB_USER', 'sql_staging_clg' );

/** Database password */
define( 'DB_PASSWORD', 'b2d3c42615b3a' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'd4pt8rV~JGL=T]L<#yN-IstpAxU[IBH]hTLN6Pumt#yek5B$Oh%qx0m<({07l(c:' );
define( 'SECURE_AUTH_KEY',  '8^(1lNIotRV:%^^LVTN*9i6^g,@adZAM+$NB]:qEaw4u&pP5^YZ|P:=:he4?kVDa' );
define( 'LOGGED_IN_KEY',    's@21+xsETM0gV/HE.sb,rhgHm[)jP8RC1E3FpG2dM1Cm}DespF%3gbjON?Mbs<r3' );
define( 'NONCE_KEY',        'fX@&cSxJC2pZjpO%S^yhs1PInW4a4aG;7sRsUYYBYmJS9R(1b;^0ZKlKCYc?PuWV' );
define( 'AUTH_SALT',        '0jof:)`jFU5Z)k0w5<fIp.(,/DK3E7?`;rQ#OU-:k*M9xf#rU^nzz Y$y=!{9+a0' );
define( 'SECURE_AUTH_SALT', '<|68!(In1g[pO?/Uqqv$lyo4Rw>dZ,j~/>w `EmG|SQ0<!iR!0ttCiE>#uCFvp8}' );
define( 'LOGGED_IN_SALT',   'frD{d$/]dLh_2NXAG~X$K7pL2oGXh.6!K<$2w:L^Rpr~+j(=So%_-J2?Sh&<9_cl' );
define( 'NONCE_SALT',       '010O)P!/_;}u#7.iQ8xkEWm?n oq4LM8O DBv@i]tIo6e+E!0)BJ00!hgiM5QtPh' );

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
$table_prefix = 'aso_';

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
