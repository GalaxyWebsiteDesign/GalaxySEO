# Galaxy SEO WordPress Plugin

## Overview

Galaxy SEO is a WordPress plugin that provides comprehensive SEO optimization tools for posts and pages. The plugin offers real-time SEO scoring, meta tag management, XML sitemap generation, and Schema markup support. It features both in-editor meta boxes and a powerful posts-list SEO Edit modal for quick bulk editing. It analyzes content against 10 SEO criteria and provides visual score displays with actionable feedback to help content creators optimize their pages for search engines.

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Plugin Architecture
- **Type**: WordPress plugin following WordPress plugin standards and conventions
- **Core Pattern**: Meta box-based UI integrated into WordPress post/page editor
- **Real-time Analysis**: Client-side JavaScript-driven SEO scoring that updates as users type
- **Rationale**: Leverages WordPress's native meta box system for seamless integration with the existing content management workflow

### Frontend Components
- **Admin Interface**: Custom meta boxes added to WordPress post/page editor
- **Visual Feedback**: SVG-based circular progress indicator for SEO score (0-100 scale)
- **Live Previews**: Real-time character counters and search result previews
- **Styling**: Custom CSS with gradient backgrounds and responsive design
- **Rationale**: Provides immediate, visual feedback to content creators without requiring page reloads

### SEO Analysis Engine
- **Client-side Validation**: JavaScript-based scoring system with 10 distinct checks
- **Scoring Criteria**:
  - Focus keyword presence (title, description, content)
  - Character length optimization (50-60 for titles, 150-160 for descriptions)
  - Content quality metrics (word count 300+, images, alt tags)
  - Link analysis (internal and external links)
- **Debounced Updates**: 500ms delay on input to prevent excessive calculations
- **Rationale**: Client-side processing ensures instant feedback without server load

### Content Editor Integration
- **TinyMCE Support**: Hooks into WordPress's default visual editor
- **Classic Editor**: Direct content monitoring via jQuery
- **Event Binding**: Listens to input, change, and AddEditor events
- **Rationale**: Supports both classic and visual editing modes for maximum compatibility

### Data Storage
- **WordPress Post Meta**: SEO data stored as custom post metadata
- **Meta Keys**:
  - `galaxy_seo_focus_keyword`
  - `galaxy_seo_title`
  - `galaxy_seo_description`
- **Rationale**: Uses WordPress's native metadata system for simplicity and reliability

### XML Sitemap Generation
- **Automatic Generation**: Sitemap available at `/sitemap.xml`
- **Dynamic Updates**: Regenerated when content changes
- **Rationale**: Essential SEO feature that requires no manual configuration

### SEO Edit Modal (Posts List Integration)
- **Quick Access**: SEO Edit link appears in row actions on posts/pages list
- **Modal Interface**: Beautiful tabbed modal (Basic SEO, Social Media, Advanced, Schema)
- **SEO Score Column**: Visual score badges (0-100) displayed in posts list
- **AJAX Saving**: Updates save without page reload for fast editing
- **Bulk Workflow**: Edit SEO data from posts list without entering page editor
- **Rationale**: Streamlines SEO management workflow, especially for bulk optimization

### Schema Markup System
- **Structured Data Types**: Article, BlogPosting, NewsArticle, Organization, LocalBusiness, Product, FAQPage, HowTo, Review
- **Auto-Generation**: Automatic schema creation based on post content and metadata
- **Custom JSON-LD**: Advanced users can input custom Schema.org JSON-LD markup
- **JSON Validation**: Built-in validation prevents invalid schema from being saved
- **Frontend Output**: Automatic JSON-LD script injection in page head
- **Rationale**: Rich snippets and enhanced search visibility through structured data

### Social Media Optimization
- **Custom Fields**: Dedicated fields for Open Graph and Twitter Card customization
- **Image Selection**: Custom social sharing images per post
- **Fallback Logic**: Automatic fallback to SEO title/description if social fields are empty
- **Platform Support**: Facebook Open Graph and Twitter Cards fully supported
- **Rationale**: Optimized appearance when content is shared on social platforms

## External Dependencies

### WordPress Core
- **Minimum Version**: 5.0+
- **Core APIs Used**:
  - Meta Box API for admin interface
  - Custom Post Meta for data storage
  - TinyMCE integration for editor support
  - WordPress admin enqueue system for assets

### PHP Requirements
- **Minimum Version**: 7.4+
- **Purpose**: Server-side plugin execution and WordPress compatibility

### JavaScript Libraries
- **jQuery**: Bundled with WordPress, used for DOM manipulation and event handling
- **TinyMCE**: WordPress's default rich text editor, monitored for content changes
- **Rationale**: Relies on WordPress-bundled libraries to avoid dependency conflicts

### Client-side Technologies
- **SVG Graphics**: For rendering circular progress indicators
- **CSS3**: Gradients, transitions, and modern layout (flexbox)
- **Vanilla JavaScript**: Core logic wrapped in jQuery for WordPress compatibility

### Browser Compatibility
- **Target**: Modern browsers supporting ES5+, CSS3, and SVG
- **Fallbacks**: None specified (assumes modern WordPress admin environment)