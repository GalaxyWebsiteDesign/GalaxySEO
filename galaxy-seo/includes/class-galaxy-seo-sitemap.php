<?php

if (!defined('ABSPATH')) {
    exit;
}

class Galaxy_SEO_Sitemap {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('init', array($this, 'add_sitemap_rewrite'));
        add_action('template_redirect', array($this, 'serve_sitemap'));
    }

    public function add_sitemap_rewrite() {
        if (get_option('galaxy_seo_enable_sitemap', '1') === '1') {
            add_rewrite_rule('^sitemap\.xml$', 'index.php?galaxy_seo_sitemap=1', 'top');
            add_rewrite_tag('%galaxy_seo_sitemap%', '([^&]+)');
        }
    }

    public function serve_sitemap() {
        if (get_query_var('galaxy_seo_sitemap') !== '1') {
            return;
        }

        if (get_option('galaxy_seo_enable_sitemap', '1') !== '1') {
            return;
        }

        header('Content-Type: application/xml; charset=utf-8');
        echo $this->generate_sitemap();
        exit;
    }

    private function generate_sitemap() {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        $xml .= $this->add_url_to_sitemap(home_url('/'), get_lastpostmodified('gmt'), 'daily', '1.0');

        $post_types = get_post_types(array('public' => true, 'exclude_from_search' => false));
        
        foreach ($post_types as $post_type) {
            $posts = get_posts(array(
                'post_type' => $post_type,
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'orderby' => 'modified',
                'order' => 'DESC',
            ));

            foreach ($posts as $post) {
                $robots_index = get_post_meta($post->ID, '_galaxy_seo_robots_index', true);
                if ($robots_index === '0') {
                    continue;
                }

                $priority = ($post_type === 'post') ? '0.8' : '0.6';
                $changefreq = ($post_type === 'post') ? 'weekly' : 'monthly';
                
                $xml .= $this->add_url_to_sitemap(
                    get_permalink($post->ID),
                    $post->post_modified_gmt,
                    $changefreq,
                    $priority
                );
            }
        }

        $xml .= '</urlset>';
        return $xml;
    }

    private function add_url_to_sitemap($url, $modified, $changefreq, $priority) {
        $xml = '  <url>' . "\n";
        $xml .= '    <loc>' . esc_url($url) . '</loc>' . "\n";
        $xml .= '    <lastmod>' . mysql2date('Y-m-d\TH:i:s+00:00', $modified, false) . '</lastmod>' . "\n";
        $xml .= '    <changefreq>' . esc_xml($changefreq) . '</changefreq>' . "\n";
        $xml .= '    <priority>' . esc_xml($priority) . '</priority>' . "\n";
        $xml .= '  </url>' . "\n";
        return $xml;
    }
}
