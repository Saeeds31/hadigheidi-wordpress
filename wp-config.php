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
define( 'DB_NAME', 'lkgixyvw_hg' );

/** Database username */
define( 'DB_USER', 'lkgixyvw_hgdu' );

/** Database password */
define( 'DB_PASSWORD', 'IFk~58svV}0)LksO' );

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
define( 'AUTH_KEY',         '~IllKiQl&@;1pep|^@mhbGq8v<lXSGf1W`~WJU49U)mkXgso}{jb:RzrNP?kROR0' );
define( 'SECURE_AUTH_KEY',  '$Z5jxZqPN=o=d{X29a=ouhk^s|)^TZ# ~RT*N}D>D$~O6]wnlU[qRzE]7}&>@%.v' );
define( 'LOGGED_IN_KEY',    'pnt!>h8n@VK!>DlW*Y!&)C0:xauDY*5F3o9We+OS5Ui.B?1Und,r#qA8vgoHu)}-' );
define( 'NONCE_KEY',        '-&rH3#A5B=VPdnz`NvgesN&*_J ayKmCML98gjjZfBJlae9]  (q; &-v@C[BlIJ' );
define( 'AUTH_SALT',        'A:m7KO!Tz+r*s$?@7Je[gqCH7_dpL-p6^1oH#5;vu}3 nNJ,~=NxHKT?kwkeni]-' );
define( 'SECURE_AUTH_SALT', 'h|7wk+/oVLFo/h!l/M]y-LJ6y-aNt~!QOQgz.Mp1H-Ij9d2J6sHM!wX@EH4mQleY' );
define( 'LOGGED_IN_SALT',   'l*C*$>Fr]YdYfQI0ZDp=~hhS&&rxMnAT7Ii6zWBx ?g/|;XH fvqjx@lF_[ANFBd' );
define( 'NONCE_SALT',       'szxNlVEIvKmz{gb~1mi4XXgZ4QW))2fEk/dAa-OEaP)UZ#AT<Fe:]|nhOBqOU^4p' );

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
