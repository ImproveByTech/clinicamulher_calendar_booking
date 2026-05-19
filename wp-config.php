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
define( 'DB_NAME', 'u907992600_y6g49' );

/** Database username */
define( 'DB_USER', 'u907992600_bQ1VO' );

/** Database password */
define( 'DB_PASSWORD', 'Yvz0beF5Mt' );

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
define( 'AUTH_KEY',          'E,t iQoh%.>yH48;s<LIH~jJ!z8JZX?qm,hK!L]Ha1D_+?LW]ytX[bD}nG6S,QW|' );
define( 'SECURE_AUTH_KEY',   'U0nHHjH*Lsb7Fnkh4v6(wX`sguOarj1=Sk,Q#vZ^89bwGsj7qY:`b{RZm8q),ptZ' );
define( 'LOGGED_IN_KEY',     '@|XvF>>>-xD[Jp%]tA<x8Bs&gm(;:P`[&uHNe3&1nbBK}r^VDzf[oO`_<HC~@Kx{' );
define( 'NONCE_KEY',         'Q/pc<N|hB]CR5T{V*U#c/|*GS7$Kj&~sov~i?tw_Z&onpO2Mh;Y]FQNE~#r+KM&T' );
define( 'AUTH_SALT',         'j6AtAMC>FK_oi<k^.y%4Q9WJ%lncruQzgnf`84)TSkSY(P)l38Z=3~_`Ti-Ru6E$' );
define( 'SECURE_AUTH_SALT',  'q9%z1AP@|Yelg07s$P9[Vk7F1)P={rml:v5SVuTB<qwbvUnK$rNzs*~@nc/:+5#-' );
define( 'LOGGED_IN_SALT',    'xRh-Z>d@hWVE3k5?I=Jzmdn76SKV-A&}_V=S@FSBeP,%|!bd/7[T[E6i2k|l@CYO' );
define( 'NONCE_SALT',        '%>sXVr%ef{7A5):1Z*W&>Jh+i6+S~;10RIt !8*puTv,]+6-oSs%07lHQP7tZ@6v' );
define( 'WP_CACHE_KEY_SALT', 'BHon}y)s%*?o.?(mQaHS:Avy,8w ]0A!o{?Ep}^PI)N/{00I$j[KKp4Bw5Q,s7=?' );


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
//if ( ! defined( 'WP_DEBUG' ) ) {
	define('WP_DEBUG', true);
	// Habilita o registro de depuração no arquivo /wp-content/debug.log
	define('WP_DEBUG_LOG', true);

	// Desativa a exibição de erros e avisos
	define('WP_DEBUG_DISPLAY', true); 
	//@ini_set('display_errors', 0);
//}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'bcf0fb89f51657f1c9db43de36a67cff' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
