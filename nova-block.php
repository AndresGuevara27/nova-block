<?php
/**
 * Plugin Name: Nova Block
 * Plugin URI:  https://github.com/AndresGuevara27/nova-block
 * Description: Gutenberg block with ACF and native fallback. Pixel-perfect, editable by marketing without code.
 * Version:     1.0.0
 * Author:      Andres Guevara
 * License:     GPL-2.0-or-later
 * Text Domain: nova-block
 */

declare( strict_types=1 );

namespace Nova\Block;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'NOVA_BLOCK_VERSION', '1.0.0' );
define( 'NOVA_BLOCK_FILE',    __FILE__ );
define( 'NOVA_BLOCK_DIR',     plugin_dir_path( __FILE__ ) );
define( 'NOVA_BLOCK_URL',     plugin_dir_url( __FILE__ ) );

require_once NOVA_BLOCK_DIR . 'includes/class-plugin.php';

add_action( 'plugins_loaded', function (): void {
    Plugin::get_instance()->init();
} );