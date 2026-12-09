<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
} );

function sazon_page_url( $slug ) {
    if ( $slug === 'index' ) {
        return home_url( '/' );
    }

    $page = get_page_by_path( $slug );
    return $page && $page->post_status === 'publish' ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

function sazon_hours() {
    $defaults = [
        'Monday'    => 'Closed',
        'Tuesday'   => 'Closed',
        'Wednesday' => 'Noon–7 PM',
        'Thursday'  => 'Noon–11 PM',
        'Friday'    => 'Noon–1 AM',
        'Saturday'  => 'Noon–1 AM',
        'Sunday'    => 'Noon–8 PM',
    ];

    return array_replace( $defaults, get_option( 'sazon_hours', [] ) );
}

function sazon_categories() {
    return [
        'ceviches' => 'Ceviches & Mariscos',
        'criollos' => 'Platos Criollos',
        'entradas' => 'Entradas & Sopas',
    ];
}

function sazon_menu() {
    $saved = get_option( 'sazon_menu' );
    if ( is_array( $saved ) ) {
        return $saved;
    }

    return json_decode( file_get_contents( get_theme_file_path( 'menu-defaults.json' ) ), true );
}

require_once __DIR__ . '/restaurant-admin.php';
