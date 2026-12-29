<?php
/**
 * On-page SEO helpers (v1.2.0):
 * - empty archives answer with "noindex, follow" so thin pages stay out of search;
 * - clearer titles and H1s for tool categories and use cases (they shared names before);
 * - titles for the AI Tools and AI News listings;
 * - tools named in a blog guide are linked from the guide, and tool pages link back to guides;
 * - no 1970 "lastmod" dates in AIOSEO's taxonomy sitemaps.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ---------------------------------------------------------------------------
 * Empty category, tag, topic, tool category and use case pages: noindex, follow.
 * Sent as a header, so it works alongside AIOSEO's own robots meta tag.
 * ------------------------------------------------------------------------- */
add_action( 'template_redirect', function () {
    if ( ( is_category() || is_tag() || is_tax() ) && ! have_posts() ) {
        header( 'X-Robots-Tag: noindex, follow', true );
    }
}, 5 );

/* ---------------------------------------------------------------------------
 * Names for tool categories and use cases. Several use cases had the same name as a
 * tool category ("Productivity", "Coding & Development"), which gave two pages the same
 * title and H1. Tool categories now read "AI ... Tools"; use cases read "AI Tools for ...".
 * ------------------------------------------------------------------------- */
function genai_flex_term_heading( $term = null ) {
    $term = $term ?: get_queried_object();
    if ( ! $term instanceof WP_Term ) {
        return '';
    }
    $name = genai_flex_plain_text( $term->name );
    if ( 'tool_category' === $term->taxonomy ) {
        $labels = [
            'chatbots-assistants' => 'AI Chatbots & Assistants',
            'coding-development'  => 'AI Coding & Development Tools',
            'design-ui'           => 'AI Design & UI Tools',
            'image-generation'    => 'AI Image Generators',
            'productivity'        => 'AI Productivity Tools',
            'research-data'       => 'AI Research & Data Tools',
            'video-animation'     => 'AI Video & Animation Tools',
            'writing-content'     => 'AI Writing & Content Tools',
            'audio-music'         => 'AI Audio & Music Tools',
            'marketing-seo'       => 'AI Marketing & SEO Tools',
        ];
        return $labels[ $term->slug ] ?? $name . ' AI Tools';
    }
    if ( 'use_case' === $term->taxonomy ) {
        return 'AI Tools for ' . $name;
    }
    return $name;
}

/** True when AIOSEO is about to use its default "Term - Gen AI Flex" title (so owner-set titles win). */
function genai_flex_is_default_title( $title, $base ) {
    $plain = genai_flex_plain_text( $title );
    $base  = genai_flex_plain_text( $base );
    return '' === $plain || $plain === $base || $plain === $base . ' - Gen AI Flex' || $plain === $base . ' | Gen AI Flex';
}

add_filter( 'aioseo_title', function ( $title ) {
    if ( is_paged() ) {
        return $title;
    }
    if ( is_tax( [ 'tool_category', 'use_case' ] ) ) {
        $term = get_queried_object();
        if ( $term instanceof WP_Term && genai_flex_is_default_title( $title, $term->name ) ) {
            return genai_flex_term_heading( $term ) . ' | Gen AI Flex';
        }
    } elseif ( is_post_type_archive( 'ai_tool' ) && genai_flex_is_default_title( $title, 'AI Tools' ) ) {
        return 'Browse All AI Tools: Plans, Pricing & Features | Gen AI Flex';
    } elseif ( is_post_type_archive( 'ai_news' ) && genai_flex_is_default_title( $title, 'AI News' ) ) {
        return 'Latest AI News: Launches, Tool Updates & Policy';
    }
    return $title;
}, 25 );

/* ---------------------------------------------------------------------------
 * Directory tools named in a piece of text (blog guides).
 * ------------------------------------------------------------------------- */

/** Names a tool is written as: "Grok Build (formerly Cursor)" → Grok Build, Cursor; "Canva AI" → also Canva. */
function genai_flex_tool_aliases( $title ) {
    $title   = genai_flex_plain_text( $title );
    $aliases = [];
    if ( preg_match( '/^(.*?)\s*\((?:formerly\s+)?([^)]+)\)\s*$/i', $title, $m ) ) {
        $aliases[] = trim( $m[1] );
        $aliases[] = trim( $m[2] );
    } else {
        $aliases[] = $title;
    }
    foreach ( $aliases as $alias ) {
        if ( preg_match( '/^(.{4,})\s+AI$/', $alias, $m ) ) {
            $aliases[] = $m[1];
        }
        if ( preg_match( '/^Google\s+(.{4,})$/', $alias, $m ) ) {
            $aliases[] = $m[1];
        }
    }
    return array_values( array_unique( array_filter( $aliases ) ) );
}

/**
 * Published tools whose name appears in the text, in order of first mention.
 *
 * @return WP_Post[]
 */
function genai_flex_tools_in_text( $html, $limit = 12 ) {
    $text = ' ' . genai_flex_plain_text( $html ) . ' ';
    if ( '' === trim( $text ) ) {
        return [];
    }
    $tools = get_posts( [
        'post_type'      => 'ai_tool',
        'post_status'    => 'publish',
        'posts_per_page' => 200,
        'no_found_rows'  => true,
    ] );
    $found = [];
    foreach ( $tools as $tool ) {
        $first = null;
        foreach ( genai_flex_tool_aliases( $tool->post_title ) as $alias ) {
            if ( preg_match( '/(?<![\p{L}\p{N}_-])' . preg_quote( $alias, '/' ) . '(?![\p{L}\p{N}_-])/u', $text, $m, PREG_OFFSET_CAPTURE ) ) {
                $first = null === $first ? $m[0][1] : min( $first, $m[0][1] );
            }
        }
        if ( null !== $first ) {
            $found[ $tool->ID ] = [ $first, $tool ];
        }
    }
    uasort( $found, function ( $a, $b ) {
        return $a[0] <=> $b[0];
    } );
    return array_slice( array_column( array_values( $found ), 1 ), 0, $limit );
}

/** Blog guides that name a tool (used on tool pages). */
function genai_flex_guides_for_tool( $tool_id, $limit = 3 ) {
    $aliases = genai_flex_tool_aliases( get_the_title( $tool_id ) );
    $guides  = [];
    foreach ( $aliases as $alias ) {
        $query = get_posts( [
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 10,
            's'              => $alias,
            'no_found_rows'  => true,
        ] );
        foreach ( $query as $post ) {
            if ( isset( $guides[ $post->ID ] ) ) {
                continue;
            }
            $text = ' ' . genai_flex_plain_text( $post->post_title . ' ' . $post->post_content ) . ' ';
            if ( preg_match( '/(?<![\p{L}\p{N}_-])' . preg_quote( $alias, '/' ) . '(?![\p{L}\p{N}_-])/u', $text ) ) {
                $guides[ $post->ID ] = $post;
            }
        }
    }
    return array_slice( array_values( $guides ), 0, $limit );
}

/* ---------------------------------------------------------------------------
 * AIOSEO taxonomy sitemaps showed lastmod 1970-01-01 for every term. A wrong date is
 * worse than none, so drop it. (If AIOSEO renames this filter, nothing breaks.)
 * ------------------------------------------------------------------------- */
add_filter( 'aioseo_sitemap_terms', function ( $entries ) {
    if ( ! is_array( $entries ) ) {
        return $entries;
    }
    foreach ( $entries as $i => $entry ) {
        if ( is_array( $entry ) && isset( $entry['lastmod'] ) && 0 === strpos( (string) $entry['lastmod'], '1970' ) ) {
            unset( $entries[ $i ]['lastmod'] );
        }
    }
    return $entries;
} );

/* ---------------------------------------------------------------------------
 * Sitemaps list only pages Google may index (v1.3.2): blog categories and use cases
 * answer "noindex, follow" (inc/site-tweaks.php) and /compare/tools/ redirects to
 * /ai-tools/, so none of them belongs in a sitemap.
 * ------------------------------------------------------------------------- */
// Note: do NOT use aioseo_sitemap_exclude_terms here. AIOSEO then also drops every post
// filed under those terms, which emptied the tool and blog post sitemaps (v1.3.2 bug).
// The category and use case sitemaps are simply left out of the index (filter below).

add_filter( 'aioseo_sitemap_exclude_posts', function ( $ids, $type = '' ) {
    $ids     = array_map( 'intval', (array) $ids );
    $compare = get_page_by_path( 'compare/tools', OBJECT, 'page' );
    if ( $compare ) {
        $ids[] = (int) $compare->ID;
    }
    return array_values( array_unique( $ids ) );
}, 20, 2 );

add_filter( 'aioseo_sitemap_indexes', function ( $indexes ) {
    if ( ! is_array( $indexes ) ) {
        return $indexes;
    }
    foreach ( $indexes as $i => $index ) {
        $loc = is_array( $index ) ? (string) ( $index['loc'] ?? '' ) : '';
        if ( preg_match( '#/(category|use_case)-sitemap\d*\.xml$#', $loc ) ) {
            unset( $indexes[ $i ] );
        }
    }
    return array_values( $indexes );
}, 20 );

/* ---------------------------------------------------------------------------
 * News topic and author titles and descriptions (v1.3.2).
 * ------------------------------------------------------------------------- */
add_filter( 'aioseo_title', function ( $title ) {
    if ( is_paged() ) {
        return $title;
    }
    $object = get_queried_object();
    if ( is_tax( 'news_topic' ) && $object instanceof WP_Term && genai_flex_is_default_title( $title, $object->name ) ) {
        return genai_flex_plain_text( $object->name ) . ': Latest AI News | Gen AI Flex';
    }
    if ( is_author() && $object instanceof WP_User && genai_flex_is_default_title( $title, $object->display_name ) ) {
        $job = function_exists( 'genai_flex_author_job_title' ) ? genai_flex_author_job_title( $object->ID ) : '';
        return $object->display_name . ( $job ? ', ' . $job . ' and Editor' : '' ) . ' | Gen AI Flex';
    }
    return $title;
}, 26 );

/** Author pages: a description of at most 155 characters, cut at a sentence or word. */
add_filter( 'aioseo_description', function ( $description ) {
    if ( ! is_author() ) {
        return $description;
    }
    $text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $description ) ) );
    if ( mb_strlen( $text ) <= 155 ) {
        return $description;
    }
    $cut = mb_substr( $text, 0, 155 );
    $dot = mb_strrpos( $cut, '. ' );
    if ( false !== $dot && $dot > 80 ) {
        return mb_substr( $cut, 0, $dot + 1 );
    }
    return rtrim( mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) ), ' ,;:' ) . '…';
}, 30 );

/* ---------------------------------------------------------------------------
 * Images without alt text: featured images fall back to the post title, and other
 * attachments to their own title (v1.3.2). Owner-set alt text always wins.
 * ------------------------------------------------------------------------- */
add_filter( 'wp_get_attachment_image_attributes', function ( $attr, $attachment ) {
    if ( isset( $attr['alt'] ) && '' !== trim( (string) $attr['alt'] ) ) {
        return $attr;
    }
    $post = get_post();
    if ( $post && (int) get_post_thumbnail_id( $post ) === (int) $attachment->ID ) {
        $attr['alt'] = genai_flex_plain_text( get_the_title( $post ) );
    } else {
        $attr['alt'] = trim( preg_replace( '/[-_]+/', ' ', genai_flex_plain_text( $attachment->post_title ) ) );
    }
    return $attr;
}, 20, 2 );

/* ---------------------------------------------------------------------------
 * Paginated tool and news listings stay indexable and followable (v1.3.4).
 * AIOSEO marked /ai-tools/page/2/ "noindex, nofollow", so Google would not follow
 * the links to the tools listed there. Works whether AIOSEO keys the attributes by
 * name or by value.
 * ------------------------------------------------------------------------- */
add_filter( 'aioseo_robots_meta', function ( $attributes ) {
    if ( ! is_array( $attributes ) || ! is_paged() || ! is_post_type_archive( [ 'ai_tool', 'ai_news' ] ) ) {
        return $attributes;
    }
    foreach ( $attributes as $key => $value ) {
        if ( in_array( (string) $key, [ 'noindex', 'nofollow' ], true ) || in_array( (string) $value, [ 'noindex', 'nofollow' ], true ) ) {
            unset( $attributes[ $key ] );
        }
    }
    return $attributes;
}, 20 );

/** Clearer titles for paginated listings and two short legal page titles (v1.3.4). */
add_filter( 'aioseo_title', function ( $title ) {
    if ( is_paged() && is_post_type_archive( [ 'ai_tool', 'ai_news' ] ) ) {
        $base = is_post_type_archive( 'ai_tool' ) ? 'Browse All AI Tools: Plans & Pricing' : 'Latest AI News';
        return $base . ' - Page ' . max( 2, (int) get_query_var( 'paged' ) ) . ' | Gen AI Flex';
    }
    if ( is_page( 'privacy-policy' ) && genai_flex_is_default_title( $title, 'Privacy Policy' ) ) {
        return 'Privacy Policy: How Gen AI Flex Handles Your Data';
    }
    if ( is_page( 'disclaimer' ) && genai_flex_is_default_title( $title, 'Disclaimer' ) ) {
        return 'Disclaimer: How to Use Gen AI Flex Tool Information';
    }
    return $title;
}, 27 );

/* ---------------------------------------------------------------------------
 * Social share image for tool category and news topic pages, which had none (v1.3.4).
 * Uses the site's default share image already set in AIOSEO.
 * ------------------------------------------------------------------------- */
function genai_flex_default_share_image() {
    $card = function_exists( 'genai_flex_default_card_url' ) ? genai_flex_default_card_url() : '';
    return $card ?: 'https://genaiflex.com/wp-content/uploads/2026/10/How-to-Choose-the-Right-AI-Tool-in-2026.jpg';
}

/* AIOSEO prints no Open Graph or Twitter tags on taxonomy pages, so the theme adds a
 * minimal set there (only when none exists on the page). */
add_action( 'wp_head', function () {
    if ( ! is_tax( [ 'tool_category', 'news_topic' ] ) ) {
        return;
    }
    $term = get_queried_object();
    if ( ! $term instanceof WP_Term ) {
        return;
    }
    $url   = get_term_link( $term );
    $title = function_exists( 'aioseo' ) ? wp_get_document_title() : $term->name;
    $desc  = wp_strip_all_tags( (string) $term->description );
    $img   = genai_flex_default_share_image();
    $tags  = [
        'og:type'        => 'website',
        'og:site_name'   => 'Gen AI Flex',
        'og:title'       => $title,
        'og:description' => $desc,
        'og:url'         => is_wp_error( $url ) ? '' : $url,
        'og:image'       => $img,
        'og:image:width' => '1200',
        'og:image:height'=> '675',
    ];
    foreach ( $tags as $property => $content ) {
        if ( '' !== (string) $content ) {
            printf( "<meta property=\"%s\" content=\"%s\" />\n", esc_attr( $property ), esc_attr( $content ) );
        }
    }
    printf( "<meta name=\"twitter:card\" content=\"summary_large_image\" />\n<meta name=\"twitter:title\" content=\"%s\" />\n<meta name=\"twitter:description\" content=\"%s\" />\n<meta name=\"twitter:image\" content=\"%s\" />\n", esc_attr( $title ), esc_attr( $desc ), esc_url( $img ) );
}, 30 );

/* ---------------------------------------------------------------------------
 * Head-to-head comparison pages (v1.3.6). Pages are published from the updates folder;
 * this list links them from /compare/ and from the tool pages they cover.
 * ------------------------------------------------------------------------- */
function genai_flex_comparisons() {
    return [
        'chatgpt-vs-claude-vs-gemini'             => [ 'ChatGPT vs Claude vs Gemini', 'General AI assistants', [ 'chatgpt', 'claude', 'google-gemini' ] ],
        'midjourney-vs-adobe-firefly-vs-ideogram' => [ 'Midjourney vs Adobe Firefly vs Ideogram', 'AI image generators', [ 'midjourney', 'adobe-firefly', 'ideogram' ] ],
        'cursor-vs-github-copilot-vs-replit'      => [ 'Cursor (Grok Build) vs GitHub Copilot vs Replit', 'AI coding tools', [ 'cursor', 'github-copilot', 'replit' ] ],
        'runway-vs-pika-vs-heygen'                => [ 'Runway vs Pika vs HeyGen', 'AI video tools', [ 'runway-ml', 'pika', 'heygen' ] ],
        'elevenlabs-vs-descript'                  => [ 'ElevenLabs vs Descript', 'AI audio tools', [ 'elevenlabs', 'descript' ] ],
        'notion-ai-vs-microsoft-copilot'          => [ 'Notion AI vs Microsoft Copilot', 'Workplace AI', [ 'notion-ai', 'microsoft-copilot' ] ],
    ];
}

/** Published comparison pages, optionally only those that include a tool slug. */
function genai_flex_comparison_links( $tool_slug = '' ) {
    $links = [];
    foreach ( genai_flex_comparisons() as $slug => $info ) {
        if ( $tool_slug && ! in_array( $tool_slug, $info[2], true ) ) {
            continue;
        }
        $page = get_page_by_path( $slug, OBJECT, 'page' );
        if ( $page && 'publish' === $page->post_status ) {
            $links[] = [ 'url' => get_permalink( $page ), 'title' => $info[0], 'label' => $info[1] ];
        }
    }
    return $links;
}
