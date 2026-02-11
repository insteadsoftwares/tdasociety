<?php
//define('DISABLE_WP_CRON', true);
define( 'WP_CACHE', true );
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'insteads_wp_6r0oy' );

/** MySQL database username */
define( 'DB_USER', 'insteads_tdas' );

/** MySQL database password */
define( 'DB_PASSWORD', 'v5oUJ3#V?+ae' );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '&o[QKzY#>RV-d9y)3)E=Vtf~7tmnJE*`3yer+^F>Pc9~YRs8 - Sru8n,s.6zZh(' );
define( 'SECURE_AUTH_KEY',  'QwgClM@S]-Dwx:4@IoqQaprK{W0-cgz}&C.5as(`lNN|m{@{GacCA$v7l7*>jA9$' );
define( 'LOGGED_IN_KEY',    '3?{EaKzWQyQzi H}+j!,$MBqw^>9y*|C~YR4Vn>c WKLiZkX<$+$}=)`Tyde*5r6' );
define( 'NONCE_KEY',        '}WT?`-Mg_RII-@ R@mb}7-R#rhqqBtzV21sfWt:!,L:6Q/,hC*+W@em4|P?B7h.d' );
define( 'AUTH_SALT',        'U,Ri!z(yS$.9(`lpMwx4Nvr7l=+H^.]rA0[xI1bS-IHF[h.RZwK[w-lWFC 2olcR' );
define( 'SECURE_AUTH_SALT', '<tK0K.=z/s`+gMeP@XRR6V=p!eSBKC7ED6aH6+H4:D_`^ZQ.^9B;,L(Le.)w!|vJ' );
define( 'LOGGED_IN_SALT',   '(|?o`Xq8)qqE<;K6hM;OcXD>j@g#XM5)OUv9yz5Sr&6<ZKhr9K+3Qi&aEE]~9z=h' );
define( 'NONCE_SALT',       'KicE!wD&A^Y%|=CC+8J{lD}(H%iXTg,<NqfduA.<=w{i./Zj CWvkoul-lOi6!Fd' );

/**#@-*/

/**
 * WordPress Database Table prefix.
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define('WP_DEBUG', false);
define('WP_MEMORY_LIMIT', '512M');
define('WP_MAX_MEMORY_LIMIT', '512M');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
