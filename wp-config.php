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
define( 'DB_NAME', 'second' );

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
define( 'AUTH_KEY',         '50dicXj>O~s9b{$r&3HgcPn 6E=vX9M_ #)vfe&vr5bOtGGG$#KF*U^u{aTS4D6V' );
define( 'SECURE_AUTH_KEY',  '*NXwiA=tj+o@|EFpc(03;Mb6idH&{*B3)#]wK&1o<`aM_v(bBkp]<P~#K]t5j<FI' );
define( 'LOGGED_IN_KEY',    'cI+Y8=uE@(o9QaOKWpuIr;):pNOO[F[JUHMb3~DE sg?5VL{}d#EtJ6JHWYtV(&j' );
define( 'NONCE_KEY',        '41Q(>gMdw5rzq3NKiD+[ yM(?;zcb{!,*@$.%kDW?RJk[BTIcU1|.va1H._{0SD`' );
define( 'AUTH_SALT',        '@LWdRQeCwh8<C`r|q3q4<V8~=W_y&dY$J]a%i*iwul;+Qz8!T;=U{[!2MkZA`D/k' );
define( 'SECURE_AUTH_SALT', 'P~ea,;&hKMu?,X}@U,!=<ZH-/A2CkAcLK8BD([+{N s-mDWt_ot*hL+Wx9:[Ibmo' );
define( 'LOGGED_IN_SALT',   'F;;K5ezsZtRN0dxB1Vx]i0~&|k5Zh8Ec,a9ux7/_V?]{l# c|[lBLX#Z12:feg0v' );
define( 'NONCE_SALT',       'pQuzvC)Aikn]T^LKLA&HctH,b(b0t~)fHA`iUTD/1xv09vzHi$`dcb~Ny(yI3%rq' );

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
