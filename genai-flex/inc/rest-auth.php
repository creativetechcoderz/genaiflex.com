<?php
/**
 * Application Password logins through hosts that strip the Authorization header.
 *
 * Hostinger's stack removes the standard "Authorization" header before PHP sees it,
 * so WordPress never receives Application Password logins. The content importer and the
 * daily news task also send the same Basic credentials in "X-GAF-Authorization".
 * This only copies them to where WordPress looks for them; WordPress then checks them
 * with its normal Application Password rules (HTTPS only, valid user and password).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function genai_flex_forward_basic_auth() {
    if ( ! empty( $_SERVER['PHP_AUTH_USER'] ) || ! is_ssl() ) {
        return;
    }
    // Our own header first, then the places some hosts move the standard header to.
    $header = '';
    foreach ( [ 'HTTP_X_GAF_AUTHORIZATION', 'HTTP_AUTHORIZATION', 'REDIRECT_HTTP_AUTHORIZATION' ] as $key ) {
        if ( ! empty( $_SERVER[ $key ] ) ) {
            $header = (string) $_SERVER[ $key ]; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- decoded and validated below; WordPress authenticates it.
            break;
        }
    }
    if ( 0 !== stripos( $header, 'Basic ' ) ) {
        return;
    }
    $decoded = base64_decode( substr( $header, 6 ), true );
    if ( false === $decoded || false === strpos( $decoded, ':' ) ) {
        return;
    }
    list( $user, $password ) = explode( ':', $decoded, 2 );
    $_SERVER['PHP_AUTH_USER'] = $user;
    $_SERVER['PHP_AUTH_PW']   = $password;
}
// Before WordPress works out the current user (priority 20 on determine_current_user).
add_filter( 'determine_current_user', function ( $user_id ) {
    genai_flex_forward_basic_auth();
    return $user_id;
}, 1 );
