<?php
/**
 * Events & Partnerships › Events markup. Fields arrive in $args
 * (see inc/blocks/events-hub-block.php).
 * Styles: src/styles/components/events-hub/events.scss
 * JS: src/scripts/components/events-hub.js
 *
 * Events come from the "Events" posts (inc/events-meta.php): upcoming first,
 * then past ones. Every card links to its event page
 * (components/EventsHub/card.php). Each card carries its date (data-start /
 * data-end) and filter category (data-category); the script compares the
 * date with the visitor's today for the Upcoming / Past / All tabs and
 * filters by the type pills. Without JavaScript the tabs and pills stay
 * hidden and all events show.
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$eyebrow     = trim((string) ($args['events_eyebrow'] ?? ''));
$heading     = niyom_inline_text($args['events_heading'] ?? '');
$tab_labels  = [
    'upcoming' => trim((string) ($args['events_tab_upcoming'] ?? '')),
    'past'     => trim((string) ($args['events_tab_past'] ?? '')),
    'all'      => trim((string) ($args['events_tab_all'] ?? '')),
];
$default_tab = (string) ($args['events_default_tab'] ?? 'upcoming');
$all_types   = trim((string) ($args['events_all_types'] ?? ''));
$empty_text  = trim((string) ($args['events_empty'] ?? ''));
$link_text   = trim((string) ($args['events_link_text'] ?? ''));

// ---------- Events: published Event posts (upcoming first, then past) ----------
$events     = [];
$categories = []; // slug => label, in first-use order.
foreach (niyom_events_sorted() as $post) {
    $event = niyom_event_card_data($post, $link_text);

    if ($event['category'] !== '' && !isset($categories[$event['category']])) {
        $categories[$event['category']] = $event['category_label'];
    }

    $events[] = $event;
}

$has_intro = $eyebrow !== '' || $heading;

if (!$has_intro && !$events) {
    return;
}

$upcoming_count = count(array_filter($events, static function ($event) {
    return $event['status'] === 'upcoming';
}));

// Tabs need all three labels; pills need the "All types" label and 2+ categories.
$has_tabs  = $events && $tab_labels['upcoming'] !== '' && $tab_labels['past'] !== '' && $tab_labels['all'] !== '';
$has_pills = $events && $all_types !== '' && count($categories) > 1;
$uid       = wp_unique_id('eh-events-');

if (!isset($tab_labels[$default_tab])) {
    $default_tab = 'upcoming';
}
?>

<section class="eh-events"
    data-eh-events
    data-default-tab="<?php echo esc_attr($default_tab); ?>"
    data-count-one="<?php esc_attr_e('Showing 1 event', 'niyom'); ?>"
    data-count-many="<?php /* translators: %d: number of events. */ esc_attr_e('Showing %d events', 'niyom'); ?>">
    <div class="eh-events-inner">

        <?php if ($has_intro) : ?>
            <div class="eh-events-header">
                <?php if ($eyebrow !== '') : ?>
                    <p class="eh-events-eyebrow eyebrow"><?php echo esc_html($eyebrow); ?></p>
                <?php endif; ?>

                <?php if ($heading) : ?>
                    <h2 class="eh-events-heading heading-two"><?php echo $heading; // Escaped in niyom_inline_text(). ?></h2>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($events) : ?>
            <div class="eh-events-body">

                <?php if ($has_tabs || $has_pills) : ?>
                    <div class="eh-events-controls" hidden>
                        <?php if ($has_tabs) : ?>
                            <div class="eh-events-tabs" role="tablist" aria-label="<?php esc_attr_e('Event dates', 'niyom'); ?>">
                                <?php foreach ($tab_labels as $key => $label) : ?>
                                    <button type="button"
                                        class="eh-events-tab"
                                        role="tab"
                                        id="<?php echo esc_attr($uid . '-tab-' . $key); ?>"
                                        aria-controls="<?php echo esc_attr($uid . '-list'); ?>"
                                        aria-selected="false"
                                        tabindex="-1"
                                        data-tab="<?php echo esc_attr($key); ?>">
                                        <span><?php echo esc_html($label); ?></span><?php if ($key === 'upcoming') : ?><span class="eh-events-tab-count"> (<?php echo esc_html($upcoming_count); ?>)</span><?php endif; ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($has_pills) : ?>
                            <div class="eh-events-filters" role="group" aria-label="<?php esc_attr_e('Filter by event type', 'niyom'); ?>">
                                <button type="button" class="eh-events-filter" aria-pressed="true" data-category=""><?php echo esc_html($all_types); ?></button>
                                <?php foreach ($categories as $slug => $label) : ?>
                                    <button type="button" class="eh-events-filter" aria-pressed="false" data-category="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <ul class="eh-events-list" id="<?php echo esc_attr($uid . '-list'); ?>"<?php if ($has_tabs) : ?> role="tabpanel" aria-labelledby="<?php echo esc_attr($uid . '-tab-' . $default_tab); ?>"<?php endif; ?>>
                    <?php foreach ($events as $event) {
                        get_template_part('components/EventsHub/card', null, ['event' => $event]);
                    } ?>
                </ul>

                <?php if ($empty_text !== '') : ?>
                    <p class="eh-events-empty" hidden><?php echo esc_html($empty_text); ?></p>
                <?php endif; ?>

                <p class="eh-events-status" aria-live="polite"></p>
            </div>
        <?php endif; ?>

    </div>
</section>
