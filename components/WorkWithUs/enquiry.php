<?php
/**
 * Work With Us › Project enquiry. Fields arrive in $args
 * (see inc/blocks/work-with-us-block.php).
 * Styles: src/styles/components/work-with-us/enquiry.scss
 * Script: src/scripts/components/work-with-us.js (upload box + redirect)
 *
 * Left: white panel with intro, safety notice and the Contact Form 7 form.
 * Right: "It helps to have" box. Each part prints only when it has content.
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$eyebrow = trim((string) ($args['enquiry_eyebrow'] ?? ''));
$heading = niyom_inline_text($args['enquiry_heading'] ?? '');
$text    = niyom_rich_text($args['enquiry_text'] ?? '');
$notice  = niyom_rich_text($args['enquiry_notice'] ?? '');

// Form: render the shortcode (empty field or empty output = no form).
$shortcode = trim((string) ($args['enquiry_form'] ?? ''));
$form      = $shortcode !== '' ? trim(do_shortcode($shortcode)) : '';

$success_url = trim((string) ($args['enquiry_success_url'] ?? ''));

$side_label   = trim((string) ($args['sidebar_label'] ?? ''));
$side_heading = niyom_inline_text($args['sidebar_heading'] ?? '');
$side_items   = [];
foreach ((array) ($args['sidebar_items'] ?? []) as $row) {
    $item = niyom_inline_text($row['text'] ?? '');
    if ($item) {
        $side_items[] = $item;
    }
}

$has_intro = $eyebrow !== '' || $heading || $text;
$has_panel = $has_intro || $notice || $form;
$has_side  = $side_label !== '' || $side_heading || $side_items;

if (!$has_panel && !$has_side) {
    return;
}

$heading_id = wp_unique_id('wwu-enquiry-heading-');
?>

<section class="wwu-enquiry" id="enquiry" data-wwu-enquiry<?php echo $success_url !== '' ? ' data-success-url="' . esc_url($success_url) . '"' : ''; ?><?php echo $heading ? ' aria-labelledby="' . esc_attr($heading_id) . '"' : ''; ?>>
    <div class="wwu-enquiry-inner">

        <?php if ($has_panel) : ?>
            <div class="wwu-enquiry-panel">

                <?php if ($has_intro) : ?>
                    <header class="wwu-enquiry-intro">
                        <?php if ($eyebrow !== '') : ?>
                            <p class="wwu-enquiry-eyebrow eyebrow"><?php echo esc_html($eyebrow); ?></p>
                        <?php endif; ?>

                        <?php if ($heading) : ?>
                            <h2 class="wwu-enquiry-heading heading-three" id="<?php echo esc_attr($heading_id); ?>"><?php echo $heading; // Escaped in niyom_inline_text(). ?></h2>
                        <?php endif; ?>

                        <?php if ($text) : ?>
                            <div class="wwu-enquiry-text rich-text"><?php echo $text; // Escaped in niyom_rich_text(). ?></div>
                        <?php endif; ?>
                    </header>
                <?php endif; ?>

                <?php if ($notice) : ?>
                    <div class="wwu-enquiry-notice" role="note">
                        <span class="wwu-enquiry-notice-mark" aria-hidden="true">i</span>
                        <div class="wwu-enquiry-notice-text rich-text"><?php echo $notice; // Escaped in niyom_rich_text(). ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($form) : ?>
                    <div class="wwu-enquiry-form">
                        <?php echo $form; // Contact Form 7 output (escaped by the plugin). ?>
                    </div>
                <?php endif; ?>

            </div>
        <?php endif; ?>

        <?php if ($has_side) : ?>
            <aside class="wwu-enquiry-aside">
                <div class="wwu-enquiry-guide">
                    <?php if ($side_label !== '') : ?>
                        <p class="wwu-enquiry-guide-label"><?php echo esc_html($side_label); ?></p>
                    <?php endif; ?>

                    <?php if ($side_heading) : ?>
                        <h2 class="wwu-enquiry-guide-heading"><?php echo $side_heading; // Escaped in niyom_inline_text(). ?></h2>
                    <?php endif; ?>

                    <?php if ($side_items) : ?>
                        <ul class="wwu-enquiry-guide-list">
                            <?php foreach ($side_items as $item) : ?>
                                <li class="wwu-enquiry-guide-item">
                                    <span class="wwu-enquiry-guide-arrow" aria-hidden="true">→</span>
                                    <span class="wwu-enquiry-guide-text"><?php echo $item; // Escaped in niyom_inline_text(). ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </aside>
        <?php endif; ?>

    </div>
</section>
