<?php
define( 'WP_CACHE', true );
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', '349825_j12des' );

/** Database username */
define( 'DB_USER', '349825_j12des' );

/** Database password */
define( 'DB_PASSWORD', '7H!qXfjYSp2VRjb' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '@yc/>Jyv!,Yvs6`I#gh|V.$:|K~@f4QP~}n_)&a&J1-YnD1ZB$;r6!~gyI8X}7[j' );
define( 'SECURE_AUTH_KEY',   '|-f J9rBB8f O1Af1ktGfUOUwl}#JtGCb$DSNoiDqZ<?}:^K0C?QvI8ebp}^nL? ' );
define( 'LOGGED_IN_KEY',     'zl,q alBIz#E>jz5cw-h*2HY;L)u<:?S!c,IEk6fPc~n6noo|oL@Eu]MKz#lz}#3' );
define( 'NONCE_KEY',         'H#1Xn69q`qG?hsE1C3Q:1%l4XXV,u@.(&3xuh{7$zh:;Ny0InS]@7f]nFR$#2n^h' );
define( 'AUTH_SALT',         ')29&dC<k=.huR]g}&NLJ$#Oi255LE7~#t[63yM O>Pp%)U15WpiScP9,.agk7^@M' );
define( 'SECURE_AUTH_SALT',  'na}]I$gn26QG%7e7k ihNe-i$D=Tt2/:F Q(P)3:U^GO.?X[^0%C5$xso8%nX-L:' );
define( 'LOGGED_IN_SALT',    '*r9}V;qsHc1&%xAl_X?K<{&_hm7tIFgqyvm9L&_>nIKZ<J`d;<zPs]ZKV,T1pM5t' );
define( 'NONCE_SALT',        'mQ&q5(YSyb^kC6xmacx8;y%2hw)p_!|(i&.K*l*;R!2RE_==!<zM!#WK*40=b_,1' );
define( 'WP_CACHE_KEY_SALT', '_5hC<8{s#~hxcf17HM`>HhKIU,@Tyn5oAYDzMs6#,;hj{LV3T-e;}tZLtxG(+->y' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'aso_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '511af06b4e6eb1d0dd9cbcea9f15c515' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
