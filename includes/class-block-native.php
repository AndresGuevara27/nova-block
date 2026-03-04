<?php
declare( strict_types=1 );

namespace Nova\Block;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Block_Native {

    public function register(): void {
        $block_json = NOVA_BLOCK_DIR . 'block/block.json';

        if ( ! file_exists( $block_json ) ) {
            return;
        }

        register_block_type(
            $block_json,
            [
                'render_callback' => [ $this, 'render' ],
            ]
        );
    }

    public function render( array $attributes, string $content ): string {
        ob_start();
        require NOVA_BLOCK_DIR . 'block/render.php';
        return ob_get_clean();
    }
}