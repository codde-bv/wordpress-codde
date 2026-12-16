<?php
/**
 * Blocksy functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Blocksy
 */

if (version_compare(PHP_VERSION, '5.7.0', '<')) {
	require get_template_directory() . '/inc/php-fallback.php';
	return;
}

require get_template_directory() . '/inc/init.php';

function add_custom_fonts() {
	wp_enqueue_style( 'my-styles', WP_CONTENT_URL . '/custom-fonts/include_font.css', array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'add_custom_fonts' );

function my_expand_shortcodes_early( $content ) {
    global $shortcode_tags;

    // Only touch pages that actually use your own shortcodes.
    $tags = array( 'row', 'button', 'spacer', 'check_list', 'extra_wrap' ); // your real list
    $has_ours = false;
    foreach ( $tags as $tag ) {
        if ( has_shortcode( $content, $tag ) ) {
            $has_ours = true;
            break;
        }
    }
    if ( ! $has_ours ) {
        return $content;   // page untouched, stock pipeline
    }

    $backup = $shortcode_tags;

    try {
        // Everything except Smart Slider expands now, before wpautop (10).
        $temp = array();
        foreach ( $shortcode_tags as $tag => $callback ) {
            if ( 0 !== strpos( $tag, 'smartslider' ) ) {
                $temp[ $tag ] = $callback;
            }
        }

        $shortcode_tags = $temp;
        $content        = do_shortcode( $content );
    } finally {
        $shortcode_tags = $backup;   // always restore, even on a fatal
    }

    return $content;
}
add_filter( 'the_content', 'my_expand_shortcodes_early', 9 );

/*
function my_expand_shortcodes_early( $content ) {
    global $shortcode_tags;

    // Nothing to do without a slider: leave the normal pipeline alone.
    if ( false === strpos( $content, '[smartslider' ) ) {
        return $content;
    }

    $backup = $shortcode_tags;

    // Same set of shortcodes, minus Smart Slider.
    $temp = array();
    foreach ( $shortcode_tags as $tag => $callback ) {
        if ( 0 !== strpos( $tag, 'smartslider' ) ) {
            $temp[ $tag ] = $callback;
        }
    }

    $shortcode_tags = $temp;
    $content        = do_shortcode( $content );
    $shortcode_tags = $backup;          // always restore, whatever happened

    return $content;
}
add_filter( 'the_content', 'my_expand_shortcodes_early', 9 );
*/

/**
 * SHORTCODES
 * 
 * These shortcodes were previously provided by Cherry Plugin v1.2.8.1.
 * 
 * This plugin had to be removed on december, 2026.
 * It was no longer maintained and had security issues spotted by BV IT.
 * We chose to reimplement the shortcode it provided that we used.
 */

/* [spacer] */

function spacer_shortcode( $atts ) {
    return '<div class="spacer"></div>';
}
add_shortcode( 'spacer', 'spacer_shortcode' );

/* [clear] */

function clear_shortcode( $atts ) {
    return '<div class="clear"></div>';
}
add_shortcode( 'clear', 'clear_shortcode' );

/* [sm_hr] */

function sm_hr_shortcode( $atts ) {
    return '<div class="sm_hr"></div>';
}
add_shortcode( 'sm_hr', 'sm_hr_shortcode' );

/* [check_list][/check_list] */

function checklist_shortcode( $atts, $content = null ) {
    return '<div class="list styled check-list">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'check_list', 'checklist_shortcode' );

/* [row][/row] */
function row_shortcode( $atts, $content = null ) {
    return '<div class="row">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'row', 'row_shortcode' );

/* [dropcap][/dropcap] */
function dropcap_shortcode( $atts, $content = null ) {
    return '<div class="dropcap">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'dropcap', 'dropcap_shortcode' );

/* [extra_wrap][/extra_wrap] */

function extrawrap_shortcode( $atts, $content = null ) {
    return '<div class="extra-wrap">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'extra_wrap', 'extrawrap_shortcode' );

/* [span3][/span3] and associates: span4, span5, span6, span8, span9 */

function span3_shortcode( $atts, $content = null ) {
    return '<div class="span3">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span3', 'span3_shortcode' );

function span4_shortcode( $atts, $content = null ) {
    return '<div class="span4">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span4', 'span4_shortcode' );

function span5_shortcode( $atts, $content = null ) {
    return '<div class="span5">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span5', 'span5_shortcode' );

function span6_shortcode( $atts, $content = null ) {
    return '<div class="span6">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span6', 'span6_shortcode' );

function span8_shortcode( $atts, $content = null ) {
    return '<div class="span8">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span8', 'span8_shortcode' );

function span9_shortcode( $atts, $content = null ) {
    return '<div class="span9">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span9', 'span9_shortcode' );

function span12_shortcode( $atts, $content = null ) {
    return '<div class="span12">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span12', 'span12_shortcode' );

/* [button][/button] */

function button_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'text'    => '',
        'link'    => '#',
        'style'   => 'default',
        'size'    => '',
        'target'  => '',
        'display' => '',
        'icon'    => 'no',
    ), $atts, 'button' );

    $classes = array( 'btn', 'btn-' . $atts['style'] );

    if ( $atts['size'] ) {
        $classes[] = 'btn-' . $atts['size'];
    }
    if ( $atts['display'] ) {
        $classes[] = 'btn-' . $atts['display'];
    }

    // Icon support: [button icon="fa-star"] adds a Font Awesome icon before the text
    $icon_html = '';
    if ( $atts['icon'] && $atts['icon'] !== 'no' ) {
        $icon_html = '<i class="fa fa-' . sanitize_title( $atts['icon'] ) . '" aria-hidden="true"></i> ';
    }

    $target_attr = '';
    if ( $atts['target'] ) {
        $target_attr = ' target="' . esc_attr( $atts['target'] ) . '"';
    }

    return sprintf(
        '<a href="%1$s" title="%2$s" class="%3$s"%4$s>%5$s%6$s</a>',
        esc_url( $atts['link'] ),
        esc_attr( $atts['text'] ),
        esc_attr( implode( ' ', $classes ) ),
        $target_attr,
        $icon_html,
        $atts['text']
    );
}
add_shortcode( 'button', 'button_shortcode' );
