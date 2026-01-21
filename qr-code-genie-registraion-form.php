<?php
/**
 * Plugin Name: QR Code Genie Registraion Form
 * Plugin URI:  
 * Description: This is a WordPress plugin for create user with dirrerents roles of the "The QR Code Genie" website.
 * Version:     1.0.0
 * Author:      Md Shakibur Rahman Shakib
 * Author URI:  https://github.com/mdshakiburrahman6/
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Direct access block
}

// Plugin constants
define( 'MAP_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'MAP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Include files
require_once MAP_PLUGIN_PATH . 'includes/';
require_once MAP_PLUGIN_PATH . 'includes/admin.php';
require_once MAP_PLUGIN_PATH . 'includes/frontend.php';


// Enqueues Assets
function map_enqueue_assets() {
    wp_enqueue_style(
        'map-style',
        MAP_PLUGIN_URL . 'assets/css/style.css'
    );

    wp_enqueue_script(
        'map-script',
        MAP_PLUGIN_URL . 'assets/js/script.js',
        ['jquery'],
        null,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'map_enqueue_assets' );