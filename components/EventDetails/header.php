<?php
/**
 * Event page › Header. $args: post_id.
 * Same design as the Insight article header (components/Insights/single-header.php):
 * event date · type, H1 (64px), lead text ("Lead text" field).
 * Styles: src/styles/components/insights/single-header.scss
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$post_id       = (int) ($args['post_id'] ?? get_the_ID());
[$start, $end] = niyom_event_dates($post_id);
$type          = trim((string) niyom_event_meta($post_id, 'event_type'));
$lead          = trim((string) niyom_event_meta($post_id, 'event_lead'));

// "14 Jan, 2027" or "14 Jan – 16 Jan, 2027".
$date = '';
if ($start !== '') {
    $date = date_i18n('j M, Y', strtotime($start));
    if ($end !== '' && $end !== $start) {
        $date = date_i18n('j M', strtotime($start)) . ' – ' . date_i18n('j M, Y', strtotime($end));
    }
}
?>

<header class="article-header">
    <div class="article-header-inner">
        <?php if ($date !== '' || $type !== '') : ?>
            <p class="article-header-meta">
                <?php if ($date !== '') : ?>
                    <time class="article-header-date" datetime="<?php echo esc_attr($start); ?>"><?php echo esc_html($date); ?></time>
                <?php endif; ?>
                <?php if ($date !== '' && $type !== '') : ?>
                    <span class="article-header-dot" aria-hidden="true"></span>
                <?php endif; ?>
                <?php if ($type !== '') : ?>
                    <span class="article-header-category"><?php echo esc_html($type); ?></span>
                <?php endif; ?>
            </p>
        <?php endif; ?>

        <h1 class="article-header-title"><?php echo esc_html(get_the_title($post_id)); ?></h1>

        <?php if ($lead !== '') : ?>
            <p class="article-header-lead"><?php echo nl2br(esc_html($lead), false); ?></p>
        <?php endif; ?>
    </div>
</header>
