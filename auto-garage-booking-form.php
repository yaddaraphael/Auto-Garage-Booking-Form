<?php
/*
Plugin Name: Auto Garage Booking Form
Description: Popup step-by-step booking form for an auto garage (Arvid's).
Version: 1.2.0
Author: Yadda
*/

if (!defined('ABSPATH')) exit;

class Auto_Garage_Booking_Form {

    public function __construct() {
        // Shortcodes: [auto-booking] or [auto_booking]
        add_shortcode('auto-booking', [$this, 'render_booking_widget']);
        add_shortcode('auto_booking', [$this, 'render_booking_widget']);

        // Frontend assets
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);

        // Form handler
        add_action('admin_post_nopriv_auto_garage_booking_submit', [$this, 'handle_form_submit']);
        add_action('admin_post_auto_garage_booking_submit',        [$this, 'handle_form_submit']);

        // Admin settings page
        add_action('admin_menu',  [$this, 'add_settings_page']);
        add_action('admin_init',  [$this, 'register_settings']);
    }

    /* ---------------------------------------------------------
     * Assets
     * ------------------------------------------------------ */

    public function enqueue_assets() {
        // Dashicons for icons (lightweight)
        wp_enqueue_style('dashicons');

        // CSS
        wp_enqueue_style(
            'auto-garage-booking-css',
            plugin_dir_url(__FILE__) . 'assets/auto-garage-booking.css',
            [],
            '1.2.0'
        );

        // JS
        wp_enqueue_script(
            'auto-garage-booking-js',
            plugin_dir_url(__FILE__) . 'assets/auto-garage-booking.js',
            ['jquery'],
            '1.2.0',
            true
        );
    }

    /* ---------------------------------------------------------
     * Shortcode output
     * ------------------------------------------------------ */

    public function render_booking_widget() {
        ob_start();

        $action_url = esc_url( admin_url('admin-post.php') );

        // Success message after redirect
        if (isset($_GET['garage_booking']) && $_GET['garage_booking'] === 'success') : ?>
            <div class="garage-success-message">
                Thank you for booking with Arvid's. Our team will contact you shortly.
            </div>
        <?php endif; ?>

        <!-- TRIGGER BUTTON -->
        <button type="button" class="auto-garage-btn auto-garage-trigger">
            Book Appointment
        </button>

        <!-- MODAL -->
        <div id="auto-garage-modal" class="auto-garage-modal" aria-hidden="true">
            <div class="auto-garage-modal-inner">
                <button class="auto-garage-close" type="button">&times;</button>

                <!-- FORM -->
                <form id="auto-garage-booking-form" method="post" action="<?php echo $action_url; ?>">
                    <input type="hidden" name="action" value="auto_garage_booking_submit">

                    <?php
                    // Nonce for security
                    wp_nonce_field('garage_booking_submit', 'garage_booking_nonce');
                    ?>

                    <!-- Honeypot field (anti-bot) -->
                    <div class="garage-extra-wrap" style="display:none !important;">
                        <label>Leave this field empty
                            <input type="text" name="garage_extra" value="">
                        </label>
                    </div>

                    <!-- STEP 1: Service selection -->
                    <div class="garage-step" data-step="1">
                        <h2>
                            Select Your Service
                            <span class="garage-required-mark" aria-hidden="true">*</span>
                        </h2>
                        <p class="garage-required-note"><span aria-hidden="true">*</span> Required field</p>

                        <div class="garage-services-grid">

                            <!-- ICBC inspections -->
                            <input type="radio" id="service-icbc" name="service" value="ICBC Inspections" class="garage-service-radio" required>
                            <label for="service-icbc" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-visibility"></span>
                                <span class="garage-service-title">ICBC Inspections</span>
                                <span class="garage-service-sub">Vehicle safety & ICBC inspection services</span>
                            </label>

                            <!-- Exhaust Systems -->
                            <input type="radio" id="service-exhaust" name="service" value="Exhaust Systems" class="garage-service-radio" required>
                            <label for="service-exhaust" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-admin-network"></span>
                                <span class="garage-service-title">Exhaust Systems</span>
                                <span class="garage-service-sub">Exhaust repairs, mufflers, catalytic converters</span>
                            </label>

                            <!-- Oil n Lube Services -->
                            <input type="radio" id="service-oil" name="service" value="Oil n Lube Services" class="garage-service-radio" required>
                            <label for="service-oil" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-admin-tools"></span>
                                <span class="garage-service-title">Oil n Lube Services</span>
                                <span class="garage-service-sub">Oil & filter changes, basic lube service</span>
                            </label>

                            <!-- Scheduled Maintenance & Tune Up -->
                            <input type="radio" id="service-sched" name="service" value="Scheduled Maintenance & Tune Up" class="garage-service-radio" required>
                            <label for="service-sched" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-update"></span>
                                <span class="garage-service-title">Scheduled Maintenance &amp; Tune Up</span>
                                <span class="garage-service-sub">Engine timing, spark plugs, air filter check</span>
                            </label>

                            <!-- Engines and Transmissions -->
                            <input type="radio" id="service-engines" name="service" value="Engines and Transmissions" class="garage-service-radio" required>
                            <label for="service-engines" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-hammer"></span>
                                <span class="garage-service-title">Engines and Transmissions</span>
                                <span class="garage-service-sub">Engine diagnostics, repairs & transmission work</span>
                            </label>

                            <!-- Tires -->
                            <input type="radio" id="service-tires" name="service" value="Tires" class="garage-service-radio" required>
                            <label for="service-tires" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-marker"></span>
                                <span class="garage-service-title">Tires</span>
                                <span class="garage-service-sub">Installation, rotation, balancing</span>
                            </label>

                            <!-- Brakes -->
                            <input type="radio" id="service-brakes" name="service" value="Brakes" class="garage-service-radio" required>
                            <label for="service-brakes" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-controls-pause"></span>
                                <span class="garage-service-title">Brakes</span>
                                <span class="garage-service-sub">Pads, rotors & inspection</span>
                            </label>

                            <!-- Air Conditioning / Heating -->
                            <input type="radio" id="service-ac" name="service" value="Air Conditioning / Heating" class="garage-service-radio" required>
                            <label for="service-ac" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-admin-generic"></span>
                                <span class="garage-service-title">Air Conditioning / Heating</span>
                                <span class="garage-service-sub">No AC, no heat, weak airflow</span>
                            </label>

                            <!-- Warning Light on Dash -->
                            <input type="radio" id="service-warning" name="service" value="Warning Light on Dash" class="garage-service-radio" required>
                            <label for="service-warning" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-warning"></span>
                                <span class="garage-service-title">Warning Light on Dash</span>
                                <span class="garage-service-sub">Check engine & dashboard lights</span>
                            </label>

                            <!-- Suspension / Steering / Alignment -->
                            <input type="radio" id="service-susp" name="service" value="Suspension / Steering / Alignment" class="garage-service-radio" required>
                            <label for="service-susp" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-location"></span>
                                <span class="garage-service-title">Suspension / Steering / Alignment</span>
                                <span class="garage-service-sub">Shocks, struts & wheel alignment</span>
                            </label>

                            <!-- Something Else -->
                            <input type="radio" id="service-other" name="service" value="Something Else" class="garage-service-radio" required>
                            <label for="service-other" class="garage-service-card">
                                <span class="garage-service-icon dashicons dashicons-editor-help"></span>
                                <span class="garage-service-title">Something Else</span>
                                <span class="garage-service-sub">Describe any other issue</span>
                            </label>
                        </div>

                        <p class="garage-service-error" role="alert" aria-live="polite"></p>

                        <div class="garage-footer">
                            <button type="button" class="garage-next garage-primary" data-next="2">
                                Next &rarr;
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2: All appointment and customer details -->
                    <div class="garage-step" data-step="2" style="display:none;">
                        <h2>Complete Your Booking</h2>
                        <p class="garage-required-note"><span aria-hidden="true">*</span> Required fields</p>

                        <div class="garage-columns">
                            <label class="garage-field">
                                First Name <span class="garage-required-mark" aria-hidden="true">*</span>
                                <input type="text" id="garage-first-name" name="first_name" required>
                            </label>

                            <label class="garage-field">
                                Last Name <span class="garage-required-mark" aria-hidden="true">*</span>
                                <input type="text" id="garage-last-name" name="last_name" required>
                            </label>
                        </div>

                        <div class="garage-columns">
                            <label class="garage-field">
                                Email Address <span class="garage-required-mark" aria-hidden="true">*</span>
                                <input type="email" id="garage-email" name="email" required>
                            </label>

                            <label class="garage-field">
                                Phone Number <span class="garage-required-mark" aria-hidden="true">*</span>
                                <input type="tel" id="garage-phone" name="phone" placeholder="Enter your phone number" required>
                                <span class="garage-help-text">We may contact you to confirm your appointment.</span>
                            </label>
                        </div>

                        <h3>
                            Drop Off or Pickup?
                            <span class="garage-required-mark" aria-hidden="true">*</span>
                        </h3>

                        <div class="garage-toggle">
                            <label class="garage-pill">
                                <input type="radio" name="delivery_type" value="Drop Off" required>
                                <span>Drop Off</span>
                            </label>
                            <label class="garage-pill">
                                <input type="radio" name="delivery_type" value="Pickup" required>
                                <span>Pickup</span>
                            </label>
                        </div>

                        <div class="garage-columns">
                            <label class="garage-field">
                                Date <span class="garage-required-mark" aria-hidden="true">*</span>
                                <input type="date" id="garage-date" name="date" required>
                            </label>

                            <label class="garage-field">
                                Time <span class="garage-required-mark" aria-hidden="true">*</span>
                                <input type="time" id="garage-time" name="time" required>
                            </label>
                        </div>

                        <label class="garage-field">
                            Additional Comments
                            <textarea id="garage-comments" name="comments" rows="3" placeholder="Anything you'd like us to know?"></textarea>
                        </label>

                        <h3>Vehicle Details (Optional)</h3>

                        <div class="garage-columns">
                            <label class="garage-field">
                                Year
                                <input type="text" id="garage-year" name="vehicle_year" placeholder="e.g. 2018">
                            </label>
                            <label class="garage-field">
                                Make
                                <input type="text" id="garage-make" name="vehicle_make" placeholder="e.g. Toyota">
                            </label>
                            <label class="garage-field">
                                Model
                                <input type="text" id="garage-model" name="vehicle_model" placeholder="e.g. Corolla">
                            </label>
                        </div>

                        <div class="garage-footer">
                            <button type="button" class="garage-back" data-back="1">&larr; Back</button>
                            <button type="submit" id="garage-submit" class="garage-primary">
                                Confirm Appointment
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <?php
        return ob_get_clean();
    }

    /* ---------------------------------------------------------
     * Form handler
     * ------------------------------------------------------ */

    public function handle_form_submit() {
        // Honeypot: if filled, assume bot and exit silently
        if (!empty($_POST['garage_extra'])) {
            exit;
        }

        // Nonce check
        if (
            !isset($_POST['garage_booking_nonce']) ||
            !wp_verify_nonce($_POST['garage_booking_nonce'], 'garage_booking_submit')
        ) {
            // Security fail – stop
            wp_die(__('Security check failed. Please go back and try again.', 'auto-garage-booking'), __('Error', 'auto-garage-booking'), ['response' => 403]);
        }

        // Sanitize inputs
        $service       = isset($_POST['service'])       ? sanitize_text_field($_POST['service'])       : '';
        $phone         = isset($_POST['phone'])         ? sanitize_text_field($_POST['phone'])         : '';
        $delivery_type = isset($_POST['delivery_type']) ? sanitize_text_field($_POST['delivery_type']) : '';
        $date          = isset($_POST['date'])          ? sanitize_text_field($_POST['date'])          : '';
        $time          = isset($_POST['time'])          ? sanitize_text_field($_POST['time'])          : '';
        $comments      = isset($_POST['comments'])      ? sanitize_textarea_field($_POST['comments'])  : '';
        $first_name    = isset($_POST['first_name'])    ? sanitize_text_field($_POST['first_name'])    : '';
        $last_name     = isset($_POST['last_name'])     ? sanitize_text_field($_POST['last_name'])     : '';
        $email         = isset($_POST['email'])         ? sanitize_email($_POST['email'])              : '';

        $vehicle_year  = isset($_POST['vehicle_year'])  ? sanitize_text_field($_POST['vehicle_year'])  : '';
        $vehicle_make  = isset($_POST['vehicle_make'])  ? sanitize_text_field($_POST['vehicle_make'])  : '';
        $vehicle_model = isset($_POST['vehicle_model']) ? sanitize_text_field($_POST['vehicle_model']) : '';

        // Enforce required fields on the server as well as in the browser.
        if (
            $service === '' ||
            $phone === '' ||
            $delivery_type === '' ||
            $date === '' ||
            $time === '' ||
            $first_name === '' ||
            $last_name === '' ||
            !is_email($email)
        ) {
            wp_die(
                __('Please complete all required booking fields and try again.', 'auto-garage-booking'),
                __('Incomplete Booking', 'auto-garage-booking'),
                ['response' => 400]
            );
        }

        // Determine recipient from settings (fallback to admin email)
        $to_email = trim( get_option('garage_booking_notification_email') );
        if (!is_email($to_email)) {
            $to_email = get_option('admin_email');
        }

        $subject = 'New Booking - ' . $service;

        $message = "New appointment request for Arvid's:\n\n"
                 . "Service: {$service}\n"
                 . "Phone: {$phone}\n"
                 . "Type: {$delivery_type}\n"
                 . "Date: {$date}\n"
                 . "Time: {$time}\n"
                 . "Comments: {$comments}\n\n"
                 . "Customer: {$first_name} {$last_name}\n"
                 . "Email: {$email}\n\n"
                 . "Vehicle: {$vehicle_year} {$vehicle_make} {$vehicle_model}\n";

        $headers = [];

        // Reply-To from customer
        if ($email && is_email($email)) {
            $headers[] = 'Reply-To: ' . trim($first_name . ' ' . $last_name) . ' <' . $email . '>';
        }

        // CC emails from settings
        $cc_raw = get_option('garage_booking_cc_emails', '');
        if (!empty($cc_raw)) {
            $cc_parts = array_filter(array_map('trim', explode(',', $cc_raw)));
            $valid_cc = [];
            foreach ($cc_parts as $cc) {
                if (is_email($cc)) {
                    $valid_cc[] = $cc;
                }
            }
            if (!empty($valid_cc)) {
                $headers[] = 'Cc: ' . implode(', ', $valid_cc);
            }
        }

        // Send email (no attachments, very light)
        wp_mail($to_email, $subject, $message, $headers);

        // Redirect back to the page we came from, with success flag
        $redirect = wp_get_referer();
        if (!$redirect) {
            $redirect = home_url('/');
        }

        $redirect = add_query_arg('garage_booking', 'success', $redirect);
        wp_safe_redirect($redirect);
        exit;
    }

    /* ---------------------------------------------------------
     * Admin settings
     * ------------------------------------------------------ */

    public function add_settings_page() {
        add_options_page(
            __('Auto Garage Booking', 'auto-garage-booking'),
            __('Auto Garage Booking', 'auto-garage-booking'),
            'manage_options',
            'auto-garage-booking-settings',
            [$this, 'render_settings_page']
        );
    }

    public function register_settings() {
        // Primary notification email
        register_setting(
            'garage_booking_settings_group',
            'garage_booking_notification_email',
            ['sanitize_callback' => 'sanitize_email']
        );

        // CC emails (comma separated)
        register_setting(
            'garage_booking_settings_group',
            'garage_booking_cc_emails',
            ['sanitize_callback' => [$this, 'sanitize_cc_emails']]
        );
    }

    public function sanitize_cc_emails($value) {
        if (empty($value)) {
            return '';
        }
        $parts   = array_filter(array_map('trim', explode(',', $value)));
        $valid   = [];
        foreach ($parts as $email) {
            if (is_email($email)) {
                $valid[] = $email;
            }
        }
        return implode(', ', $valid);
    }

    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        $notification_email = get_option('garage_booking_notification_email', '');
        $cc_emails          = get_option('garage_booking_cc_emails', '');
        ?>
        <div class="wrap garage-settings-page">
            <h1><?php esc_html_e('Auto Garage Booking Settings', 'auto-garage-booking'); ?></h1>
            <p><?php esc_html_e('Configure where booking notifications from the Auto Garage Booking Form are sent.', 'auto-garage-booking'); ?></p>

            <form method="post" action="options.php">
                <?php settings_fields('garage_booking_settings_group'); ?>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">
                            <label for="garage_booking_notification_email">
                                <?php esc_html_e('Primary booking notification email', 'auto-garage-booking'); ?>
                            </label>
                        </th>
                        <td>
                            <input
                                type="email"
                                id="garage_booking_notification_email"
                                name="garage_booking_notification_email"
                                value="<?php echo esc_attr($notification_email); ?>"
                                class="regular-text"
                                placeholder="service@arvidsgarage.com"
                            />
                            <p class="description">
                                <?php esc_html_e('All booking requests will be sent to this address. If left blank, the WordPress admin email will be used.', 'auto-garage-booking'); ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="garage_booking_cc_emails">
                                <?php esc_html_e('CC email(s)', 'auto-garage-booking'); ?>
                            </label>
                        </th>
                        <td>
                            <input
                                type="text"
                                id="garage_booking_cc_emails"
                                name="garage_booking_cc_emails"
                                value="<?php echo esc_attr($cc_emails); ?>"
                                class="regular-text"
                                placeholder="owner@arvids.ca, manager@arvidsgarage.com"
                            />
                            <p class="description">
                                <?php esc_html_e('Optional. Separate multiple email addresses with commas. These will receive a copy (Cc) of each booking notification.', 'auto-garage-booking'); ?>
                            </p>
                        </td>
                    </tr>
                </table>

                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}

new Auto_Garage_Booking_Form();
