<?php
/**
 * Fixes from the 30 December 2026 SEO audit (v1.3.9):
 * - every tool, news and comparison page shares its own image (assets/cards/), not one
 *   reused stock or guide picture; the home page is og:type "website";
 * - "&amp;" in AIOSEO's structured data is decoded to "&";
 * - links to tool pages that are not published are shown as plain text, never a 404 link;
 * - author page: visible bio, news stories listed, in the sitemap; /author/admin/ redirects;
 * - categories, guides and comparisons link to each other;
 * - comparison pages show a byline and updated date and carry Article schema;
 * - paginated tool listings get their own description.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ---------------------------------------------------------------------------
 * Share images.
 * ------------------------------------------------------------------------- */

/** URL of a card in assets/cards/, or '' when the file is not there. */
function genai_flex_card_file_url( $relative ) {
    $relative = ltrim( $relative, '/' );
    return file_exists( get_template_directory() . '/assets/cards/' . $relative )
        ? get_template_directory_uri() . '/assets/cards/' . $relative
        : '';
}

/** The share card of a tool, news story or comparison page ('' if it has none). */
function genai_flex_card_url( $post = null ) {
    $post = get_post( $post );
    if ( ! $post ) {
        return '';
    }
    $kind = '';
    if ( 'ai_tool' === $post->post_type ) {
        $kind = 'tools';
    } elseif ( 'ai_news' === $post->post_type ) {
        $kind = 'news';
    } elseif ( 'page' === $post->post_type && function_exists( 'genai_flex_comparisons' ) && isset( genai_flex_comparisons()[ $post->post_name ] ) ) {
        $kind = 'compare';
    }
    return $kind ? genai_flex_card_file_url( $kind . '/' . $post->post_name . '.jpg' ) : '';
}

function genai_flex_default_card_url() {
    return genai_flex_card_file_url( 'default.jpg' );
}

/** The image this page should share, or '' to keep what AIOSEO chose. */
function genai_flex_share_image_for_request( $current = '' ) {
    if ( is_singular() ) {
        $card = genai_flex_card_url( get_queried_object_id() );
        if ( $card ) {
            return $card;
        }
    }
    // Pages that fell back to one blog guide's picture get the site card instead.
    $guide_image = 'How-to-Choose-the-Right-AI-Tool-in-2026';
    $is_guide    = is_singular( 'post' ) && false !== strpos( (string) get_post_field( 'post_name', get_queried_object_id() ), 'how-to-choose' );
    if ( is_front_page() || is_post_type_archive() || is_tax() || is_author() || ( '' !== (string) $current && false !== strpos( (string) $current, $guide_image ) && ! $is_guide ) ) {
        return genai_flex_default_card_url();
    }
    return '';
}

add_filter( 'aioseo_facebook_tags', function ( $tags ) {
    if ( ! is_array( $tags ) ) {
        return $tags;
    }
    $image = genai_flex_share_image_for_request( $tags['og:image'] ?? '' );
    if ( $image ) {
        $tags['og:image']            = $image;
        $tags['og:image:secure_url'] = $image;
        $tags['og:image:width']      = 1200;
        $tags['og:image:height']     = 675;
    }
    if ( is_front_page() ) {
        $tags['og:type'] = 'website';
        foreach ( array_keys( $tags ) as $key ) {
            if ( 0 === strpos( (string) $key, 'article:' ) ) {
                unset( $tags[ $key ] );
            }
        }
    }
    return $tags;
}, 20 );

add_filter( 'aioseo_twitter_tags', function ( $tags ) {
    if ( ! is_array( $tags ) ) {
        return $tags;
    }
    $image = genai_flex_share_image_for_request( $tags['twitter:image'] ?? '' );
    if ( $image ) {
        $tags['twitter:image'] = $image;
        $tags['twitter:card']  = 'summary_large_image';
    }
    return $tags;
}, 20 );

/* ---------------------------------------------------------------------------
 * Structured data: AIOSEO wrote names such as "Chatbots &amp; Assistants".
 * ------------------------------------------------------------------------- */
function genai_flex_decode_schema_strings( $data ) {
    if ( is_array( $data ) ) {
        foreach ( $data as $key => $value ) {
            $data[ $key ] = genai_flex_decode_schema_strings( $value );
        }
        return $data;
    }
    if ( is_string( $data ) && false !== strpos( $data, '&' ) && 0 !== strpos( $data, 'http' ) ) {
        return html_entity_decode( $data, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    }
    return $data;
}
add_filter( 'aioseo_schema_output', 'genai_flex_decode_schema_strings', 20 );

/* ---------------------------------------------------------------------------
 * Links to tool pages that are not live are shown as plain text.
 * ------------------------------------------------------------------------- */
function genai_flex_published_tool_slugs() {
    static $slugs = null;
    if ( null === $slugs ) {
        global $wpdb;
        $slugs = array_flip( (array) $wpdb->get_col( "SELECT post_name FROM {$wpdb->posts} WHERE post_type = 'ai_tool' AND post_status = 'publish'" ) );
    }
    return $slugs;
}

add_filter( 'the_content', function ( $html ) {
    // Old directory address (it redirects): link to /ai-tools/ directly.
    $html = preg_replace( '#href=(["\'])(https?://(?:www\.)?genaiflex\.com)?/compare/tools/?\1#', 'href=$1$2/ai-tools/$1', (string) $html );
    if ( false === strpos( (string) $html, '/ai-tools/' ) ) {
        return $html;
    }
    $live = genai_flex_published_tool_slugs();
    return preg_replace_callback(
        '#<a\s[^>]*href=(["\'])(?:https?://(?:www\.)?genaiflex\.com)?/ai-tools/([a-z0-9-]+)/?\1[^>]*>(.*?)</a>#is',
        function ( $m ) use ( $live ) {
            return ( 'page' === $m[2] || isset( $live[ $m[2] ] ) ) ? $m[0] : $m[3];
        },
        $html
    );
}, 20 );

/* ---------------------------------------------------------------------------
 * Author pages.
 * ------------------------------------------------------------------------- */

/** The author archive lists news stories as well as guides. */
add_action( 'pre_get_posts', function ( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_author() ) {
        $query->set( 'post_type', [ 'post', 'ai_news' ] );
    }
} );

add_filter( 'get_the_archive_title', function ( $title ) {
    if ( is_author() ) {
        $user = get_queried_object();
        if ( $user instanceof WP_User ) {
            $job = function_exists( 'genai_flex_author_job_title' ) ? genai_flex_author_job_title( $user->ID ) : '';
            return esc_html( $user->display_name . ( $job ? ', ' . $job : '' ) );
        }
    }
    return $title;
}, 20 );

/** Bio box shown at the top of the author page. */
function genai_flex_author_bio_box() {
    $user = get_queried_object();
    if ( ! $user instanceof WP_User ) {
        return;
    }
    $bio = trim( (string) get_the_author_meta( 'description', $user->ID ) );
    if ( '' === $bio ) {
        return;
    }
    $policy = get_page_by_path( 'editorial-policy' );
    echo '<div class="author-box gaf-author-box gaf-author-page-box">';
    echo get_avatar( $user->ID, 96, '', $user->display_name, [ 'loading' => 'eager' ] );
    echo '<div><h2>About ' . esc_html( $user->display_name ) . '</h2>';
    $job = genai_flex_author_job_title( $user->ID );
    if ( $job ) {
        echo '<p class="gaf-author-job">' . esc_html( $job ) . '</p>';
    }
    echo '<p>' . esc_html( $bio ) . '</p>';
    if ( $policy ) {
        echo '<p>How stories and tool pages are researched, sourced and corrected: <a href="' . esc_url( get_permalink( $policy ) ) . '">editorial policy</a>.</p>';
    }
    echo '</div></div>';
}

/** Author pages: /sitemap-authors.xml, listed in AIOSEO's sitemap index (its author sitemap is off). */
function genai_flex_sitemap_authors() {
    $out = [];
    foreach ( get_users( [ 'has_published_posts' => [ 'post', 'ai_news' ], 'fields' => 'ID' ] ) as $id ) {
        $latest = get_posts( [ 'author' => $id, 'post_type' => [ 'post', 'ai_news' ], 'posts_per_page' => 1, 'no_found_rows' => true ] );
        $out[]  = [ get_author_posts_url( $id ), $latest ? get_post_modified_time( 'c', true, $latest[0] ) : '' ];
    }
    return $out;
}

add_action( 'init', function () {
    add_rewrite_rule( '^sitemap-authors\.xml$', 'index.php?genai_author_sitemap=1', 'top' );
} );
add_filter( 'query_vars', function ( $vars ) {
    $vars[] = 'genai_author_sitemap';
    return $vars;
} );
add_action( 'template_redirect', function () {
    if ( ! get_query_var( 'genai_author_sitemap' ) ) {
        return;
    }
    status_header( 200 );
    header( 'Content-Type: application/xml; charset=UTF-8' );
    header( 'X-Robots-Tag: noindex, follow', true );
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ( genai_flex_sitemap_authors() as $row ) {
        echo '  <url><loc>' . esc_url( $row[0] ) . '</loc>' . ( $row[1] ? '<lastmod>' . esc_html( $row[1] ) . '</lastmod>' : '' ) . "</url>\n";
    }
    echo "</urlset>\n";
    exit;
}, 0 );

add_filter( 'aioseo_sitemap_indexes', function ( $indexes ) {
    if ( ! is_array( $indexes ) ) {
        return $indexes;
    }
    $rows      = genai_flex_sitemap_authors();
    $lastmod   = $rows ? max( array_column( $rows, 1 ) ) : '';
    $indexes[] = [ 'loc' => home_url( '/sitemap-authors.xml' ), 'lastmod' => $lastmod, 'count' => count( $rows ) ];
    return $indexes;
}, 30 );

/** Author pages get the same minimal share tags as category pages. */
add_action( 'wp_head', function () {
    if ( ! is_author() ) {
        return;
    }
    $user = get_queried_object();
    if ( ! $user instanceof WP_User ) {
        return;
    }
    $img  = genai_flex_default_card_url();
    $desc = wp_trim_words( (string) get_the_author_meta( 'description', $user->ID ), 30, '…' );
    foreach ( [ 'og:type' => 'profile', 'og:site_name' => 'Gen AI Flex', 'og:title' => wp_get_document_title(), 'og:description' => $desc, 'og:url' => get_author_posts_url( $user->ID ), 'og:image' => $img, 'og:image:width' => '1200', 'og:image:height' => '675' ] as $property => $content ) {
        if ( '' !== (string) $content ) {
            printf( "<meta property=\"%s\" content=\"%s\" />\n", esc_attr( $property ), esc_attr( $content ) );
        }
    }
    printf( "<meta name=\"twitter:card\" content=\"summary_large_image\" />\n<meta name=\"twitter:image\" content=\"%s\" />\n", esc_url( $img ) );
}, 30 );

/** The author's old address /author/admin/ moved when the author slug changed. */
add_action( 'template_redirect', function () {
    if ( ! is_404() ) {
        return;
    }
    $path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    if ( preg_match( '#^/author/admin(?:/.*)?$#', $path ) ) {
        $user = get_user_by( 'id', genai_flex_site_author_id() );
        if ( $user ) {
            wp_safe_redirect( get_author_posts_url( $user->ID ), 301, 'Gen AI Flex' );
            exit;
        }
    }
    // Old article addresses Google still requests (Search Console, 30 Dec 2026).
    $moved = [
        '/chatgpt-vs-claude-vs-gemini-2025'   => '/chatgpt-vs-claude-vs-gemini/',
        '/best-ai-coding-assistants-compared' => '/cursor-vs-github-copilot-vs-replit/',
    ];
    $key = untrailingslashit( $path );
    if ( isset( $moved[ $key ] ) ) {
        wp_safe_redirect( home_url( $moved[ $key ] ), 301, 'Gen AI Flex' );
        exit;
    }
}, 2 );

/** A real /favicon.ico at the site root (the server answered 404 for it). Copied once per theme version. */
add_action( 'init', function () {
    $version = (string) wp_get_theme( get_template() )->get( 'Version' );
    if ( get_option( 'genai_flex_favicon_version' ) === $version ) {
        return;
    }
    update_option( 'genai_flex_favicon_version', $version, false );
    $source = get_template_directory() . '/assets/favicon.ico';
    $target = ABSPATH . 'favicon.ico';
    if ( file_exists( $source ) && ! file_exists( $target ) && wp_is_writable( ABSPATH ) ) {
        @copy( $source, $target ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
    }
}, 110 );

/* ---------------------------------------------------------------------------
 * Categories, guides and comparisons link to each other.
 * ------------------------------------------------------------------------- */

/** Blog guide slug => tool category slugs it covers. */
function genai_flex_guide_categories() {
    return [
        'best-ai-writing-tools-2026'                             => [ 'writing-content' ],
        'ai-tools-for-content-creators-guide'                    => [ 'writing-content', 'video-animation', 'image-generation' ],
        'best-ai-video-generators-2026'                          => [ 'video-animation' ],
        'best-ai-marketing-tools-to-boost-digital-growth-in-2025' => [ 'marketing-seo' ],
        'best-ai-seo-tools-2026'                                 => [ 'marketing-seo' ],
        'generative-engine-optimization-geo-guide-2026'          => [ 'marketing-seo' ],
        'best-ai-tools-small-business-2026'                      => [ 'productivity' ],
        'free-vs-paid-ai-tools-2026'                             => [ 'chatbots-assistants' ],
    ];
}

/** Comparison page slug => tool category slug. */
function genai_flex_comparison_categories() {
    return [
        'chatgpt-vs-claude-vs-gemini'             => 'chatbots-assistants',
        'midjourney-vs-adobe-firefly-vs-ideogram' => 'image-generation',
        'cursor-vs-github-copilot-vs-replit'      => 'coding-development',
        'runway-vs-pika-vs-heygen'                => 'video-animation',
        'elevenlabs-vs-descript'                  => 'audio-music',
        'notion-ai-vs-microsoft-copilot'          => 'productivity',
    ];
}

/** Published guides and comparisons for a tool category: [ [url, title, kind], ... ]. */
function genai_flex_category_reading( $category_slug ) {
    $items = [];
    foreach ( genai_flex_comparison_categories() as $page_slug => $cat ) {
        if ( $cat !== $category_slug ) {
            continue;
        }
        $page = get_page_by_path( $page_slug );
        if ( $page && 'publish' === $page->post_status ) {
            $items[] = [ get_permalink( $page ), get_the_title( $page ), 'Comparison' ];
        }
    }
    foreach ( genai_flex_guide_categories() as $post_slug => $cats ) {
        if ( ! in_array( $category_slug, $cats, true ) ) {
            continue;
        }
        $post = get_page_by_path( $post_slug, OBJECT, 'post' );
        if ( $post && 'publish' === $post->post_status ) {
            $items[] = [ get_permalink( $post ), get_the_title( $post ), 'Guide' ];
        }
    }
    return $items;
}

/** "Guides and comparisons" block for a tool category page. */
function genai_flex_category_reading_box( $term ) {
    if ( ! $term instanceof WP_Term ) {
        return;
    }
    $items = genai_flex_category_reading( $term->slug );
    if ( ! $items ) {
        return;
    }
    echo '<section class="gaf-cat-reading"><h2>Guides and Comparisons</h2><ul>';
    foreach ( $items as $item ) {
        echo '<li><span>' . esc_html( $item[2] ) . '</span> <a href="' . esc_url( $item[0] ) . '">' . esc_html( genai_flex_plain_text( $item[1] ) ) . '</a></li>';
    }
    echo '</ul></section>';
}

/** Links from a guide or comparison back to its tool categories. */
function genai_flex_category_backlinks( $post = null ) {
    $post = get_post( $post );
    if ( ! $post ) {
        return;
    }
    $cats = [];
    if ( 'post' === $post->post_type ) {
        $cats = genai_flex_guide_categories()[ $post->post_name ] ?? [];
    } elseif ( 'page' === $post->post_type && isset( genai_flex_comparison_categories()[ $post->post_name ] ) ) {
        $cats = [ genai_flex_comparison_categories()[ $post->post_name ] ];
    }
    $links = [];
    foreach ( $cats as $slug ) {
        $term = get_term_by( 'slug', $slug, 'tool_category' );
        if ( $term && ! is_wp_error( $term ) && $term->count > 0 ) {
            $links[] = '<a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( genai_flex_term_heading( $term ) ) . '</a>';
        }
    }
    if ( $links ) {
        echo '<p class="gaf-cat-backlinks">Browse the directory: ' . implode( ', ', $links ) . '.</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
    }
}

/** Category menu for the /ai-tools/ listing. */
function genai_flex_category_nav() {
    $terms = get_terms( [ 'taxonomy' => 'tool_category', 'hide_empty' => true ] );
    if ( ! $terms || is_wp_error( $terms ) ) {
        return;
    }
    echo '<nav class="gaf-cat-nav" aria-label="Tool categories"><h2>Browse by Category</h2><ul>';
    foreach ( $terms as $term ) {
        echo '<li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( genai_flex_term_heading( $term ) ) . ' <span>' . (int) $term->count . '</span></a></li>';
    }
    echo '</ul></nav>';
}

/* ---------------------------------------------------------------------------
 * Comparison pages: byline, updated date and Article schema.
 * ------------------------------------------------------------------------- */
function genai_flex_is_comparison_page( $post = null ) {
    $post = get_post( $post );
    return $post && 'page' === $post->post_type && function_exists( 'genai_flex_comparisons' ) && isset( genai_flex_comparisons()[ $post->post_name ] );
}

function genai_flex_comparison_byline() {
    $post   = get_post();
    $author = get_userdata( (int) $post->post_author );
    echo '<div class="single-post-meta gaf-compare-meta">';
    if ( $author ) {
        echo '<span>By <a href="' . esc_url( get_author_posts_url( $author->ID ) ) . '" rel="author">' . esc_html( $author->display_name ) . '</a></span><span aria-hidden="true">•</span>';
    }
    echo '<span>Updated <time datetime="' . esc_attr( get_the_modified_date( 'c', $post ) ) . '">' . esc_html( get_the_modified_date( 'F j, Y', $post ) ) . '</time></span>';
    echo '</div>';
}

add_action( 'wp_head', function () {
    if ( ! is_singular( 'page' ) || ! genai_flex_is_comparison_page( get_queried_object_id() ) ) {
        return;
    }
    $post   = get_queried_object();
    $author = get_userdata( (int) $post->post_author );
    $schema = [
        '@context'         => 'https://schema.org',
        '@type'            => 'Article',
        'headline'         => genai_flex_plain_text( get_the_title( $post ) ),
        'description'      => genai_flex_plain_text( (string) get_post_meta( $post->ID, 'gaf_seo_description', true ) ),
        'datePublished'    => get_post_time( 'c', true, $post ),
        'dateModified'     => get_post_modified_time( 'c', true, $post ),
        'mainEntityOfPage' => get_permalink( $post ),
        'publisher'        => [
            '@type' => 'Organization',
            'name'  => 'Gen AI Flex',
            'url'   => home_url( '/' ),
            'logo'  => [ '@type' => 'ImageObject', 'url' => genai_flex_logo_url() ],
        ],
    ];
    if ( $author ) {
        $schema['author'] = [ '@type' => 'Person', 'name' => $author->display_name, 'url' => get_author_posts_url( $author->ID ) ];
        $job = genai_flex_author_job_title( $author->ID );
        if ( $job ) {
            $schema['author']['jobTitle'] = $job;
        }
    }
    $card = genai_flex_card_url( $post );
    if ( $card ) {
        $schema['image'] = [ '@type' => 'ImageObject', 'url' => $card, 'width' => 1200, 'height' => 675 ];
    }
    echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 21 );

/* ---------------------------------------------------------------------------
 * Paginated tool and news listings: their own description.
 * ------------------------------------------------------------------------- */
add_filter( 'aioseo_description', function ( $description ) {
    if ( ! is_paged() || ! is_post_type_archive( [ 'ai_tool', 'ai_news' ] ) ) {
        return $description;
    }
    $page = max( 2, (int) get_query_var( 'paged' ) );
    if ( is_post_type_archive( 'ai_tool' ) ) {
        return sprintf( 'Page %d of the Gen AI Flex AI tools directory: more AI tools with plans, USD prices, features and who each tool suits.', $page );
    }
    return sprintf( 'Page %d of Gen AI Flex AI News: earlier stories on AI model launches, tool updates, policy and funding, with official sources.', $page );
}, 40 );

/* ---------------------------------------------------------------------------
 * Related stories on a news page: same tools first, then same topic.
 * ------------------------------------------------------------------------- */
function genai_flex_related_news( $post_id, $limit = 4 ) {
    $tools   = array_filter( array_map( 'sanitize_title', explode( ',', (string) get_post_meta( $post_id, 'news_related_tools', true ) ) ) );
    $topics  = wp_get_post_terms( $post_id, 'news_topic', [ 'fields' => 'ids' ] );
    $stories = get_posts( [
        'post_type'      => 'ai_news',
        'post_status'    => 'publish',
        'posts_per_page' => 60,
        'post__not_in'   => [ $post_id ],
        'no_found_rows'  => true,
    ] );
    $scored = [];
    foreach ( $stories as $i => $story ) {
        $theirs = array_filter( array_map( 'sanitize_title', explode( ',', (string) get_post_meta( $story->ID, 'news_related_tools', true ) ) ) );
        $score  = 2 * count( array_intersect( $tools, $theirs ) );
        if ( ! is_wp_error( $topics ) && $topics && has_term( $topics, 'news_topic', $story ) ) {
            $score += 1;
        }
        if ( $score > 0 ) {
            $scored[] = [ $score, -$i, $story ];
        }
    }
    rsort( $scored );
    return array_slice( array_column( $scored, 2 ), 0, $limit );
}
