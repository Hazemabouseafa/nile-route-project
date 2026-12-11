<?php
define( 'DB_NAME', 'nile_route' );
define( 'DB_USER', 'sqlite' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'DB_ENGINE', 'sqlite' );
define( 'DB_PATH', 'C:/Users/w.i/Documents/Codex/2026-12-10/files-pasted-by-the-user-project/work/site-data/nile-route.sqlite' );
define( 'WP_HOME', 'http://localhost:4367' );
define( 'WP_SITEURL', 'http://localhost:4367' );
define( 'AUTH_KEY', 'a57202770e866ba0f72f81849e2261f0807138e9c3cd12fa30de595ca5ac491872c056e1dfcfc595bb11e92c25db5696' );
define( 'SECURE_AUTH_KEY', '00ee8dc3a759b2f47424308c548955472956e1db66f7e385d63deb79588a0883961a4bf9b6a00b85ba2a391885316e5d' );
define( 'LOGGED_IN_KEY', '105aab1a45993edba37fb46a942d2449835a2069d2704761ecbae816610a7473878e7975e4bc682e0ac49f3e0f5db4af' );
define( 'NONCE_KEY', 'cc714a1544bd4d187bf722be046d7bce7ebbc1c741e0dcd7fee78ad73c60908d9cadb1ce56c019b9f070a464d0139bca' );
define( 'AUTH_SALT', '16f96b6c02dc5c2afef5591772c7bff5a2914aa1a858acba26e79ff33494a29398648e1f48886cfb97655e5196cb7692' );
define( 'SECURE_AUTH_SALT', '1761a548b47a952c0e8a2c6e3ec9b5c41f17dffd9c04b0fc978f40a0f111e944076f3cd0cca4b5cbd918099de0796ad2' );
define( 'LOGGED_IN_SALT', '8af030abd34fb80a5509f892afb12b7c8dbd9301465bbaae32ad0d51c86435a9c812de3ca9f8d16f7c12a9f2c8bc214a' );
define( 'NONCE_SALT', 'dd6e6eeb221fa3431c726d65f199b3019c16cce9daa25a1b09042a1362f8a58a971d10799ab0472277ce8528638f2725' );
$table_prefix = 'wp_';
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', __DIR__ . '/' ); }
require_once ABSPATH . 'wp-settings.php';