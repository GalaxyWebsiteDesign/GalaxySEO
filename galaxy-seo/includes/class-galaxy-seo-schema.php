<?php

if (!defined('ABSPATH')) {
    exit;
}

class Galaxy_SEO_Schema {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('wp_head', array($this, 'output_schema'), 5);
    }

    public function output_schema() {
        if (!is_singular()) {
            return;
        }
        
        global $post;
        
        $schema_type = get_post_meta($post->ID, '_galaxy_seo_schema_type', true);
        $schema_data = get_post_meta($post->ID, '_galaxy_seo_schema_data', true);
        
        if (!empty($schema_data)) {
            echo '<script type="application/ld+json">' . "\n";
            echo $schema_data . "\n";
            echo '</script>' . "\n";
            return;
        }
        
        if (empty($schema_type)) {
            return;
        }
        
        $schema = $this->generate_schema($post, $schema_type);
        
        if ($schema) {
            echo '<script type="application/ld+json">' . "\n";
            echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n";
            echo '</script>' . "\n";
        }
    }

    private function generate_schema($post, $type) {
        $seo_title = get_post_meta($post->ID, '_galaxy_seo_title', true);
        $seo_description = get_post_meta($post->ID, '_galaxy_seo_description', true);
        
        $title = !empty($seo_title) ? $seo_title : get_the_title($post->ID);
        $description = !empty($seo_description) ? $seo_description : wp_trim_words(strip_tags($post->post_content), 30);
        $image = get_the_post_thumbnail_url($post->ID, 'large');
        
        switch ($type) {
            case 'Article':
            case 'BlogPosting':
            case 'NewsArticle':
                return $this->generate_article_schema($post, $type, $title, $description, $image);
                
            case 'Organization':
                return $this->generate_organization_schema();
                
            case 'LocalBusiness':
                return $this->generate_local_business_schema($title, $description, $image);
                
            case 'Product':
                return $this->generate_product_schema($post, $title, $description, $image);
                
            case 'FAQPage':
                return $this->generate_faq_schema($post);
                
            case 'HowTo':
                return $this->generate_howto_schema($post, $title, $description, $image);
                
            case 'Review':
                return $this->generate_review_schema($post, $title, $description, $image);
                
            default:
                return null;
        }
    }

    private function generate_article_schema($post, $type, $title, $description, $image) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => $type,
            'headline' => $title,
            'description' => $description,
            'datePublished' => get_the_date('c', $post->ID),
            'dateModified' => get_the_modified_date('c', $post->ID),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author_meta('display_name', $post->post_author)
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url('/')
            )
        );
        
        if ($image) {
            $schema['image'] = $image;
        }
        
        return $schema;
    }

    private function generate_organization_schema() {
        return array(
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'url' => home_url('/'),
            'description' => get_bloginfo('description')
        );
    }

    private function generate_local_business_schema($title, $description, $image) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $title,
            'description' => $description,
            'url' => home_url('/')
        );
        
        if ($image) {
            $schema['image'] = $image;
        }
        
        return $schema;
    }

    private function generate_product_schema($post, $title, $description, $image) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $title,
            'description' => $description
        );
        
        if ($image) {
            $schema['image'] = $image;
        }
        
        return $schema;
    }

    private function generate_faq_schema($post) {
        return array(
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array()
        );
    }

    private function generate_howto_schema($post, $title, $description, $image) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            'name' => $title,
            'description' => $description
        );
        
        if ($image) {
            $schema['image'] = $image;
        }
        
        return $schema;
    }

    private function generate_review_schema($post, $title, $description, $image) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Review',
            'itemReviewed' => array(
                '@type' => 'Thing',
                'name' => $title
            ),
            'reviewBody' => $description,
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author_meta('display_name', $post->post_author)
            )
        );
        
        return $schema;
    }
}
