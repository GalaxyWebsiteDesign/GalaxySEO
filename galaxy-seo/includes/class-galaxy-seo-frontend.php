<?php

if (!defined('ABSPATH')) {
    exit;
}

class Galaxy_SEO_Frontend {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('wp_head', array($this, 'output_meta_tags'), 1);
        add_filter('pre_get_document_title', array($this, 'filter_title'), 10, 1);
    }

    public function filter_title($title) {
        if (is_singular()) {
            global $post;
            $seo_title = get_post_meta($post->ID, '_galaxy_seo_title', true);
            if (!empty($seo_title)) {
                return $seo_title;
            }
        }
        return $title;
    }

    public function output_meta_tags() {
        if (is_singular()) {
            $this->output_singular_meta_tags();
        } elseif (is_front_page()) {
            $this->output_homepage_meta_tags();
        }
    }

    private function output_singular_meta_tags() {
        global $post;

        $seo_title = get_post_meta($post->ID, '_galaxy_seo_title', true);
        $seo_description = get_post_meta($post->ID, '_galaxy_seo_description', true);
        $robots_index = get_post_meta($post->ID, '_galaxy_seo_robots_index', true);
        $robots_follow = get_post_meta($post->ID, '_galaxy_seo_robots_follow', true);
        $canonical_url = get_post_meta($post->ID, '_galaxy_seo_canonical_url', true);

        $robots_index = ($robots_index !== '') ? $robots_index : '1';
        $robots_follow = ($robots_follow !== '') ? $robots_follow : '1';

        if (!empty($seo_description)) {
            echo '<meta name="description" content="' . esc_attr($seo_description) . '">' . "\n";
        }

        $robots_content = array();
        $robots_content[] = ($robots_index === '1') ? 'index' : 'noindex';
        $robots_content[] = ($robots_follow === '1') ? 'follow' : 'nofollow';
        echo '<meta name="robots" content="' . esc_attr(implode(', ', $robots_content)) . '">' . "\n";

        if (!empty($canonical_url)) {
            echo '<link rel="canonical" href="' . esc_url($canonical_url) . '">' . "\n";
        } else {
            echo '<link rel="canonical" href="' . esc_url(get_permalink($post->ID)) . '">' . "\n";
        }

        if (get_option('galaxy_seo_enable_og_tags', '1') === '1') {
            $this->output_open_graph_tags($post, $seo_title, $seo_description);
        }

        if (get_option('galaxy_seo_enable_twitter_tags', '1') === '1') {
            $this->output_twitter_tags($post, $seo_title, $seo_description);
        }
    }

    private function output_homepage_meta_tags() {
        $homepage_title = get_option('galaxy_seo_homepage_title', get_bloginfo('name'));
        $homepage_description = get_option('galaxy_seo_homepage_description', get_bloginfo('description'));

        if (!empty($homepage_description)) {
            echo '<meta name="description" content="' . esc_attr($homepage_description) . '">' . "\n";
        }

        echo '<meta name="robots" content="index, follow">' . "\n";
        echo '<link rel="canonical" href="' . esc_url(home_url('/')) . '">' . "\n";

        if (get_option('galaxy_seo_enable_og_tags', '1') === '1') {
            echo '<meta property="og:title" content="' . esc_attr($homepage_title) . '">' . "\n";
            echo '<meta property="og:description" content="' . esc_attr($homepage_description) . '">' . "\n";
            echo '<meta property="og:url" content="' . esc_url(home_url('/')) . '">' . "\n";
            echo '<meta property="og:type" content="website">' . "\n";
            echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
        }

        if (get_option('galaxy_seo_enable_twitter_tags', '1') === '1') {
            echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
            echo '<meta name="twitter:title" content="' . esc_attr($homepage_title) . '">' . "\n";
            echo '<meta name="twitter:description" content="' . esc_attr($homepage_description) . '">' . "\n";
        }
    }

    private function output_open_graph_tags($post, $seo_title, $seo_description) {
        $og_title = get_post_meta($post->ID, '_galaxy_seo_og_title', true);
        $og_description = get_post_meta($post->ID, '_galaxy_seo_og_description', true);
        $og_image = get_post_meta($post->ID, '_galaxy_seo_og_image', true);
        
        $title = !empty($og_title) ? $og_title : (!empty($seo_title) ? $seo_title : get_the_title($post->ID));
        $description = !empty($og_description) ? $og_description : (!empty($seo_description) ? $seo_description : wp_trim_words(strip_tags($post->post_content), 30));
        $url = get_permalink($post->ID);
        $image = !empty($og_image) ? $og_image : get_the_post_thumbnail_url($post->ID, 'large');

        echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
        echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
        echo '<meta property="og:type" content="article">' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";

        if ($image) {
            echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
        }

        echo '<meta property="article:published_time" content="' . esc_attr(get_the_date('c', $post->ID)) . '">' . "\n";
        echo '<meta property="article:modified_time" content="' . esc_attr(get_the_modified_date('c', $post->ID)) . '">' . "\n";
    }

    private function output_twitter_tags($post, $seo_title, $seo_description) {
        $twitter_title = get_post_meta($post->ID, '_galaxy_seo_twitter_title', true);
        $twitter_description = get_post_meta($post->ID, '_galaxy_seo_twitter_description', true);
        $og_image = get_post_meta($post->ID, '_galaxy_seo_og_image', true);
        
        $title = !empty($twitter_title) ? $twitter_title : (!empty($seo_title) ? $seo_title : get_the_title($post->ID));
        $description = !empty($twitter_description) ? $twitter_description : (!empty($seo_description) ? $seo_description : wp_trim_words(strip_tags($post->post_content), 30));
        $image = !empty($og_image) ? $og_image : get_the_post_thumbnail_url($post->ID, 'large');

        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";

        if ($image) {
            echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
        }
    }
}
