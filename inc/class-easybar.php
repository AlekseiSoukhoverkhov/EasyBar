<?php
/**
 * The core plugin class, acting as the main loader.
 * This class is responsible for loading dependencies and initializing other components.
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class EasyBar {

    /**
     * Holds the plugin settings options.
     * @var array
     */
    private $options;

    /**
     * Constructor - loads dependencies and runs the plugin.
     */
    public function __construct() {
        // 1. Load options from the database once
        $this->options = get_option( 'easybar_settings_group', array() );

        // 2. Load dependencies
        $this->load_dependencies();

        // 3. Initialize components
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Loads required files.
     */
    private function load_dependencies() {
        // Load Admin/Settings class
        require_once EASYBAR_PATH . 'inc/class-easybar-settings.php';

        // Load Frontend class
        require_once EASYBAR_PATH . 'inc/class-easybar-frontend.php';
    }

    /**
     * Registers all admin-related hooks.
     */
    private function define_admin_hooks() {
        if ( is_admin() ) {
            new EasyBar_Settings();
        }
    }

    /**
     * Registers all public-facing (frontend) hooks.
     */
    private function define_public_hooks() {
        // Pass the loaded options to the frontend class
        new EasyBar_Frontend( $this->options );
    }
}