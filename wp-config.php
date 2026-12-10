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
define( 'DB_NAME', 'Honey' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'g1dBq8x_WOmn,y.|` <NEwWzc+S}i?VnL:qr!*Qpq?%l%21wThUBM_y|1iE1pLV@' );
define( 'SECURE_AUTH_KEY',  '_r/fo*dcYj*eM>yC3& 6EJ^WXm0z3j9.NKb4cFVnL;VtA8Wq_0t>a$AcGc+^;v5u' );
define( 'LOGGED_IN_KEY',    '-`2;DKPb~p8/_}z6/0S:5|fX- y1r~~1;5}&Pp)|q,E*%.Mu&<2U&%~0?7h([@j~' );
define( 'NONCE_KEY',        'c}WLEu74~6hw&gBVl$QExj*_iVGAi0Y&7oksIbs`~U63hmA1:Q(3|&}quZC7;YiR' );
define( 'AUTH_SALT',        'JKRJy?=nW9&PxT?/J1MA%g[O[|7)*Z|#E1QRedi-x67Q=Y]w=tpa9!5j;ZYKqp9W' );
define( 'SECURE_AUTH_SALT', '@[-2)E,DY7(Vyh`bAJ?.yExpLG^V/(P0&f:Kz#a/XH,nZ4<GIPc{i)!}~6XijwtO' );
define( 'LOGGED_IN_SALT',   '<qI{K1ERXUjgp*8 N&K@S&?O%0Fa^|!DjXVWvXUFH*VRjTZ8P?CH_jSXr*,HhV=.' );
define( 'NONCE_SALT',       ']8u&%]O~hpx<V1p?])$rUGTVal*}UEyj>HQ<QmTE,+.Nm5r8(L[&ojWf1m4Lf,db' );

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
