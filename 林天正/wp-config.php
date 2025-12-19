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
define( 'DB_NAME', 'sql483328' );

/** Database username */
define( 'DB_USER', 'sql483328' );

/** Database password */
define( 'DB_PASSWORD', 'mfdstB8kFb' );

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
define( 'AUTH_KEY',         '6@(@XBCIjantqYj.(kzuZj)NlM+M6H4gyiD[W7pa979gc/J?*!;ZPx?A=g.Ujb}G' );
define( 'SECURE_AUTH_KEY',  '2pJ~kAk+#_`d8ZS0dG$D1e^;Eir H@rsdo4=;)J Eo0upV`_l&WZ(z9##-n6X}V3' );
define( 'LOGGED_IN_KEY',    '4Fq[+a`;Gl5C3(j`LI.a=:BVyOXI<8{{//gRZRda C=V=_yebGRi6cn0esYOQVL;' );
define( 'NONCE_KEY',        '+pCuD(N{G&z)1[sd(`793sP,%[kQEuTUmKmlOA12(}?DFosc|9YKV-Uv6j4Vo]r#' );
define( 'AUTH_SALT',        '>u_C1/?IC%(K:!BIJpUFnc`e?>q3,uI|b(P?Hw:(J]4p?irYiFqmfwO12p$ ]VWp' );
define( 'SECURE_AUTH_SALT', '~N7iA%el[Lx9hK;`]Iz?)P3j?A}c`[|tCCp*wdApAfXSSe1R8gSG3J_$YU?o%Vru' );
define( 'LOGGED_IN_SALT',   '{IU&]0TJ,n=qHF8UPD`:+6{A+U{,cjgVAWE,F{=;GYoN@.WS?U,(=z<%[duxrt,#' );
define( 'NONCE_SALT',       'H^*tml^M{qF-STF8d;_P!`N?!Q6;+hsKN-@j7.ATT<P>pZpbyn!UMwO@$E7 .p&J' );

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
