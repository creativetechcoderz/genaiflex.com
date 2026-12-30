<?php
/**
 * Primary menu tidy-up for the header (v1.3.13).
 *
 * The menu itself stays editable in Appearance > Menus. This filter only:
 * - gives long labels a short form that fits one row on desktop,
 * - adds AI News after AI Tools when the menu has no news link,
 * - marks "Submit a Tool" as the call-to-action button,
 * - marks the current section (news, tools, blog) as active on inner pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_filter( 'wp_nav_menu_objects', 'genai_flex_primary_menu_objects', 10, 2 );

function genai_flex_primary_menu_objects( $items, $args ) {
    if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
        return $items;
    }

    $short = [
        'browse ai tools'     => 'AI Tools',
        'about gen ai flex'   => 'About',
        'contact gen ai flex' => 'Contact',
        'compare ai tools'    => 'Compare',
    ];

    $news_url  = get_post_type_archive_link( 'ai_news' );
    $tools_url  = get_post_type_archive_link( 'ai_tool' );
    $tools_path = $tools_url ? untrailingslashit( (string) wp_parse_url( $tools_url, PHP_URL_PATH ) ) : '';
    $has_news  = false;
    $out       = [];

    foreach ( $items as $item ) {
        $key = strtolower( trim( wp_strip_all_tags( $item->title ) ) );
        if ( isset( $short[ $key ] ) ) {
            $item->title = $short[ $key ];
        }

        $path = (string) wp_parse_url( $item->url, PHP_URL_PATH );
        if ( $news_url && untrailingslashit( $path ) === untrailingslashit( (string) wp_parse_url( $news_url, PHP_URL_PATH ) ) ) {
            $has_news = true;
        }
        if ( false !== strpos( $path, 'submit-tool' ) ) {
            $item->classes[] = 'menu-cta';
        }
        if ( in_array( 'menu-item-home', (array) $item->classes, true ) ) {
            $item->classes[] = 'menu-home';
        }

        // Highlight the section the visitor is in.
        $active = false;
        $is_tools_link = 'AI Tools' === $item->title || in_array( untrailingslashit( $path ), array_filter( [ '/ai-tools', '/compare/tools', $tools_path ] ), true );
        if ( $is_tools_link && ( is_singular( 'ai_tool' ) || is_tax( [ 'tool_category', 'use_case' ] ) ) ) {
            $active = true;
        }
        if ( false !== strpos( $path, '/blog' ) && is_singular( 'post' ) ) {
            $active = true;
        }
        if ( $active ) {
            $item->classes[] = 'current-menu-ancestor';
        }

        $out[] = $item;
    }

    if ( ! $has_news && $news_url ) {
        $news                   = new stdClass();
        $news->ID               = 990001;
        $news->db_id            = 990001;
        $news->menu_item_parent = 0;
        $news->object_id        = 0;
        $news->object           = 'ai_news';
        $news->type             = 'post_type_archive';
        $news->type_label       = 'AI News';
        $news->title            = 'AI News';
        $news->url              = $news_url;
        $news->target           = '';
        $news->attr_title       = '';
        $news->description      = '';
        $news->xfn              = '';
        $news->status           = 'publish';
        $news->current          = is_post_type_archive( 'ai_news' );
        $news->classes          = [ 'menu-item', 'menu-item-type-post_type_archive', 'menu-news' ];
        if ( is_post_type_archive( 'ai_news' ) || is_singular( 'ai_news' ) || is_tax( 'news_topic' ) ) {
            $news->classes[] = is_post_type_archive( 'ai_news' ) ? 'current-menu-item' : 'current-menu-ancestor';
        }

        // Place it right after the AI Tools link, or second if that is missing.
        $pos = 1;
        foreach ( $out as $i => $item ) {
            $item_path = untrailingslashit( (string) wp_parse_url( $item->url, PHP_URL_PATH ) );
            if ( 'AI Tools' === $item->title || '/ai-tools' === $item_path || ( $tools_path && $item_path === $tools_path ) ) {
                $pos = $i + 1;
                break;
            }
        }
        array_splice( $out, $pos, 0, [ $news ] );
    }

    // Keep menu_order in step with the new order.
    foreach ( $out as $i => $item ) {
        $item->menu_order = $i + 1;
    }

    return $out;
}
