<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u128319866_g0IKw' );

/** Database username */
define( 'DB_USER', 'u128319866_sheea' );

/** Database password */
define( 'DB_PASSWORD', 'zXR1kW7XQR' );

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
define( 'AUTH_KEY',          ')_.,:W8F|9+64*o}ygm1@O`9]IDr|b{~%yVXl#rGZY]YW;_ff@*Dep.;85sUCQ5*' );
define( 'SECURE_AUTH_KEY',   '`AV6 Hgnx?7S|TP!YDZFdxFS-WA4V];i_vJ*~)?>DXO1Oh(=;cEZpua>=j]3m~U/' );
define( 'LOGGED_IN_KEY',     'z, I;_B)ak)q6?Yt2WYP^sqH|t+]yf!P>tB!/l+UGF=2+w+3_9E<w_[+J:*}iGle' );
define( 'NONCE_KEY',         'dYa2&)])2kEd{cShI{x.lV-5b9M,)fCgv]?T~x6!invo|%_Y!x!:ZT @U.)md:U)' );
define( 'AUTH_SALT',         '}7!gz-2Z`:l <,%1NC*0m+T>mq{nBGA>;k 9P{UOrB*w6^x*Bem?!9B;m2M2!if6' );
define( 'SECURE_AUTH_SALT',  'c#]+SJg0M{9k5jj,!n(.}kn|#pexy3py2xb%{w_VMUx[IAZhU5v]1PnYb|-Gbb>f' );
define( 'LOGGED_IN_SALT',    'R*?>4JC^g_UfM%C}%zi:Ve%l$Zu7G{mR#X}TMr}9{:t~bOd28G?rQy$ +n_{69!r' );
define( 'NONCE_SALT',        '@yJqLM#I:~2Y=+OBYeg9k#U<B?e}e /foI=gMNMT&<y[[!|ywBQyjN;,IO]21APs' );
define( 'WP_CACHE_KEY_SALT', '}nFlD.b?Y0k mvwt%<x`emC*Q|RcGvb 6xQ-r+1!|cD3ZJ1q9[<$j=a)HyhmyHoi' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '3a755e998e144a5057f0e5296992ebf8' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
