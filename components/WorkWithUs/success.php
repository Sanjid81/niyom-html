<?php
/**
 * Work With Us › Enquiry received (success page). Fields arrive in $args
 * (see inc/blocks/work-with-us-block.php).
 * Styles: src/styles/components/work-with-us/success.scss
 *
 * Left: icon, label, heading, text, buttons.
 * Right: image. Each part prints only when it has content.
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$icon        = trim((string) ($args['success_icon'] ?? ''));
$eyebrow     = trim((string) ($args['success_eyebrow'] ?? ''));
$heading     = niyom_inline_text($args['success_heading'] ?? '');
$text        = niyom_rich_text($args['success_text'] ?? '');
$image       = trim((string) ($args['success_image'] ?? ''));
$image_alt   = trim((string) ($args['success_image_alt'] ?? ''));

// Buttons: [style => fields]. A button needs both text and a link.
$buttons = [];
foreach (['primary', 'secondary'] as $style) {
    $button_text = trim((string) ($args["success_{$style}_text"] ?? ''));
    $button_link = trim((string) ($args["success_{$style}_link"] ?? ''));
    if ($button_text !== '' && $button_link !== '') {
        $buttons[] = [
            'style'   => $style,
            'text'    => $button_text,
            'link'    => $button_link,
            'new_tab' => !empty($args["success_{$style}_new_tab"]),
        ];
    }
}

$has_copy  = $icon || $eyebrow !== '' || $heading || $text || $buttons;

if (!$has_copy && !$image) {
    return;
}
?>

<section class="wwu-success<?php echo $image ? ' wwu-success--has-image' : ''; ?>">
    <div class="wwu-success-inner">

        <?php if ($has_copy) : ?>
            <div class="wwu-success-copy">

                <?php if ($icon) : ?>
                    <span class="wwu-success-icon"><?php echo niyom_media_icon($icon, 'wwu-success-icon-svg'); // Cleaned in niyom_media_icon(). ?></span>
                <?php endif; ?>

                <?php if ($eyebrow !== '') : ?>
                    <p class="wwu-success-eyebrow"><?php echo esc_html($eyebrow); ?></p>
                <?php endif; ?>

                <?php if ($heading) : ?>
                    <h1 class="wwu-success-heading display-one"><?php echo $heading; // Escaped in niyom_inline_text(). ?></h1>
                <?php endif; ?>

                <?php if ($text) : ?>
                    <div class="wwu-success-text rich-text"><?php echo $text; // Escaped in niyom_rich_text(). ?></div>
                <?php endif; ?>


                <?php if ($buttons) : ?>
                    <div class="wwu-success-buttons">
                        <?php foreach ($buttons as $button) : ?>
                            <a class="btn btn--<?php echo esc_attr($button['style']); ?> wwu-success-button" <?php echo niyom_link_attrs($button['link'], $button['new_tab']); ?>>
                                <span><?php echo esc_html($button['text']); ?></span>
                                <?php echo niyom_icon('arrow-right', 'btn-arrow btn-arrow--lg'); ?>
                                <?php echo niyom_icon('arrow-right-sm', 'btn-arrow btn-arrow--sm'); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        <?php endif; ?>

        <?php if ($image) : ?>
            <figure class="wwu-success-media">
                <img class="wwu-success-image" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($image_alt); ?>" width="560" height="680" decoding="async">
            </figure>
        <?php endif; ?>

    </div>
</section>
