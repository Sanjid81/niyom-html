<?php
/**
 * Custom post types used on the Home page and their own pages.
 *
 *   insights   — Insights articles (image, title, excerpt, date, "Insight Categories").
 *   events     — Events (Events & Partnerships list + event detail page).
 *                Fields and helpers: inc/events-meta.php.
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

/**
 * Insights and Events detail pages: the article body is written in one
 * rich text editor (classic editor) instead of separate Gutenberg blocks.
 */
add_filter('use_block_editor_for_post_type', function ($use, $post_type) {
    return in_array($post_type, ['insights', 'events'], true) ? false : $use;
}, 10, 2);

/**
 * Legal pages (template-legal.php): one rich text (classic) editor as well.
 */
add_filter('use_block_editor_for_post', function ($use, $post) {
    return $post && get_page_template_slug($post) === 'template-legal.php' ? false : $use;
}, 10, 2);

/**
 * Featured Image box: recommended size under the image (Insights, Events).
 */
add_filter('admin_post_thumbnail_html', function ($html, $post_id) {
    $notes = [
        'insights' => __('Size: 1665 × 714 px', 'niyom'),
        'events'   => __('Size: 1665 × 714 px', 'niyom'),
    ];
    $type = get_post_type($post_id);
    if (isset($notes[$type])) {
        $html .= '<p class="description">' . esc_html($notes[$type]) . '</p>';
    }
    return $html;
}, 10, 2);

add_action('init', function () {

    register_post_type('insights', [
        'labels' => [
            'name'          => __('Insights', 'niyom'),
            'singular_name' => __('Insight', 'niyom'),
            'add_new_item'  => __('Add Insight', 'niyom'),
            'edit_item'     => __('Edit Insight', 'niyom'),
            'all_items'     => __('All Insights', 'niyom'),
        ],
        'public'        => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-lightbulb',
        'menu_position' => 22,
        'show_in_rest'  => true,
        // No 'author': the article's author is set in Article details › Author.
        // Posts still keep their WordPress user (used only as a fallback).
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail'],
        'rewrite'       => ['slug' => 'insight'],
    ]);

    register_post_type('events', [
        'labels' => [
            'name'          => __('Events', 'niyom'),
            'singular_name' => __('Event', 'niyom'),
            'add_new_item'  => __('Add Event', 'niyom'),
            'edit_item'     => __('Edit Event', 'niyom'),
            'all_items'     => __('All Events', 'niyom'),
        ],
        'public'        => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-calendar-alt',
        'menu_position' => 23,
        'show_in_rest'  => true,
        'supports'      => ['title', 'editor', 'thumbnail'],
        'rewrite'       => ['slug' => 'event'],
    ]);

    register_taxonomy('insight_category', 'insights', [
        'labels'            => [
            'name'          => __('Insight Categories', 'niyom'),
            'singular_name' => __('Insight Category', 'niyom'),
        ],
        'hierarchical'      => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'insight-category'],
    ]);
});

// Flush rewrite rules once after these post types are added or changed.
add_action('init', function () {
    if (get_option('niyom_post_types_version') !== '2') {
        flush_rewrite_rules(false);
        update_option('niyom_post_types_version', '2');
    }
}, 99);
