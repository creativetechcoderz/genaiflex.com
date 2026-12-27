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
