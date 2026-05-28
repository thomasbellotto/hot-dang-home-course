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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'somewordpress' );

/** Database hostname */
define( 'DB_HOST', 'db:3306' );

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
define('AUTH_KEY',         'D8DOTpWV,5[&3s6L?`F?!F&y@`-2M!fZrF7$Ug#R1^GSfQIl_+c#VxF `Z-+!NGE');
define('SECURE_AUTH_KEY',  ':g[Md(.EXPD-=C_iN4(W+n9;Z!FHPps$B;LZ<KSR4>^/H|iqo^Qn}<X;+d#<S|qm');
define('LOGGED_IN_KEY',    'P?dEV)_um}sR:w5{J+v*`J-S,#;EdU(-t8[K{wg0.EG!yM0M?80qd;1X? w%ck%>');
define('NONCE_KEY',        'kBet;K,8Dib(2oy&E~|pU}x(vteA4kA+Xw<mr`w-[?kUk:jzQ232f11.QJh/jXhm');
define('AUTH_SALT',        '3kGrurNmHsn^|x@ $f+Eng}S)/npgta4oQLa^#BWn_LKB#w006^E2MN+h%aUmetH');
define('SECURE_AUTH_SALT', '2s@.4aMUa@JLf-;!VHBlNH5#1=_YsrI5UnDP6B4^/1|7K*!`7-GJ^vdoHi0VDQ,x');
define('LOGGED_IN_SALT',   '|~ ?3,-aX3&K_ym)LXQY>%<N-[tlgrP#,|kN*19[M%}{L[Jyw_6y3D?@`W;/N}Zt');
define('NONCE_SALT',       'aAb<J$mwDU6u9B8Pp4-(R:K#q~Nv1Cx+-V|!hXZWa!(,y+[%[j*q#tI=JAL39cfD');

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
