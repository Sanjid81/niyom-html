<?php
/**
 * Home Expertise section. Fields arrive in $args (see inc/blocks/home-block.php).
 *
 * Deep Ink section with a faint background image or a background video
 * (muted loop, image as poster), plus an optional network animation
 * (canvas, src/scripts/components/home-expertise.js).
 * Desktop: one large image on the left; eyebrow, heading, text, button on
 * the right. Tablet/mobile: copy on top, image below.
 * Each part prints only when it has content.
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$bg          = $args['expertise_bg'] ?? '';
$video       = trim((string) ($args['expertise_bg_video'] ?? ''));
$network     = !empty($args['expertise_bg_network']);
$eyebrow     = trim($args['expertise_eyebrow'] ?? '');
$heading     = niyom_inline_text($args['expertise_heading'] ?? '');
$text        = niyom_rich_text($args['expertise_text'] ?? '');
$button_text = trim($args['expertise_button_text'] ?? '');
$button_link = trim($args['expertise_button_link'] ?? '');
$new_tab     = !empty($args['expertise_button_new_tab']);
$image       = $args['expertise_image'] ?? '';
$image_alt   = trim($args['expertise_image_alt'] ?? '');

$has_button = $button_text !== '' && $button_link !== '';
$has_copy   = $eyebrow !== '' || $heading || $text || $has_button;

if (!$has_copy && !$image) {
    return;
}

$uid = wp_unique_id('home-expertise-');
?>

<section class="home-expertise<?php echo $image ? '' : ' home-expertise--no-image'; ?>"
    <?php echo $heading ? 'aria-labelledby="' . esc_attr($uid . '-title') . '"' : ''; ?>>

    <?php if ($video) : ?>
        <div class="home-expertise-video" aria-hidden="true">
            <video class="home-expertise-video-media" autoplay muted loop playsinline preload="metadata"<?php echo $bg ? ' poster="' . esc_url($bg) . '"' : ''; ?> data-home-expertise-video>
                <source src="<?php echo esc_url($video); ?>">
            </video>
        </div>
    <?php elseif ($bg) : ?>
        <div class="home-expertise-bg" aria-hidden="true">
            <img class="home-expertise-bg-image" src="<?php echo esc_url($bg); ?>" alt="" loading="lazy" decoding="async">
        </div>
    <?php endif; ?>

    <?php if ($network) : ?>
        <canvas class="home-expertise-network" aria-hidden="true" data-home-expertise-network></canvas>
    <?php endif; ?>

    <div class="home-expertise-inner">

        <?php if ($has_copy) : ?>
            <div class="home-expertise-content">
                <?php if ($eyebrow !== '') : ?>
                    <p class="home-expertise-eyebrow eyebrow"><?php echo esc_html($eyebrow); ?></p>
                <?php endif; ?>

                <?php if ($heading) : ?>
                    <h2 class="home-expertise-heading heading-two" id="<?php echo esc_attr($uid . '-title'); ?>"><?php echo $heading; // Escaped in niyom_inline_text(). ?></h2>
                <?php endif; ?>

                <?php if ($text) : ?>
                    <div class="home-expertise-text rich-text body-large">
                        <?php echo $text; // Escaped in niyom_rich_text(). ?>
                    </div>
                <?php endif; ?>

                <?php if ($has_button) : ?>
                    <a class="btn btn--primary home-expertise-button" <?php echo niyom_link_attrs($button_link, $new_tab); ?>>
                        <span><?php echo esc_html($button_text); ?></span>
                        <?php echo niyom_icon('arrow-right', 'btn-arrow btn-arrow--lg'); ?>
                        <?php echo niyom_icon('arrow-right-sm', 'btn-arrow btn-arrow--sm'); ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($image) : ?>
            <figure class="home-expertise-media">
                <img class="home-expertise-image" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="lazy" decoding="async">
            </figure>
        <?php endif; ?>
    </div>
</section>
