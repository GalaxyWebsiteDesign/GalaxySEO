<?php

if (!defined('ABSPATH')) {
    exit;
}

class Galaxy_SEO_Meta_Box {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('add_meta_boxes', array($this, 'add_meta_box'));
        add_action('save_post', array($this, 'save_meta_box'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    public function add_meta_box() {
        $post_types = get_post_types(array('public' => true));
        
        foreach ($post_types as $post_type) {
            add_meta_box(
                'galaxy_seo_meta_box',
                'Galaxy SEO',
                array($this, 'render_meta_box'),
                $post_type,
                'normal',
                'high'
            );
        }
    }

    public function enqueue_scripts($hook) {
        if ('post.php' !== $hook && 'post-new.php' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'galaxy-seo-admin',
            GALAXY_SEO_PLUGIN_URL . 'assets/css/galaxy-seo-admin.css',
            array(),
            GALAXY_SEO_VERSION
        );

        wp_enqueue_script(
            'galaxy-seo-admin',
            GALAXY_SEO_PLUGIN_URL . 'assets/js/galaxy-seo-admin.js',
            array('jquery'),
            GALAXY_SEO_VERSION,
            true
        );

        wp_localize_script('galaxy-seo-admin', 'galaxySeoData', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('galaxy_seo_nonce')
        ));
    }

    public function render_meta_box($post) {
        wp_nonce_field('galaxy_seo_save_meta_box', 'galaxy_seo_meta_box_nonce');

        $seo_title = get_post_meta($post->ID, '_galaxy_seo_title', true);
        $seo_description = get_post_meta($post->ID, '_galaxy_seo_description', true);
        $focus_keyword = get_post_meta($post->ID, '_galaxy_seo_focus_keyword', true);
        $robots_index = get_post_meta($post->ID, '_galaxy_seo_robots_index', true);
        $robots_follow = get_post_meta($post->ID, '_galaxy_seo_robots_follow', true);
        $canonical_url = get_post_meta($post->ID, '_galaxy_seo_canonical_url', true);

        $robots_index = ($robots_index !== '') ? $robots_index : '1';
        $robots_follow = ($robots_follow !== '') ? $robots_follow : '1';
        
        ?>
        <div class="galaxy-seo-container">
            <div class="galaxy-seo-score-section">
                <div class="galaxy-seo-score-display">
                    <div class="galaxy-seo-score-circle" data-score="0">
                        <svg width="120" height="120">
                            <circle cx="60" cy="60" r="50" class="galaxy-seo-score-bg"></circle>
                            <circle cx="60" cy="60" r="50" class="galaxy-seo-score-progress" style="stroke-dasharray: 314; stroke-dashoffset: 314;"></circle>
                        </svg>
                        <div class="galaxy-seo-score-text">
                            <span class="galaxy-seo-score-number">0</span>
                            <span class="galaxy-seo-score-label">/100</span>
                        </div>
                    </div>
                </div>
                <div class="galaxy-seo-score-status">
                    <h3>SEO Score</h3>
                    <p class="galaxy-seo-score-message">Start optimizing your content to improve your SEO score!</p>
                </div>
            </div>

            <div class="galaxy-seo-checks">
                <h3>SEO Analysis</h3>
                <ul id="galaxy-seo-checklist">
                    <li data-check="keyword_in_title"><span class="status pending">●</span> Focus keyword in SEO title</li>
                    <li data-check="keyword_in_description"><span class="status pending">●</span> Focus keyword in meta description</li>
                    <li data-check="keyword_in_content"><span class="status pending">●</span> Focus keyword in content</li>
                    <li data-check="title_length"><span class="status pending">●</span> SEO title length (50-60 characters)</li>
                    <li data-check="description_length"><span class="status pending">●</span> Meta description length (150-160 characters)</li>
                    <li data-check="content_length"><span class="status pending">●</span> Content word count (300+ words)</li>
                    <li data-check="has_images"><span class="status pending">●</span> Content has images</li>
                    <li data-check="image_alt_tags"><span class="status pending">●</span> Images have alt tags</li>
                    <li data-check="internal_links"><span class="status pending">●</span> Has internal links</li>
                    <li data-check="external_links"><span class="status pending">●</span> Has external links</li>
                </ul>
            </div>

            <div class="galaxy-seo-field">
                <label for="galaxy_seo_focus_keyword">
                    <strong>Focus Keyword</strong>
                    <span class="galaxy-seo-help">Enter the main keyword you want to rank for</span>
                </label>
                <input type="text" id="galaxy_seo_focus_keyword" name="galaxy_seo_focus_keyword" 
                       value="<?php echo esc_attr($focus_keyword); ?>" class="widefat">
            </div>

            <div class="galaxy-seo-field">
                <label for="galaxy_seo_title">
                    <strong>SEO Title</strong>
                    <span class="galaxy-seo-counter">
                        <span id="galaxy_seo_title_count">0</span> / 60 characters
                    </span>
                </label>
                <input type="text" id="galaxy_seo_title" name="galaxy_seo_title" 
                       value="<?php echo esc_attr($seo_title); ?>" 
                       placeholder="<?php echo esc_attr(get_the_title($post->ID)); ?>" 
                       class="widefat" maxlength="70">
                <p class="galaxy-seo-preview">
                    Preview: <span id="galaxy_seo_title_preview"><?php echo esc_html($seo_title ?: get_the_title($post->ID)); ?></span>
                </p>
            </div>

            <div class="galaxy-seo-field">
                <label for="galaxy_seo_description">
                    <strong>Meta Description</strong>
                    <span class="galaxy-seo-counter">
                        <span id="galaxy_seo_description_count">0</span> / 160 characters
                    </span>
                </label>
                <textarea id="galaxy_seo_description" name="galaxy_seo_description" 
                          rows="3" class="widefat" maxlength="200"><?php echo esc_textarea($seo_description); ?></textarea>
                <p class="galaxy-seo-preview">
                    Preview: <span id="galaxy_seo_description_preview"><?php echo esc_html($seo_description); ?></span>
                </p>
            </div>

            <div class="galaxy-seo-field">
                <label for="galaxy_seo_canonical_url">
                    <strong>Canonical URL</strong>
                    <span class="galaxy-seo-help">Leave blank to use default permalink</span>
                </label>
                <input type="url" id="galaxy_seo_canonical_url" name="galaxy_seo_canonical_url" 
                       value="<?php echo esc_attr($canonical_url); ?>" 
                       placeholder="<?php echo esc_attr(get_permalink($post->ID)); ?>" 
                       class="widefat">
            </div>

            <div class="galaxy-seo-field galaxy-seo-robots">
                <strong>Robots Meta</strong>
                <div class="galaxy-seo-robots-options">
                    <label>
                        <input type="checkbox" name="galaxy_seo_robots_index" value="1" 
                               <?php checked($robots_index, '1'); ?>>
                        Index (allow search engines to index this page)
                    </label>
                    <label>
                        <input type="checkbox" name="galaxy_seo_robots_follow" value="1" 
                               <?php checked($robots_follow, '1'); ?>>
                        Follow (allow search engines to follow links on this page)
                    </label>
                </div>
            </div>
        </div>
        <?php
    }

    public function save_meta_box($post_id) {
        if (!isset($_POST['galaxy_seo_meta_box_nonce']) || 
            !wp_verify_nonce($_POST['galaxy_seo_meta_box_nonce'], 'galaxy_seo_save_meta_box')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $fields = array(
            'galaxy_seo_title' => '_galaxy_seo_title',
            'galaxy_seo_description' => '_galaxy_seo_description',
            'galaxy_seo_focus_keyword' => '_galaxy_seo_focus_keyword',
            'galaxy_seo_canonical_url' => '_galaxy_seo_canonical_url',
        );

        foreach ($fields as $field => $meta_key) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$field]));
            }
        }

        $robots_index = isset($_POST['galaxy_seo_robots_index']) ? '1' : '0';
        $robots_follow = isset($_POST['galaxy_seo_robots_follow']) ? '1' : '0';
        
        update_post_meta($post_id, '_galaxy_seo_robots_index', $robots_index);
        update_post_meta($post_id, '_galaxy_seo_robots_follow', $robots_follow);
    }
}
