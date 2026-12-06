<?php
/**
 * Single Event — same design as the Insight article (single-insights.php).
 *
 *   Header   → components/EventDetails/header.php  (date · type, H1, lead)
 *   Image    → components/EventDetails/image.php   (featured / card image + caption)
 *   Body     → components/EventDetails/body.php    ("On this page" + share, article
 *              sections, Deep Ink box with date/venue and the contact button)
 *   Host     → components/EventDetails/host.php    (host band, like "About the author")
 *   More     → components/EventDetails/more.php    (other events)
 *   CTA      → components/Shared/cta-band.php      (Events › Event Settings › CTA band)
 *
 * Post fields: inc/events-meta.php ("Event details" box on each event).
 * Shared texts: Events › Event Settings.
 * Styles: src/styles/components/insights/single-*.scss (shared) +
 *         src/styles/components/event-details/*.scss
 * JS: src/scripts/components/insights.js (TOC highlight, copy link).
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
    the_post();

    $post_id = get_the_ID();
    $args    = ['post_id' => $post_id];
    ?>

    <article class="article event-article" id="post-<?php echo esc_attr($post_id); ?>">
        <?php
        get_template_part('components/EventDetails/header', null, $args);
        get_template_part('components/EventDetails/image', null, $args);
        get_template_part('components/EventDetails/body', null, $args);
        get_template_part('components/EventDetails/host', null, $args);
        ?>
    </article>

    <?php
    get_template_part('components/EventDetails/more', null, $args);

    get_template_part('components/Shared/cta-band', null, [
        'cta_band_eyebrow'           => niyom_option('niyom_event_cta_eyebrow'),
        'cta_band_heading'           => niyom_option('niyom_event_cta_heading'),
        'cta_band_image'             => niyom_option('niyom_event_cta_image'),
        'cta_band_primary_text'      => niyom_option('niyom_event_cta_primary_text'),
        'cta_band_primary_link'      => niyom_option('niyom_event_cta_primary_link'),
        'cta_band_primary_new_tab'   => niyom_option('niyom_event_cta_primary_new_tab'),
        'cta_band_secondary_text'    => niyom_option('niyom_event_cta_secondary_text'),
        'cta_band_secondary_link'    => niyom_option('niyom_event_cta_secondary_link'),
        'cta_band_secondary_new_tab' => niyom_option('niyom_event_cta_secondary_new_tab'),
    ]);
endwhile;

get_footer();
