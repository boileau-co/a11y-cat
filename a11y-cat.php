<?php
/**
 * Plugin Name: A11y Cat
 * Description: Lightweight accessibility plugin that fixes WCAG compliance issues for Divi sites. Adds screen reader, keyboard navigation, and ARIA enhancements.
 * Version: 1.0.0
 * Author: Cozy Cat
 * Text Domain: a11y-cat
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

define('A11Y_CAT_VERSION', '1.0.0');
define('A11Y_CAT_PATH', plugin_dir_path(__FILE__));
define('A11Y_CAT_URL', plugin_dir_url(__FILE__));

// Initialize Plugin Update Checker for GitHub updates
require A11Y_CAT_PATH . 'lib/plugin-update-checker/plugin-update-checker.php';
use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$a11y_cat_update_checker = PucFactory::buildUpdateChecker(
    'https://github.com/Boileau-co/a11y-cat/',
    __FILE__,
    'a11y-cat'
);

// Set the branch to check for updates
$a11y_cat_update_checker->setBranch('main');


// ─── Enqueue Assets ───────────────────────────────────────────────────────────

add_action('wp_enqueue_scripts', function () {
    // Font Awesome (needed for PDF and external link icons)
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );

    // Plugin CSS
    wp_enqueue_style(
        'a11y-cat-styles',
        A11Y_CAT_URL . 'assets/css/a11y-cat.css',
        array('font-awesome'),
        A11Y_CAT_VERSION
    );

    // Core accessibility fixes (blurb links, video keyboard, Gravity Forms)
    wp_enqueue_script(
        'a11y-cat-core',
        A11Y_CAT_URL . 'assets/js/a11y-cat.js',
        array('jquery'),
        A11Y_CAT_VERSION,
        true
    );

    // Dropdown menu keyboard navigation
    wp_enqueue_script(
        'a11y-cat-nav',
        A11Y_CAT_URL . 'assets/js/a11y-nav.js',
        array('jquery'),
        A11Y_CAT_VERSION,
        true
    );

    // Link accessibility (PDF, external, image links)
    wp_enqueue_script(
        'a11y-cat-links',
        A11Y_CAT_URL . 'assets/js/aria-grande-links.js',
        array('jquery'),
        A11Y_CAT_VERSION,
        true
    );
});


// ─── Accessibility Fixes ──────────────────────────────────────────────────────

// Opening <main> tag before #main-content
add_action('et_before_main_content', function () {
    echo '<main>';
});

// Closing </main> tag after #main-content
add_action('et_after_main_content', function () {
    echo '</main>';
});

// Add Skip to Content button
add_action('wp_body_open', function () {
    echo '<a href="#main-content" class="skip-to-main">Skip to main content</a>';
});

/**
 * Fix viewport meta tag for accessibility
 *
 * Divi's default viewport tag includes maximum-scale=1.0 and user-scalable=0,
 * which prevents users from zooming in on the page. This is a WCAG Level A
 * violation — users with low vision need to be able to zoom.
 */
function cd_fix_viewport_meta() {
    remove_action('wp_head', 'et_add_viewport_meta');
    add_action('wp_head', 'cd_add_accessible_viewport_meta');
}
add_action('init', 'cd_fix_viewport_meta');

function cd_add_accessible_viewport_meta() {
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
}
