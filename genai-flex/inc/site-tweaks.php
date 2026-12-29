<?php
/**
 * Site-wide fixes (v1.2.0):
 * - Home page: drop Elementor's global "Kit" class. The home is drawn by the theme, but the Kit's
 *   heading sizes (100px H1, 54px H2, 36px card titles) overrode the theme's design.
 * - One tool listing: /compare/tools/ duplicated /ai-tools/; it now redirects there (301) and
 *   menu links pointing at it are rewritten.
 * - Blog category and use case archives: noindex, follow (thin pages that overlap guides and
 *   tool categories). Links on them are still followed.
 * - Tool and news pages: skip slider, contact-form and widget assets they never use.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_filter( 'body_class', function ( $classes ) {
    if ( is_front_page() ) {
        $classes = array_values( array_filter( $classes, function ( $c ) {
            return 0 !== strpos( $c, 'elementor-kit-' );
        } ) );
    }
    return $classes;
}, 99 );

/** The directory listing URL used across the theme. */
function genai_flex_tools_url() {
    return get_post_type_archive_link( 'ai_tool' ) ?: home_url( '/ai-tools/' );
}

add_action( 'template_redirect', function () {
    $path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    if ( ! preg_match( '#^/compare/tools/?(?:page/(\d+)/?)?$#', $path, $m ) ) {
        return;
    }
    $target = genai_flex_tools_url();
    if ( ! empty( $m[1] ) && (int) $m[1] > 1 ) {
        $target = trailingslashit( $target ) . 'page/' . (int) $m[1] . '/';
    }
    $query = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_QUERY ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    if ( '' !== $query ) {
        $target .= '?' . $query;
    }
    wp_safe_redirect( $target, 301, 'Gen AI Flex' );
    exit;
}, 1 );

add_filter( 'nav_menu_link_attributes', function ( $atts ) {
    if ( ! empty( $atts['href'] ) && preg_match( '#/compare/tools/?$#', (string) wp_parse_url( $atts['href'], PHP_URL_PATH ) ) ) {
        $atts['href'] = genai_flex_tools_url();
    }
    return $atts;
} );

add_action( 'template_redirect', function () {
    if ( is_category() || is_tax( 'use_case' ) ) {
        header( 'X-Robots-Tag: noindex, follow', true );
    }
}, 6 );

add_action( 'wp_enqueue_scripts', 'genai_flex_trim_assets', 999 );
add_action( 'wp_footer', 'genai_flex_trim_assets', 1 );
add_action( 'wp_footer', 'genai_flex_trim_assets', 19 );

/**
 * True when the page is drawn by the theme alone (v1.3.9): the home page, directory and news
 * pages, and any post or page not built with Elementor. Elementor, the slider, the carousel
 * widgets and the contact form are not used there; loading them only slowed the page and
 * threw console errors (elementorFrontendConfig, owlCarousel).
 */
function genai_flex_is_lean_page() {
    if ( is_front_page() || is_singular( [ 'ai_tool', 'ai_news' ] ) || is_post_type_archive( [ 'ai_tool', 'ai_news' ] )
        || is_tax( [ 'tool_category', 'use_case', 'news_topic' ] ) || is_author() || is_search() || is_category() || is_tag() || is_home() ) {
        return true;
    }
    if ( is_singular( [ 'post', 'page' ] ) ) {
        $id = get_queried_object_id();
        return 'builder' !== get_post_meta( $id, '_elementor_edit_mode', true ) && ! is_page( 'submit-tool' );
    }
    return false;
}

/** True when the page shows a Contact Form 7 form. */
function genai_flex_page_has_form() {
    if ( ! is_singular() ) {
        return false;
    }
    $content = (string) get_post_field( 'post_content', get_queried_object_id() );
    return false !== strpos( $content, 'contact-form-7' ) || false !== strpos( $content, 'wpcf7' );
}

function genai_flex_trim_assets() {
    if ( ! genai_flex_is_lean_page() ) {
        // Blog posts never use the slider or the carousel widgets, even when Elementor is on.
        if ( is_singular( 'post' ) ) {
            foreach ( [ 'rs-plugin-settings', 'aimentor-widgets-css' ] as $handle ) {
                wp_dequeue_style( $handle );
            }
            foreach ( [ 'tp-tools', 'revmin', 'aimentor-widgets-js' ] as $handle ) {
                wp_dequeue_script( $handle );
            }
        }
        return;
    }
    $styles  = [ 'rs-plugin-settings', 'aimentor-widgets-css', 'elementor-frontend', 'elementor-post-7', 'elementor-icons', 'swiper', 'e-swiper' ];
    $scripts = [ 'tp-tools', 'revmin', 'aimentor-widgets-js', 'elementor-webpack-runtime', 'elementor-frontend-modules', 'elementor-frontend', 'elementor-waypoints', 'swiper' ];
    if ( ! genai_flex_page_has_form() ) {
        $styles  = array_merge( $styles, [ 'contact-form-7' ] );
        $scripts = array_merge( $scripts, [ 'contact-form-7', 'swv', 'googlesitekit-events-provider-contact-form-7', 'googlesitekit-events-provider-wpforms' ] );
    }
    if ( is_front_page() ) {
        $styles[] = 'elementor-post-' . (int) get_option( 'page_on_front' );
    }
    foreach ( $styles as $handle ) {
        wp_dequeue_style( $handle );
    }
    foreach ( $scripts as $handle ) {
        wp_dequeue_script( $handle );
    }
}
