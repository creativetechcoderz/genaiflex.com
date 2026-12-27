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

/**
 * Some plugins ask who the current user is before WordPress has marked the request as
 * an API request. WordPress then skips Application Passwords and remembers "logged out"
 * for the rest of the request. Treat /wp-json/ and ?rest_route= requests as API requests
 * from the start, and if the user was still worked out too early, check the Application
 * Password again once the REST API is handling the request.
 */
function genai_flex_is_rest_path() {
    if ( isset( $_GET['rest_route'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
        return true;
    }
    $path   = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    $prefix = '/' . trim( rest_get_url_prefix(), '/' ) . '/';
    return false !== strpos( $path, $prefix );
}

add_filter( 'application_password_is_api_request', function ( $is_api ) {
    return $is_api || genai_flex_is_rest_path();
} );

add_filter( 'rest_authentication_errors', function ( $result ) {
    if ( ! empty( $result ) || is_user_logged_in() ) {
        return $result;
    }
    genai_flex_forward_basic_auth();
    if ( empty( $_SERVER['PHP_AUTH_USER'] ) || ! isset( $_SERVER['PHP_AUTH_PW'] ) ) {
        return $result;
    }
    $user = wp_authenticate_application_password( null, (string) $_SERVER['PHP_AUTH_USER'], (string) $_SERVER['PHP_AUTH_PW'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- checked by WordPress.
    if ( $user instanceof WP_User ) {
        wp_set_current_user( $user->ID );
        return true;
    }
    if ( is_wp_error( $user ) ) {
        $user->add_data( [ 'status' => 401 ] );
        return $user;
    }
    return $result;
}, 5 );
