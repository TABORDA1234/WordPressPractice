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
define( 'AUTH_KEY',          '73z{v1$fw4I1_E@y{YW{^h#a:yqgKd[w(v1@(tNh(wM!9q6G9V3X*-]U_R8Pdas+' );
define( 'SECURE_AUTH_KEY',   'CB5a_,vF|(Q~PhN|k+PTn317NUjLmf~dzA,@]r.!9m=qVIC/3nO8U&bjQ6G`:[~9' );
define( 'LOGGED_IN_KEY',     '8GS-MN1v:&#_1T-&wgcfKBQW{K6%=*?,K*Zy3@gIs,3a$jvg>A}<,1Oo07q+bFR|' );
define( 'NONCE_KEY',         '3;G`*8v^AbARGMjSOPZW}`@<usUVNYDuvZ8fR&1QNw:vG-.K|Co<0JSFnssD6y-{' );
define( 'AUTH_SALT',         '.u85`TETuzjzc*<~p&Kwm9S&dIr/0D=g! dhKyl>*u*o*N[5DV?!,o;joH/a=v(o' );
define( 'SECURE_AUTH_SALT',  'e%kv[-l(cv^!,G]m)xF{li:6Yz}vTfjX- ,2Em?^k/LQ-Sa$2 dUuQ8FLAKXDhr3' );
define( 'LOGGED_IN_SALT',    '5_^`,G1.x%KHvpKRgxRctm:05Nzg:9iuP3pj9Pebu}Ab/$<mZ|Nc$K]1yo2*1E2e' );
define( 'NONCE_SALT',        'h,(TnsRJ]|,Ik,Nc%GxJc`N%vRe7cZsHw:#dTala~p<YM^9Q#q~d&m)V4QJh czk' );
define( 'WP_CACHE_KEY_SALT', 'Wcz7SO87wF.Cku8 g[j+IhvAJ%Spg#k<D.rsm%MHg*#i#N=lqKK:ga_kc>)-H`HT' );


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
	define( 'WP_DEBUG', true );
}
define('WP_DISABLE_FATAL_ERROR_HANDLER', true);

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
