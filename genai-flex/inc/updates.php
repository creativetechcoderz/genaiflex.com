<?php
/**
 * Content updates shipped with the theme.
 *
 * Every JSON file in the theme's /updates/ folder is applied once, on the first request after
 * the theme deploy that brings it, using the importer's own functions (which back up what they
 * change). This lets tool rewrites, news stories and profile changes go live through GitHub
 * without anyone uploading a bundle in wp-admin.
 *
 * File format: a list of importer entries, or { "items": [ ... ] }. Extra entry type:
 *   { "type": "author_profile", "display_name": "...", "first_name": "...", "description": "...", "job_title": "..." }
 * changes the site's main author (the user who wrote most published tools and posts).
 *
 * Results are kept in the option genai_flex_applied_updates (file name => time and log).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** The user who wrote most published tool pages and posts. */
function genai_flex_site_author_id() {
    global $wpdb;
    $id = (int) $wpdb->get_var(
        "SELECT post_author FROM {$wpdb->posts}
         WHERE post_type IN ('ai_tool','post','ai_news') AND post_status = 'publish' AND post_author > 0
         GROUP BY post_author ORDER BY COUNT(*) DESC LIMIT 1"
    );
    if ( ! $id ) {
        $admins = get_users( [ 'role' => 'administrator', 'orderby' => 'ID', 'number' => 1, 'fields' => 'ID' ] );
        $id     = $admins ? (int) $admins[0] : 0;
    }
    return $id;
}

/** "author_profile" entry: name, bio and job title of the main author. Old values are backed up. */
function genai_flex_update_author_profile( array $entry ) {
    $user_id = genai_flex_site_author_id();
    $user    = $user_id ? get_userdata( $user_id ) : false;
    if ( ! $user ) {
        return 'author_profile: no author found; skipped.';
    }
    add_user_meta( $user_id, '_gaf_profile_backup', wp_slash( wp_json_encode( [
        'saved'        => current_time( 'mysql' ),
        'display_name' => $user->display_name,
        'first_name'   => $user->first_name,
        'nickname'     => $user->nickname,
        'user_nicename' => $user->user_nicename,
        'description'  => $user->description,
        'job_title'    => get_user_meta( $user_id, 'gaf_job_title', true ),
    ] ) ) );

    $data = [ 'ID' => $user_id ];
    foreach ( [ 'display_name', 'first_name', 'nickname' ] as $key ) {
        if ( ! empty( $entry[ $key ] ) ) {
            $data[ $key ] = sanitize_text_field( $entry[ $key ] );
        }
    }
    if ( ! empty( $entry['user_nicename'] ) ) {
        $slug  = sanitize_title( $entry['user_nicename'] );
        $taken = get_user_by( 'slug', $slug );
        if ( $slug && ( ! $taken || (int) $taken->ID === $user_id ) ) {
            $data['user_nicename'] = $slug;
        }
    }
    if ( isset( $entry['description'] ) ) {
        $data['description'] = sanitize_textarea_field( $entry['description'] );
    }
    $result = wp_update_user( $data );
    if ( is_wp_error( $result ) ) {
        return 'author_profile: failed (' . $result->get_error_message() . ').';
    }
    if ( isset( $entry['job_title'] ) ) {
        update_user_meta( $user_id, 'gaf_job_title', sanitize_text_field( $entry['job_title'] ) );
    }
    return 'author_profile: updated user ' . $user_id . '.';
}

function genai_flex_run_theme_updates() {
    $files = glob( get_template_directory() . '/updates/*.json' );
    if ( ! $files ) {
        return;
    }
    sort( $files );
    $applied = get_option( 'genai_flex_applied_updates', [] );
    $applied = is_array( $applied ) ? $applied : [];
    $ran     = false;

    foreach ( $files as $file ) {
        $name = basename( $file );
        if ( isset( $applied[ $name ] ) ) {
            continue;
        }
        // add_option() fails if the option exists, so only one request applies a file.
        if ( ! add_option( 'genai_flex_update_lock_' . md5( $name ), time(), '', false ) ) {
            continue;
        }
        $data  = json_decode( (string) file_get_contents( $file ), true );
        $items = is_array( $data ) && isset( $data['items'] ) ? $data['items'] : $data;
        $log   = [];

        if ( ! is_array( $items ) ) {
            $log[] = 'Not valid JSON; nothing applied.';
        } else {
            // New posts are credited to the site's main author.
            $previous_user = get_current_user_id();
            wp_set_current_user( genai_flex_site_author_id() );
            foreach ( $items as $item ) {
                if ( ! is_array( $item ) ) {
                    continue;
                }
                if ( isset( $item['type'] ) && 'author_profile' === $item['type'] ) {
                    $log[] = genai_flex_update_author_profile( $item );
                } elseif ( isset( $item['type'] ) && 'page' === $item['type'] ) {
                    $log[] = genai_flex_update_page( $item );
                } elseif ( isset( $item['type'] ) && 'featured_image' === $item['type'] ) {
                    $log[] = genai_flex_update_featured_image( $item );
                } elseif ( isset( $item['type'] ) && 'elementor_page_fix' === $item['type'] ) {
                    $log[] = genai_flex_update_elementor_page( $item );
                } elseif ( isset( $item['type'] ) && 'term' === $item['type'] ) {
                    $log[] = genai_flex_update_term( $item );
                } elseif ( isset( $item['type'] ) && 'add_terms' === $item['type'] ) {
                    $log[] = genai_flex_update_add_terms( $item );
                } elseif ( isset( $item['type'] ) && 'post_edit' === $item['type'] ) {
                    $log[] = genai_flex_update_post_edit( $item );
                } else {
                    $log[] = wp_strip_all_tags( genai_flex_import_one( $item, false ) );
                }
            }
            wp_set_current_user( $previous_user );
        }

        $applied           = get_option( 'genai_flex_applied_updates', [] );
        $applied           = is_array( $applied ) ? $applied : [];
        $applied[ $name ]  = [ 'at' => current_time( 'mysql' ), 'log' => $log ];
        update_option( 'genai_flex_applied_updates', $applied, false );
        $ran = true;
    }

    if ( $ran ) {
        do_action( 'litespeed_purge_all' );
    }
}
add_action( 'init', 'genai_flex_run_theme_updates', 130 );

/** Job title shown next to the author's name, e.g. "AI Consultant". */
function genai_flex_author_job_title( $user_id ) {
    return trim( (string) get_user_meta( (int) $user_id, 'gaf_job_title', true ) );
}

/** "featured_image" entry: { "type", "post_type", "slug", "image_url" } with an image already in the Media Library. */
function genai_flex_update_featured_image( array $entry ) {
    $post = get_page_by_path( sanitize_title( $entry['slug'] ?? '' ), OBJECT, sanitize_key( $entry['post_type'] ?? 'post' ) );
    $att  = attachment_url_to_postid( esc_url_raw( $entry['image_url'] ?? '' ) );
    if ( ! $post || ! $att ) {
        return 'featured_image: post or image not found; skipped.';
    }
    set_post_thumbnail( $post->ID, $att );
    return 'featured_image: set on ' . $post->post_name . '.';
}

/**
 * "elementor_page_fix" entry, for an Elementor page:
 * { "type", "page_id", "remove": [element ids], "accordion_tag": "h3",
 *   "headings": { element id: { "title": "...", "header_size": "h1", "font_size": 36 } } }
 * The old Elementor data is backed up in _gaf_elementor_backup.
 */
function genai_flex_update_elementor_page( array $entry ) {
    $page_id = (int) ( $entry['page_id'] ?? 0 );
    $raw     = $page_id ? get_post_meta( $page_id, '_elementor_data', true ) : '';
    $data    = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
    if ( ! is_array( $data ) ) {
        return 'elementor_page_fix: no Elementor data on page ' . $page_id . '; skipped.';
    }
    add_post_meta( $page_id, '_gaf_elementor_backup', wp_slash( is_string( $raw ) ? $raw : wp_json_encode( $raw ) ) );

    $remove   = array_map( 'strval', (array) ( $entry['remove'] ?? [] ) );
    $headings = (array) ( $entry['headings'] ?? [] );
    $acc_tag  = sanitize_key( $entry['accordion_tag'] ?? '' );
    $count    = [ 'removed' => 0, 'headings' => 0, 'accordions' => 0 ];

    $insert = (array) ( $entry['insert_first'] ?? [] );
    $walk = function ( array $elements ) use ( &$walk, $remove, $headings, $acc_tag, $insert, &$count ) {
        $out = [];
        foreach ( $elements as $el ) {
            $id = (string) ( $el['id'] ?? '' );
            if ( in_array( $id, $remove, true ) ) {
                $count['removed']++;
                continue;
            }
            if ( isset( $headings[ $id ] ) && 'heading' === ( $el['widgetType'] ?? '' ) ) {
                $h = $headings[ $id ];
                $el['settings']['title']       = sanitize_text_field( $h['title'] ?? $el['settings']['title'] ?? '' );
                $el['settings']['header_size'] = sanitize_key( $h['header_size'] ?? 'h2' );
                if ( ! empty( $h['font_size'] ) ) {
                    $el['settings']['typography_typography'] = 'custom';
                    $el['settings']['typography_font_size']  = [ 'unit' => 'px', 'size' => (int) $h['font_size'], 'sizes' => [] ];
                }
                $count['headings']++;
            }
            if ( $acc_tag && in_array( $el['widgetType'] ?? '', [ 'accordion', 'toggle' ], true ) ) {
                $el['settings']['title_html_tag'] = $acc_tag;
                $count['accordions']++;
            }
            if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
                $el['elements'] = $walk( $el['elements'] );
            }
            // "insert_first": { container id: [ elements ] } adds new elements at the top of a container.
            if ( isset( $insert[ $id ] ) && is_array( $insert[ $id ] ) ) {
                $el['elements'] = array_merge( $insert[ $id ], (array) ( $el['elements'] ?? [] ) );
                $count['headings']++;
            }
            $out[] = $el;
        }
        return $out;
    };
    $data = $walk( $data );

    update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
    delete_post_meta( $page_id, '_elementor_css' );
    delete_post_meta( $page_id, '_elementor_element_cache' );
    if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
        \Elementor\Plugin::$instance->files_manager->clear_cache();
    }
    return sprintf( 'elementor_page_fix: page %d, removed %d, headings %d, accordions %d.', $page_id, $count['removed'], $count['headings'], $count['accordions'] );
}

/**
 * "page" entry: { "type": "page", "slug", "title", "content_html", "seo_title", "seo_description" }.
 * Creates and publishes the page, or updates it (the old text is kept as a revision and in _gaf_page_backup).
 */
function genai_flex_update_page( array $entry ) {
    $slug = sanitize_title( $entry['slug'] ?? '' );
    if ( ! $slug || empty( $entry['title'] ) || empty( $entry['content_html'] ) ) {
        return 'page: missing slug, title or text; skipped.';
    }
    $postarr = [
        'post_type'    => 'page',
        'post_title'   => sanitize_text_field( $entry['title'] ),
        'post_content' => wp_kses_post( $entry['content_html'] ),
    ];
    $existing = get_page_by_path( $slug, OBJECT, 'page' );
    if ( $existing ) {
        if ( get_post_meta( $existing->ID, '_elementor_edit_mode', true ) ) {
            return 'page: ' . $slug . ' is built with Elementor; skipped.';
        }
        add_post_meta( $existing->ID, '_gaf_page_backup', wp_slash( wp_json_encode( [ 'title' => $existing->post_title, 'content' => $existing->post_content ] ) ) );
        $postarr['ID'] = $existing->ID;
        $result        = wp_update_post( wp_slash( $postarr ), true );
    } else {
        $postarr += [ 'post_status' => 'publish', 'post_name' => $slug, 'post_author' => get_current_user_id() ];
        $result   = wp_insert_post( wp_slash( $postarr ), true );
    }
    if ( is_wp_error( $result ) ) {
        return 'page: ' . $slug . ' failed (' . $result->get_error_message() . ').';
    }
    update_post_meta( $result, 'gaf_seo_title', sanitize_text_field( $entry['seo_title'] ?? '' ) );
    update_post_meta( $result, 'gaf_seo_description', sanitize_text_field( $entry['seo_description'] ?? '' ) );
    return 'page: ' . $slug . ( $existing ? ' updated.' : ' published.' );
}

/**
 * "term" entry: sets a category, tool category, use case or news topic description.
 * { "type": "term", "taxonomy": "tool_category", "slug": "design-ui", "description": "..." }
 * The old description is kept in term meta _gaf_term_backup.
 */
function genai_flex_update_term( array $entry ) {
    $taxonomy = sanitize_key( $entry['taxonomy'] ?? '' );
    $slug     = sanitize_title( $entry['slug'] ?? '' );
    if ( ! $taxonomy || ! $slug || ! taxonomy_exists( $taxonomy ) || ! isset( $entry['description'] ) ) {
        return 'term: missing or unknown taxonomy, slug or description; skipped.';
    }
    $term = get_term_by( 'slug', $slug, $taxonomy );
    if ( ! $term ) {
        return 'term: ' . $taxonomy . '/' . $slug . ' not found; skipped.';
    }
    add_term_meta( $term->term_id, '_gaf_term_backup', wp_slash( $term->description ) );
    $result = wp_update_term( $term->term_id, $taxonomy, [ 'description' => wp_kses_post( (string) $entry['description'] ) ] );
    return is_wp_error( $result ) ? 'term: ' . $slug . ' failed (' . $result->get_error_message() . ').' : 'term: ' . $taxonomy . '/' . $slug . ' updated.';
}

/**
 * "post_edit" entry: careful edits to an existing blog post, keeping everything else as it is.
 * { "type": "post_edit", "slug", "cleanup": true, "replace": [ [ "old", "new" ], ... ],
 *   "insert_before_h2": [ [ "Heading text", "<h2>New section</h2>..." ], ... ] }
 * cleanup removes pasted-in data-* attributes, "?utm_source=chatgpt.com" and target="_new".
 * Each replacement changes every copy of the old text; text that is not found is logged and skipped.
 * New HTML is filtered; the rest of the post (including JSON-LD scripts) is kept as it was.
 * The old title and text are saved in post meta _gaf_post_backup first.
 */
function genai_flex_update_post_edit( array $entry ) {
    $slug = sanitize_title( $entry['slug'] ?? '' );
    $post = $slug ? get_page_by_path( $slug, OBJECT, 'post' ) : null;
    if ( ! $post ) {
        return 'post_edit: ' . ( $slug ?: '(no slug)' ) . ' not found; skipped.';
    }
    if ( get_post_meta( $post->ID, '_elementor_edit_mode', true ) ) {
        return 'post_edit: ' . $slug . ' is built with Elementor; skipped.';
    }
    $content = $post->post_content;
    $notes   = [];
    if ( ! empty( $entry['cleanup'] ) ) {
        $before  = strlen( $content );
        $content = preg_replace( '/\s+data-(?:start|end|section-id|is-last-node|is-only-node|col-size|path-to-node|index|offset-key|content-reference-start|content-reference-end|state)="[^"]*"/', '', $content );
        $content = preg_replace( '/[?&](?:amp;)?utm_source=chatgpt\.com/', '', $content );
        $content = str_replace( [ ' class="decorated-link"', ' target="_new"' ], [ '', ' target="_blank"' ], $content );
        $notes[] = 'cleanup removed ' . ( $before - strlen( $content ) ) . ' characters';
    }
    foreach ( (array) ( $entry['replace'] ?? [] ) as $pair ) {
        if ( ! is_array( $pair ) || 2 !== count( $pair ) || '' === (string) $pair[0] ) {
            continue;
        }
        $n = substr_count( $content, (string) $pair[0] );
        if ( $n ) {
            $content = str_replace( (string) $pair[0], wp_kses_post( (string) $pair[1] ), $content );
        } else {
            $notes[] = 'not found: ' . mb_substr( (string) $pair[0], 0, 40 );
        }
    }
    foreach ( (array) ( $entry['insert_before_h2'] ?? [] ) as $pair ) {
        if ( ! is_array( $pair ) || 2 !== count( $pair ) ) {
            continue;
        }
        $pattern = '/<h2[^>]*>\s*(?:<strong>\s*)?' . preg_quote( (string) $pair[0], '/' ) . '/u';
        if ( preg_match( $pattern, $content, $m, PREG_OFFSET_CAPTURE ) ) {
            $content = substr_replace( $content, wp_kses_post( (string) $pair[1] ) . "\n", $m[0][1], 0 );
        } else {
            $notes[] = 'heading not found: ' . mb_substr( (string) $pair[0], 0, 40 );
        }
    }
    // Optional "seo_title" / "seo_description": stored with the post, they override AIOSEO.
    foreach ( [ 'seo_title' => 'gaf_seo_title', 'seo_description' => 'gaf_seo_description' ] as $in => $key ) {
        $value = sanitize_text_field( (string) ( $entry[ $in ] ?? '' ) );
        if ( '' !== $value ) {
            update_post_meta( $post->ID, $key, $value );
            $notes[] = $in . ' set';
        }
    }
    if ( $content === $post->post_content ) {
        return 'post_edit: ' . $slug . ' text unchanged (' . implode( '; ', $notes ) . ').';
    }
    add_post_meta( $post->ID, '_gaf_post_backup', wp_slash( wp_json_encode( [ 'saved' => current_time( 'mysql' ), 'title' => $post->post_title, 'content' => $post->post_content ] ) ) );
    // The existing text may hold FAQ JSON-LD scripts; keep them by saving without the HTML filter.
    kses_remove_filters();
    $result = wp_update_post( wp_slash( [ 'ID' => $post->ID, 'post_content' => $content ] ), true );
    kses_init_filters();
    if ( is_wp_error( $result ) ) {
        return 'post_edit: ' . $slug . ' failed (' . $result->get_error_message() . ').';
    }
    return 'post_edit: ' . $slug . ' updated (' . implode( '; ', $notes ) . ').';
}

/**
 * "add_terms" entry: files a published post under more terms, keeping its current ones.
 * { "type": "add_terms", "post_type": "ai_tool", "slug": "jasper-ai", "taxonomy": "tool_category", "terms": [ "marketing-seo" ] }
 */
function genai_flex_update_add_terms( array $entry ) {
    $type     = sanitize_key( $entry['post_type'] ?? 'post' );
    $slug     = sanitize_title( $entry['slug'] ?? '' );
    $taxonomy = sanitize_key( $entry['taxonomy'] ?? '' );
    if ( ! $slug || ! taxonomy_exists( $taxonomy ) ) {
        return 'add_terms: missing slug or unknown taxonomy; skipped.';
    }
    $post = get_page_by_path( $slug, OBJECT, $type );
    if ( ! $post ) {
        return 'add_terms: ' . $slug . ' not found; skipped.';
    }
    $ids = [];
    foreach ( (array) ( $entry['terms'] ?? [] ) as $term_slug ) {
        $term = get_term_by( 'slug', sanitize_title( $term_slug ), $taxonomy );
        if ( $term ) {
            $ids[] = (int) $term->term_id;
        }
    }
    if ( ! $ids ) {
        return 'add_terms: no matching terms for ' . $slug . '; skipped.';
    }
    $result = wp_set_object_terms( $post->ID, $ids, $taxonomy, true );
    return is_wp_error( $result ) ? 'add_terms: ' . $slug . ' failed.' : 'add_terms: ' . $slug . ' filed under ' . count( $ids ) . ' more term(s).';
}
