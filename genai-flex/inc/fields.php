<?php
/**
 * Editing boxes for AI Tool and AI News fields, shown under the editor in wp-admin.
 * Field values are ordinary post meta, also readable and writable through the REST API.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Field definitions: key => [ label, type, help ]. */
function genai_flex_field_definitions( $post_type ) {
    if ( 'ai_tool' === $post_type ) {
        return [
            'price_type'      => [ 'Pricing model', 'price_type', '' ],
            'official_url'    => [ 'Official website', 'url', 'The tool\'s own homepage.' ],
            'company'         => [ 'Made by', 'text', 'Company behind the tool, e.g. "OpenAI".' ],
            'platforms'       => [ 'Platforms', 'text', 'Comma-separated, e.g. "Web, iOS, Android, Windows, macOS".' ],
            'verdict'         => [ 'Our verdict', 'textarea', '2–4 sentences: who should use it and why, in plain words.' ],
            'best_for'        => [ 'Best for', 'textarea', 'One item per line.' ],
            'not_for'         => [ 'Not ideal for', 'textarea', 'One item per line.' ],
            'hands_on'        => [ 'From our testing (first-hand only)', 'textarea', 'Only what you actually did with the tool and what happened. Leave empty if not tested; the section is hidden then.' ],
            'key_features'    => [ 'Key features', 'textarea', 'One per line.' ],
            'use_cases_text'  => [ 'Use cases', 'textarea', 'One per line.' ],
            'pros'            => [ 'Strengths', 'textarea', 'One per line.' ],
            'cons'            => [ 'Considerations', 'textarea', 'One per line.' ],
            'pricing_plans'   => [ 'Pricing plans', 'textarea', 'One plan per line: Plan | Price | What you get. Example: Plus | $20/month | Higher limits and newer models. Use USD as shown on the official pricing page.' ],
            'pricing_detail'  => [ 'Pricing notes', 'textarea', 'Shown under the pricing table (billing, limits, regional differences).' ],
            'pricing_source'  => [ 'Official pricing page', 'url', 'Where the prices above come from.' ],
            'pricing_checked' => [ 'Pricing last checked', 'date', 'The day you confirmed the prices on the official page.' ],
            'tool_faq'        => [ 'FAQs', 'textarea', 'One per line: Question | Answer. Direct, factual answers. Leave empty to show the standard two questions.' ],
            'gaf_seo_title'       => [ 'Search title', 'text', 'At most 60 characters. Overrides AIOSEO for this page when filled.' ],
            'gaf_seo_description' => [ 'Search description', 'text', '140-155 characters. Overrides AIOSEO for this page when filled.' ],
        ];
    }
    if ( 'ai_news' === $post_type ) {
        return [
            'news_sources'       => [ 'Sources', 'textarea', 'One per line: Source name | https://link. Put the primary source first (the company announcement, paper or official filing).' ],
            'news_related_tools' => [ 'Tools mentioned', 'text', 'Comma-separated tool slugs from the directory, e.g. "chatgpt, claude, google-gemini".' ],
            'news_dateline'      => [ 'Dateline', 'text', 'Optional place the news comes from, e.g. "San Francisco".' ],
            'gaf_seo_title'       => [ 'Search title', 'text', 'At most 60 characters. Overrides AIOSEO for this story when filled.' ],
            'gaf_seo_description' => [ 'Search description', 'text', '140-155 characters. Overrides AIOSEO for this story when filled.' ],
        ];
    }
    return [];
}

/** Register the new tool fields (the older ones are registered in functions.php). */
function genai_flex_register_extra_tool_meta() {
    foreach ( [ 'company', 'platforms', 'verdict', 'best_for', 'not_for', 'hands_on', 'pricing_plans', 'pricing_source', 'pricing_checked', 'tool_faq' ] as $key ) {
        register_post_meta( 'ai_tool', $key, [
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
add_action( 'init', 'genai_flex_register_extra_tool_meta' );

function genai_flex_add_meta_boxes() {
    add_meta_box( 'genai-tool-details', __( 'Tool details', 'genai-flex' ), 'genai_flex_render_meta_box', 'ai_tool', 'normal', 'high' );
    add_meta_box( 'genai-news-details', __( 'Story sources and links', 'genai-flex' ), 'genai_flex_render_meta_box', 'ai_news', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'genai_flex_add_meta_boxes' );

function genai_flex_render_meta_box( $post ) {
    wp_nonce_field( 'genai_flex_save_fields', 'genai_flex_fields_nonce' );
    echo '<div class="genai-fields">';
    foreach ( genai_flex_field_definitions( $post->post_type ) as $key => $field ) {
        list( $label, $type, $help ) = $field;
        $value = (string) get_post_meta( $post->ID, $key, true );
        $id    = 'genai-field-' . $key;
        echo '<p style="margin:0 0 16px">';
        echo '<label for="' . esc_attr( $id ) . '" style="display:block;font-weight:600;margin-bottom:4px">' . esc_html( $label ) . '</label>';
        switch ( $type ) {
            case 'price_type':
                echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '">';
                foreach ( [ '' => '— Select —', 'free' => 'Free', 'freemium' => 'Freemium (free plan + paid plans)', 'paid' => 'Paid only' ] as $option => $option_label ) {
                    echo '<option value="' . esc_attr( $option ) . '"' . selected( $value, $option, false ) . '>' . esc_html( $option_label ) . '</option>';
                }
                echo '</select>';
                break;
            case 'textarea':
                echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" rows="4" style="width:100%">' . esc_textarea( $value ) . '</textarea>';
                break;
            case 'url':
                echo '<input type="url" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" style="width:100%">';
                break;
            case 'date':
                echo '<input type="date" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
                break;
            default:
                echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" style="width:100%">';
        }
        if ( $help ) {
            echo '<span style="display:block;color:#646970;font-size:12px;margin-top:4px">' . esc_html( $help ) . '</span>';
        }
        echo '</p>';
    }
    echo '</div>';
}

function genai_flex_save_fields( $post_id, $post ) {
    if ( ! isset( $_POST['genai_flex_fields_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['genai_flex_fields_nonce'] ) ), 'genai_flex_save_fields' ) ) {
        return;
    }
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    foreach ( genai_flex_field_definitions( $post->post_type ) as $key => $field ) {
        if ( ! isset( $_POST[ $key ] ) ) {
            continue;
        }
        $raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized per type below.
        switch ( $field[1] ) {
            case 'price_type':
                $value = in_array( $raw, [ 'free', 'freemium', 'paid' ], true ) ? $raw : '';
                break;
            case 'url':
                $value = esc_url_raw( trim( (string) $raw ) );
                break;
            case 'date':
                $value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $raw ) ? (string) $raw : '';
                break;
            case 'textarea':
                $value = sanitize_textarea_field( (string) $raw );
                break;
            default:
                $value = sanitize_text_field( (string) $raw );
        }
        if ( '' === $value ) {
            delete_post_meta( $post_id, $key );
        } else {
            update_post_meta( $post_id, $key, $value );
        }
    }
}
add_action( 'save_post_ai_tool', 'genai_flex_save_fields', 10, 2 );
add_action( 'save_post_ai_news', 'genai_flex_save_fields', 10, 2 );

/* ---------------------------------------------------------------------------
 * Helpers for the tool template.
 * ------------------------------------------------------------------------- */

/** Split a one-item-per-line field. The older "~" separator is still accepted. */
function genai_flex_lines( $value ) {
    return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n|~/', (string) $value ) ) ) );
}

/** "Plan | Price | Notes" lines → rows. */
function genai_flex_pricing_rows( $value ) {
    $rows = [];
    foreach ( preg_split( '/\r\n|\r|\n/', (string) $value ) as $line ) {
        $parts = array_map( 'trim', explode( '|', $line ) );
        if ( '' === $parts[0] ) {
            continue;
        }
        $rows[] = [
            'plan'  => $parts[0],
            'price' => $parts[1] ?? '',
            'notes' => $parts[2] ?? '',
        ];
    }
    return $rows;
}

/** Monthly USD amount from a price cell such as "$20/month" or "Free"; null when unknown. */
function genai_flex_price_amount( $price ) {
    $price = strtolower( (string) $price );
    if ( preg_match( '/^\s*(free|\$0(\.0+)?)\b/', $price ) ) {
        return 0.0;
    }
    if ( preg_match( '/\$\s?([0-9]+(?:[.,][0-9]{1,2})?)/', $price, $m ) ) {
        return (float) str_replace( ',', '.', $m[1] );
    }
    return null;
}

/** "Question | Answer" lines → pairs. */
function genai_flex_faq_pairs( $value ) {
    $pairs = [];
    foreach ( preg_split( '/\r\n|\r|\n/', (string) $value ) as $line ) {
        $parts = array_map( 'trim', explode( '|', $line, 2 ) );
        if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] ) {
            $pairs[] = [ 'q' => $parts[0], 'a' => $parts[1] ];
        }
    }
    return $pairs;
}

/** schema.org applicationCategory from the tool's directory category. */
function genai_flex_application_category( $terms ) {
    $slugs = ( $terms && ! is_wp_error( $terms ) ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
    $map   = [
        'coding'   => 'DeveloperApplication',
        'design'   => 'DesignApplication',
        'image'    => 'DesignApplication',
        'video'    => 'MultimediaApplication',
        'audio'    => 'MultimediaApplication',
        'music'    => 'MultimediaApplication',
        'research' => 'ReferenceApplication',
    ];
    foreach ( $map as $needle => $category ) {
        if ( false !== strpos( $slugs, $needle ) ) {
            return $category;
        }
    }
    return 'BusinessApplication';
}

/** 20.00 → "20", 7.50 → "7.5". */
function genai_flex_format_usd( $amount ) {
    return rtrim( rtrim( number_format( (float) $amount, 2, '.', '' ), '0' ), '.' );
}

/* ---------------------------------------------------------------------------
 * Search title and description stored with the post (set by the content importer).
 * When filled, they take precedence over AIOSEO's values for that page.
 * ------------------------------------------------------------------------- */

function genai_flex_register_seo_meta() {
    foreach ( [ 'ai_tool', 'ai_news' ] as $post_type ) {
        foreach ( [ 'gaf_seo_title', 'gaf_seo_description' ] as $key ) {
            register_post_meta( $post_type, $key, [
                'type'              => 'string',
                'single'            => true,
                'show_in_rest'      => true,
                'sanitize_callback' => 'sanitize_text_field',
                'auth_callback'     => function () {
                    return current_user_can( 'edit_posts' );
                },
            ] );
        }
    }
}
add_action( 'init', 'genai_flex_register_seo_meta' );

function genai_flex_seo_override( $key, $value ) {
    if ( is_singular( [ 'ai_tool', 'ai_news', 'page', 'post' ] ) ) {
        $own = trim( (string) get_post_meta( get_queried_object_id(), $key, true ) );
        if ( '' !== $own ) {
            return $own;
        }
    }
    return $value;
}
add_filter( 'aioseo_title', function ( $title ) {
    return genai_flex_seo_override( 'gaf_seo_title', $title );
}, 30 );
add_filter( 'aioseo_description', function ( $description ) {
    return genai_flex_seo_override( 'gaf_seo_description', $description );
}, 30 );
add_filter( 'pre_get_document_title', function ( $title ) {
    // Without AIOSEO (or if it stops filtering), WordPress still uses the stored title.
    if ( function_exists( 'aioseo' ) ) {
        return $title;
    }
    $own = genai_flex_seo_override( 'gaf_seo_title', '' );
    return '' !== $own ? esc_html( $own ) : $title;
}, 30 );

/**
 * The REST API only exposes registered meta for post types that support custom fields.
 * WordPress's generic "Custom Fields" box is removed so it cannot overwrite the
 * values saved by the Tool details / Story sources boxes above.
 */
function genai_flex_enable_rest_meta() {
    add_post_type_support( 'ai_tool', 'custom-fields' );
    add_post_type_support( 'ai_news', 'custom-fields' );
}
add_action( 'init', 'genai_flex_enable_rest_meta', 5 );

add_action( 'add_meta_boxes', function () {
    remove_meta_box( 'postcustom', 'ai_tool', 'normal' );
    remove_meta_box( 'postcustom', 'ai_news', 'normal' );
}, 99 );
