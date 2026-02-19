<?php
/**
 * Plugin Name: A11y Cat
 * Description: Lightweight accessibility plugin that fixes WCAG compliance issues for Divi sites. Adds screen reader, keyboard navigation, and ARIA enhancements.
 * Version: 1.0.1
 * Author: Cozy Cat
 * Text Domain: a11y-cat
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

define('A11Y_CAT_VERSION', '1.0.1');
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


// ─── Plugin Info (View Details) ───────────────────────────────────────────────

function cd_a11y_cat_plugin_info($result, $action, $args) {
    if ($action !== 'plugin_information' || !isset($args->slug) || $args->slug !== 'a11y-cat') {
        return $result;
    }

    $plugin_info = new stdClass();
    $plugin_info->name           = 'A11y Cat';
    $plugin_info->slug           = 'a11y-cat';
    $plugin_info->version        = A11Y_CAT_VERSION;
    $plugin_info->author         = '<a href="/team/becca-barth">Cozy Cat</a>';
    $plugin_info->requires       = '5.0';
    $plugin_info->tested         = '6.7';
    $plugin_info->requires_php   = '7.4';
    $plugin_info->downloaded     = 0;
    $plugin_info->last_updated   = date('Y-m-d');
    $plugin_info->download_link  = '';

    $plugin_info->sections = array(
        'description'  => cd_a11y_cat_get_description(),
        'changelog'    => cd_a11y_cat_get_changelog(),
    );

    return $plugin_info;
}
add_filter('plugins_api', 'cd_a11y_cat_plugin_info', 20, 3);

function cd_a11y_cat_get_description() {
    return '
        <h3>Accessibility Fixes for Divi Sites</h3>
        <p>A11y Cat is a lightweight WordPress plugin that automatically fixes common WCAG accessibility issues
        on sites built with the Divi page builder. It requires no configuration — just activate and go.</p>

        <h3>Features</h3>

        <h4>Keyboard Navigation</h4>
        <ul>
            <li><strong>Focus indicators</strong> — Adds visible outline on all focusable elements for keyboard-only users (uses your site\'s primary color)</li>
            <li><strong>Dropdown menu support</strong> — Makes Divi dropdown menus fully navigable via keyboard with focus-within states</li>
            <li><strong>Placeholder link handling</strong> — Removes <code>#</code> links from tab order in submenus and prevents accidental navigation</li>
            <li><strong>Video module fix</strong> — Makes Divi video overlays keyboard-accessible; manages iframe focus correctly</li>
        </ul>

        <h4>Screen Reader Enhancements</h4>
        <ul>
            <li><strong>Skip to content link</strong> — Adds a hidden-until-focused skip link for screen reader and keyboard users</li>
            <li><strong>Main landmark</strong> — Wraps Divi content in a <code>&lt;main&gt;</code> tag for proper document structure</li>
            <li><strong>Gravity Forms labels</strong> — Automatically connects form titles to forms via <code>aria-labelledby</code>, even when titles are visually hidden</li>
            <li><strong>Screen reader builder markers</strong> — (BETA) Visual indicators in the Divi builder for SR-only modules</li>
        </ul>

        <h4>Link Accessibility</h4>
        <ul>
            <li><strong>PDF links</strong> — Adds PDF icon and updates aria-labels to indicate file type</li>
            <li><strong>External links</strong> — Adds "(opens in new window)" to aria-labels and a visual indicator icon for <code>target="_blank"</code> links</li>
            <li><strong>Image links</strong> — Generates descriptive aria-labels from image alt text, title, or filename</li>
            <li><strong>Facebook feed lightbox</strong> — Adds accessible labels to Smashballoon Facebook feed lightbox links</li>
        </ul>

        <h4>WCAG Compliance Fixes</h4>
        <ul>
            <li><strong>Viewport zoom fix</strong> — Removes Divi\'s <code>maximum-scale=1.0</code> and <code>user-scalable=0</code> restrictions that prevent pinch-to-zoom (WCAG Level A violation)</li>
            <li><strong>Blurb module fix</strong> — Prevents Divi from wrapping blurb images in unnecessary links when only "link title text" is selected</li>
        </ul>

        <h3>Requirements</h3>
        <ul>
            <li>WordPress 5.0+</li>
            <li>Divi theme</li>
            <li>PHP 7.4+</li>
        </ul>
    ';
}

function cd_a11y_cat_get_changelog() {
    return '
        <h4>1.0.1</h4>
        <ul>
            <li>Focus indicators now only appear on live pages (not in Divi builder or WordPress admin)</li>
            <li>Focus indicator color uses site primary color CSS variable with fallback</li>
            <li>SR-builder indicator now uses A11y Cat icon instead of speaker emoji</li>
            <li>Added detailed plugin description to View Details modal</li>
        </ul>
        <h4>1.0.0</h4>
        <ul>
            <li>Initial release as installable plugin with GitHub auto-updates</li>
            <li>Restructured with proper plugin header, asset enqueuing, and organized directory layout</li>
            <li>Skip-to-content link, main landmark wrapping, viewport meta fix</li>
            <li>Keyboard navigation for Divi dropdowns and video modules</li>
            <li>Link accessibility (PDF, external, image links)</li>
            <li>Gravity Forms accessible labeling</li>
            <li>Focus-visible indicators for keyboard users</li>
        </ul>
    ';
}
