<?php
/**
 * Plugin Name: Akoal Fathers Quotes
 * Plugin URI:  https://orsozox.com
 * Description: A plugin to display quotes from Church Fathers with a beautiful UI. Converted from "موسوعة أقوال الآباء" Android app.
 * Version:     1.0.0
 * Author:      InI.soliman
 * Text Domain: akoal
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Define plugin constants
define('AKOAL_VERSION', '1.0.0');
define('AKOAL_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AKOAL_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AKOAL_DB_TABLE', 'akoal_fathers_quotes');

// Include helper classes
require_once AKOAL_PLUGIN_DIR . 'includes/class-akoal-db.php';
require_once AKOAL_PLUGIN_DIR . 'includes/class-akoal-shortcode.php';
require_once AKOAL_PLUGIN_DIR . 'includes/class-akoal-widget.php';

// Activation Hook
register_activation_hook(__FILE__, array('Akoal_DB', 'on_activation'));
register_activation_hook(__FILE__, 'akoal_rewrite_flush');

function akoal_rewrite_flush()
{
    akoal_add_rewrite_rules();
    flush_rewrite_rules();
}

// Add Rewrite Rules
function akoal_add_rewrite_rules()
{
    add_rewrite_rule(
        '^father/([^/]+)/?$',
        'index.php?father_name=$matches[1]',
        'top'
    );
}
add_action('init', 'akoal_add_rewrite_rules');

// Register Query Var
function akoal_register_query_vars($vars)
{
    $vars[] = 'father_name';
    return $vars;
}
add_filter('query_vars', 'akoal_register_query_vars');

// SEO: Dynamic Page Title
function akoal_document_title_parts($title)
{
    $father_name = get_query_var('father_name');
    if (!empty($father_name)) {
        // Decode URL
        $decoded_name = urldecode($father_name);
        $title['title'] = 'أقوال ' . str_replace('-', ' ', $decoded_name);
    }
    return $title;
}
add_filter('document_title_parts', 'akoal_document_title_parts', 10);
// Filter for older themes using wp_title
add_filter('wp_title', 'akoal_document_title_parts', 10);

// Load Custom Template for Father Pages
function akoal_template_include($template)
{
    $father_name = get_query_var('father_name');
    if (!empty($father_name)) {
        $new_template = AKOAL_PLUGIN_DIR . 'templates/single-father.php';
        if (file_exists($new_template)) {
            return $new_template;
        }
    }
    return $template;
}
add_filter('template_include', 'akoal_template_include');


// Enqueue Scripts and Styles
function akoal_enqueue_assets()
{
    wp_enqueue_style('akoal-style', AKOAL_PLUGIN_URL . 'assets/css/style.css', array(), AKOAL_VERSION);

    // Enqueue html2canvas from CDN
    wp_enqueue_script('html2canvas', 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js', array(), '1.4.1', true);

    wp_enqueue_script('akoal-script', AKOAL_PLUGIN_URL . 'assets/js/script.js', array('jquery', 'html2canvas'), AKOAL_VERSION, true);

    // Pass AJAX URL to script
    wp_localize_script('akoal-script', 'akoal_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'site_url' => home_url(),
        'site_name' => get_bloginfo('name'),
        'nonce' => wp_create_nonce('akoal_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'akoal_enqueue_assets');

// Register Widget
function akoal_register_widget()
{
    register_widget('Akoal_Quotes_Widget');
}
add_action('widgets_init', 'akoal_register_widget');
