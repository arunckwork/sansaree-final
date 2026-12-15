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
define( 'DB_NAME', 'sansareefinal' );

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
define( 'AUTH_KEY',         '`RwAG;xRZg3F#PZvDr/)/Nr92^?YaHwaxCEDKU;Ssuv.-6[IiK@47L3GrGwduI#[' );
define( 'SECURE_AUTH_KEY',  '}+h-|w(QCvJw`iUW:09-6pK[4WaB{-tNb2~>@;aeT7<tVy`:?3&co!q@cobo  PM' );
define( 'LOGGED_IN_KEY',    '4GvU]}0w6pr$Bp3J7!Lqy{zr`wIpx?VQ<(INh!1a$e/Jzw/)U<]Y%~kSDY0]/)Hn' );
define( 'NONCE_KEY',        'h G3[fJ< vfV4S;{;F+DCtapMA#D{yc!6Nn[{n/7Lkt:SaG2N1S:BBXWxa|%.Rxr' );
define( 'AUTH_SALT',        's`t,vhBXcw-.a9z/-m;Zt(wvX3sSY3XOvn`z.7_<4[=lf@367HG~vDbnvcI@42Gh' );
define( 'SECURE_AUTH_SALT', ' }x(6mU5!xKld9dVx.~Tp)UMH./(I)zbIGCwQ)<w@7Mwf5pyjBp^et7jCeiRZUPz' );
define( 'LOGGED_IN_SALT',   '>qTZ/8.}S06N5Za3#ZeDX?]YNRGaWt0=t,Z#9I+}4!{.J>Ew)@w 7YR~6MCp5B#$' );
define( 'NONCE_SALT',       'W.M~P!{ms87?9o@QCD4p_4<NWyg$5&Tm,x9q4$5Q8^!&xJg}O,&O#+<91jtG&N&U' );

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
$table_prefix = 'ss_';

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
