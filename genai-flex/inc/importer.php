<?php
/**
 * Tools > Import Tool Pages: publish reviewed tool pages from a JSON bundle, inside wp-admin.
 *
 * The bundle is built from content/tools/*.json by content/build_bundle.py:
 *   { "generated": "...", "tools": [ { slug, title, excerpt, content_html, ...fields } ] }
 * Existing tools (matched by slug) are updated; tools marked "new_tool" are created and published.
 * Before an update, the tool's previous title, excerpt, content and fields are saved in the
 * hidden post meta "_gaf_import_backup" so they can be restored.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function genai_flex_import_meta_fields() {
    return [ 'price_type', 'official_url', 'company', 'platforms', 'verdict', 'best_for', 'not_for',
        'hands_on', 'key_features', 'use_cases_text', 'pros', 'cons', 'pricing_plans', 'pricing_detail',
        'pricing_source', 'pricing_checked', 'tool_faq' ];
}

add_action( 'admin_menu', function () {
    add_management_page( 'Import Tool Pages', 'Import Tool Pages', 'manage_options', 'genai-import-tools', 'genai_flex_import_page' );
} );

function genai_flex_import_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Not allowed.' );
    }
    echo '<div class="wrap"><h1>Import Tool Pages</h1>';

    if ( isset( $_POST['genai_import_nonce'] ) ) {
        check_admin_referer( 'genai_import_tools', 'genai_import_nonce' );
        $file = $_FILES['genai_bundle'] ?? null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- file upload, read and JSON-validated below.
        if ( ! $file || UPLOAD_ERR_OK !== $file['error'] || ! is_uploaded_file( $file['tmp_name'] ) ) {
            echo '<div class="notice notice-error"><p>Choose the bundle file first.</p></div>';
        } elseif ( $file['size'] > 5 * MB_IN_BYTES ) {
            echo '<div class="notice notice-error"><p>The file is larger than 5 MB.</p></div>';
        } else {
            $bundle = json_decode( (string) file_get_contents( $file['tmp_name'] ), true );
            if ( ! is_array( $bundle ) || empty( $bundle['tools'] ) || ! is_array( $bundle['tools'] ) ) {
                echo '<div class="notice notice-error"><p>That file is not a tool bundle.</p></div>';
            } else {
                $dry = ! empty( $_POST['genai_dry_run'] );
                echo '<div class="notice notice-' . ( $dry ? 'info' : 'success' ) . '"><p><strong>' . ( $dry ? 'Preview only: nothing was changed.' : 'Import finished.' ) . '</strong></p><ul style="list-style:disc;margin-left:20px">';
                foreach ( $bundle['tools'] as $tool ) {
                    echo '<li>' . wp_kses_post( genai_flex_import_one( (array) $tool, $dry ) ) . '</li>';
                }
                echo '</ul></div>';
            }
        }
    }
    ?>
    <p>Upload <code>tool-pages-bundle.json</code> (made by <code>content/build_bundle.py</code>). Run a preview first; it lists what would change without changing anything.</p>
    <form method="post" enctype="multipart/form-data">
        <?php wp_nonce_field( 'genai_import_tools', 'genai_import_nonce' ); ?>
        <p><input type="file" name="genai_bundle" accept=".json,application/json" required></p>
        <p><label><input type="checkbox" name="genai_dry_run" value="1" checked> Preview only (uncheck to publish)</label></p>
        <?php submit_button( 'Run' ); ?>
    </form>
    </div>
    <?php
}

/** Import one tool; returns a one-line HTML report. */
function genai_flex_import_one( array $tool, $dry ) {
    if ( ! empty( $tool['restore_backup'] ) ) {
        return genai_flex_import_restore_backup( $tool, $dry );
    }
    if ( ! empty( $tool['seo_only'] ) ) {
        return genai_flex_import_seo_only( $tool, $dry );
    }
    if ( ! empty( $tool['pricing_only'] ) ) {
        return genai_flex_import_pricing( $tool, $dry );
    }
    if ( isset( $tool['type'] ) && 'ai_news' === $tool['type'] ) {
        return genai_flex_import_news( $tool, $dry );
    }
    if ( ! empty( $tool['replace_text'] ) ) {
        return genai_flex_import_replace_text( $tool, $dry );
    }
    $slug = sanitize_title( $tool['slug'] ?? '' );
    if ( ! $slug || empty( $tool['title'] ) ) {
        return 'Skipped an entry without slug or title.';
    }
    // A full update replaces the text and every field. Without page text it would empty the page
    // (this is what happened to a text-fix entry read by an older importer), so refuse it.
    if ( '' === trim( (string) ( $tool['content_html'] ?? '' ) ) ) {
        return esc_html( $slug ) . ': no page text in this entry, so nothing was changed. For a small fix use "replace_text", "pricing_only" or "seo_only".';
    }
    $existing = get_posts( [
        'post_type'      => 'ai_tool',
        'name'           => $slug,
        'post_status'    => [ 'publish', 'draft', 'pending', 'private' ],
        'posts_per_page' => 2,
    ] );
    if ( count( $existing ) > 1 ) {
        return esc_html( $slug ) . ': more than one tool has this slug; skipped.';
    }

    $postarr = [
        'post_title'   => sanitize_text_field( $tool['title'] ),
        'post_excerpt' => sanitize_textarea_field( $tool['excerpt'] ?? '' ),
        'post_content' => wp_kses_post( $tool['content_html'] ?? '' ),
    ];

    if ( $existing ) {
        $post = $existing[0];
        if ( $dry ) {
            return esc_html( $slug ) . ': would update <a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>.';
        }
        $backup = [ 'saved' => current_time( 'mysql' ), 'title' => $post->post_title, 'excerpt' => $post->post_excerpt, 'content' => $post->post_content, 'meta' => [] ];
        foreach ( array_merge( genai_flex_import_meta_fields(), [ 'gaf_seo_title', 'gaf_seo_description' ] ) as $key ) {
            $backup['meta'][ $key ] = get_post_meta( $post->ID, $key, true );
        }
        add_post_meta( $post->ID, '_gaf_import_backup', wp_slash( wp_json_encode( $backup ) ) );
        $postarr['ID'] = $post->ID;
        $result        = wp_update_post( wp_slash( $postarr ), true );
        $action        = 'updated';
    } else {
        if ( empty( $tool['new_tool'] ) ) {
            return esc_html( $slug ) . ': not on the site and not marked as new; skipped.';
        }
        $category = get_term_by( 'slug', sanitize_title( $tool['tool_category'] ?? '' ), 'tool_category' );
        if ( ! $category ) {
            return esc_html( $slug ) . ': category "' . esc_html( $tool['tool_category'] ?? '' ) . '" not found; skipped.';
        }
        if ( $dry ) {
            return esc_html( $slug ) . ': would create and publish a new tool in ' . esc_html( $category->name ) . '.';
        }
        $postarr += [ 'post_type' => 'ai_tool', 'post_status' => 'publish', 'post_name' => $slug ];
        $result = wp_insert_post( wp_slash( $postarr ), true );
        if ( ! is_wp_error( $result ) ) {
            wp_set_object_terms( $result, [ (int) $category->term_id ], 'tool_category' );
            $uses = [];
            foreach ( (array) ( $tool['use_cases'] ?? [] ) as $use_slug ) {
                $term = get_term_by( 'slug', sanitize_title( $use_slug ), 'use_case' );
                if ( $term ) {
                    $uses[] = (int) $term->term_id;
                }
            }
            if ( $uses ) {
                wp_set_object_terms( $result, $uses, 'use_case' );
            }
        }
        $action = 'created';
    }

    if ( is_wp_error( $result ) ) {
        return esc_html( $slug ) . ': failed (' . esc_html( $result->get_error_message() ) . ').';
    }

    foreach ( genai_flex_import_meta_fields() as $key ) {
        $value = sanitize_textarea_field( (string) ( $tool[ $key ] ?? '' ) );
        if ( 'official_url' === $key || 'pricing_source' === $key ) {
            $value = esc_url_raw( $value );
        }
        '' === $value ? delete_post_meta( $result, $key ) : update_post_meta( $result, $key, wp_slash( $value ) );
    }
    update_post_meta( $result, 'gaf_seo_title', sanitize_text_field( $tool['seo_title'] ?? '' ) );
    update_post_meta( $result, 'gaf_seo_description', sanitize_text_field( $tool['seo_description'] ?? '' ) );

    return esc_html( $slug ) . ': ' . $action . ' — <a href="' . esc_url( get_permalink( $result ) ) . '">view</a>.';
}

/**
 * Price-only entry ("pricing_only": true): changes just the price fields of an existing
 * tool and leaves its title, text and other fields alone. Old values are backed up first.
 */
function genai_flex_import_pricing( array $tool, $dry ) {
    $slug  = sanitize_title( $tool['slug'] ?? '' );
    $found = $slug ? get_posts( [ 'post_type' => 'ai_tool', 'name' => $slug, 'post_status' => [ 'publish', 'draft', 'pending', 'private' ], 'posts_per_page' => 2 ] ) : [];
    if ( 1 !== count( $found ) ) {
        return esc_html( $slug ?: '(no slug)' ) . ': tool not found; prices skipped.';
    }
    $post   = $found[0];
    $fields = [ 'pricing_plans', 'pricing_detail', 'pricing_source', 'pricing_checked' ];
    $new    = [];
    foreach ( $fields as $key ) {
        if ( isset( $tool[ $key ] ) && '' !== trim( (string) $tool[ $key ] ) ) {
            $value       = sanitize_textarea_field( (string) $tool[ $key ] );
            $new[ $key ] = 'pricing_source' === $key ? esc_url_raw( $value ) : $value;
        }
    }
    $link = '<a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>';
    if ( $dry ) {
        return esc_html( $slug ) . ': would update prices on ' . $link . '.';
    }
    $backup = [ 'saved' => current_time( 'mysql' ), 'pricing_only' => true, 'meta' => [] ];
    foreach ( $fields as $key ) {
        $backup['meta'][ $key ] = get_post_meta( $post->ID, $key, true );
    }
    add_post_meta( $post->ID, '_gaf_import_backup', wp_slash( wp_json_encode( $backup ) ) );
    foreach ( $new as $key => $value ) {
        update_post_meta( $post->ID, $key, wp_slash( $value ) );
    }
    clean_post_cache( $post->ID );
    return esc_html( $slug ) . ': prices updated on ' . $link . '.';
}

/**
 * News story ("type": "ai_news"): created and published, or updated if the slug exists.
 * Fields: slug, title, excerpt, content_html, news_topic (topic name), news_sources
 * ("Name | URL" lines), news_related_tools (comma slugs), news_dateline, seo_title, seo_description.
 */
function genai_flex_import_news( array $story, $dry ) {
    $slug = sanitize_title( $story['slug'] ?? '' );
    if ( ! $slug || empty( $story['title'] ) || empty( $story['content_html'] ) ) {
        return 'Skipped a news story without slug, title or text.';
    }
    $found = get_posts( [ 'post_type' => 'ai_news', 'name' => $slug, 'post_status' => [ 'publish', 'draft', 'pending', 'private', 'future' ], 'posts_per_page' => 2 ] );
    if ( count( $found ) > 1 ) {
        return esc_html( $slug ) . ': more than one story has this slug; skipped.';
    }
    $topic = ! empty( $story['news_topic'] ) ? get_term_by( 'name', $story['news_topic'], 'news_topic' ) : false;
    if ( $dry ) {
        return esc_html( $slug ) . ': would ' . ( $found ? 'update' : 'publish' ) . ' the story "' . esc_html( $story['title'] ) . '"' . ( $topic ? ' in ' . esc_html( $topic->name ) : '' ) . '.';
    }
    $postarr = [
        'post_type'    => 'ai_news',
        'post_title'   => sanitize_text_field( $story['title'] ),
        'post_excerpt' => sanitize_textarea_field( $story['excerpt'] ?? '' ),
        'post_content' => wp_kses_post( $story['content_html'] ),
    ];
    if ( $found ) {
        $postarr['ID'] = $found[0]->ID;
        $result        = wp_update_post( wp_slash( $postarr ), true );
        $action        = 'updated';
    } else {
        $postarr += [ 'post_status' => 'publish', 'post_name' => $slug, 'post_author' => get_current_user_id() ];
        // Optional "publish_at" (site time, "YYYY-MM-DD HH:MM") queues the story; WordPress publishes it then.
        $when = ! empty( $story['publish_at'] ) ? strtotime( (string) $story['publish_at'] . ' ' . wp_timezone_string() ) : false;
        if ( $when ) {
            $postarr['post_date']     = wp_date( 'Y-m-d H:i:s', $when );
            $postarr['post_date_gmt'] = gmdate( 'Y-m-d H:i:s', $when );
            $postarr['post_status']   = $when > time() ? 'future' : 'publish';
        }
        $result   = wp_insert_post( wp_slash( $postarr ), true );
        $action   = 'published';
    }
    if ( is_wp_error( $result ) ) {
        return esc_html( $slug ) . ': failed (' . esc_html( $result->get_error_message() ) . ').';
    }
    if ( $topic ) {
        wp_set_object_terms( $result, [ (int) $topic->term_id ], 'news_topic' );
    }
    foreach ( [ 'news_sources', 'news_related_tools', 'news_dateline' ] as $key ) {
        $value = sanitize_textarea_field( (string) ( $story[ $key ] ?? '' ) );
        '' === $value ? delete_post_meta( $result, $key ) : update_post_meta( $result, $key, wp_slash( $value ) );
    }
    update_post_meta( $result, 'gaf_seo_title', sanitize_text_field( $story['seo_title'] ?? '' ) );
    update_post_meta( $result, 'gaf_seo_description', sanitize_text_field( $story['seo_description'] ?? '' ) );
    // "featured_image": the URL of an image already in the Media Library.
    if ( ! empty( $story['featured_image'] ) ) {
        $attachment = attachment_url_to_postid( esc_url_raw( $story['featured_image'] ) );
        if ( $attachment ) {
            set_post_thumbnail( $result, $attachment );
        }
    }
    return esc_html( $slug ) . ': story ' . $action . ' — <a href="' . esc_url( get_permalink( $result ) ) . '">view</a>.';
}

/**
 * Text fix on an existing tool ("replace_text": [ [ "old sentence", "new sentence" ], ... ]):
 * replaces exact text in the page body only. The old body is backed up first.
 */
function genai_flex_import_replace_text( array $tool, $dry ) {
    $slug  = sanitize_title( $tool['slug'] ?? '' );
    $found = $slug ? get_posts( [ 'post_type' => 'ai_tool', 'name' => $slug, 'post_status' => [ 'publish', 'draft', 'pending', 'private' ], 'posts_per_page' => 2 ] ) : [];
    if ( 1 !== count( $found ) ) {
        return esc_html( $slug ?: '(no slug)' ) . ': tool not found; text fix skipped.';
    }
    $post    = $found[0];
    $content = $post->post_content;
    $done    = 0;
    $missing = 0;
    foreach ( (array) $tool['replace_text'] as $pair ) {
        if ( ! is_array( $pair ) || 2 !== count( $pair ) || '' === (string) $pair[0] ) {
            continue;
        }
        if ( 1 === substr_count( $content, (string) $pair[0] ) ) {
            $content = str_replace( (string) $pair[0], (string) $pair[1], $content );
            $done++;
        } else {
            $missing++;
        }
    }
    $note = $missing ? " ({$missing} not found, left as is)" : '';
    if ( $dry || ! $done ) {
        return esc_html( $slug ) . ': ' . ( $dry ? 'would fix' : 'fixed' ) . " {$done} sentence(s)" . $note . '.';
    }
    add_post_meta( $post->ID, '_gaf_import_backup', wp_slash( wp_json_encode( [ 'saved' => current_time( 'mysql' ), 'content' => $post->post_content ] ) ) );
    $result = wp_update_post( wp_slash( [ 'ID' => $post->ID, 'post_content' => wp_kses_post( $content ) ] ), true );
    if ( is_wp_error( $result ) ) {
        return esc_html( $slug ) . ': failed (' . esc_html( $result->get_error_message() ) . ').';
    }
    return esc_html( $slug ) . ": fixed {$done} sentence(s)" . $note . ' — <a href="' . esc_url( get_permalink( $result ) ) . '">view</a>.';
}

/**
 * Undo a bad import ("restore_backup": true): puts back the newest saved copy of a tool that
 * still had page text (title, excerpt, text and all fields) from "_gaf_import_backup".
 * The current state is backed up first, so a restore can itself be undone.
 */
function genai_flex_import_restore_backup( array $tool, $dry ) {
    $slug  = sanitize_title( $tool['slug'] ?? '' );
    $found = $slug ? get_posts( [ 'post_type' => 'ai_tool', 'name' => $slug, 'post_status' => [ 'publish', 'draft', 'pending', 'private' ], 'posts_per_page' => 2 ] ) : [];
    if ( 1 !== count( $found ) ) {
        return esc_html( $slug ?: '(no slug)' ) . ': tool not found; nothing restored.';
    }
    $post    = $found[0];
    $backups = get_post_meta( $post->ID, '_gaf_import_backup', false );
    $chosen  = null;
    foreach ( array_reverse( (array) $backups ) as $raw ) {
        $copy = json_decode( (string) $raw, true );
        if ( is_array( $copy ) && ! empty( $copy['title'] ) && '' !== trim( (string) ( $copy['content'] ?? '' ) ) && 'text fix' !== strtolower( trim( (string) $copy['title'] ) ) ) {
            $chosen = $copy;
            break;
        }
    }
    $link = '<a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>';
    if ( ! $chosen ) {
        return esc_html( $slug ) . ': no saved copy with page text was found for ' . $link . '; nothing restored.';
    }
    $words = str_word_count( wp_strip_all_tags( (string) $chosen['content'] ) );
    if ( $dry ) {
        return esc_html( $slug ) . ': would restore ' . $link . ' to the copy saved ' . esc_html( $chosen['saved'] ?? '' ) . ' (title "' . esc_html( $chosen['title'] ) . '", about ' . (int) $words . ' words of text, ' . count( array_filter( (array) ( $chosen['meta'] ?? [] ) ) ) . ' filled fields).';
    }
    $keys   = array_merge( genai_flex_import_meta_fields(), [ 'gaf_seo_title', 'gaf_seo_description' ] );
    $backup = [ 'saved' => current_time( 'mysql' ), 'title' => $post->post_title, 'excerpt' => $post->post_excerpt, 'content' => $post->post_content, 'meta' => [] ];
    foreach ( $keys as $key ) {
        $backup['meta'][ $key ] = get_post_meta( $post->ID, $key, true );
    }
    add_post_meta( $post->ID, '_gaf_import_backup', wp_slash( wp_json_encode( $backup ) ) );
    $result = wp_update_post( wp_slash( [
        'ID'           => $post->ID,
        'post_title'   => (string) $chosen['title'],
        'post_excerpt' => (string) ( $chosen['excerpt'] ?? '' ),
        'post_content' => (string) $chosen['content'],
    ] ), true );
    if ( is_wp_error( $result ) ) {
        return esc_html( $slug ) . ': failed (' . esc_html( $result->get_error_message() ) . ').';
    }
    foreach ( $keys as $key ) {
        if ( ! array_key_exists( $key, (array) ( $chosen['meta'] ?? [] ) ) ) {
            continue;
        }
        $value = (string) $chosen['meta'][ $key ];
        '' === $value ? delete_post_meta( $post->ID, $key ) : update_post_meta( $post->ID, $key, wp_slash( $value ) );
    }
    clean_post_cache( $post->ID );
    return esc_html( $slug ) . ': restored to the copy saved ' . esc_html( $chosen['saved'] ?? '' ) . ' — <a href="' . esc_url( get_permalink( $post ) ) . '">view</a>. Upload the price and text fixes for this tool again afterwards.';
}

/**
 * Search title and description only ("seo_only": true, optional "type": "ai_tool" or "ai_news"):
 * sets gaf_seo_title / gaf_seo_description and nothing else. Old values are backed up first.
 * An empty or missing value leaves that field as it is.
 */
function genai_flex_import_seo_only( array $item, $dry ) {
    $slug      = sanitize_title( $item['slug'] ?? '' );
    $post_type = ( isset( $item['type'] ) && 'ai_news' === $item['type'] ) ? 'ai_news' : 'ai_tool';
    $found     = $slug ? get_posts( [ 'post_type' => $post_type, 'name' => $slug, 'post_status' => [ 'publish', 'draft', 'pending', 'private', 'future' ], 'posts_per_page' => 2 ] ) : [];
    if ( 1 !== count( $found ) ) {
        return esc_html( $slug ?: '(no slug)' ) . ': not found; search title and description skipped.';
    }
    $post = $found[0];
    $new  = [];
    foreach ( [ 'seo_title' => 'gaf_seo_title', 'seo_description' => 'gaf_seo_description' ] as $in => $key ) {
        $value = sanitize_text_field( (string) ( $item[ $in ] ?? '' ) );
        if ( '' !== $value ) {
            $new[ $key ] = $value;
        }
    }
    $link = '<a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>';
    if ( ! $new ) {
        return esc_html( $slug ) . ': no search title or description given; nothing to do.';
    }
    if ( $dry ) {
        $parts = [];
        foreach ( $new as $key => $value ) {
            $old     = (string) get_post_meta( $post->ID, $key, true );
            $parts[] = ( 'gaf_seo_title' === $key ? 'title' : 'description' ) . ' "' . esc_html( $old ?: '(AIOSEO default)' ) . '" → "' . esc_html( $value ) . '" (' . strlen( $value ) . ' characters)';
        }
        return esc_html( $slug ) . ': would set on ' . $link . ': ' . implode( '; ', $parts ) . '.';
    }
    $backup = [ 'saved' => current_time( 'mysql' ), 'seo_only' => true, 'meta' => [] ];
    foreach ( array_keys( $new ) as $key ) {
        $backup['meta'][ $key ] = get_post_meta( $post->ID, $key, true );
    }
    add_post_meta( $post->ID, '_gaf_import_backup', wp_slash( wp_json_encode( $backup ) ) );
    foreach ( $new as $key => $value ) {
        update_post_meta( $post->ID, $key, wp_slash( $value ) );
    }
    clean_post_cache( $post->ID );
    return esc_html( $slug ) . ': search title and description updated on ' . $link . '.';
}

/* ---------------------------------------------------------------------------
 * Diagnostic for API logins (no secrets): send the request header "X-GAF-Debug: 1"
 * and the REST response carries "X-GAF-Auth-Debug" with what the server received.
 * ------------------------------------------------------------------------- */
add_filter( 'rest_post_dispatch', function ( $response ) {
    if ( empty( $_SERVER['HTTP_X_GAF_DEBUG'] ) ) {
        return $response;
    }
    $flags = [
        'authorization=' . ( empty( $_SERVER['HTTP_AUTHORIZATION'] ) && empty( $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ) ? 'missing' : 'present' ),
        'x_gaf=' . ( empty( $_SERVER['HTTP_X_GAF_AUTHORIZATION'] ) ? 'missing' : 'present' ),
        'php_auth_user=' . ( empty( $_SERVER['PHP_AUTH_USER'] ) ? 'missing' : 'present' ),
        'ssl=' . ( is_ssl() ? 'yes' : 'no' ),
        'app_pw_available=' . ( wp_is_application_passwords_available() ? 'yes' : 'no' ),
        'user=' . get_current_user_id(),
    ];
    if ( $response instanceof WP_REST_Response ) {
        $response->header( 'X-GAF-Auth-Debug', implode( '; ', $flags ) );
    }
    return $response;
} );
