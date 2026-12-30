<?php
// v1.1: AI News section and tool fields.
require_once get_template_directory() . '/inc/fields.php';
require_once get_template_directory() . '/inc/news.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/site-tweaks.php';
require_once get_template_directory() . '/inc/maintenance.php';
require_once get_template_directory() . '/inc/rest-auth.php';
require_once get_template_directory() . '/inc/importer.php';
require_once get_template_directory() . '/inc/updates.php';
require_once get_template_directory() . '/inc/seo-v139.php';
require_once get_template_directory() . '/inc/header-nav.php';

// Theme setup
function genai_flex_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
    register_nav_menus( [
        'primary' => __( 'Primary Menu', 'genai-flex' ),
        'footer'  => __( 'Footer Menu', 'genai-flex' ),
    ] );
}
add_action( 'after_setup_theme', 'genai_flex_theme_setup' );

// Enqueue styles and scripts
function genai_flex_assets() {
    $theme_version = wp_get_theme()->get( 'Version' ) . '.' . (string) filemtime( get_template_directory() . '/assets/css/main.css' );

    wp_enqueue_style(
        'genai-flex-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        $theme_version
    );

    wp_enqueue_style(
        'genai-flex-stitch-sections',
        get_template_directory_uri() . '/assets/css/stitch-missing-sections.css',
        [ 'genai-flex-main' ],
        (string) filemtime( get_template_directory() . '/assets/css/stitch-missing-sections.css' )
    );

    wp_enqueue_style(
        'genai-flex-stitch-inner-pages',
        get_template_directory_uri() . '/assets/css/stitch-inner-pages.css',
        [ 'genai-flex-stitch-sections' ],
        (string) filemtime( get_template_directory() . '/assets/css/stitch-inner-pages.css' )
    );

    wp_enqueue_style(
        'genai-flex-v11',
        get_template_directory_uri() . '/assets/css/gaf-v11.css',
        [ 'genai-flex-stitch-inner-pages' ],
        (string) filemtime( get_template_directory() . '/assets/css/gaf-v11.css' )
    );

    wp_enqueue_style(
        'genai-flex-design',
        get_template_directory_uri() . '/assets/css/gaf-design.css',
        [ 'genai-flex-v11' ],
        (string) filemtime( get_template_directory() . '/assets/css/gaf-design.css' )
    );

    wp_enqueue_script(
        'genai-flex-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        $theme_version,
        [
            'in_footer' => true,
            'strategy'  => 'defer',
        ]
    );

    wp_localize_script( 'genai-flex-main-js', 'GenAIFlex', [
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'home_url' => home_url( '/' ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'genai_flex_assets' );

// Register AI Tool custom post type
function genai_flex_register_cpt() {
    $labels = [
        'name'               => __( 'AI Tools', 'genai-flex' ),
        'singular_name'      => __( 'AI Tool', 'genai-flex' ),
        'add_new_item'       => __( 'Add New AI Tool', 'genai-flex' ),
        'edit_item'          => __( 'Edit AI Tool', 'genai-flex' ),
        'new_item'           => __( 'New AI Tool', 'genai-flex' ),
        'view_item'          => __( 'View AI Tool', 'genai-flex' ),
        'search_items'       => __( 'Search AI Tools', 'genai-flex' ),
        'not_found'          => __( 'No AI tools found', 'genai-flex' ),
        'not_found_in_trash' => __( 'No AI tools found in Trash', 'genai-flex' ),
    ];

    register_post_type( 'ai_tool', [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => [ 'slug' => 'ai-tools' ],
        'menu_icon'          => 'dashicons-artificial-intelligence',
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ],
        'show_in_rest'       => true,
    ] );
}
add_action( 'init', 'genai_flex_register_cpt' );

// Register taxonomies: Category & Use Case
function genai_flex_register_taxonomies() {
    register_taxonomy( 'tool_category', 'ai_tool', [
        'label'        => __( 'Tool Categories', 'genai-flex' ),
        'rewrite'      => [ 'slug' => 'tool-category' ],
        'hierarchical' => true,
        'show_in_rest' => true,
    ] );

    register_taxonomy( 'use_case', 'ai_tool', [
        'label'        => __( 'Use Cases', 'genai-flex' ),
        'rewrite'      => [ 'slug' => 'use-case' ],
        'hierarchical' => false,
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'genai_flex_register_taxonomies' );

// Register meta fields for tools
function genai_flex_register_tool_meta() {
    $meta_keys = [
        'price_type',       // free, freemium, paid
        'pricing_detail',
        'official_url',
        'key_features',
        'use_cases_text',
        'pros',
        'cons',
        'popularity_score', // numeric or text
    ];

    foreach ( $meta_keys as $key ) {
        register_post_meta( 'ai_tool', $key, [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
        ] );
    }
}
add_action( 'init', 'genai_flex_register_tool_meta' );

// Simple breadcrumbs
function genai_flex_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="Breadcrumbs"><a href="' . esc_url( home_url('/') ) . '">Home</a>';

    if ( is_singular( 'ai_tool' ) ) {
        echo ' &raquo; <a href="' . esc_url( get_post_type_archive_link( 'ai_tool' ) ) . '">AI Tools</a> &raquo; ';
        the_title();
    } elseif ( is_post_type_archive( 'ai_tool' ) ) {
        echo ' &raquo; AI Tools';
    } elseif ( is_singular( 'ai_news' ) ) {
        echo ' &raquo; <a href="' . esc_url( get_post_type_archive_link( 'ai_news' ) ) . '">AI News</a> &raquo; ';
        the_title();
    } elseif ( is_post_type_archive( 'ai_news' ) ) {
        echo ' &raquo; AI News';
    } elseif ( is_tax( 'news_topic' ) ) {
        echo ' &raquo; <a href="' . esc_url( get_post_type_archive_link( 'ai_news' ) ) . '">AI News</a> &raquo; ' . esc_html( single_term_title( '', false ) );
    } elseif ( is_singular( 'post' ) ) {
        $posts_page_id = (int) get_option( 'page_for_posts' );
        $blog_url      = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/blog/' );
        echo ' &raquo; <a href="' . esc_url( $blog_url ) . '">Blog</a> &raquo; ';
        the_title();
    } elseif ( is_archive() ) {
        echo ' &raquo; ' . get_the_archive_title();
    } elseif ( is_page() ) {
        echo ' &raquo; ' . get_the_title();
    }

    echo '</nav>';
}

// Site-level schema on homepage
function genai_flex_site_schema() {
    if ( ! is_front_page() ) {
        return;
    }
    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "GenAI Flex",
      "url": "<?php echo esc_url( home_url('/') ); ?>",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "<?php echo esc_url( home_url('/?s={search_term_string}') ); ?>",
        "query-input": "required name=search_term_string"
      }
    }
    </script>
    <?php
}
// Not hooked: AIOSEO already outputs the WebSite schema, so this copy was a duplicate.
// add_action( 'wp_head', 'genai_flex_site_schema' );

/**
 * Supply a useful meta description for the public AI Tools archive when AIOSEO
 * has no archive description configured. Individual tool pages keep their own
 * AIOSEO descriptions.
 */
add_filter( 'aioseo_description', function ( $description ) {
    if ( is_post_type_archive( 'ai_tool' ) && '' === trim( (string) $description ) ) {
        return 'Compare AI tools for writing, coding, research, images, video and productivity. See USD plans and prices, key features and who each tool suits.';
    }

    return $description;
}, 20 );

// Optional: placeholder for Google Analytics (or use a plugin)
// add_action( 'wp_head', function() {
//   // GA4 code snippet here
// });
/**
 * Dynamic homepage data rendered from published AI Tool posts and taxonomies.
 * The original Elementor HTML is preserved; only the data-driven card areas use these shortcodes.
 */
function genai_flex_category_icon( $name ) {
    $name = strtolower( (string) $name );
    $icons = [
        'chat' => '🤖', 'assistant' => '🤖',
        'coding' => '💻', 'development' => '💻',
        'image' => '🎨', 'design' => '🎨',
        'research' => '🔬', 'data' => '🔬',
        'video' => '🎬', 'animation' => '🎬',
        'writing' => '✍️', 'content' => '✍️',
        'audio' => '🎵', 'music' => '🎵',
        'marketing' => '📈', 'seo' => '📈',
        'productivity' => '⚡',
        'business' => '💼', 'finance' => '💼',
        'education' => '📚', 'learning' => '📚',
    ];
    foreach ( $icons as $needle => $icon ) {
        if ( false !== strpos( $name, $needle ) ) {
            return $icon;
        }
    }
    return '✨';
}

function genai_flex_category_description( $name ) {
    $name = strtolower( (string) $name );
    if ( false !== strpos( $name, 'chat' ) || false !== strpos( $name, 'assistant' ) ) return 'Explore conversational AI, assistants and tools for everyday tasks.';
    if ( false !== strpos( $name, 'coding' ) || false !== strpos( $name, 'development' ) ) return 'Find coding assistants and tools for software development.';
    if ( false !== strpos( $name, 'image' ) ) return 'Discover AI tools for creating and editing visual content.';
    if ( false !== strpos( $name, 'design' ) ) return 'Explore AI tools for design, layouts and creative workflows.';
    if ( false !== strpos( $name, 'research' ) || false !== strpos( $name, 'data' ) ) return 'Find tools for research, analysis and information discovery.';
    if ( false !== strpos( $name, 'video' ) || false !== strpos( $name, 'animation' ) ) return 'Explore tools for AI video generation, editing and animation.';
    if ( false !== strpos( $name, 'writing' ) || false !== strpos( $name, 'content' ) ) return 'Discover tools for writing, copywriting and content creation.';
    if ( false !== strpos( $name, 'audio' ) || false !== strpos( $name, 'music' ) ) return 'Find tools for audio creation, voice and AI music workflows.';
    if ( false !== strpos( $name, 'marketing' ) || false !== strpos( $name, 'seo' ) ) return 'Explore AI tools for marketing, SEO and campaign workflows.';
    if ( false !== strpos( $name, 'productivity' ) ) return 'Find tools that support planning, organization and everyday productivity.';
    if ( false !== strpos( $name, 'business' ) || false !== strpos( $name, 'finance' ) ) return 'Explore AI tools for business operations and finance workflows.';
    if ( false !== strpos( $name, 'education' ) || false !== strpos( $name, 'learning' ) ) return 'Discover AI tools for learning, teaching and study support.';
    return 'Browse AI tools and discover options for this category.';
}

function genai_flex_dynamic_stats_shortcode() {
    $tool_counts = wp_count_posts( 'ai_tool' );
    $total_tools = ( $tool_counts && isset( $tool_counts->publish ) ) ? (int) $tool_counts->publish : 0;
    $categories = get_terms( [ 'taxonomy' => 'tool_category', 'hide_empty' => true ] );
    $use_cases = get_terms( [ 'taxonomy' => 'use_case', 'hide_empty' => true ] );
    $category_count = ( ! is_wp_error( $categories ) && is_array( $categories ) ) ? count( $categories ) : 0;
    $use_case_count = ( ! is_wp_error( $use_cases ) && is_array( $use_cases ) ) ? count( $use_cases ) : 0;
    $free_query = new WP_Query( [
        'post_type' => 'ai_tool',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'fields' => 'ids',
        'meta_query' => [
            'relation' => 'OR',
            [ 'key' => 'price_type', 'value' => 'free', 'compare' => '=' ],
            [ 'key' => 'price_type', 'value' => 'freemium', 'compare' => '=' ],
        ],
    ] );
    $free_count = (int) $free_query->found_posts;
    wp_reset_postdata();

    ob_start();
    ?>
    <div class="genai-stats-grid">
        <div class="genai-stat"><strong><?php echo esc_html( $total_tools ); ?></strong><span>AI Tools Listed</span></div>
        <div class="genai-stat"><strong><?php echo esc_html( $category_count ); ?></strong><span>Active Categories</span></div>
        <div class="genai-stat"><strong><?php echo esc_html( $free_count ); ?></strong><span>Tools with Free Tiers</span></div>
        <div class="genai-stat"><strong><?php echo esc_html( $use_case_count ); ?></strong><span>Use Cases</span></div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'genai_dynamic_stats', 'genai_flex_dynamic_stats_shortcode' );

function genai_flex_dynamic_categories_shortcode() {
    $terms = get_terms( [
        'taxonomy' => 'tool_category',
        'hide_empty' => true,
        'orderby' => 'name',
        'order' => 'ASC',
    ] );
    if ( is_wp_error( $terms ) || empty( $terms ) ) {
        return '<div class="genai-category-grid"><p>AI tool categories will appear here as listings are added.</p></div>';
    }

    ob_start();
    ?>
    <div class="genai-category-grid">
        <?php foreach ( $terms as $term ) : ?>
            <article class="genai-category-card">
                <div class="genai-category-icon" aria-hidden="true"><?php echo esc_html( genai_flex_category_icon( $term->name ) ); ?></div>
                <h3><?php echo esc_html( $term->name ); ?></h3>
                <p><?php echo esc_html( genai_flex_category_description( $term->name ) ); ?></p>
                <div class="genai-category-count"><?php echo esc_html( number_format_i18n( (int) $term->count ) ); ?> <?php echo 1 === (int) $term->count ? 'tool' : 'tools'; ?></div>
                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>">Explore Category →</a>
            </article>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'genai_dynamic_categories', 'genai_flex_dynamic_categories_shortcode' );

function genai_flex_use_case_description( $name ) {
    $name = strtolower( (string) $name );
    if ( false !== strpos( $name, 'content' ) || false !== strpos( $name, 'writing' ) ) return 'Writing, research, scripts and content repurposing workflows.';
    if ( false !== strpos( $name, 'marketing' ) || false !== strpos( $name, 'seo' ) ) return 'SEO, copywriting, advertising, social media and campaign workflows.';
    if ( false !== strpos( $name, 'research' ) || false !== strpos( $name, 'fact' ) ) return 'Information discovery, source checks, summaries and analysis.';
    if ( false !== strpos( $name, 'video' ) ) return 'Video generation, editing, animation and content repurposing.';
    if ( false !== strpos( $name, 'image' ) || false !== strpos( $name, 'design' ) ) return 'Images, graphics, visual concepts and creative production.';
    if ( false !== strpos( $name, 'coding' ) || false !== strpos( $name, 'development' ) ) return 'Coding assistance, debugging and software development workflows.';
    if ( false !== strpos( $name, 'productivity' ) ) return 'Planning, organization, automation and everyday work support.';
    if ( false !== strpos( $name, 'business' ) || false !== strpos( $name, 'finance' ) ) return 'Business operations, analysis and repeatable workflow support.';
    if ( false !== strpos( $name, 'education' ) || false !== strpos( $name, 'learning' ) ) return 'Learning, teaching, explanations and study support.';
    if ( false !== strpos( $name, 'audio' ) || false !== strpos( $name, 'music' ) ) return 'Voice, audio editing, music creation and sound workflows.';
    return 'Explore AI tools that support this task and related workflows.';
}

function genai_flex_dynamic_use_cases_shortcode() {
    $terms = get_terms( [
        'taxonomy' => 'use_case',
        'hide_empty' => true,
        'orderby' => 'name',
        'order' => 'ASC',
    ] );
    if ( is_wp_error( $terms ) || empty( $terms ) ) {
        return '<div class="genai-usecase-grid"><p>Use cases will appear here as AI tools are added.</p></div>';
    }

    ob_start();
    ?>
    <div class="genai-usecase-grid">
        <?php foreach ( $terms as $term ) : ?>
            <?php
            $description = trim( wp_strip_all_tags( $term->description ) );
            if ( '' === $description ) {
                $description = genai_flex_use_case_description( $term->name );
            }
            ?>
            <article class="genai-usecase">
                <h3><?php echo esc_html( $term->name ); ?></h3>
                <p><?php echo esc_html( $description ); ?></p>
                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>">Explore Tools →</a>
            </article>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'genai_dynamic_use_cases', 'genai_flex_dynamic_use_cases_shortcode' );

function genai_flex_dynamic_tools_shortcode() {
    $tools = new WP_Query( [
        'post_type' => 'ai_tool',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        'orderby' => 'date',
        'order' => 'DESC',
        'no_found_rows' => true,
    ] );

    ob_start();
    ?>
    <div class="genai-tools-grid">
        <?php if ( $tools->have_posts() ) : ?>
            <?php while ( $tools->have_posts() ) : $tools->the_post(); ?>
                <?php
                $terms = get_the_terms( get_the_ID(), 'tool_category' );
                $category_name = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'AI Tool';
                $price_type = sanitize_key( (string) get_post_meta( get_the_ID(), 'price_type', true ) );
                $official_url = get_post_meta( get_the_ID(), 'official_url', true );
                $tool_host = $official_url ? wp_parse_url( $official_url, PHP_URL_HOST ) : '';
                $tool_favicon = $tool_host ? 'https://www.google.com/s2/favicons?domain=' . rawurlencode( $tool_host ) . '&sz=128' : '';
                ?>
                <article class="genai-tool-card">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a class="genai-tool-image-link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
                            <?php echo get_the_post_thumbnail( get_the_ID(), 'thumbnail', [ 'class' => 'genai-tool-image', 'decoding' => 'async' ] ); ?>
                        </a>
                    <?php elseif ( $tool_favicon ) : ?>
                        <img class="genai-tool-image" src="<?php echo esc_url( $tool_favicon ); ?>" alt="<?php echo esc_attr( get_the_title() . ' logo' ); ?>" width="64" height="64" loading="lazy" decoding="async" />
                    <?php else : ?>
                        <div class="genai-category-icon genai-tool-fallback-icon" aria-hidden="true"><?php echo esc_html( genai_flex_category_icon( $category_name ) ); ?></div>
                    <?php endif; ?>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <span class="genai-tool-category"><?php echo esc_html( $category_name ); ?></span>
                    <?php if ( in_array( $price_type, [ 'free', 'freemium', 'paid' ], true ) ) : ?>
                        <span class="genai-tool-pricing"><?php echo esc_html( 'freemium' === $price_type ? 'Free tier' : ucfirst( $price_type ) ); ?></span>
                    <?php endif; ?>
                    <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
                    <a href="<?php the_permalink(); ?>">View Tool →</a>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p>AI tool listings will appear here as tools are added.</p>
        <?php endif; ?>
    </div>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode( 'genai_dynamic_tools', 'genai_flex_dynamic_tools_shortcode' );

/**
 * Allow shortcodes inside the homepage's existing Elementor HTML widget.
 * The existing latest-blog section remains in its own Shortcode widget.
 */
function genai_flex_replace_div_block( $html, $class_name, $replacement ) {
    $class_pos = strpos( $html, 'class="' . $class_name . '"' );
    if ( false === $class_pos ) {
        return $html;
    }

    $open_pos = strrpos( substr( $html, 0, $class_pos ), '<div' );
    if ( false === $open_pos ) {
        return $html;
    }

    preg_match_all( '/<\/?div\b[^>]*>/i', $html, $matches, PREG_OFFSET_CAPTURE, $open_pos );
    $depth = 0;

    foreach ( $matches[0] as $match ) {
        if ( preg_match( '/^<div\b/i', $match[0] ) ) {
            $depth++;
        } else {
            $depth--;
        }

        if ( 0 === $depth ) {
            $end_pos = $match[1] + strlen( $match[0] );
            return substr( $html, 0, $open_pos ) . $replacement . substr( $html, $end_pos );
        }
    }

    return $html;
}

function genai_flex_process_shortcodes_in_html_widget( $content, $widget ) {
    if ( ! is_object( $widget ) || ! method_exists( $widget, 'get_name' ) || 'html' !== $widget->get_name() ) {
        return $content;
    }

    // Render live directory data on the existing homepage without rewriting its Elementor content.
    if ( is_front_page() || ( is_page() && 14543 === (int) get_queried_object_id() ) ) {
        $content = genai_flex_replace_div_block( $content, 'genai-stats-grid', genai_flex_dynamic_stats_shortcode() );
        $content = genai_flex_replace_div_block( $content, 'genai-category-grid', genai_flex_dynamic_categories_shortcode() );
        $content = genai_flex_replace_div_block( $content, 'genai-tools-grid', genai_flex_dynamic_tools_shortcode() );
        $content = genai_flex_replace_div_block( $content, 'genai-usecase-grid', genai_flex_dynamic_use_cases_shortcode() );

        $tool_counts = wp_count_posts( 'ai_tool' );
        $total_tools = ( $tool_counts && isset( $tool_counts->publish ) ) ? (int) $tool_counts->publish : 0;
        $content = str_replace( 'GROWING DIRECTORY • 14 AI TOOLS', 'GROWING DIRECTORY • ' . $total_tools . ' AI TOOLS', $content );

        // Add a separate, data-driven free-tier section after the featured/latest tools.
        if ( false !== strpos( $content, 'class="genai-tools-grid"' ) && false === strpos( $content, 'genai-free-tools-section' ) ) {
            $grid_pos = strpos( $content, 'class="genai-tools-grid"' );
            $section_open = strrpos( substr( $content, 0, $grid_pos ), '<section' );
            $section_close = strpos( $content, '</section>', $grid_pos );

            if ( false !== $section_open && false !== $section_close ) {
                $insert_pos = $section_close + strlen( '</section>' );
                $free_section = genai_flex_dynamic_free_tools_shortcode();
                $content = substr( $content, 0, $insert_pos ) . $free_section . substr( $content, $insert_pos );
            }
        }
    }

    return do_shortcode( $content );
}
add_filter( 'elementor/widget/render_content', 'genai_flex_process_shortcodes_in_html_widget', 10, 2 );

function genai_flex_dynamic_free_tools_shortcode() {
    $tools = new WP_Query( [
        'post_type' => 'ai_tool',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        'offset' => 6,
        'orderby' => 'date',
        'order' => 'DESC',
        'no_found_rows' => true,
        'meta_query' => [
            'relation' => 'OR',
            [ 'key' => 'price_type', 'value' => 'free', 'compare' => '=' ],
            [ 'key' => 'price_type', 'value' => 'freemium', 'compare' => '=' ],
        ],
    ] );

    ob_start();
    ?>
    <section class="genai-section genai-section-light genai-free-tools-section">
        <div class="genai-container">
            <div class="genai-section-header">
                <span class="genai-section-label">FREE AND FREEMIUM</span>
                <h2>More Free AI Tools to Explore</h2>
                <p>Explore additional AI tools with a free plan or free tier. Features and usage limits can change, so confirm current details on each provider's website.</p>
            </div>
            <div class="genai-tools-grid">
                <?php if ( $tools->have_posts() ) : ?>
                    <?php while ( $tools->have_posts() ) : $tools->the_post(); ?>
                        <?php
                        $terms = get_the_terms( get_the_ID(), 'tool_category' );
                        $category_name = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'AI Tool';
                        $price_type = sanitize_key( (string) get_post_meta( get_the_ID(), 'price_type', true ) );
                        $official_url = get_post_meta( get_the_ID(), 'official_url', true );
                        $tool_host = $official_url ? wp_parse_url( $official_url, PHP_URL_HOST ) : '';
                        $tool_favicon = $tool_host ? 'https://www.google.com/s2/favicons?domain=' . rawurlencode( $tool_host ) . '&sz=128' : '';
                        ?>
                        <article class="genai-tool-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a class="genai-tool-image-link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
                                    <?php echo get_the_post_thumbnail( get_the_ID(), 'thumbnail', [ 'class' => 'genai-tool-image', 'decoding' => 'async' ] ); ?>
                                </a>
                            <?php elseif ( $tool_favicon ) : ?>
                                <img class="genai-tool-image" src="<?php echo esc_url( $tool_favicon ); ?>" alt="<?php echo esc_attr( get_the_title() . ' logo' ); ?>" width="64" height="64" loading="lazy" decoding="async" />
                            <?php else : ?>
                                <div class="genai-category-icon genai-tool-fallback-icon" aria-hidden="true"><?php echo esc_html( genai_flex_category_icon( $category_name ) ); ?></div>
                            <?php endif; ?>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <span class="genai-tool-category"><?php echo esc_html( $category_name ); ?></span>
                            <span class="genai-tool-pricing"><?php echo esc_html( 'freemium' === $price_type ? 'Free tier' : 'Free' ); ?></span>
                            <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
                            <a href="<?php the_permalink(); ?>">View Tool →</a>
                        </article>
                    <?php endwhile; ?>
                <?php else : ?>
                    <p>Free and freemium tool listings will appear here as they are added.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode( 'genai_dynamic_free_tools', 'genai_flex_dynamic_free_tools_shortcode' );

/**
 * Gen AI Flex - Latest Blog Posts
 */
function genai_flex_latest_blogs() {

    $args = array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'orderby'        => 'date',
        'order'          => 'DESC'
    );

    $latest_posts = new WP_Query($args);

    ob_start();

    if ($latest_posts->have_posts()) :
        ?>

        <section class="genai-latest-blogs">
            <div class="genai-blog-container">

                <div class="genai-blog-heading">
                    <span>INSIGHTS & RESOURCES</span>
                    <h2>From the Blog</h2>
                    <p>
                        Explore the latest AI tools, trends, guides and practical insights
                        to help you work smarter and discover better AI solutions.
                    </p>
                </div>

                <div class="genai-blog-grid">

                    <?php while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>

                        <article class="genai-blog-card">

                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>" class="genai-blog-image">
                                    <?php the_post_thumbnail('large'); ?>
                                </a>
                            <?php endif; ?>

                            <div class="genai-blog-content">

                                <div class="genai-blog-date">
                                    <?php echo esc_html(get_the_date('F j, Y')); ?>
                                </div>

                                <h3>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <p>
                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?>
                                </p>

                                <a href="<?php the_permalink(); ?>" class="genai-read-more">
                                    Read More →
                                </a>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>

            </div>
        </section>

        <?php
    endif;

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('genai_latest_blogs', 'genai_flex_latest_blogs');

/** Redirect the obsolete duplicate homepage to the current homepage. */
function genai_flex_redirect_old_home_page() {
    if ( is_page( 'home-old' ) ) {
        wp_safe_redirect( home_url( '/' ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'genai_flex_redirect_old_home_page', 1 );

/** Use the custom draft homepage template instead of the Elementor page template in the theme preview. */
function genai_flex_force_stitch_front_page_template( $template ) {
    if ( is_front_page() ) {
        $stitch_template = get_stylesheet_directory() . '/front-page.php';
        if ( file_exists( $stitch_template ) ) {
            return $stitch_template;
        }
    }
    return $template;
}
add_filter( 'template_include', 'genai_flex_force_stitch_front_page_template', 99 );

/** 12 stories per news page. */
add_action( 'pre_get_posts', function ( $query ) {
    if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( 'ai_news' ) || $query->is_tax( 'news_topic' ) ) ) {
        $query->set( 'posts_per_page', 12 );
    }
} );

/**
 * Refresh permalinks once after a theme update adds new URLs (/news/, the news sitemap).
 * Runs on the first request after upload; nothing to do in Settings > Permalinks.
 */
function genai_flex_maybe_flush_rewrites() {
    $version = '1.3.9';
    if ( get_option( 'genai_flex_rewrite_version' ) !== $version ) {
        flush_rewrite_rules( false );
        update_option( 'genai_flex_rewrite_version', $version );
    }
}
add_action( 'init', 'genai_flex_maybe_flush_rewrites', 99 );

/**
 * Theme files are deployed from GitHub over FTP, which page caches do not notice.
 * When the theme version changes, purge LiteSpeed Cache (and Hostinger's cache, if
 * its plugin listens) once, so visitors get the new layout straight away.
 */
function genai_flex_purge_cache_on_new_version() {
    $version = (string) wp_get_theme( get_template() )->get( 'Version' );
    if ( '' === $version || get_option( 'genai_flex_deployed_version' ) === $version ) {
        return;
    }
    update_option( 'genai_flex_deployed_version', $version, false );
    do_action( 'litespeed_purge_all' );
    if ( function_exists( 'wp_cache_flush' ) ) {
        wp_cache_flush();
    }
}
add_action( 'init', 'genai_flex_purge_cache_on_new_version', 100 );
