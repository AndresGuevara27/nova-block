<?php
declare( strict_types=1 );

namespace Nova\Block;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Plugin {

    private static ?Plugin $instance = null;

    public static function get_instance(): static {
        if ( null === static::$instance ) {
            static::$instance = new static();
        }
        return static::$instance;
    }

    private function __construct() {}

    public function init(): void {
        $this->load_dependencies();
        $this->register_hooks();
    }

    private function load_dependencies(): void {
        require_once NOVA_BLOCK_DIR . 'includes/class-assets.php';

        if ( class_exists( 'ACF' ) ) {
            require_once NOVA_BLOCK_DIR . 'includes/class-block-acf.php';
        } else {
            require_once NOVA_BLOCK_DIR . 'includes/class-block-native.php';
        }
    }

    private function register_hooks(): void {
        $assets = new Assets();
        add_action( 'enqueue_block_assets',        [ $assets, 'enqueue_frontend' ] );
        add_action( 'enqueue_block_editor_assets', [ $assets, 'enqueue_editor' ] );

        if ( class_exists( 'ACF' ) ) {
            $block = new Block_ACF();
            add_action( 'acf/init', [ $block, 'register' ] );
        } else {
            $block = new Block_Native();
            add_action( 'init', [ $block, 'register' ] );
        }
    }
}