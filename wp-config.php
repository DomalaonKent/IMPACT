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
define( 'DB_NAME', 'impact' );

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
define( 'AUTH_KEY',         '%#>1)v}LZl3cJ,!4D6U|nXLZ$Omm&8Yz_f]9K /O~*TOO6!]/`fx>+,ZT(0S2.OX' );
define( 'SECURE_AUTH_KEY',  '(s [63$|aKP1djK,o_JlPGiZXcri>:1j@-qcc-?>`%|6-t!ll 6Od|J0B-@$$q3;' );
define( 'LOGGED_IN_KEY',    '5S%jA@?`vjG2<E2%{Its8|uvcC(o0xDNYQHVkAL#<gGH@W}M[;.*.>N9x!wLxQbw' );
define( 'NONCE_KEY',        'd7cwZ0kVfD~;@MZs1scAG]&+f%X:fj*,Sr7i8]5DxN0yLu7i9@iLMgzZcu/cE +~' );
define( 'AUTH_SALT',        'oTQ]ruBy*;&%yk(VMS9IKU/eu7wuA*jx^~bED.j*dm^}2Spcuhqch$`J,/TnG[RJ' );
define( 'SECURE_AUTH_SALT', '>vFd/*K+;<}htOIzbal}_t|]@S,~%Ik)z[UcI{$kA&!RxG7F]gF/(}s~ChS%A}>&' );
define( 'LOGGED_IN_SALT',   'xRY`E}ix-Mt0hfnn 2tQcZ^tYO7SkZj0eg*< &StW!cdA003BxHI*GLLi&s9mQ-S' );
define( 'NONCE_SALT',       'k3YsG,+tQDLgS>ucq>cFc/:I$>keVePP$qw`e4_Y;xHZ|z&pN|h9U(jz@3,% %iO' );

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
