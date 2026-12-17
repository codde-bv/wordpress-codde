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

//------------------------------------------------------
// Remove Empty Paragraphs
//
// This filter fix a bug by removing empty paragraph around shortcodes when they expand.
//
// Source: https://github.com/CherryFramework/cherry-plugin/blob/master/includes/plugin-functions.php
//------------------------------------------------------

add_filter('the_content', 'shortcode_empty_paragraph_fix');
function shortcode_empty_paragraph_fix($content) {
	$array = array(
		'<p>['    => '[',
		']</p>'   => ']',
		']<br />' => ']'
	);
	$content = strtr($content, $array);
	return $content;
}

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

function clear_shortcode() {
	return '<div class="clear"></div><!-- .clear (end) -->';
}
add_shortcode('clear', 'clear_shortcode');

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

function row_shortcode( $atts, $content = null, $shortcodename = '' ) {
	extract(shortcode_atts(array(
		'custom_class'  => ''
	), $atts));
	// add divs to the content
	$output = '<div class="row '.$custom_class.'">';
	$output .= do_shortcode($content);
	$output .= '</div><!-- .row (end) -->';

	// $output = apply_filters( 'cherry_plugin_shortcode_output', $output, $atts, $shortcodename );

	return $output;
}
add_shortcode('row', 'row_shortcode');

/* [dropcap][/dropcap] */

function dropcap_shortcode( $atts, $content = null ) {
    return '<span class="dropcap">' . do_shortcode( $content ) . '</span>';
}
add_shortcode( 'dropcap', 'dropcap_shortcode' );

/* [extra_wrap][/extra_wrap] */

function extrawrap_shortcode( $atts, $content = null ) {
    return '<div class="extra-wrap">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'extra_wrap', 'extrawrap_shortcode' );

/* [span2][/span2] and associates: span2 to span10 + span12 */

function span2_shortcode( $atts, $content = null ) {
    return '<div class="span2">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span2', 'span2_shortcode' );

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

function span10_shortcode( $atts, $content = null ) {
    return '<div class="span10">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span10', 'span10_shortcode' );

function span12_shortcode( $atts, $content = null ) {
    return '<div class="span12">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'span12', 'span12_shortcode' );

/* [button][/button] */

function button_shortcode( $atts ) {
    extract(shortcode_atts(
        array(
            'link'    => 'https://www.google.com',
            'text'    => 'Read more',
            'size'    => 'normal',
            'style'   => '',
            'target'  => '_self',
            'display' => '',
            'class'   => '',
            'icon'    => 'no'
        ), $atts));

    $output =  '<a href="'.$link.'" title="'.$text.'" class="btn btn-'.$style.' btn-'.$size.' btn-'.$display.' '.$class.'" target="'.$target.'">';
    if ( $atts['icon'] && $atts['icon'] !== 'no' ) {
        $output .= '<i class="fa fa-' . sanitize_title( $atts['icon'] ) . '" aria-hidden="true"></i> ';
    }
    $output .= $text;
    $output .= '</a><!-- .btn -->';

    /*output = apply_filters( 'cherry_plugin_shortcode_output', $output, $atts, $shortcodename );*/

    return $output;
}
add_shortcode( 'button', 'button_shortcode' );

// [map][/map]
function map_shortcode( $atts, $content = null, $shortcodename = '' ) {
    extract(shortcode_atts(
        array(
            'src'    => '',
            'width'  => '',
            'height' => ''
    ), $atts));

    $output =  '<div class="google-map">';
        $output .= '<iframe src="'.$src.'" frameborder="0" width="'.$width.'" height="'.$height.'" marginwidth="0" marginheight="0" scrolling="no">';
        $output .= '</iframe>';
    $output .= '</div>';

    // $output = apply_filters( 'cherry_plugin_shortcode_output', $output, $atts, $shortcodename );

    return $output;
}
add_shortcode('map', 'map_shortcode');
