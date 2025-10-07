<?php
/**
 * Plugin Name: Galaxy SEO
 * Plugin URI: https://galaxyseo.com
 * Description: Complete SEO solution with real-time scoring, meta tag management, XML sitemaps, and Open Graph support. Does everything you need for WordPress SEO optimization.
 * Version: 1.0.0
 * Author: Galaxy SEO Team
 * Author URI: https://galaxyseo.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: galaxy-seo
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('GALAXY_SEO_VERSION', '1.0.0');
define('GALAXY_SEO_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GALAXY_SEO_PLUGIN_URL', plugin_dir_url(__FILE__));

class Galaxy_SEO {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies() {
        require_once GALAXY_SEO_PLUGIN_DIR . 'includes/class-galaxy-seo-meta-box.php';
        require_once GALAXY_SEO_PLUGIN_DIR . 'includes/class-galaxy-seo-frontend.php';
        require_once GALAXY_SEO_PLUGIN_DIR . 'includes/class-galaxy-seo-sitemap.php';
        require_once GALAXY_SEO_PLUGIN_DIR . 'includes/class-galaxy-seo-settings.php';
        require_once GALAXY_SEO_PLUGIN_DIR . 'includes/class-galaxy-seo-posts-list.php';
        require_once GALAXY_SEO_PLUGIN_DIR . 'includes/class-galaxy-seo-schema.php';
    }

    private function init_hooks() {
        add_action('plugins_loaded', array($this, 'init'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }

    public function init() {
        Galaxy_SEO_Meta_Box::get_instance();
        Galaxy_SEO_Frontend::get_instance();
        Galaxy_SEO_Sitemap::get_instance();
        Galaxy_SEO_Settings::get_instance();
        Galaxy_SEO_Posts_List::get_instance();
        Galaxy_SEO_Schema::get_instance();
    }

    public function activate() {
        flush_rewrite_rules();
        
        $default_settings = array(
            'enable_sitemap' => '1',
            'enable_og_tags' => '1',
            'enable_twitter_tags' => '1',
            'default_robots_index' => '1',
            'default_robots_follow' => '1',
            'separator' => '|',
            'homepage_title' => get_bloginfo('name'),
            'homepage_description' => get_bloginfo('description'),
        );
        
        foreach ($default_settings as $key => $value) {
            if (get_option('galaxy_seo_' . $key) === false) {
                add_option('galaxy_seo_' . $key, $value);
            }
        }
    }

    public function deactivate() {
        flush_rewrite_rules();
    }
}

function galaxy_seo() {
    return Galaxy_SEO::get_instance();
}

galaxy_seo();
