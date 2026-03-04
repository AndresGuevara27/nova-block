<?php
declare( strict_types=1 );

namespace Nova\Block;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Resolve data source — ACF or native block attributes.
$is_acf = class_exists( 'ACF' ) && function_exists( 'get_field' );

if ( $is_acf ) {
    $raw_sg          = get_field( 'service_groups' );
    $sectors_title   = get_field( 'sectors_title' )     ?: 'Sectors We Serve';
    $raw_sectors     = get_field( 'sectors' );
    $sectors_btn_label = get_field( 'sectors_btn_label' ) ?: 'Learn More';
    $sectors_btn_url = get_field( 'sectors_btn_url' )   ?: '';
    $insights_title  = get_field( 'insights_title' )    ?: 'Featured Insights';
    $insights_subtitle = get_field( 'insights_subtitle' ) ?: 'Explore relevant materials providing insights into our services.';
    $insights_all_label = get_field( 'insights_all_label' ) ?: 'Explore All Resources';
    $insights_all_url = get_field( 'insights_all_url' ) ?: '';
    $raw_insights    = get_field( 'insights' );
    $quote_heading   = get_field( 'quote_heading' )     ?: 'We bring clarity where others see complexity.';
    $quote_body      = get_field( 'quote_body' )        ?: '';
    $quote_author    = get_field( 'quote_author' )      ?: '';
    $quote_image     = get_field( 'quote_image' )       ?: '';
    $quote_btn_label = get_field( 'quote_btn_label' )   ?: 'Contact Us';
    $quote_btn_url   = get_field( 'quote_btn_url' )     ?: '';

    $sector_names = [];
    if ( ! empty( $raw_sectors ) ) {
        foreach ( $raw_sectors as $row ) {
            $sector_names[] = sanitize_text_field( $row['sector_name'] ?? '' );
        }
    }

    $service_groups = ! empty( $raw_sg ) ? $raw_sg : [];
    $insights       = ! empty( $raw_insights ) ? $raw_insights : [];

} else {
    $attrs           = $attributes ?? [];
    $service_groups  = $attrs['serviceGroups']   ?? [];
    $sectors_title   = $attrs['sectorsTitle']    ?? 'Sectors We Serve';
    $sector_names    = array_column( $attrs['sectors'] ?? [], 'name' );
    $sectors_btn_label = $attrs['sectorsBtnLabel'] ?? 'Learn More';
    $sectors_btn_url = $attrs['sectorsBtnUrl']   ?? '';
    $insights_title  = $attrs['insightsTitle']   ?? 'Featured Insights';
    $insights_subtitle = $attrs['insightsSubtitle'] ?? '';
    $insights_all_label = $attrs['insightsAllLabel'] ?? 'Explore All Resources';
    $insights_all_url = $attrs['insightsAllUrl'] ?? '';
    $insights        = $attrs['insights']        ?? [];
    $quote_heading   = $attrs['quoteHeading']    ?? '';
    $quote_body      = $attrs['quoteBody']       ?? '';
    $quote_author    = $attrs['quoteAuthor']     ?? '';
    $quote_image     = $attrs['quoteImage']      ?? '';
    $quote_btn_label = $attrs['quoteBtnLabel']   ?? 'Contact Us';
    $quote_btn_url   = $attrs['quoteBtnUrl']     ?? '';
}

// Fallback preview data when no fields are saved yet.
if ( empty( $service_groups ) ) {
    $service_groups = [
        [
            'sg_title'               => 'Expert Services',
            'sg_icon_url'            => '',
            'sg_description'         => 'Bring together experts with extensive experience in arbitration, litigation, and alternative dispute resolution.',
            'sg_services'            => [
                [ 'svc_label' => 'Delay Experts',     'svc_icon_url' => '', 'svc_url' => '#' ],
                [ 'svc_label' => 'Quantum Experts',   'svc_icon_url' => '', 'svc_url' => '#' ],
                [ 'svc_label' => 'Technical Experts', 'svc_icon_url' => '', 'svc_url' => '#' ],
            ],
            'sg_btn_primary_label'   => 'Submit an Inquiry',
            'sg_btn_primary_url'     => '#',
            'sg_btn_secondary_label' => 'Find an Expert',
            'sg_btn_secondary_url'   => '#',
        ],
        [
            'sg_title'               => 'Claims and Disputes',
            'sg_icon_url'            => '',
            'sg_description'         => 'Claims specialists identify root causes, determine responsibility, and quantify impact with precision.',
            'sg_services'            => [
                [ 'svc_label' => 'Claims Management', 'svc_icon_url' => '', 'svc_url' => '#' ],
                [ 'svc_label' => 'Insurance Services','svc_icon_url' => '', 'svc_url' => '#' ],
                [ 'svc_label' => 'Dispute Resolution','svc_icon_url' => '', 'svc_url' => '#' ],
            ],
            'sg_btn_primary_label'   => 'Submit an Inquiry',
            'sg_btn_primary_url'     => '#',
            'sg_btn_secondary_label' => 'Find an Expert',
            'sg_btn_secondary_url'   => '#',
        ],
    ];
}

if ( empty( $sector_names ) ) {
    $sector_names = [ 'Airports', 'Buildings', 'Data Centres', 'Energy', 'Government', 'Healthcare', 'Hospitality', 'Infrastructure', 'Insurance', 'Marine', 'Rail', 'Residential', 'Utilities' ];
}

if ( empty( $insights ) ) {
    $insights = [
        [ 'ins_image' => '', 'ins_tag' => 'Case Study', 'ins_title' => 'Sample Case Study Title',   'ins_url' => '#' ],
        [ 'ins_image' => '', 'ins_tag' => 'Article',    'ins_title' => 'Sample Article Title',       'ins_url' => '#' ],
        [ 'ins_image' => '', 'ins_tag' => 'Article',    'ins_title' => 'Another Article Title',      'ins_url' => '#' ],
        [ 'ins_image' => '', 'ins_tag' => 'Article',    'ins_title' => 'Fourth Insight Card Title',  'ins_url' => '#' ],
    ];
}

$uid        = 'nova-block-' . ( isset( $block['id'] ) ? esc_attr( $block['id'] ) : uniqid() );
$acc_colors = [ 'var(--nb-acc-1)', 'var(--nb-acc-2)', 'var(--nb-acc-3)' ];
?>

<div class="nova-block-wrap" id="<?php echo esc_attr( $uid ); ?>">

    <!-- SERVICE GROUPS -->
    <div class="nb-section nb-sg-section">
        <div class="nb-inner">
            <h2 class="nb-sg-title">Service Groups</h2>
            <div class="nb-accordion">
                <?php foreach ( $service_groups as $idx => $sg ) :
                    $open      = ( $idx === 0 ) ? ' open' : '';
                    $sg_title  = sanitize_text_field( $sg['sg_title']       ?? '' );
                    $sg_icon   = esc_url( $sg['sg_icon_url']                ?? '' );
                    $sg_desc   = sanitize_textarea_field( $sg['sg_description'] ?? '' );
                    $sg_svc    = $sg['sg_services']                         ?? [];
                    $btn_p_lbl = sanitize_text_field( $sg['sg_btn_primary_label']   ?? 'Submit an Inquiry' );
                    $btn_p_url = esc_url( $sg['sg_btn_primary_url']                 ?? '#' );
                    $btn_s_lbl = sanitize_text_field( $sg['sg_btn_secondary_label'] ?? 'Find an Expert' );
                    $btn_s_url = esc_url( $sg['sg_btn_secondary_url']               ?? '#' );
                    $bg        = $acc_colors[ $idx % 3 ];
                ?>
                <div class="nb-acc-item<?php echo esc_attr( $open ); ?>">
                    <div class="nb-acc-header" onclick="novaBlockToggleAcc(this)" style="background-color:<?php echo esc_attr( $bg ); ?>">
                        <div class="nb-acc-header-left">
                            <?php if ( $sg_icon ) : ?>
                            <div class="nb-acc-icon"><img src="<?php echo $sg_icon; ?>" alt="<?php echo esc_attr( $sg_title ); ?>"></div>
                            <?php endif; ?>
                            <span class="nb-acc-title"><?php echo esc_html( $sg_title ); ?></span>
                        </div>
                        <span class="nb-acc-toggle">&#8963;</span>
                    </div>
                    <div class="nb-acc-panel" style="background-color:<?php echo esc_attr( $bg ); ?>">
                        <div class="nb-acc-panel-inner">
                            <?php if ( $sg_desc ) : ?>
                            <p class="nb-acc-desc"><?php echo esc_html( $sg_desc ); ?></p>
                            <?php endif; ?>
                            <?php if ( ! empty( $sg_svc ) ) : ?>
                            <div class="nb-services-grid">
                                <?php foreach ( $sg_svc as $svc ) :
                                    $svc_label = sanitize_text_field( $svc['svc_label']   ?? '' );
                                    $svc_icon  = esc_url( $svc['svc_icon_url']            ?? '' );
                                    $svc_url   = esc_url( $svc['svc_url']                 ?? '#' );
                                ?>
                                <a href="<?php echo $svc_url; ?>" class="nb-service-item">
                                    <div class="nb-service-icon">
                                        <?php if ( $svc_icon ) : ?>
                                        <img src="<?php echo $svc_icon; ?>" alt="">
                                        <?php endif; ?>
                                    </div>
                                    <span class="nb-service-label"><?php echo esc_html( $svc_label ); ?></span>
                                </a>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            <div class="nb-cta-row">
                                <a href="<?php echo $btn_p_url; ?>" class="nb-btn nb-btn-primary"><?php echo esc_html( $btn_p_lbl ); ?></a>
                                <a href="<?php echo $btn_s_url; ?>" class="nb-btn nb-btn-outline"><?php echo esc_html( $btn_s_lbl ); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- SECTORS -->
    <div class="nb-section nb-sectors-section">
        <div class="nb-inner">
            <h2 class="nb-sectors-title"><?php echo esc_html( $sectors_title ); ?></h2>
            <?php if ( ! empty( $sector_names ) ) :
                $chunk = (int) ceil( count( $sector_names ) / 3 );
                $cols  = [
                    array_slice( $sector_names, 0, $chunk ),
                    array_slice( $sector_names, $chunk, $chunk ),
                    array_slice( $sector_names, $chunk * 2 ),
                ];
            ?>
            <div class="nb-sectors-grid">
                <?php foreach ( $cols as $col ) : ?>
                <div class="nb-sectors-col"><ul>
                    <?php foreach ( $col as $s ) : ?>
                    <li><?php echo esc_html( $s ); ?></li>
                    <?php endforeach; ?>
                </ul></div>
                <?php endforeach; ?>
            </div>
            <ul class="nb-sectors-flat">
                <?php foreach ( $sector_names as $s ) : ?>
                <li><?php echo esc_html( $s ); ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
            <div class="nb-sectors-cta">
                <a href="<?php echo esc_url( $sectors_btn_url ); ?>" class="nb-btn nb-btn-dark-outline"><?php echo esc_html( $sectors_btn_label ); ?></a>
            </div>
        </div>
    </div>

    <!-- INSIGHTS -->
    <div class="nb-section nb-insights-section">
        <div class="nb-inner">
            <div class="nb-insights-header">
                <div class="nb-insights-header-left">
                    <h2><?php echo esc_html( $insights_title ); ?></h2>
                    <?php if ( $insights_subtitle ) : ?>
                    <p><?php echo esc_html( $insights_subtitle ); ?></p>
                    <?php endif; ?>
                </div>
                <a href="<?php echo esc_url( $insights_all_url ); ?>" class="nb-btn nb-btn-dark-outline"><?php echo esc_html( $insights_all_label ); ?></a>
            </div>
            <div class="nb-insights-grid">
                <?php foreach ( $insights as $ins ) :
                    $ins_img   = esc_url( is_array( $ins['ins_image'] ) ? ( $ins['ins_image']['url'] ?? '' ) : ( $ins['ins_image'] ?? '' ) );
                    $ins_tag   = sanitize_text_field( $ins['ins_tag']   ?? '' );
                    $ins_title = sanitize_text_field( $ins['ins_title'] ?? '' );
                    $ins_url   = esc_url( $ins['ins_url']               ?? '#' );
                ?>
                <a href="<?php echo $ins_url; ?>" class="nb-insight-card" target="_blank" rel="noopener">
                    <?php if ( $ins_img ) : ?>
                    <img class="nb-insight-img" src="<?php echo $ins_img; ?>" alt="<?php echo esc_attr( $ins_title ); ?>">
                    <?php else : ?>
                    <div class="nb-insight-img nb-insight-img-placeholder"></div>
                    <?php endif; ?>
                    <div class="nb-insight-tag">
                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <rect x="2" y="1" width="9" height="12" rx="1" stroke="white" stroke-width="1.2"/>
                            <line x1="4" y1="4.5" x2="9" y2="4.5" stroke="white" stroke-width="1.2" stroke-linecap="round"/>
                            <line x1="4" y1="7"   x2="9" y2="7"   stroke="white" stroke-width="1.2" stroke-linecap="round"/>
                            <line x1="4" y1="9.5" x2="7" y2="9.5" stroke="white" stroke-width="1.2" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="2.5" stroke="white" stroke-width="1.2"/>
                            <line x1="13.8" y1="13.8" x2="15" y2="15" stroke="white" stroke-width="1.2" stroke-linecap="round"/>
                        </svg>
                        <?php echo esc_html( $ins_tag ); ?>
                    </div>
                    <div class="nb-insight-title"><?php echo esc_html( $ins_title ); ?></div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- QUOTE -->
    <div class="nb-section nb-quote-section">
        <div class="nb-inner">
            <div class="nb-quote-grid">
                <div class="nb-quote-left">
                    <div class="nb-quote-heading-wrap">
                        <svg class="nb-quote-mark" viewBox="0 0 44 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M0 32V20C0 9 6 2.5 18 0L20.5 4C14.5 5.8 11 9.2 10.5 14H18V32H0Z" fill="#046A78"/>
                            <path d="M24 32V20C24 9 30 2.5 42 0L44.5 4C38.5 5.8 35 9.2 34.5 14H42V32H24Z" fill="#046A78"/>
                        </svg>
                        <h2 class="nb-quote-heading"><?php echo esc_html( $quote_heading ); ?></h2>
                    </div>
                    <p class="nb-quote-body"><?php echo esc_html( $quote_body ); ?></p>
                    <p class="nb-quote-author"><?php echo esc_html( $quote_author ); ?></p>
                    <a href="<?php echo esc_url( $quote_btn_url ); ?>" class="nb-btn nb-btn-primary"><?php echo esc_html( $quote_btn_label ); ?></a>
                </div>
                <div class="nb-quote-right">
                    <?php if ( $quote_image ) : ?>
                    <div class="nb-quote-img-wrap">
                        <img src="<?php echo esc_url( $quote_image ); ?>" alt="<?php echo esc_attr( $quote_author ); ?>">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
(function() {
    window.novaBlockToggleAcc = function( header ) {
        var item = header.closest( '.nb-acc-item' );
        var wrap = item.closest( '.nb-accordion' );
        if ( ! wrap ) return;
        wrap.querySelectorAll( '.nb-acc-item' ).forEach( function( i ) {
            if ( i !== item ) i.classList.remove( 'open' );
        } );
        item.classList.toggle( 'open' );
    };
})();
</script>