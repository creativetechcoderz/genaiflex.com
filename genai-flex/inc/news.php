<?php
/**
 * AI News: post type, topics, source fields, NewsArticle schema and a Google News sitemap.
 *
 * URLs:
 *   /news/                    latest stories (archive-ai_news.php)
 *   /news/{story-slug}/       one story (single-ai_news.php)
 *   /news-topic/{topic}/      stories by topic (taxonomy-news_topic.php)
 *   /sitemap-ai-news.xml      Google News sitemap (stories from the last 48 hours)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function genai_flex_register_news() {
    register_post_type( 'ai_news', [
        'labels' => [
            'name'               => __( 'AI News', 'genai-flex' ),
            'singular_name'      => __( 'News Story', 'genai-flex' ),
            'menu_name'          => __( 'AI News', 'genai-flex' ),
            'add_new_item'       => __( 'Add News Story', 'genai-flex' ),
            'edit_item'          => __( 'Edit News Story', 'genai-flex' ),
            'new_item'           => __( 'New News Story', 'genai-flex' ),
            'view_item'          => __( 'View News Story', 'genai-flex' ),
            'search_items'       => __( 'Search News', 'genai-flex' ),
            'not_found'          => __( 'No news stories found', 'genai-flex' ),
            'not_found_in_trash' => __( 'No news stories found in Trash', 'genai-flex' ),
        ],
        'public'        => true,
        'has_archive'   => 'news',
        'rewrite'       => [ 'slug' => 'news', 'with_front' => false ],
        'menu_icon'     => 'dashicons-megaphone',
        'menu_position' => 6,
        'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions' ],
        'show_in_rest'  => true,
    ] );

    register_taxonomy( 'news_topic', 'ai_news', [
        'labels' => [
            'name'          => __( 'News Topics', 'genai-flex' ),
            'singular_name' => __( 'News Topic', 'genai-flex' ),
        ],
        'public'            => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'rewrite'           => [ 'slug' => 'news-topic', 'with_front' => false ],
        'show_in_rest'      => true,
    ] );

    foreach ( [ 'news_sources', 'news_related_tools', 'news_dateline' ] as $key ) {
        register_post_meta( 'ai_news', $key, [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => function () {
                return current_user_can( 'edit_posts' );
            },
        ] );
    }
}
add_action( 'init', 'genai_flex_register_news' );

/** Default topics, created once. */
function genai_flex_default_news_topics() {
    if ( get_option( 'genai_flex_news_topics_seeded' ) ) {
        return;
    }
    $topics = [
        'Model Launches'     => 'New and updated AI models from major labs.',
        'Product Updates'    => 'New features, plans and changes in AI tools.',
        'Funding & Business' => 'Funding rounds, acquisitions, partnerships and company news.',
        'Policy & Regulation'=> 'AI laws, regulation and government policy around the world.',
        'Research'           => 'Notable AI research papers, benchmarks and findings.',
        'Safety & Security'  => 'AI safety, security incidents and responsible AI.',
    ];
    foreach ( $topics as $name => $description ) {
        if ( ! term_exists( $name, 'news_topic' ) ) {
            wp_insert_term( $name, 'news_topic', [ 'description' => $description ] );
        }
    }
    update_option( 'genai_flex_news_topics_seeded', 1 );
}
add_action( 'init', 'genai_flex_default_news_topics', 20 );

/**
 * Sources entered one per line as "Source name | https://url".
 *
 * @return array<int, array{name:string,url:string}>
 */
function genai_flex_news_sources( $post_id ) {
    $raw     = (string) get_post_meta( $post_id, 'news_sources', true );
    $sources = [];
    foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
        $line = trim( $line );
        if ( '' === $line ) {
            continue;
        }
        $parts = array_map( 'trim', explode( '|', $line, 2 ) );
        if ( 2 === count( $parts ) ) {
            $name = $parts[0];
            $url  = $parts[1];
        } else {
            $url  = $parts[0];
            $name = preg_replace( '/^www\./', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
        }
        $url = esc_url_raw( $url );
        if ( $url && $name ) {
            $sources[] = [ 'name' => $name, 'url' => $url ];
        }
    }
    return $sources;
}

/**
 * Tools mentioned in a story, entered as comma-separated tool slugs (e.g. "chatgpt, claude").
 *
 * @return WP_Post[]
 */
function genai_flex_news_related_tools( $post_id ) {
    $raw   = (string) get_post_meta( $post_id, 'news_related_tools', true );
    $slugs = array_filter( array_map( 'sanitize_title', explode( ',', $raw ) ) );
    if ( ! $slugs ) {
        return [];
    }
    return get_posts( [
        'post_type'      => 'ai_tool',
        'post_status'    => 'publish',
        'post_name__in'  => array_values( $slugs ),
        'posts_per_page' => 6,
        'orderby'        => 'post_name__in',
    ] );
}

/** Latest stories that mention a given tool (used on tool pages). */
function genai_flex_news_for_tool( $tool_slug, $limit = 3 ) {
    if ( ! $tool_slug ) {
        return [];
    }
    $candidates = get_posts( [
        'post_type'      => 'ai_news',
        'post_status'    => 'publish',
        'posts_per_page' => 20,
        'meta_query'     => [
            [ 'key' => 'news_related_tools', 'value' => $tool_slug, 'compare' => 'LIKE' ],
        ],
    ] );
    $matches = [];
    foreach ( $candidates as $story ) {
        $slugs = array_map( 'sanitize_title', explode( ',', (string) get_post_meta( $story->ID, 'news_related_tools', true ) ) );
        if ( in_array( $tool_slug, $slugs, true ) ) {
            $matches[] = $story;
        }
        if ( count( $matches ) >= $limit ) {
            break;
        }
    }
    return $matches;
}

/** True when a story was meaningfully updated after publishing (more than an hour later). */
function genai_flex_news_was_updated( $post = null ) {
    $post = get_post( $post );
    return $post && ( strtotime( $post->post_modified_gmt ) - strtotime( $post->post_date_gmt ) ) > HOUR_IN_SECONDS;
}

/**
 * Text for JSON-LD and XML: tags removed and HTML entities turned back into characters, so
 * "Safety &amp; Security" or a curly apostrophe (&#8217;) is not shown literally by search engines.
 */
function genai_flex_plain_text( $text ) {
    return trim( html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
}

/** Organization logo used by the schema below. */
function genai_flex_logo_url() {
    // The logo set in AIOSEO's Knowledge Graph, so all schema uses one logo.
    if ( function_exists( 'aioseo' ) ) {
        try {
            $aioseo_logo = (string) aioseo()->options->searchAppearance->global->schema->organizationLogo;
            if ( $aioseo_logo ) {
                return $aioseo_logo;
            }
        } catch ( \Throwable $e ) {
            // Fall through to the theme logo.
        }
    }
    $custom_logo = get_theme_mod( 'custom_logo' );
    if ( $custom_logo ) {
        $src = wp_get_attachment_image_url( $custom_logo, 'full' );
        if ( $src ) {
            return $src;
        }
    }
    return 'https://genaiflex.com/wp-content/uploads/2025/12/logo_250x250.png';
}

/**
 * NewsArticle schema for single stories. Every value matches what the page shows.
 * In AIOSEO, keep the AI News content type's schema set to the default (no Article),
 * so the page carries one article graph only.
 */
function genai_flex_news_schema() {
    if ( ! is_singular( 'ai_news' ) ) {
        return;
    }
    $post   = get_queried_object();
    $author = get_userdata( (int) $post->post_author );
    $schema = [
        '@context'         => 'https://schema.org',
        '@type'            => 'NewsArticle',
        'headline'         => genai_flex_plain_text( get_the_title( $post ) ),
        'description'      => genai_flex_plain_text( get_the_excerpt( $post ) ),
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
        $schema['author'] = [
            '@type' => 'Person',
            'name'  => $author->display_name,
            'url'   => get_author_posts_url( $author->ID ),
        ];
        $job_title = function_exists( 'genai_flex_author_job_title' ) ? genai_flex_author_job_title( $author->ID ) : '';
        if ( $job_title ) {
            $schema['author']['jobTitle'] = $job_title;
        }
    }
    $card = function_exists( 'genai_flex_card_url' ) ? genai_flex_card_url( $post ) : '';
    if ( $card ) {
        $schema['image'] = [ '@type' => 'ImageObject', 'url' => $card, 'width' => 1200, 'height' => 675 ];
    } elseif ( has_post_thumbnail( $post ) ) {
        $image = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'full' );
        if ( $image ) {
            $schema['image'] = [ '@type' => 'ImageObject', 'url' => $image[0], 'width' => $image[1], 'height' => $image[2] ];
        }
    }
    $topics = get_the_terms( $post, 'news_topic' );
    if ( $topics && ! is_wp_error( $topics ) ) {
        $schema['articleSection'] = genai_flex_plain_text( $topics[0]->name );
    }
    $sources = genai_flex_news_sources( $post->ID );
    if ( $sources ) {
        $schema['citation'] = array_map( function ( $source ) {
            return [ '@type' => 'CreativeWork', 'name' => $source['name'], 'url' => $source['url'] ];
        }, $sources );
    }
    echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'genai_flex_news_schema', 20 );

/** Meta description fallbacks when AIOSEO has none set. */
add_filter( 'aioseo_description', function ( $description ) {
    if ( '' !== trim( (string) $description ) ) {
        return $description;
    }
    if ( is_post_type_archive( 'ai_news' ) ) {
        return 'Daily AI news from around the world: model launches, AI tool updates, funding, regulation and research, with sources and what it means for users.';
    }
    if ( is_tax( 'news_topic' ) ) {
        $term = get_queried_object();
        return $term && $term->description ? wp_strip_all_tags( $term->description ) : $description;
    }
    return $description;
}, 20 );

/* ---------------------------------------------------------------------------
 * Google News sitemap: /sitemap-ai-news.xml
 * Lists stories published in the last 48 hours, as Google News requires.
 * The name avoids AIOSEO's "{type}-sitemap.xml" pattern so the two never clash.
 * ------------------------------------------------------------------------- */

function genai_flex_news_sitemap_rewrite() {
    add_rewrite_rule( '^sitemap-ai-news\.xml$', 'index.php?genai_news_sitemap=1', 'top' );
}
add_action( 'init', 'genai_flex_news_sitemap_rewrite' );

add_filter( 'query_vars', function ( $vars ) {
    $vars[] = 'genai_news_sitemap';
    return $vars;
} );

function genai_flex_render_news_sitemap() {
    if ( ! get_query_var( 'genai_news_sitemap' ) ) {
        return;
    }
    $stories = get_posts( [
        'post_type'      => 'ai_news',
        'post_status'    => 'publish',
        'posts_per_page' => 1000,
        'date_query'     => [ [ 'after' => gmdate( 'Y-m-d H:i:s', time() - 2 * DAY_IN_SECONDS ), 'column' => 'post_date_gmt' ] ],
        'orderby'        => 'date',
        'order'          => 'DESC',
    ] );

    status_header( 200 );
    header( 'Content-Type: application/xml; charset=UTF-8' );
    header( 'X-Robots-Tag: noindex, follow', true );

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">' . "\n";
    foreach ( $stories as $story ) {
        echo "  <url>\n";
        echo '    <loc>' . esc_url( get_permalink( $story ) ) . "</loc>\n";
        echo "    <news:news>\n";
        echo "      <news:publication><news:name>Gen AI Flex</news:name><news:language>en</news:language></news:publication>\n";
        echo '      <news:publication_date>' . esc_html( get_post_time( 'c', true, $story ) ) . "</news:publication_date>\n";
        echo '      <news:title>' . esc_xml( genai_flex_plain_text( get_the_title( $story ) ) ) . "</news:title>\n";
        echo "    </news:news>\n";
        echo "  </url>\n";
    }
    echo "</urlset>\n";
    exit;
}
// Priority 0: before redirect_canonical can add a trailing slash.
add_action( 'template_redirect', 'genai_flex_render_news_sitemap', 0 );

add_filter( 'robots_txt', function ( $output, $public ) {
    if ( $public && false === strpos( $output, 'sitemap-ai-news.xml' ) ) {
        $output = rtrim( $output ) . "\nSitemap: " . home_url( '/sitemap-ai-news.xml' ) . "\n";
    }
    return $output;
}, 99999, 2 );
