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
define( 'DB_NAME', 'bw_db' );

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
define('AUTH_KEY',         'bq2[Msel^<ZLL73xMCz%-EW+}k86n+hj%?9^teKll3~oGg.kx}3x-x(GR 3mv.Fk');
define('SECURE_AUTH_KEY',  'o-+os`eT|ux<[?{q#%WN|POo0szSHY1!X+Hbh/3pf+]5p]b5|B%mj~-EdR`hEz.}');
define('LOGGED_IN_KEY',    '6/MQQFsC8u.%<Iwf)CeBmJg}LYFOv@q)n+b|}0?L!,Hf%b/Livy~o? WfrETMVzJ');
define('NONCE_KEY',        'SL#Ol7x:+$YTge3U;1Uc1dU/$,_|%np+|;Mh(U|3y~~6k|<Q2}|p$D[4XzeWxi>Y');
define('AUTH_SALT',        'xkT8,}qz[^p8<fn_T a91bD1^twMk,%/<>`=8kiK9]Cdj-|?9-Eb)5+s+eW8|,BG');
define('SECURE_AUTH_SALT', 'DG-7d58yC;f2 ZGdiF}T]-8DCEZalDS?<&7A!QNl@@v?PVjdv;R/D?[U($pzP}Ul');
define('LOGGED_IN_SALT',   'yhvk+2Vr>QAHz$NhF*[AV4)W_0XW4bv[#]h+M :_[WFn%Q!->ls?O/P*E6+?y.YR');
define('NONCE_SALT',       'Y0B p$APZkrY-kO-54$8+t*9HKRK:Nm]r- cg,Kssgo7 )N$R(Yz5QpgA@eRF7-(');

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
$table_prefix = 'bw_';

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
