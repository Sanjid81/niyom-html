<?php
/**
 * Event page › Featured image. $args: post_id.
 * Same design as the Insight article image (components/Insights/single-image.php):
 * 1680 × 720, caption 16px below ("Image caption" field). No featured image =
 * no section.
 * Styles: src/styles/components/insights/single-header.scss
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$post_id = (int) ($args['post_id'] ?? get_the_ID());
if (!has_post_thumbnail($post_id)) {
    return;
}

$caption = trim((string) niyom_event_meta($post_id, 'event_image_caption'));
$alt     = trim((string) get_post_meta(get_post_thumbnail_id($post_id), '_wp_attachment_image_alt', true));
?>

<figure class="article-image">
    <div class="article-image-media">
        <?php echo get_the_post_thumbnail($post_id, 'full', [
            'class'         => 'article-image-img',
            'alt'           => $alt,
            'loading'       => 'eager',
            'fetchpriority' => 'high',
            'sizes'         => '(max-width: 1920px) 100vw, 1680px',
        ]); ?>
    </div>

    <?php if ($caption !== '') : ?>
        <figcaption class="article-image-caption"><?php echo esc_html($caption); ?></figcaption>
    <?php endif; ?>
</figure>
