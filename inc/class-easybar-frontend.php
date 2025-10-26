<?php
/**
 * The public-facing functionality of the plugin.
 * Handles display, asset loading, and timer logic on the frontend.
 *
 * FINAL VERSION using HTML <marquee> with behavior attribute for reliable scroll.
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class EasyBar_Frontend {

    /**
     * Holds the plugin settings options.
     * @var array
     */
    private $options;

    /**
     * Initialize the class and set its properties.
     * @param array $options Plugin settings loaded from the database.
     */
    public function __construct( $options ) {
        $this->options = $options;

        // --- H O O K S   R E G I S T R A T I O N ---
        add_action( 'wp_footer', array( $this, 'display_easybar' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
    }

    /**
     * Checks if the bar is enabled in settings.
     * @return bool
     */
    private function is_bar_enabled() {
        return isset( $this->options['is_enabled'] ) && (bool) $this->options['is_enabled'];
    }

    /**
     * Enqueues frontend styles and scripts, and adds custom inline CSS.
     */
    public function enqueue_frontend_assets() {
        if ( ! $this->is_bar_enabled() ) {
            return;
        }

        // 1. Enqueue the main styles.
        wp_enqueue_style(
            'easybar-frontend-style',
            EASYBAR_URL . 'assets/css/easybar-frontend.css',
            array(),
            EASYBAR_VERSION
        );

        // 2. Add custom styles (inline) from options using CSS variables.
        $this->enqueue_custom_styles();

        // 3. Enqueue the main JS file (now pure JS).
        wp_enqueue_script(
            'easybar-frontend',
            EASYBAR_URL . 'assets/js/easybar-frontend.js',
            array(), // No dependencies (pure JS)
            EASYBAR_VERSION,
            true // Load in footer
        );

        // 4. Localize settings data to be passed to JavaScript
        $js_data = array(
            'isCountdownEnabled' => isset( $this->options['is_countdown_enabled'] ) ? (bool) $this->options['is_countdown_enabled'] : false,
            'countdownEndTime'   => isset( $this->options['countdown_end_datetime'] ) ? $this->options['countdown_end_datetime'] : '',
            'expiredTextHtml'    => isset( $this->options['expired_text'] ) ? wp_kses_post( $this->options['expired_text'] ) : '',

            'i18n' => array(
                'days'    => esc_html__( 'd', 'easybar' ),
                'hours'   => esc_html__( 'h', 'easybar' ),
                'minutes' => esc_html__( 'm', 'easybar' ),
                'seconds' => esc_html__( 's', 'easybar' ),
            ),
        );

        wp_localize_script( 'easybar-frontend', 'easybarData', $js_data );
    }

    /**
     * Generates and enqueues custom CSS (inline) to apply all styling options using CSS Variables.
     * NOTE: We keep string interpolation ({$var}) as variables are sanitized/absint/esc_attr, ensuring stability.
     */
    public function enqueue_custom_styles() {
        $options = $this->options;

        // --- Get Values and Sanitize ---
        $bg_color      = isset( $options['background_color'] ) ? sanitize_hex_color( $options['background_color'] ) : '#000000';
        $text_color    = isset( $options['text_color'] ) ? sanitize_hex_color( $options['text_color'] ) : '#ffffff';
        $font_size     = isset( $options['font_size'] ) ? absint( $options['font_size'] ) : 16;
        $is_bold       = isset( $options['is_bold'] ) && $options['is_bold'] ? 'bold' : 'normal';
        $is_italic     = isset( $options['is_italic'] ) && $options['is_italic'] ? 'italic' : 'normal';
        $margin_top    = isset( $options['margin_top'] ) ? absint( $options['margin_top'] ) : 0;
        $margin_bottom = isset( $options['margin_bottom'] ) ? absint( $options['margin_bottom'] ) : 0;
        $scroll_speed_setting = isset( $options['scroll_speed'] ) ? absint( $options['scroll_speed'] ) : 20;

        // --- Calculate Marquee Scroll Amount (Higher is faster) ---
        $scroll_amount = max(1, min(10, (30 - $scroll_speed_setting) / 2));

        $custom_css = "
            /* CSS Variables for global settings */
            :root {
                --easybar-scroll-amount: {$scroll_amount};
            }

            .easybar-container {
                background-color: {$bg_color};
                color: {$text_color};
                font-size: {$font_size}px;
                font-weight: {$is_bold};
                font-style: {$is_italic};
                
                margin-top: {$margin_top}px;
                margin-bottom: {$margin_bottom}px;
            }
            
            .easybar-timer-digit, .easybar-expired-text {
                color: {$text_color};
            }
            
            /* CRITICAL: Marquee uses fixed height, so ensure it doesn't break layout */
            .easybar-text-wrap marquee {
                display: inline-block;
                width: 100%;
                height: 100%;
                line-height: 1; /* Reset to prevent extra spacing */
            }
        ";

        wp_add_inline_style( 'easybar-frontend-style', $custom_css );
    }

    /**
     * Renders the notification bar HTML in the footer.
     */
    public function display_easybar() {
        if ( ! $this->is_bar_enabled() ) {
            return;
        }

        $options = $this->options;

        $bar_text = isset( $options['bar_text'] ) ? $options['bar_text'] : '';
        $scroll_type = isset( $options['scroll_type'] ) ? sanitize_text_field( $options['scroll_type'] ) : 'static';
        $is_countdown_enabled = isset( $options['is_countdown_enabled'] ) && $options['is_countdown_enabled'];
        $expired_text = isset( $options['expired_text'] ) ? $options['expired_text'] : '';
        $datetime_string = isset( $options['countdown_end_datetime'] ) ? $options['countdown_end_datetime'] : '';
        $scroll_speed_setting = isset( $options['scroll_speed'] ) ? absint( $options['scroll_speed'] ) : 20;

        $countdown_is_active = false;

        // 1. Check Countdown Status
        if ( $is_countdown_enabled && ! empty( $datetime_string ) ) {
            $end_timestamp = strtotime( $datetime_string );
            $current_timestamp = current_time( 'timestamp' );

            if ( $end_timestamp > $current_timestamp ) {
                $countdown_is_active = true;
            } elseif ( empty( $expired_text ) ) {
                return;
            }
        }

        // --- Output HTML Construction ---

        $display_text = $bar_text;
        $countdown_html = '';
        $data_attributes = '';

        if ( $countdown_is_active ) {
            // Data attribute content must be escaped
            $data_attributes = ' data-end-time="' . esc_attr($datetime_string) . '"';
            $countdown_html = '<span class="easybar-timer-digit"></span>';
            $display_text = $bar_text . ' ' . $countdown_html;
        } elseif ( ! $countdown_is_active && $is_countdown_enabled && ! empty( $expired_text ) ) {
            $display_text = '<span class="easybar-expired-text">' . $expired_text . '</span>';
        }

        if ( empty( $display_text ) ) {
            return;
        }

        // Class attribute content must be escaped
        $scroll_class = ( 'static' !== $scroll_type ) ? ' ' . esc_attr( $scroll_type ) : '';

        // Calculate Marquee speed based on plugin setting (20s default)
        $scroll_amount = max(1, min(10, (30 - $scroll_speed_setting) / 2));

        // Determine direction and behavior for marquee
        $marquee_direction = 'left'; // Default: Right-to-Left
        $marquee_behavior = 'scroll'; // Default: Continuous (disappears and reappears)

        if ( 'scroll-right' === $scroll_type ) {
            $marquee_direction = 'right'; // Left-to-Right
        } elseif ( 'scroll-alternate' === $scroll_type ) {
            $marquee_direction = 'left'; // Start moving left
            $marquee_behavior = 'alternate'; // Move back and forth
        }

        // --- RENDER HTML (Applying final, explicit escaping) ---
        ?>
        <div class="easybar-wrapper"<?php echo esc_html( $data_attributes ); // FIX: Wrapping in esc_html for output ?>>
            <div class="easybar-container">
                <div class="easybar-text-wrap<?php echo esc_html( $scroll_class ); // FIX: Wrapping in esc_html for output ?>">
                    <?php if ( 'static' === $scroll_type ) : ?>
                        <span class="easybar-scroll-content-static"><?php echo wp_kses_post( $display_text ); ?></span>
                    <?php else: ?>
                        <marquee
                                direction="<?php echo esc_attr($marquee_direction); ?>"
                                scrollamount="<?php echo esc_attr( $scroll_amount ); ?>"
                                behavior="<?php echo esc_attr( $marquee_behavior ); ?>"
                        >
                            <span class="easybar-scroll-content-static"><?php echo wp_kses_post( $display_text ); ?></span>
                        </marquee>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
}