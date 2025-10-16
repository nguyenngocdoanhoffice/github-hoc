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
define( 'AUTH_KEY',          'h;{ IsxHVz$mWxweU&J>4!s)LkMs{uZk40t>wTqt-QNh<[-bH);C|V>+zWu.aKwI' );
define( 'SECURE_AUTH_KEY',   '7e`+429,(RMxFR[<;JF.q9I2KM2m4=wg8JJiGHZ<u-i_701m|xI4QJ> .C{FKmi{' );
define( 'LOGGED_IN_KEY',     '1~{ dm/HOimgG1nK5z]d7kk78Rt#AL8+3upvC$c 9*.tE!Y]]iGO}>+:2otYU!AA' );
define( 'NONCE_KEY',         'p+:Pzh<}Z$AcVNwN@TKt,q]54n],[_WoZOV/%Qjx][~c701o/7ZMmv,mT1;;YOWM' );
define( 'AUTH_SALT',         ' <_gq=ohx;#q2Dnlx?*)YDYYTZC1z@-t}+(RVvm+7+Do[(ug-=RPC*| $b NE)~k' );
define( 'SECURE_AUTH_SALT',  'y&CamnBR]4@`Ncd^$:,09B ilL{z<ad2Dk)8^>@ye/!a&*+z* %_Ub%Iosn%yy^U' );
define( 'LOGGED_IN_SALT',    'T8Du`9X4H8m>iC?nxg1(-!}~u(,QJ#c%@m:LKm/n3yM0iI,RQ#NTUw8$(r~E~]&w' );
define( 'NONCE_SALT',        'fG[2zV)zI}TcW_bYvAJeOKtAP;c29v_Z&|>6`{b[cKv,m_w(Qig]C=kzmQa/`y#:' );
define( 'WP_CACHE_KEY_SALT', '-XS;%>bns{`&A].;{tuadKiWJqT]7sr,}7g.|qKaZ(hZ8[D ?2a>iBZ-g;^2o-B]' );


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
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
