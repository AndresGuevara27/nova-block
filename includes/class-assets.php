<?php
declare( strict_types=1 );

namespace Nova\Block;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Assets {

    public function enqueue_frontend(): void {
        wp_enqueue_style(
            'nova-block-frontend',
            NOVA_BLOCK_URL . 'assets/frontend.css',
            [],
            NOVA_BLOCK_VERSION
        );

        wp_enqueue_script(
            'nova-block-frontend',
            NOVA_BLOCK_URL . 'assets/frontend.js',
            [],
            NOVA_BLOCK_VERSION,
            true
        );
    }

    public function enqueue_editor(): void {
        $asset_file = NOVA_BLOCK_DIR . 'build/editor.asset.php';
        $asset      = file_exists( $asset_file ) ? require $asset_file : [ 'dependencies' => [], 'version' => NOVA_BLOCK_VERSION ];

        wp_enqueue_script(
            'nova-block-editor',
            NOVA_BLOCK_URL . 'build/editor.js',
            $asset['dependencies'],
            $asset['version'],
            true
        );

        wp_enqueue_style(
            'nova-block-editor',
            NOVA_BLOCK_URL . 'block/editor.css',
            [ 'wp-edit-blocks' ],
            NOVA_BLOCK_VERSION
        );
    }
}