<?php
/**
 * Plugin Name: Logo Intro Animation
 * Description: Displays a logo fade intro animation on page load
 * Version: 1.0
 * Author: Phil Wilkinson (WebBytes.co.uk)
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Enqueue styles and scripts
function logo_intro_enqueue_assets() {
    // Only load on front-end
    if (!is_admin()) {
        wp_enqueue_style('logo-intro-css', plugin_dir_url(__FILE__) . 'css/style.css', array(), '1.0');
        wp_enqueue_script('logo-intro-js', plugin_dir_url(__FILE__) . 'js/script.js', array('jquery'), '1.0', true);
    }
}
add_action('wp_enqueue_scripts', 'logo_intro_enqueue_assets');

// Add the HTML markup to the page (homepage only)
function logo_intro_html() {
    // Only show on homepage and not in admin
    if (!is_admin() && is_front_page()) {
        ?>
        <div id="logo-intro-overlay">
            <img src="<?php echo plugin_dir_url(__FILE__); ?>images/logo.svg" alt="Logo" class="logo-intro-image">
        </div>
        <?php
    }
}
add_action('wp_body_open', 'logo_intro_html');