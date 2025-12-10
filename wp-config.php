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
define( 'DB_NAME', 'newtask' );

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
define( 'AUTH_KEY',         '@J,SC-bhBIAGQtu2r&C}7rQX~U+(Q qu$u@duYK_{Z_cwdO2Q5+V#VC1pbU=*@*B' );
define( 'SECURE_AUTH_KEY',  ' s405X6#!/Z|CGj#%t@L9u5qw$w#TTU<cA1D [Nz?eV)wG]w}>GTC3Ovc,PQQQgl' );
define( 'LOGGED_IN_KEY',    '}&,;uQc`|fm_D}n@NQ$MXV~I1.M`.J#}^e)%#HWR]R!.;}r9.SfR]p80*j9#h}H~' );
define( 'NONCE_KEY',        'p/_R1Ud4b-+z!r,E# e/k~CP]!t?oN=]%KRc~wd!RVNOc96mNK]!j{Lm1P=?V$ld' );
define( 'AUTH_SALT',        '{*),&qS12]PB(Xn)?$vkKT:&(OKs-4`4p,b$1m#;sF,*s8>)gJzb77&|*y_1X9$y' );
define( 'SECURE_AUTH_SALT', 'CCgAZT:vgfz1iHj^:gOej`j~lha(*y@5?]%b,{dj[&r6:-]-==tGS3l:+c}-zqga' );
define( 'LOGGED_IN_SALT',   ']k[!@t}b9{S>_%,=gx&KK=JJ`n}XxMR@PICh|nQ%aoKBeo O[$~#f|m4Sy%}}qEd' );
define( 'NONCE_SALT',       '7b6kMmN3!lKto|2gK^Q*?xgCAeu77j4Z&9q9~0I~p*:fT4ch*vw3+t98BdW%e*!K' );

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
