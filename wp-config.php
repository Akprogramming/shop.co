<?php
/**
 * The base configuration for WordPress
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'shop.co' );
define( 'DB_USER', 'shop-co' );
define( 'DB_PASSWORD', 'Aditya@2005' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts. ** //
define( 'AUTH_KEY',         'jTXke7C2MBf.(Q.>#-+u.TBksgJppO:}vvMJCOy-Pcs}]ov$WA2sY=>$FaX+] .`' );
define( 'SECURE_AUTH_KEY',  'M#&4 xK(9.#)82Dk|^|HfYI9%.@nf1O?@jE9]qxse)L:Kpd,*mSI(M`f=I.9Ald!' );
define( 'LOGGED_IN_KEY',    '`$U>1tt>{GzC*(|Z##Zp`yRcoMg7eu^?Z~k*|RcS!i(70}jX-JkBCI*4LaP&CW7)' );
define( 'NONCE_KEY',        ' 7v-E:@ro],/c&FTMYKAIS]n._EtpghjHfsZ#$/NAHN_(+n%VO<e<D&ZKWJ!76]#' );
define( 'AUTH_SALT',        '@R?D?dw4,!;i~9^-N/*,YyTW5ppHObhZKzq@uc%i[p<MQ^FR9OMn6>n.=S@5h;vM' );
define( 'SECURE_AUTH_SALT', '0i{|g<RIlrkRCo3MG@5*cuMi&}5qhvIpJ|z~l6kQgs`0K(RA,f%FMT*wNfH0dG@[' );
define( 'LOGGED_IN_SALT',   '87~ht2)$lvLgZSXQ2HMw.eoW}3F_7?QYTKTP|_!I^IK:Hl(8FS5gkx-UVVt[|t3Y' );
define( 'NONCE_SALT',       'PCo#ekprdA98sD!FuZu{`;>b2?y6<Aw7>3%eVqo)VCCmUZ(,k#`LRz3.2e$nBa()' );

// ** Table prefix ** //
$table_prefix = 'wp_';

/* ---------------------------------------------------------------------- */
/* DEBUG SETTINGS - FIXES ALL WARNINGS ON SCREEN                          */
/* ---------------------------------------------------------------------- */

define( 'WP_DEBUG', true );            // Enable debugging
define( 'WP_DEBUG_DISPLAY', false );   // Hide warnings/notices on the screen
define( 'WP_DEBUG_LOG', true );        // Log errors to wp-content/debug.log
@ini_set( 'display_errors', 0 );       // Force hide PHP warnings

/* ---------------------------------------------------------------------- */
/* STOP EDITING BELOW THIS LINE                                           */
/* ---------------------------------------------------------------------- */

// Absolute path to the WordPress directory.
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

// Sets up WordPress vars and included files.
require_once ABSPATH . 'wp-settings.php';
