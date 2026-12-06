<?php
/**
 * Event page › Hosted by. $args: post_id.
 * Same design as the Insight "About the author" band
 * (components/Insights/single-author.php): round photo, label, name, text,
 * link. Fields: Event details › Links & host. Empty host name = no section.
 * Styles: src/styles/components/insights/single-author.scss
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$post_id = (int) ($args['post_id'] ?? get_the_ID());
$name    = trim((string) niyom_event_meta($post_id, 'event_host_name'));

if ($name === '') {
    return;
}

$label     = trim((string) niyom_option('niyom_event_label_host'));
$photo     = trim((string) niyom_event_meta($post_id, 'event_host_photo'));
$text      = trim((string) niyom_event_meta($post_id, 'event_host_text'));
$link_text = trim((string) niyom_event_meta($post_id, 'event_host_link_text'));
$link      = trim((string) niyom_event_meta($post_id, 'event_host_link'));
$new_tab   = !empty(niyom_event_meta($post_id, 'event_host_new_tab'));
?>

<section class="article-author" aria-label="<?php echo esc_attr($label !== '' ? $label : __('Hosted by', 'niyom')); ?>">
    <div class="article-author-inner">
        <div class="article-author-photo<?php echo $photo !== '' ? '' : ' article-author-photo--empty'; ?>" aria-hidden="true">
            <?php if ($photo !== '') : ?>
                <img class="article-author-image" src="<?php echo esc_url($photo); ?>" alt="" width="140" height="140" loading="lazy" decoding="async">
            <?php endif; ?>
        </div>

        <div class="article-author-body">
            <?php if ($label !== '') : ?>
                <p class="article-author-label"><?php echo esc_html($label); ?></p>
            <?php endif; ?>

            <p class="article-author-name"><?php echo esc_html($name); ?></p>

            <?php if ($text !== '') : ?>
                <p class="article-author-bio"><?php echo nl2br(esc_html($text), false); ?></p>
            <?php endif; ?>

            <?php if ($link_text !== '' && $link !== '') : ?>
                <a class="link-arrow article-author-link" <?php echo niyom_link_attrs($link, $new_tab); ?>>
                    <span><?php echo esc_html($link_text); ?></span>
                    <?php echo niyom_icon('arrow-right', 'link-arrow-icon link-arrow-icon--lg'); ?>
                    <?php echo niyom_icon('arrow-right-sm', 'link-arrow-icon link-arrow-icon--sm'); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
