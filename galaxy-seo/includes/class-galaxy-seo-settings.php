<?php

if (!defined('ABSPATH')) {
    exit;
}

class Galaxy_SEO_Settings {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function add_settings_page() {
        add_menu_page(
            'Galaxy SEO Settings',
            'Galaxy SEO',
            'manage_options',
            'galaxy-seo-settings',
            array($this, 'render_settings_page'),
            'dashicons-chart-line',
            65
        );
    }

    public function register_settings() {
        $settings = array(
            'galaxy_seo_enable_sitemap',
            'galaxy_seo_enable_og_tags',
            'galaxy_seo_enable_twitter_tags',
            'galaxy_seo_default_robots_index',
            'galaxy_seo_default_robots_follow',
            'galaxy_seo_separator',
            'galaxy_seo_homepage_title',
            'galaxy_seo_homepage_description',
        );

        foreach ($settings as $setting) {
            register_setting('galaxy_seo_settings_group', $setting);
        }
    }

    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        if (isset($_GET['settings-updated'])) {
            flush_rewrite_rules();
            add_settings_error(
                'galaxy_seo_messages',
                'galaxy_seo_message',
                'Settings Saved',
                'updated'
            );
        }

        settings_errors('galaxy_seo_messages');
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="galaxy-seo-settings-header">
                <h2>Galaxy SEO - Complete WordPress SEO Solution</h2>
                <p>Configure your site-wide SEO settings below. Individual pages and posts can override these defaults.</p>
            </div>

            <form action="options.php" method="post">
                <?php settings_fields('galaxy_seo_settings_group'); ?>
                
                <div class="galaxy-seo-settings-section">
                    <h2>General Settings</h2>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">Enable XML Sitemap</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="galaxy_seo_enable_sitemap" value="1" 
                                           <?php checked(get_option('galaxy_seo_enable_sitemap', '1'), '1'); ?>>
                                    Enable automatic XML sitemap generation
                                </label>
                                <p class="description">
                                    Sitemap URL: <a href="<?php echo esc_url(home_url('/sitemap.xml')); ?>" target="_blank">
                                        <?php echo esc_url(home_url('/sitemap.xml')); ?>
                                    </a>
                                </p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">Enable Open Graph Tags</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="galaxy_seo_enable_og_tags" value="1" 
                                           <?php checked(get_option('galaxy_seo_enable_og_tags', '1'), '1'); ?>>
                                    Enable Facebook Open Graph meta tags
                                </label>
                                <p class="description">Improves how your content appears when shared on Facebook and other social networks</p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">Enable Twitter Cards</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="galaxy_seo_enable_twitter_tags" value="1" 
                                           <?php checked(get_option('galaxy_seo_enable_twitter_tags', '1'), '1'); ?>>
                                    Enable Twitter Card meta tags
                                </label>
                                <p class="description">Improves how your content appears when shared on Twitter</p>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="galaxy-seo-settings-section">
                    <h2>Homepage SEO</h2>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row"><label for="galaxy_seo_homepage_title">Homepage Title</label></th>
                            <td>
                                <input type="text" id="galaxy_seo_homepage_title" name="galaxy_seo_homepage_title" 
                                       value="<?php echo esc_attr(get_option('galaxy_seo_homepage_title', get_bloginfo('name'))); ?>" 
                                       class="regular-text">
                                <p class="description">The SEO title for your homepage</p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row"><label for="galaxy_seo_homepage_description">Homepage Description</label></th>
                            <td>
                                <textarea id="galaxy_seo_homepage_description" name="galaxy_seo_homepage_description" 
                                          rows="3" class="large-text"><?php echo esc_textarea(get_option('galaxy_seo_homepage_description', get_bloginfo('description'))); ?></textarea>
                                <p class="description">The meta description for your homepage (150-160 characters recommended)</p>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="galaxy-seo-settings-section">
                    <h2>Default Robots Meta</h2>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">Default Index Setting</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="galaxy_seo_default_robots_index" value="1" 
                                           <?php checked(get_option('galaxy_seo_default_robots_index', '1'), '1'); ?>>
                                    Index new posts and pages by default
                                </label>
                                <p class="description">Allow search engines to index your content by default</p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">Default Follow Setting</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="galaxy_seo_default_robots_follow" value="1" 
                                           <?php checked(get_option('galaxy_seo_default_robots_follow', '1'), '1'); ?>>
                                    Follow links by default
                                </label>
                                <p class="description">Allow search engines to follow links in your content by default</p>
                            </td>
                        </tr>
                    </table>
                </div>

                <?php submit_button('Save Settings'); ?>
            </form>
        </div>

        <style>
            .galaxy-seo-settings-header {
                background: #fff;
                border-left: 4px solid #4CAF50;
                padding: 20px;
                margin: 20px 0;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            }
            .galaxy-seo-settings-header h2 {
                margin-top: 0;
                color: #4CAF50;
            }
            .galaxy-seo-settings-section {
                background: #fff;
                padding: 20px;
                margin: 20px 0;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            }
            .galaxy-seo-settings-section h2 {
                margin-top: 0;
                padding-bottom: 10px;
                border-bottom: 1px solid #eee;
            }
        </style>
        <?php
    }
}
