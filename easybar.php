<?php
/**
 * Plugin Name: EasyBar
 * Description: Simple and highly customizable notification bar with an optional countdown timer.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL2
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// -------------------------------------------------------------------
// 1. D E F I N E   C O N S T A N T S
// -------------------------------------------------------------------

// Plugin version
if ( ! defined( 'EASYBAR_VERSION' ) ) {
    define( 'EASYBAR_VERSION', '1.0.0' );
}

// Plugin absolute path (used for including files)
if ( ! defined( 'EASYBAR_PATH' ) ) {
    define( 'EASYBAR_PATH', plugin_dir_path( __FILE__ ) );
}

// Plugin URL (used for assets/scripts/styles)
if ( ! defined( 'EASYBAR_URL' ) ) {
    define( 'EASYBAR_URL', plugin_dir_url( __FILE__ ) );
}


// -------------------------------------------------------------------
// 2. I N I T I A L I Z A T I O N
// -------------------------------------------------------------------

/**
 * Begins execution of the core plugin.
 * Loads the main loader class.
 */
function run_easybar() {

    // Include the main loader class from the 'inc' folder
    require_once EASYBAR_PATH . 'inc/class-easybar.php';

    // Instantiate and run the loader
    new EasyBar();
}
add_action( 'plugins_loaded', 'run_easybar' );