<?php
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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wpLA2026' );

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
define( 'AUTH_KEY',         'EW;)#sQ:S3)(aHB>|0kE]&jYBN:G;7+(R3/6XdvgFGZ~gM6YKmB(#D](zQ&)v:Y}' );
define( 'SECURE_AUTH_KEY',  'J(FV}whB3fB2}^kU>26]E}`==:0f&)malW{Zy5T#]oMg[~r6/xb+hjl&jt;2a_mh' );
define( 'LOGGED_IN_KEY',    '9rQHxoK=X5IW-I[OWqcHi{tmWLik%h ic?=3i/b;e~p9bW_&Y226vedFv1]9]Zf&' );
define( 'NONCE_KEY',        'KLDphW7 ktQsghBq?<60(8SrAwRS$2TiUb7X)R$,2LJ)d2oyIrkdm?Abkj$R06$]' );
define( 'AUTH_SALT',        ' vv%R5Bf@*?Q@vmJN4$I5yK {|xzkXhu}XK9=>t^84[]h45 wd9H2*1XOoyEhqXt' );
define( 'SECURE_AUTH_SALT', 'AJw&gt[i!QqZeHtcI`J`ZGuFc}RnXzw!K]})i8M U&MJM^x/VtiX[uo<s/EF|{k^' );
define( 'LOGGED_IN_SALT',   ']]dq?R2EU64wBj$F{?nWoXj]wQ0_.f0*bv;(^heeJr&g~(a~+Hs#ZNZq]vSJ]h4z' );
define( 'NONCE_SALT',       's[y2YWoffPH*~etjJH/Nciq8+UUGz4*#7*N ++VttL31yM-[!kUxTSDIWN)H-&iM' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
