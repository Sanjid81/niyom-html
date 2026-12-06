<?php
/**
 * Event page › Body. $args: post_id.
 * Same design as the Insight article body (components/Insights/single-body.php):
 * "On this page" + share (left) · article column · Deep Ink box (right).
 *
 *   Article  sections as H2s (listed in "On this page"): About this event
 *            (editor content), takeaways, speakers, schedule (table) and,
 *            after the event, the recap. Empty parts are left out.
 *   Box      heading, "Date & time" and "Venue & format" (two values on one
 *            line each) and a white "Contact us" button.
 *
 * Styles: src/styles/components/insights/single-body.scss (shared) +
 *         src/styles/components/event-details/body.scss (speakers, schedule,
 *         recap photos, box details).
 * JS: src/scripts/components/insights.js (TOC highlight, copy link).
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$post_id = (int) ($args['post_id'] ?? get_the_ID());
$is_past = niyom_event_is_past($post_id);

// Text rows from a complex field: keep rows with text.
$rows = static function ($key, $fields) use ($post_id) {
    $out = [];
    foreach ((array) niyom_event_meta($post_id, $key) as $row) {
        $clean = [];
        foreach ($fields as $field) {
            $clean[$field] = trim((string) ($row[$field] ?? ''));
        }
        if (implode('', $clean) !== '') {
            $out[] = $clean;
        }
    }
    return $out;
};
$label = static function ($key) {
    return trim((string) niyom_option($key));
};

// =====================================================================
// Article column (built as HTML, then H2 ids are added for the TOC)
// =====================================================================

ob_start();

// ---------- About ----------
$about = trim((string) apply_filters('the_content', get_post_field('post_content', $post_id)));
if (niyom_has_content($about)) {
    if ($label('niyom_event_label_about') !== '') {
        echo '<h2>' . esc_html($label('niyom_event_label_about')) . '</h2>';
    }
    echo str_replace(']]>', ']]&gt;', $about); // Post content (the_content filters).
}

// ---------- Takeaways ----------
$takeaways = $rows('event_takeaways', ['text']);
if ($takeaways) {
    if ($label('niyom_event_label_takeaways') !== '') {
        echo '<h2>' . esc_html($label('niyom_event_label_takeaways')) . '</h2>';
    }
    echo '<ul class="is-style-checklist">';
    foreach ($takeaways as $point) {
        echo '<li>' . esc_html($point['text']) . '</li>';
    }
    echo '</ul>';
}

// ---------- Speakers ----------
$speakers = array_values(array_filter($rows('event_speakers', ['photo', 'name', 'role']), static function ($row) {
    return $row['name'] !== '' || $row['role'] !== '';
}));
if ($speakers) {
    if ($label('niyom_event_label_speakers') !== '') {
        echo '<h2>' . esc_html($label('niyom_event_label_speakers')) . '</h2>';
    }
    echo '<ul class="event-speakers">';
    foreach ($speakers as $speaker) {
        echo '<li class="event-speaker">';
        echo '<span class="event-speaker-photo" aria-hidden="true">';
        if ($speaker['photo'] !== '') {
            echo '<img class="event-speaker-image" src="' . esc_url($speaker['photo']) . '" alt="" loading="lazy" decoding="async">';
        }
        echo '</span><span class="event-speaker-text">';
        if ($speaker['name'] !== '') {
            echo '<span class="event-speaker-name">' . esc_html($speaker['name']) . '</span>';
        }
        if ($speaker['role'] !== '') {
            echo '<span class="event-speaker-role">' . esc_html($speaker['role']) . '</span>';
        }
        echo '</span></li>';
    }
    echo '</ul>';
}

// ---------- Schedule (table) ----------
$schedule = array_values(array_filter($rows('event_schedule', ['time', 'title', 'note']), static function ($row) {
    return $row['time'] !== '' || $row['title'] !== '';
}));
if ($schedule) {
    $has_notes = (bool) array_filter(array_column($schedule, 'note'), 'strlen');
    $note      = trim((string) niyom_event_meta($post_id, 'event_schedule_note'));

    if ($label('niyom_event_label_schedule') !== '') {
        echo '<h2>' . esc_html($label('niyom_event_label_schedule')) . '</h2>';
    }
    echo '<figure class="wp-block-table event-schedule"><table><thead><tr>';
    echo '<th scope="col">' . esc_html($label('niyom_event_label_time')) . '</th>';
    echo '<th scope="col">' . esc_html($label('niyom_event_label_session')) . '</th>';
    if ($has_notes) {
        echo '<th scope="col">' . esc_html($label('niyom_event_label_note')) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($schedule as $slot) {
        echo '<tr><td class="event-schedule-time">' . esc_html($slot['time']) . '</td>';
        echo '<td class="event-schedule-title">' . esc_html($slot['title']) . '</td>';
        if ($has_notes) {
            echo '<td class="event-schedule-note">' . esc_html($slot['note']) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table>';
    if ($note !== '') {
        echo '<figcaption class="wp-element-caption">' . esc_html($note) . '</figcaption>';
    }
    echo '</figure>';
}

// ---------- Recap (only after the event) ----------
if ($is_past && niyom_event_has_recap($post_id)) {
    $headline = niyom_inline_text(niyom_event_meta($post_id, 'event_recap_headline'));
    $text     = trim((string) niyom_event_meta($post_id, 'event_recap_text'));
    $points   = $rows('event_recap_takeaways', ['text']);
    $photos   = array_values(array_filter($rows('event_recap_images', ['image', 'alt']), static function ($row) {
        return $row['image'] !== '';
    }));

    if ($label('niyom_event_label_recap') !== '') {
        echo '<h2>' . esc_html($label('niyom_event_label_recap')) . '</h2>';
    }
    if ($headline) {
        echo '<h3>' . $headline . '</h3>'; // Escaped in niyom_inline_text().
    }
    if ($text !== '') {
        echo '<p>' . nl2br(esc_html($text), false) . '</p>';
    }
    if ($points) {
        if ($label('niyom_event_label_recap_takeaways') !== '') {
            echo '<h4>' . esc_html($label('niyom_event_label_recap_takeaways')) . '</h4>';
        }
        echo '<ul>';
        foreach ($points as $point) {
            echo '<li>' . esc_html($point['text']) . '</li>';
        }
        echo '</ul>';
    }
    if ($photos) {
        echo '<ul class="event-gallery">';
        foreach ($photos as $photo) {
            echo '<li class="event-gallery-item"><img class="event-gallery-image" src="' . esc_url($photo['image']) . '" alt="' . esc_attr($photo['alt']) . '" loading="lazy" decoding="async"></li>';
        }
        echo '</ul>';
    }
}

[$content, $toc] = niyom_insight_toc((string) ob_get_clean());

// =====================================================================
// Left: "On this page" + share
// =====================================================================

$toc_label   = $label('niyom_event_toc_label');
$share_label = $label('niyom_event_share_label');
$show_toc    = $toc_label !== '' && $toc;

$url    = get_permalink($post_id);
$title  = get_the_title($post_id);
$shares = [];
if ($share_label !== '') {
    $shares = [
        ['icon' => 'social/facebook', 'label' => __('Share on Facebook', 'niyom'), 'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($url)],
        ['icon' => 'social/linkedin', 'label' => __('Share on LinkedIn', 'niyom'), 'url' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($url)],
        ['icon' => 'social/x', 'label' => __('Share on X', 'niyom'), 'url' => 'https://x.com/intent/tweet?url=' . rawurlencode($url) . '&text=' . rawurlencode($title)],
        ['icon' => 'social/email', 'label' => __('Share by email', 'niyom'), 'url' => 'mailto:?subject=' . rawurlencode($title) . '&body=' . rawurlencode($url), 'mail' => true],
    ];
}

// =====================================================================
// Right: event box — heading, date & time, venue & format, "Contact us" button
// =====================================================================

[$start, $end] = niyom_event_dates($post_id);
$date = '';
if ($start !== '') {
    $date = date_i18n('j F Y', strtotime($start));
    if ($end !== '' && $end !== $start) {
        $date .= ' – ' . date_i18n('j F Y', strtotime($end));
    }
}

// Two values on one line: "14 January 2027 · 10:00 – 12:00".
$pair = static function ($a, $b) {
    return implode(' · ', array_filter([trim((string) $a), trim((string) $b)], 'strlen'));
};

$facts = [];
foreach ([
    'niyom_event_label_when'  => $pair($date, niyom_event_meta($post_id, 'event_time')),
    'niyom_event_label_where' => $pair(niyom_event_meta($post_id, 'event_venue'), niyom_event_meta($post_id, 'event_format')),
] as $key => $value) {
    if ($value !== '') {
        $facts[] = ['label' => $label($key), 'text' => $value];
    }
}

$box_heading = trim((string) niyom_event_meta($post_id, 'event_box_heading'));
$button_text = trim((string) niyom_event_meta($post_id, 'event_button_text'));
$button_link = trim((string) niyom_event_meta($post_id, 'event_button_link'));
$has_button  = $button_text !== '' && $button_link !== '';

$has_box   = $box_heading !== '' || $facts || $has_button;

if ($content === '' && !$has_box) {
    return;
}

$uid     = wp_unique_id('article-toc-');
$classes = ['article-body', 'event-body'];
if (!$show_toc && !$shares) {
    $classes[] = 'article-body--no-aside';
}
if (!$has_box) {
    $classes[] = 'article-body--no-rail';
}
?>

<div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
    <div class="article-body-inner">

        <?php if ($show_toc || $shares) : ?>
            <aside class="article-aside" aria-label="<?php esc_attr_e('Event navigation and sharing', 'niyom'); ?>">
                <?php if ($show_toc) : ?>
                    <nav class="article-toc" data-article-toc aria-labelledby="<?php echo esc_attr($uid); ?>-label">
                        <p class="article-toc-label" id="<?php echo esc_attr($uid); ?>-label"><?php echo esc_html($toc_label); ?></p>
                        <button class="article-toc-toggle" type="button" aria-expanded="true" aria-controls="<?php echo esc_attr($uid); ?>-list" hidden>
                            <span><?php echo esc_html($toc_label); ?></span>
                            <?php echo niyom_icon('chevron-down', 'article-toc-chevron'); ?>
                        </button>

                        <ol class="article-toc-list" id="<?php echo esc_attr($uid); ?>-list" role="list">
                            <?php foreach ($toc as $item) : ?>
                                <li class="article-toc-item">
                                    <a class="article-toc-link" href="#<?php echo esc_attr($item['id']); ?>"><?php echo esc_html($item['text']); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                <?php endif; ?>

                <?php if ($shares) : ?>
                    <div class="article-share">
                        <p class="article-share-label"><?php echo esc_html($share_label); ?></p>
                        <ul class="article-share-list" role="list">
                            <?php foreach ($shares as $share) : ?>
                                <li>
                                    <a class="article-share-button" href="<?php echo esc_url($share['url'], ['https', 'mailto']); ?>"
                                        <?php echo empty($share['mail']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                                        aria-label="<?php echo esc_attr($share['label']); ?>">
                                        <?php echo niyom_icon($share['icon'], 'article-share-icon'); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <li>
                                <button class="article-share-button article-share-copy" type="button" data-copy-url="<?php echo esc_url($url); ?>"
                                    data-copied-text="<?php esc_attr_e('Link copied', 'niyom'); ?>"
                                    aria-label="<?php esc_attr_e('Copy link', 'niyom'); ?>" hidden>
                                    <?php echo niyom_icon('copy', 'article-share-icon'); ?>
                                </button>
                            </li>
                        </ul>
                        <p class="article-share-status" role="status" aria-live="polite"></p>
                    </div>
                <?php endif; ?>
            </aside>
        <?php endif; ?>

        <div class="article-main">
            <?php if ($content !== '') : ?>
                <div class="article-content">
                    <?php echo $content; // Built above: escaped fields + post content. ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($has_box) : ?>
            <aside class="article-rail" aria-label="<?php echo esc_attr($box_heading !== '' ? wp_strip_all_tags($box_heading) : __('Event details', 'niyom')); ?>">
                <div class="article-service event-box">
                    <?php if ($box_heading !== '') : ?>
                        <p class="article-service-title"><?php echo esc_html($box_heading); ?></p>
                    <?php endif; ?>

                    <?php if ($facts) : ?>
                        <dl class="event-box-facts">
                            <?php foreach ($facts as $fact) : ?>
                                <div class="event-box-fact">
                                    <?php if ($fact['label'] !== '') : ?>
                                        <dt class="event-box-fact-label"><?php echo esc_html($fact['label']); ?></dt>
                                    <?php endif; ?>
                                    <dd class="event-box-fact-text"><?php echo esc_html($fact['text']); ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>

                    <?php if ($has_button) : ?>
                        <a class="btn btn--inverse event-box-button" <?php echo niyom_link_attrs($button_link, (bool) niyom_event_meta($post_id, 'event_button_new_tab')); ?>>
                            <span><?php echo esc_html($button_text); ?></span>
                            <?php echo niyom_icon('arrow-right', 'btn-arrow btn-arrow--lg'); ?>
                            <?php echo niyom_icon('arrow-right-sm', 'btn-arrow btn-arrow--sm'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </aside>
        <?php endif; ?>

    </div>
</div>
