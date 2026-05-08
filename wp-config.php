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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'MAn!:Ko{,7NH&n#PZU$4VaPyu }hg:6m@9A!_JJ $rX][I-)?-1g:$UC}t]Ux^TQ' );
define( 'SECURE_AUTH_KEY',   'F<fK29r[^)2<5J7(|M$;~R8M.X^ ]?&,zS_|U7T@j]xyCJl{j#%SAS_m@i?oWN#A' );
define( 'LOGGED_IN_KEY',     '91Z3@rp.SqE`cD(V.y8c i^z{nXHz_F7tyZ]*Lb}34*x<e+p-k;rP]qF]LYA}*0j' );
define( 'NONCE_KEY',         '{bYXg:Mth,Q_gKYm|iD#ZiY]+M`]2-dDN^0=?X7}jI&.Qq1C[J9u.VdD/5q3kYN>' );
define( 'AUTH_SALT',         'ya7>xSL3SzoH{#WV&EkmD:~5?ODw)1Bj]u1!FNEbG)dhMnq^2} D9OEXOe%!PH;y' );
define( 'SECURE_AUTH_SALT',  'Kub.+?cI# g`xPo{gN%S4*?{13 61H8}x)yWcwBeR^qU^dEb>@yI_@,4~+Ve~SOK' );
define( 'LOGGED_IN_SALT',    '[Rf%k!M>]4wa#YJk0SwvOpxFg2gCQZt+IM_VmE@|8%([<g~rxvFAW%3u??NKW0bR' );
define( 'NONCE_SALT',        's!=Wk6ifV9AVjHti^^j@~Nw.AzMP!IBKRi1xMj~d/tg5<bz!ZT0v95&H#xn#4GK*' );
define( 'WP_CACHE_KEY_SALT', 's3PU>z]&b2k@viA(YQ@IKeS)XF@nRgEmlOvtHa4{asfXAja1!6!8L^mI@mO!Z9sH' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
define('WPFC_CLEAR_CACHE_AFTER_THEME_UPDATE', true);
define('WP_MEMORY_LIMIT', '768M');
define('WP_MAX_MEMORY_LIMIT', '768M');

define('WPFC_CLEAR_CACHE_AFTER_PLUGIN_UPDATE', true);
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
