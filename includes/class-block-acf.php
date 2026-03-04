<?php
declare( strict_types=1 );

namespace Nova\Block;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Block_ACF {

    public function register(): void {
        if ( ! function_exists( 'acf_register_block_type' ) ) {
            return;
        }

        acf_register_block_type( [
            'name'            => 'nova-block',
            'title'           => 'Nova Block',
            'description'     => 'Pixel-perfect marketing block editable without code.',
            'render_callback' => [ $this, 'render' ],
            'category'        => 'common',
            'icon'            => 'layout',
            'keywords'        => [ 'nova', 'marketing', 'block' ],
            'supports'        => [
                'align'   => [ 'full' ],
                'mode'    => true,
                'preview' => true,
            ],
            'example'         => [
                'attributes' => [ 'mode' => 'preview' ],
            ],
        ] );

        $this->register_field_groups();
    }

    public function render( array $block, string $content = '', bool $is_preview = false ): void {
        require NOVA_BLOCK_DIR . 'block/render.php';
    }

    private function register_field_groups(): void {
        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        acf_add_local_field_group( [
            'key'      => 'group_nova_block',
            'title'    => 'Nova Block Fields',
            'fields'   => $this->get_fields(),
            'location' => [
                [
                    [
                        'param'    => 'block',
                        'operator' => '==',
                        'value'    => 'acf/nova-block',
                    ],
                ],
            ],
        ] );
    }

    private function get_fields(): array {
        return [

            // Service Groups
            [
                'key'        => 'field_service_groups',
                'label'      => 'Service Groups',
                'name'       => 'service_groups',
                'type'       => 'repeater',
                'min'        => 1,
                'max'        => 6,
                'layout'     => 'block',
                'sub_fields' => [
                    [ 'key' => 'field_sg_title',               'label' => 'Title',                   'name' => 'sg_title',               'type' => 'text' ],
                    [ 'key' => 'field_sg_icon_url',            'label' => 'Icon URL',                'name' => 'sg_icon_url',            'type' => 'url' ],
                    [ 'key' => 'field_sg_description',         'label' => 'Description',             'name' => 'sg_description',         'type' => 'textarea', 'rows' => 3 ],
                    [ 'key' => 'field_sg_btn_primary_label',   'label' => 'Primary Button Label',   'name' => 'sg_btn_primary_label',   'type' => 'text' ],
                    [ 'key' => 'field_sg_btn_primary_url',     'label' => 'Primary Button URL',     'name' => 'sg_btn_primary_url',     'type' => 'url' ],
                    [ 'key' => 'field_sg_btn_secondary_label', 'label' => 'Secondary Button Label', 'name' => 'sg_btn_secondary_label', 'type' => 'text' ],
                    [ 'key' => 'field_sg_btn_secondary_url',   'label' => 'Secondary Button URL',   'name' => 'sg_btn_secondary_url',   'type' => 'url' ],
                    [
                        'key'        => 'field_sg_services',
                        'label'      => 'Services',
                        'name'       => 'sg_services',
                        'type'       => 'repeater',
                        'min'        => 1,
                        'max'        => 10,
                        'layout'     => 'table',
                        'sub_fields' => [
                            [ 'key' => 'field_svc_label',    'label' => 'Label',    'name' => 'svc_label',    'type' => 'text' ],
                            [ 'key' => 'field_svc_icon_url', 'label' => 'Icon URL', 'name' => 'svc_icon_url', 'type' => 'url' ],
                            [ 'key' => 'field_svc_url',      'label' => 'URL',      'name' => 'svc_url',      'type' => 'url' ],
                        ],
                    ],
                ],
            ],

            // Sectors
            [ 'key' => 'field_sectors_title',     'label' => 'Sectors Title',      'name' => 'sectors_title',     'type' => 'text' ],
            [ 'key' => 'field_sectors_btn_label', 'label' => 'Sectors Button Label','name' => 'sectors_btn_label', 'type' => 'text' ],
            [ 'key' => 'field_sectors_btn_url',   'label' => 'Sectors Button URL',  'name' => 'sectors_btn_url',   'type' => 'url' ],
            [
                'key'        => 'field_sectors',
                'label'      => 'Sectors',
                'name'       => 'sectors',
                'type'       => 'repeater',
                'layout'     => 'table',
                'sub_fields' => [
                    [ 'key' => 'field_sector_name', 'label' => 'Sector Name', 'name' => 'sector_name', 'type' => 'text' ],
                ],
            ],

            // Insights
            [ 'key' => 'field_insights_title',     'label' => 'Insights Title',       'name' => 'insights_title',     'type' => 'text' ],
            [ 'key' => 'field_insights_subtitle',  'label' => 'Insights Subtitle',    'name' => 'insights_subtitle',  'type' => 'text' ],
            [ 'key' => 'field_insights_all_label', 'label' => 'Insights Button Label','name' => 'insights_all_label', 'type' => 'text' ],
            [ 'key' => 'field_insights_all_url',   'label' => 'Insights Button URL',  'name' => 'insights_all_url',   'type' => 'url' ],
            [
                'key'        => 'field_insights',
                'label'      => 'Insights',
                'name'       => 'insights',
                'type'       => 'repeater',
                'layout'     => 'block',
                'sub_fields' => [
                    [ 'key' => 'field_ins_image', 'label' => 'Image', 'name' => 'ins_image', 'type' => 'image', 'return_format' => 'array' ],
                    [ 'key' => 'field_ins_tag',   'label' => 'Tag',   'name' => 'ins_tag',   'type' => 'text' ],
                    [ 'key' => 'field_ins_title', 'label' => 'Title', 'name' => 'ins_title', 'type' => 'text' ],
                    [ 'key' => 'field_ins_url',   'label' => 'URL',   'name' => 'ins_url',   'type' => 'url' ],
                ],
            ],

            // Quote
            [ 'key' => 'field_quote_heading',   'label' => 'Quote Heading',   'name' => 'quote_heading',   'type' => 'text' ],
            [ 'key' => 'field_quote_body',      'label' => 'Quote Body',      'name' => 'quote_body',      'type' => 'textarea', 'rows' => 4 ],
            [ 'key' => 'field_quote_author',    'label' => 'Quote Author',    'name' => 'quote_author',    'type' => 'text' ],
            [ 'key' => 'field_quote_image',     'label' => 'Quote Image',     'name' => 'quote_image',     'type' => 'image', 'return_format' => 'url' ],
            [ 'key' => 'field_quote_btn_label', 'label' => 'Quote Button Label','name' => 'quote_btn_label','type' => 'text' ],
            [ 'key' => 'field_quote_btn_url',   'label' => 'Quote Button URL', 'name' => 'quote_btn_url',  'type' => 'url' ],
        ];
    }
}