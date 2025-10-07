<?php

if (!defined('ABSPATH')) {
    exit;
}

class Galaxy_SEO_Posts_List {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_filter('manage_posts_columns', array($this, 'add_seo_column'));
        add_filter('manage_pages_columns', array($this, 'add_seo_column'));
        
        add_action('manage_posts_custom_column', array($this, 'render_seo_column'), 10, 2);
        add_action('manage_pages_custom_column', array($this, 'render_seo_column'), 10, 2);
        
        add_filter('post_row_actions', array($this, 'add_seo_edit_action'), 10, 2);
        add_filter('page_row_actions', array($this, 'add_seo_edit_action'), 10, 2);
        
        add_action('admin_footer', array($this, 'render_seo_modal'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
        
        add_action('wp_ajax_galaxy_seo_get_post_data', array($this, 'ajax_get_post_data'));
        add_action('wp_ajax_galaxy_seo_save_post_data', array($this, 'ajax_save_post_data'));
    }

    public function add_seo_column($columns) {
        $new_columns = array();
        
        foreach ($columns as $key => $value) {
            $new_columns[$key] = $value;
            
            if ($key === 'title') {
                $new_columns['galaxy_seo'] = '<span class="dashicons dashicons-chart-line"></span> SEO';
            }
        }
        
        return $new_columns;
    }

    public function render_seo_column($column, $post_id) {
        if ($column === 'galaxy_seo') {
            $score = $this->calculate_seo_score($post_id);
            $color = $score >= 80 ? '#4CAF50' : ($score >= 60 ? '#FF9800' : '#f44336');
            
            echo '<div class="galaxy-seo-score-badge" style="background: ' . esc_attr($color) . '; color: white; padding: 5px 10px; border-radius: 12px; display: inline-block; font-weight: bold; font-size: 12px;">';
            echo esc_html($score) . '/100';
            echo '</div>';
        }
    }

    public function add_seo_edit_action($actions, $post) {
        $actions['galaxy_seo_edit'] = '<a href="#" class="galaxy-seo-edit-link" data-post-id="' . esc_attr($post->ID) . '">SEO Edit</a>';
        return $actions;
    }

    private function calculate_seo_score($post_id) {
        $checks = 0;
        $passed = 0;
        
        $focus_keyword = get_post_meta($post_id, '_galaxy_seo_focus_keyword', true);
        $seo_title = get_post_meta($post_id, '_galaxy_seo_title', true);
        $seo_description = get_post_meta($post_id, '_galaxy_seo_description', true);
        
        if (!empty($focus_keyword)) {
            $checks++;
            if (!empty($seo_title) && stripos($seo_title, $focus_keyword) !== false) {
                $passed++;
            }
        }
        
        $checks++;
        if (strlen($seo_title) >= 50 && strlen($seo_title) <= 60) {
            $passed++;
        }
        
        $checks++;
        if (strlen($seo_description) >= 150 && strlen($seo_description) <= 160) {
            $passed++;
        }
        
        $score = $checks > 0 ? round(($passed / $checks) * 100) : 0;
        return $score;
    }

    public function enqueue_scripts($hook) {
        if ('edit.php' !== $hook && 'edit-pages.php' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'galaxy-seo-posts-list',
            GALAXY_SEO_PLUGIN_URL . 'assets/css/galaxy-seo-posts-list.css',
            array(),
            GALAXY_SEO_VERSION
        );

        wp_enqueue_script(
            'galaxy-seo-posts-list',
            GALAXY_SEO_PLUGIN_URL . 'assets/js/galaxy-seo-posts-list.js',
            array('jquery'),
            GALAXY_SEO_VERSION,
            true
        );

        wp_localize_script('galaxy-seo-posts-list', 'galaxySeoPostsList', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('galaxy_seo_posts_list_nonce')
        ));
    }

    public function ajax_get_post_data() {
        check_ajax_referer('galaxy_seo_posts_list_nonce', 'nonce');
        
        $post_id = intval($_POST['post_id']);
        
        if (!current_user_can('edit_post', $post_id)) {
            wp_send_json_error('Permission denied');
        }
        
        $data = array(
            'title' => get_post_meta($post_id, '_galaxy_seo_title', true),
            'description' => get_post_meta($post_id, '_galaxy_seo_description', true),
            'focus_keyword' => get_post_meta($post_id, '_galaxy_seo_focus_keyword', true),
            'canonical_url' => get_post_meta($post_id, '_galaxy_seo_canonical_url', true),
            'robots_index' => get_post_meta($post_id, '_galaxy_seo_robots_index', true),
            'robots_follow' => get_post_meta($post_id, '_galaxy_seo_robots_follow', true),
            'og_title' => get_post_meta($post_id, '_galaxy_seo_og_title', true),
            'og_description' => get_post_meta($post_id, '_galaxy_seo_og_description', true),
            'og_image' => get_post_meta($post_id, '_galaxy_seo_og_image', true),
            'twitter_title' => get_post_meta($post_id, '_galaxy_seo_twitter_title', true),
            'twitter_description' => get_post_meta($post_id, '_galaxy_seo_twitter_description', true),
            'schema_type' => get_post_meta($post_id, '_galaxy_seo_schema_type', true),
            'schema_data' => get_post_meta($post_id, '_galaxy_seo_schema_data', true),
            'post_title' => get_the_title($post_id),
        );
        
        wp_send_json_success($data);
    }

    public function ajax_save_post_data() {
        check_ajax_referer('galaxy_seo_posts_list_nonce', 'nonce');
        
        $post_id = intval($_POST['post_id']);
        
        if (!current_user_can('edit_post', $post_id)) {
            wp_send_json_error('Permission denied');
        }
        
        $text_fields = array(
            '_galaxy_seo_title',
            '_galaxy_seo_description',
            '_galaxy_seo_focus_keyword',
            '_galaxy_seo_canonical_url',
            '_galaxy_seo_robots_index',
            '_galaxy_seo_robots_follow',
            '_galaxy_seo_og_title',
            '_galaxy_seo_og_description',
            '_galaxy_seo_og_image',
            '_galaxy_seo_twitter_title',
            '_galaxy_seo_twitter_description',
            '_galaxy_seo_schema_type',
        );
        
        foreach ($text_fields as $field) {
            $key = str_replace('_galaxy_seo_', '', $field);
            if (isset($_POST[$key])) {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$key]));
            }
        }
        
        if (isset($_POST['schema_data'])) {
            $schema_data = wp_unslash($_POST['schema_data']);
            $schema_data = wp_check_invalid_utf8($schema_data);
            
            if (!empty($schema_data)) {
                json_decode($schema_data);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    wp_send_json_error('Invalid JSON schema data');
                    return;
                }
            }
            
            update_post_meta($post_id, '_galaxy_seo_schema_data', $schema_data);
        }
        
        wp_send_json_success(array('message' => 'SEO data saved successfully'));
    }

    public function render_seo_modal() {
        $screen = get_current_screen();
        if (!$screen || !in_array($screen->base, array('edit'))) {
            return;
        }
        ?>
        <div id="galaxy-seo-modal" class="galaxy-seo-modal" style="display: none;">
            <div class="galaxy-seo-modal-overlay"></div>
            <div class="galaxy-seo-modal-content">
                <div class="galaxy-seo-modal-header">
                    <h2>SEO Settings</h2>
                    <button class="galaxy-seo-modal-close">&times;</button>
                </div>
                
                <div class="galaxy-seo-modal-tabs">
                    <button class="galaxy-seo-tab-btn active" data-tab="basic">Basic SEO</button>
                    <button class="galaxy-seo-tab-btn" data-tab="social">Social Media</button>
                    <button class="galaxy-seo-tab-btn" data-tab="advanced">Advanced</button>
                    <button class="galaxy-seo-tab-btn" data-tab="schema">Schema Markup</button>
                </div>
                
                <div class="galaxy-seo-modal-body">
                    <div class="galaxy-seo-tab-content active" data-tab="basic">
                        <div class="galaxy-seo-field">
                            <label>Focus Keyword</label>
                            <input type="text" id="modal_focus_keyword" class="widefat">
                        </div>
                        
                        <div class="galaxy-seo-field">
                            <label>SEO Title <span class="char-count" id="modal_title_count">0/60</span></label>
                            <input type="text" id="modal_title" class="widefat" maxlength="70">
                        </div>
                        
                        <div class="galaxy-seo-field">
                            <label>Meta Description <span class="char-count" id="modal_description_count">0/160</span></label>
                            <textarea id="modal_description" rows="3" class="widefat" maxlength="200"></textarea>
                        </div>
                        
                        <div class="galaxy-seo-field">
                            <label>Robots Meta</label>
                            <div>
                                <label><input type="checkbox" id="modal_robots_index" value="1"> Index</label>
                                <label><input type="checkbox" id="modal_robots_follow" value="1"> Follow</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="galaxy-seo-tab-content" data-tab="social">
                        <h3>Open Graph (Facebook)</h3>
                        <div class="galaxy-seo-field">
                            <label>OG Title</label>
                            <input type="text" id="modal_og_title" class="widefat">
                        </div>
                        <div class="galaxy-seo-field">
                            <label>OG Description</label>
                            <textarea id="modal_og_description" rows="3" class="widefat"></textarea>
                        </div>
                        <div class="galaxy-seo-field">
                            <label>OG Image URL</label>
                            <input type="url" id="modal_og_image" class="widefat">
                        </div>
                        
                        <h3>Twitter Card</h3>
                        <div class="galaxy-seo-field">
                            <label>Twitter Title</label>
                            <input type="text" id="modal_twitter_title" class="widefat">
                        </div>
                        <div class="galaxy-seo-field">
                            <label>Twitter Description</label>
                            <textarea id="modal_twitter_description" rows="3" class="widefat"></textarea>
                        </div>
                    </div>
                    
                    <div class="galaxy-seo-tab-content" data-tab="advanced">
                        <div class="galaxy-seo-field">
                            <label>Canonical URL</label>
                            <input type="url" id="modal_canonical_url" class="widefat">
                        </div>
                    </div>
                    
                    <div class="galaxy-seo-tab-content" data-tab="schema">
                        <div class="galaxy-seo-field">
                            <label>Schema Type</label>
                            <select id="modal_schema_type" class="widefat">
                                <option value="">None</option>
                                <option value="Article">Article</option>
                                <option value="BlogPosting">Blog Posting</option>
                                <option value="NewsArticle">News Article</option>
                                <option value="Organization">Organization</option>
                                <option value="LocalBusiness">Local Business</option>
                                <option value="Product">Product</option>
                                <option value="FAQPage">FAQ Page</option>
                                <option value="HowTo">How-To</option>
                                <option value="Review">Review</option>
                            </select>
                        </div>
                        
                        <div class="galaxy-seo-field">
                            <label>Schema JSON (Advanced)</label>
                            <textarea id="modal_schema_data" rows="8" class="widefat" placeholder='{"@context": "https://schema.org", ...}'></textarea>
                            <p class="description">Enter custom Schema.org JSON-LD markup</p>
                        </div>
                    </div>
                </div>
                
                <div class="galaxy-seo-modal-footer">
                    <button class="button button-primary galaxy-seo-save-btn">Save SEO Settings</button>
                    <button class="button galaxy-seo-cancel-btn">Cancel</button>
                </div>
            </div>
        </div>
        <?php
    }
}
