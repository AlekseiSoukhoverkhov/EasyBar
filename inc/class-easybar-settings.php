<?php
/**
 * The admin-specific functionality of the plugin.
 * This class handles all setup for the WordPress settings page.
 * NOTE: Renamed from EasyBar_Admin to EasyBar_Settings for better architecture.
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class EasyBar_Settings {

    /**
     * Holds the plugin settings options.
     * @var array
     */
    private $options;

    public function __construct() {
        // Load the saved options from the database.
        $this->options = get_option( 'easybar_settings_group', array() );

        // --- H O O K S   R E G I S T R A T I O N ---

        // 1. Hook to add the plugin's menu item.
        add_action( 'admin_menu', array( $this, 'add_plugin_admin_menu' ) );

        // 2. Hook to register the settings fields and sections (Settings API).
        add_action( 'admin_init', array( $this, 'register_easybar_settings' ) );

        // 3. Hook to enqueue admin-specific styles and scripts (color picker).
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
    }

    /**
     * Adds the plugin menu item to the WordPress dashboard.
     */
    public function add_plugin_admin_menu() {
        add_menu_page(
            esc_html__( 'EasyBar Settings', 'easybar' ), // Page title
            esc_html__( 'EasyBar', 'easybar' ),          // Menu title
            'manage_options',                            // Required capability
            'easybar-settings',                          // Menu slug
            array( $this, 'display_settings_page' ),     // Callback function
            'dashicons-superhero',                       // Icon URL/Class
            6                                            // Position
        );
    }

    /**
     * Displays the content of the settings page.
     */
    public function display_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <form action="options.php" method="post">
                <?php
                // Output necessary hidden fields (nonce, option_page).
                settings_fields( 'easybar_settings_group' );

                // Output settings sections and fields.
                do_settings_sections( 'easybar-settings' );

                // Output the submit button.
                submit_button( esc_html__( 'Save Settings', 'easybar' ) );
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Enqueues admin-specific assets (like the color picker script).
     * @param string $hook The current admin page.
     */
    public function enqueue_admin_assets( $hook ) {
        // Enqueue assets only on the plugin's settings page.
        if ( 'toplevel_page_easybar-settings' !== $hook ) {
            return;
        }

        // Enqueue built-in WordPress Color Picker
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );

        // Custom admin script (now only for Color Picker initialization)
        wp_enqueue_script(
            'easybar-admin-script',
            EASYBAR_URL . 'assets/js/admin.js', // Using the centralized 'assets' folder
            array( 'jquery', 'wp-color-picker' ),
            EASYBAR_VERSION,
            true
        );
    }

    /**
     * Registers the settings sections, fields, and sanitization callback.
     */
    public function register_easybar_settings() {
        // 1. Register the setting group.
        register_setting(
            'easybar_settings_group',           // option_group
            'easybar_settings_group',           // option_name in DB
            array( $this, 'sanitize_options' )  // Sanitization callback
        );

        // --- General Settings Section ---
        add_settings_section(
            'easybar_main_section',
            esc_html__( 'General Bar Settings', 'easybar' ),
            array( $this, 'easybar_main_section_callback' ), // Section callback
            'easybar-settings'
        );

        // Field: Enable/Disable Checkbox
        add_settings_field(
            'is_enabled', esc_html__( 'Enable EasyBar', 'easybar' ),
            array( $this, 'is_enabled_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'is_enabled' )
        );

        // Field: Bar Text
        add_settings_field(
            'bar_text',
            esc_html__( 'Notification Bar Text', 'easybar' ),
            array( $this, 'bar_text_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'bar_text' )
        );

        // Field: Scroll Type and Speed (Combining these fields into one section)
        add_settings_field(
            'scroll_type',
            esc_html__( 'Scroll Animation / Speed', 'easybar' ), // Updated label
            array( $this, 'scroll_type_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'scroll_type' )
        );


        // Field: Background Color
        add_settings_field(
            'background_color',
            esc_html__( 'Background Color', 'easybar' ),
            array( $this, 'background_color_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'background_color' )
        );

        // Field: Text Color
        add_settings_field(
            'text_color',
            esc_html__( 'Text Color', 'easybar' ),
            array( $this, 'text_color_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'text_color' )
        );

        // Field: Font Size
        add_settings_field(
            'font_size',
            esc_html__( 'Font Size (px)', 'easybar' ),
            array( $this, 'font_size_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'font_size' )
        );

        // Field: Bold Checkbox
        add_settings_field(
            'is_bold',
            esc_html__( 'Bold Font', 'easybar' ),
            array( $this, 'is_bold_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'is_bold' )
        );

        // Field: Italic Checkbox
        add_settings_field(
            'is_italic',
            esc_html__( 'Italic Font', 'easybar' ),
            array( $this, 'is_italic_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'is_italic' )
        );

        // Field: Margin Top
        add_settings_field(
            'margin_top',
            esc_html__( 'Top Margin (px)', 'easybar' ),
            array( $this, 'margin_top_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'margin_top' )
        );

        // Field: Margin Bottom
        add_settings_field(
            'margin_bottom',
            esc_html__( 'Bottom Margin (px)', 'easybar' ),
            array( $this, 'margin_bottom_callback' ),
            'easybar-settings', 'easybar_main_section',
            array( 'label_for' => 'margin_bottom' )
        );


        // --- Countdown Settings Section ---
        add_settings_section(
            'easybar_countdown_section',
            esc_html__( 'Countdown Timer Settings', 'easybar' ),
            array( $this, 'easybar_countdown_section_callback' ), // Section callback
            'easybar-settings'
        );

        // Field: Enable Countdown Checkbox
        add_settings_field(
            'is_countdown_enabled',
            esc_html__( 'Enable Countdown Timer', 'easybar' ),
            array( $this, 'is_countdown_enabled_callback' ),
            'easybar-settings', 'easybar_countdown_section',
            array( 'label_for' => 'is_countdown_enabled' )
        );

        // Field: Countdown End Date/Time (Split fields)
        add_settings_field(
            'countdown_end_datetime',
            esc_html__( 'End Date and Time (YYYY-MM-DD HH:MM)', 'easybar' ),
            array( $this, 'countdown_end_datetime_callback' ),
            'easybar-settings', 'easybar_countdown_section'
        );

        // Field: Expired Text
        add_settings_field(
            'expired_text',
            esc_html__( 'Text After Expiration', 'easybar' ),
            array( $this, 'expired_text_callback' ),
            'easybar-settings', 'easybar_countdown_section',
            array( 'label_for' => 'expired_text' )
        );
    }

    // --- SECTION CALLBACKS ---

    /**
     * Section description callback for General Settings.
     */
    public function easybar_main_section_callback() {
        echo '<p>' . esc_html__( 'Configure the appearance and content of your notification bar.', 'easybar' ) . '</p>';
    }

    /**
     * Section description callback for Countdown Settings.
     */
    public function easybar_countdown_section_callback() {
        echo '<p>' . esc_html__( 'Add an optional countdown timer to the bar.', 'easybar' ) . '</p>';
    }

    // --- HTML CALLBACKS (General) ---

    public function is_enabled_callback() {
        $is_enabled = isset( $this->options['is_enabled'] ) ? (bool) $this->options['is_enabled'] : false;
        ?>
        <input type="checkbox" id="is_enabled" name="easybar_settings_group[is_enabled]" value="1" <?php checked( 1, $is_enabled, true ); ?>>
        <label for="is_enabled"><?php esc_html_e( 'Check to display the notification bar on the site.', 'easybar' ); ?></label>
        <?php
    }

    public function bar_text_callback() {
        $bar_text = isset( $this->options['bar_text'] ) ? $this->options['bar_text'] : '';
        ?>
        <input type="text" id="bar_text" name="easybar_settings_group[bar_text]" value="<?php echo esc_attr( $bar_text ); ?>" class="regular-text">
        <p class="description"><?php esc_html_e( 'The text that will appear in the notification bar.', 'easybar' ); ?></p>
        <?php
    }

    /**
     * Renders the Scroll Animation selection field and the new Speed field.
     */
    public function scroll_type_callback() {
        $selected = isset( $this->options['scroll_type'] ) ? $this->options['scroll_type'] : 'static'; // 'static' is the default
        // --- NEW: Speed field value ---
        $scroll_speed = isset( $this->options['scroll_speed'] ) ? absint( $this->options['scroll_speed'] ) : 20; // Default 20 seconds
        ?>
        <div style="display: flex; gap: 15px; align-items: center;">
            <div>
                <select id="scroll_type" name="easybar_settings_group[scroll_type]">
                    <option value="static" <?php selected($selected, 'static'); ?>><?php esc_html_e('Static (default)', 'easybar'); ?></option>
                    <option value="scroll-left" <?php selected($selected, 'scroll-left'); ?>><?php esc_html_e('Scroll Left (Right-to-Left)', 'easybar'); ?></option>
                    <option value="scroll-right" <?php selected($selected, 'scroll-right'); ?>><?php esc_html_e('Scroll Right (Left-to-Right)', 'easybar'); ?></option>
                    <option value="scroll-alternate" <?php selected($selected, 'scroll-alternate'); ?>><?php esc_html_e('Scroll Alternate (back and forth)', 'easybar'); ?></option>
                </select>
            </div>

            <div id="easybar-scroll-speed-setting" style="display: flex; align-items: center; margin-left: 20px;">
                <label for="scroll_speed" style="margin-right: 5px;"><?php esc_html_e( 'Speed:', 'easybar' ); ?></label>
                <input type="number"
                       id="scroll_speed"
                       name="easybar_settings_group[scroll_speed]"
                       value="<?php echo esc_attr( $scroll_speed ); ?>"
                       min="1" max="120" class="small-text" style="width: 60px;">
                <span style="margin-left: 5px;"><?php esc_html_e( 'seconds', 'easybar' ); ?></span>
            </div>
        </div>
        <p class="description"><?php esc_html_e('Select the scroll animation type and set the duration of one animation cycle (1 to 120 seconds). This controls the speed of the scroll.', 'easybar'); ?></p>
        <?php
    }

    public function background_color_callback() {
        $color = isset( $this->options['background_color'] ) ? $this->options['background_color'] : '#000000';
        ?>
        <input type="text" id="background_color" name="easybar_settings_group[background_color]" value="<?php echo esc_attr( $color ); ?>" class="easybar-color-field" data-default-color="#000000" />
        <?php
    }

    public function text_color_callback() {
        $color = isset( $this->options['text_color'] ) ? $this->options['text_color'] : '#ffffff';
        ?>
        <input type="text" id="text_color" name="easybar_settings_group[text_color]" value="<?php echo esc_attr( $color ); ?>" class="easybar-color-field" data-default-color="#ffffff" />
        <?php
    }

    public function font_size_callback() {
        $font_size = isset( $this->options['font_size'] ) ? absint( $this->options['font_size'] ) : 16;
        ?>
        <input type="number" id="font_size" name="easybar_settings_group[font_size]" value="<?php echo esc_attr( $font_size ); ?>" min="10" max="48" class="small-text"> px
        <p class="description"><?php esc_html_e( 'Font size in pixels (10 to 48).', 'easybar' ); ?></p>
        <?php
    }

    public function is_bold_callback() {
        $is_bold = isset( $this->options['is_bold'] ) ? (bool) $this->options['is_bold'] : false;
        ?>
        <input type="checkbox" id="is_bold" name="easybar_settings_group[is_bold]" value="1" <?php checked( 1, $is_bold, true ); ?>>
        <label for="is_bold"><?php esc_html_e( 'Set font weight to bold.', 'easybar' ); ?></label>
        <?php
    }

    public function is_italic_callback() {
        $is_italic = isset( $this->options['is_italic'] ) ? (bool) $this->options['is_italic'] : false;
        ?>
        <input type="checkbox" id="is_italic" name="easybar_settings_group[is_italic]" value="1" <?php checked( 1, $is_italic, true ); ?>>
        <label for="is_italic"><?php esc_html_e( 'Set font style to italic.', 'easybar' ); ?></label>
        <?php
    }

    public function margin_top_callback() {
        $margin_top = isset( $this->options['margin_top'] ) ? absint( $this->options['margin_top'] ) : 0;
        ?>
        <input type="number" id="margin_top" name="easybar_settings_group[margin_top]" value="<?php echo esc_attr( $margin_top ); ?>" min="0" max="100" class="small-text"> px
        <p class="description"><?php esc_html_e( 'Vertical space above the bar (0 to 100px).', 'easybar' ); ?></p>
        <?php
    }

    public function margin_bottom_callback() {
        $margin_bottom = isset( $this->options['margin_bottom'] ) ? absint( $this->options['margin_bottom'] ) : 0;
        ?>
        <input type="number" id="margin_bottom" name="easybar_settings_group[margin_bottom]" value="<?php echo esc_attr( $margin_bottom ); ?>" min="0" max="100" class="small-text"> px
        <p class="description"><?php esc_html_e( 'Vertical space below the bar (0 to 100px).', 'easybar' ); ?></p>
        <?php
    }

    // --- HTML CALLBACKS (Countdown) ---

    public function is_countdown_enabled_callback() {
        $is_enabled = isset( $this->options['is_countdown_enabled'] ) ? (bool) $this->options['is_countdown_enabled'] : false;
        ?>
        <input type="checkbox" id="is_countdown_enabled" name="easybar_settings_group[is_countdown_enabled]" value="1" <?php checked( 1, $is_enabled, true ); ?>>
        <label for="is_countdown_enabled"><?php esc_html_e( 'Check to enable the countdown feature.', 'easybar' ); ?></label>
        <?php
    }

    public function countdown_end_datetime_callback() {
        // Extract values from the saved string to populate separate fields.
        $datetime_string = isset( $this->options['countdown_end_datetime'] ) ? $this->options['countdown_end_datetime'] : '';

        // Parse the YYYY-MM-DD HH:MM:SS string into parts
        $year = $month = $day = $hour = $minute = '';
        if ( ! empty( $datetime_string ) ) {
            $date_time = explode(' ', $datetime_string);
            if (count($date_time) === 2) {
                list($date_part, $time_part) = $date_time;
                list($year, $month, $day) = explode('-', $date_part);
                // The time string is HH:MM:SS, but we only output HH:MM fields
                $time_parts = explode(':', $time_part);
                $hour = $time_parts[0];
                $minute = $time_parts[1];
            }
        }

        // FIX: Replaced date('Y') with current_time('Y', false) for timezone safety.
        $current_year = current_time('Y', false);

        ?>
        <div style="display: flex; gap: 5px; align-items: center;">

            <input type="number" name="easybar_settings_group[datetime_year]" value="<?php echo esc_attr( empty($year) ? $current_year : $year ); ?>" min="<?php echo esc_attr( $current_year ); ?>" max="2050" class="small-text" style="width: 70px;" placeholder="YYYY">
            <span style="font-size: 1.2em;">-</span>

            <input type="number" name="easybar_settings_group[datetime_month]" value="<?php echo esc_attr( empty($month) ? 1 : $month ); ?>" min="1" max="12" class="small-text" style="width: 50px;" placeholder="MM">
            <span style="font-size: 1.2em;">-</span>

            <input type="number" name="easybar_settings_group[datetime_day]" value="<?php echo esc_attr( empty($day) ? 1 : $day ); ?>" min="1" max="31" class="small-text" style="width: 50px;" placeholder="DD">

            <span style="font-size: 1.2em; margin-left: 10px;">@</span>

            <input type="number" name="easybar_settings_group[datetime_hour]" value="<?php echo esc_attr( empty($hour) ? 0 : $hour ); ?>" min="0" max="23" class="small-text" style="width: 50px;" placeholder="HH">
            <span style="font-size: 1.2em;">:</span>

            <input type="number" name="easybar_settings_group[datetime_minute]" value="<?php echo esc_attr( empty($minute) ? 0 : $minute ); ?>" min="0" max="59" class="small-text" style="width: 50px;" placeholder="MM">

            <input type="hidden" name="easybar_settings_group[datetime_second]" value="00">
        </div>
        <p class="description"><?php esc_html_e( 'Enter the countdown end date and time (Format: Year-Month-Day @ Hour:Minute).', 'easybar' ); ?></p>
        <?php
    }

    public function expired_text_callback() {
        $text = isset( $this->options['expired_text'] ) ? $this->options['expired_text'] : '';
        ?>
        <input type="text"
               id="expired_text"
               name="easybar_settings_group[expired_text]"
               value="<?php echo esc_attr( $text ); ?>"
               class="regular-text">
        <p class="description"><?php esc_html_e( 'The text to display after the countdown timer expires. If empty, the bar will hide.', 'easybar' ); ?></p>
        <?php
    }

    /**
     * Sanitizes and validates the input settings before saving to the database.
     * @param array $input The raw settings input.
     * @return array The sanitized settings array.
     */
    public function sanitize_options( $input ) {
        $sanitized_output = array();

        // 1. General Settings
        $sanitized_output['is_enabled'] = isset( $input['is_enabled'] ) ? 1 : 0;
        $sanitized_output['bar_text'] = isset( $input['bar_text'] ) ? wp_kses_post( $input['bar_text'] ) : '';

        // Scroll Type Sanitization
        $allowed_scroll_types = array('static', 'scroll-left', 'scroll-right', 'scroll-alternate');
        $sanitized_output['scroll_type'] = isset( $input['scroll_type'] ) && in_array($input['scroll_type'], $allowed_scroll_types)
            ? sanitize_text_field( $input['scroll_type'] )
            : 'static';

        // --- NEW: Scroll Speed Sanitization ---
        $scroll_speed = isset( $input['scroll_speed'] ) ? absint( $input['scroll_speed'] ) : 20;
        // Ensure speed is between 1 and 120 seconds
        $sanitized_output['scroll_speed'] = min(max($scroll_speed, 1), 120);

        // 2. Style Settings
        $sanitized_output['background_color'] = isset( $input['background_color'] ) ? sanitize_hex_color( $input['background_color'] ) : '#000000';
        $sanitized_output['text_color']       = isset( $input['text_color'] ) ? sanitize_hex_color( $input['text_color'] ) : '#ffffff';
        $sanitized_output['font_size']        = isset( $input['font_size'] ) ? absint( $input['font_size'] ) : 16;
        $sanitized_output['is_bold']          = isset( $input['is_bold'] ) ? 1 : 0;
        $sanitized_output['is_italic']        = isset( $input['is_italic'] ) ? 1 : 0;
        $sanitized_output['margin_top']       = isset( $input['margin_top'] ) ? absint( $input['margin_top'] ) : 0;
        $sanitized_output['margin_bottom']    = isset( $input['margin_bottom'] ) ? absint( $input['margin_bottom'] ) : 0;

        // 3. Countdown Settings
        $sanitized_output['is_countdown_enabled'] = isset( $input['is_countdown_enabled'] ) ? 1 : 0;

        // Assembly and validation of date/time from separate fields
        if ( $sanitized_output['is_countdown_enabled'] ) {

            // Sanitize each component
            $year   = isset( $input['datetime_year'] ) ? absint( $input['datetime_year'] ) : 0;
            $month  = isset( $input['datetime_month'] ) ? absint( $input['datetime_month'] ) : 0;
            $day    = isset( $input['datetime_day'] ) ? absint( $input['datetime_day'] ) : 0;
            $hour   = isset( $input['datetime_hour'] ) ? absint( $input['datetime_hour'] ) : 0;
            $minute = isset( $input['datetime_minute'] ) ? absint( $input['datetime_minute'] ) : 0;
            $second = isset( $input['datetime_second'] ) ? absint( $input['datetime_second'] ) : 0;

            // Format (add leading zeros)
            $date_string = sprintf( '%04d-%02d-%02d', $year, $month, $day );
            $time_string = sprintf( '%02d:%02d:%02d', $hour, $minute, $second );
            $datetime_check = $date_string . ' ' . $time_string;

            // Validation: Check if the combined string is a valid date using strtotime
            $timestamp = strtotime( $datetime_check );

            if ( $timestamp === false ) {
                // If strtotime failed to convert, it's an invalid date/time
                add_settings_error(
                    'easybar_settings_group',
                    'invalid_datetime',
                    esc_html__( 'Invalid date/time. Please check the Year, Month, and Day fields for correctness.', 'easybar' ),
                    'error'
                );
                // Save an empty string to prevent frontend errors.
                $sanitized_output['countdown_end_datetime'] = '';
            } else {
                // FIX: Replaced date() with gmdate() to ensure the saved date/time is UTC, which is safe for storage and JavaScript countdown.
                $sanitized_output['countdown_end_datetime'] = gmdate( 'Y-m-d H:i:s', $timestamp );
            }
        } else {
            // If countdown is disabled, ensure the value is empty
            $sanitized_output['countdown_end_datetime'] = '';
        }

        // Expired text: Allow basic HTML.
        $sanitized_output['expired_text'] = isset( $input['expired_text'] ) ? wp_kses_post( $input['expired_text'] ) : '';

        return $sanitized_output;
    }
}