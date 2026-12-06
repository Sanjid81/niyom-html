<?php
/**
 * One event card (Figma "Event Row" 281:77): date chip, type, title,
 * venue · format, "View details" and the image on the right.
 * Used by the Events & Partnerships list (components/EventsHub/events.php)
 * and "More events" on an event page (components/EventDetails/more.php).
 * Styles: src/styles/components/events-hub/card.scss
 *
 * $args['event'] — data from niyom_event_card_data().
 * When the event has a link, the title link stretches over the whole card;
 * "View details" is then a visual cue only.
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$event = (array) ($args['event'] ?? []);
if (!$event) {
    return;
}

$has_link     = ($event['link'] ?? '') !== '';
// The title carries the card link; without a title, "View details" does.
$more_is_link = $has_link && empty($event['title']);
$classes      = ['eh-events-card'];
if ($has_link) {
    $classes[] = 'is-linked';
}
if (!empty($event['image'])) {
    $classes[] = 'has-image';
}
?>

<li class="<?php echo esc_attr(implode(' ', $classes)); ?>"
    data-start="<?php echo esc_attr($event['start'] ?? ''); ?>"
    data-end="<?php echo esc_attr($event['end'] ?? ''); ?>"
    data-status="<?php echo esc_attr($event['status'] ?? ''); ?>"
    data-category="<?php echo esc_attr($event['category'] ?? ''); ?>">

    <?php if (!empty($event['image'])) : ?>
        <div class="eh-events-media">
            <img class="eh-events-image" src="<?php echo esc_url($event['image']); ?>" alt="" loading="lazy" decoding="async">
        </div>
    <?php endif; ?>

    <div class="eh-events-details">
        <?php if (!empty($event['start'])) : ?>
            <time class="eh-events-date" datetime="<?php echo esc_attr($event['start']); ?>">
                <span class="eh-events-day"><?php echo esc_html($event['day']); ?></span>
                <span class="eh-events-month"><?php echo esc_html($event['month']); ?></span>
            </time>
        <?php endif; ?>

        <div class="eh-events-content">
            <?php if (!empty($event['type'])) : ?>
                <p class="eh-events-type"><?php echo esc_html($event['type']); ?></p>
            <?php endif; ?>

            <?php if (!empty($event['title'])) : ?>
                <h3 class="eh-events-title">
                    <?php if ($has_link) : ?>
                        <a class="eh-events-link" <?php echo niyom_link_attrs($event['link'], !empty($event['new_tab'])); ?>><?php echo $event['title']; // Escaped by the caller. ?></a>
                    <?php else : ?>
                        <?php echo $event['title']; // Escaped by the caller. ?>
                    <?php endif; ?>
                </h3>
            <?php endif; ?>

            <?php if (!empty($event['meta'])) : ?>
                <p class="eh-events-meta"><?php echo esc_html($event['meta']); ?></p>
            <?php endif; ?>

            <?php if ($has_link && !empty($event['link_text'])) : ?>
                <?php if ($more_is_link) : ?>
                    <a class="link-arrow eh-events-more eh-events-link" <?php echo niyom_link_attrs($event['link'], !empty($event['new_tab'])); ?>>
                <?php else : ?>
                    <span class="link-arrow eh-events-more" aria-hidden="true">
                <?php endif; ?>
                    <span><?php echo esc_html($event['link_text']); ?></span>
                    <?php echo niyom_icon('arrow-right', 'link-arrow-icon link-arrow-icon--lg'); ?>
                    <?php echo niyom_icon('arrow-right-sm', 'link-arrow-icon link-arrow-icon--sm'); ?>
                <?php echo $more_is_link ? '</a>' : '</span>'; ?>
            <?php endif; ?>
        </div>
    </div>
</li>
