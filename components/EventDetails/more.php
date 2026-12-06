<?php
/**
 * Event page › More events. $args: post_id.
 * Same design as the Insight "Continue reading" section
 * (components/Insights/single-related.php + card.php): label + H2 left,
 * ALL EVENTS ⟶ right, cards with image, "date · type", title and link.
 * Upcoming events first, then the latest past ones; one card per title
 * (copies of this event are left out). Texts and number of cards:
 * Events › Event Settings. No other events = no section.
 * Styles: src/styles/components/insights/single-related.scss + card.scss
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

$post_id = (int) ($args['post_id'] ?? get_the_ID());
$count   = min(12, (int) niyom_option('niyom_event_more_count'));

if ($count < 1) {
    return;
}

$seen  = [get_the_title($post_id) => true];
$posts = [];
foreach (niyom_events_sorted([$post_id]) as $post) {
    $title = get_the_title($post);
    if (isset($seen[$title])) {
        continue;
    }
    $seen[$title] = true;
    $posts[]      = $post;
    if (count($posts) >= $count) {
        break;
    }
}

if (!$posts) {
    return;
}

$eyebrow    = trim((string) niyom_option('niyom_event_more_eyebrow'));
$heading    = niyom_inline_text(niyom_option('niyom_event_more_heading'));
$link_text  = trim((string) niyom_option('niyom_event_more_button_text'));
$link       = trim((string) niyom_option('niyom_event_more_button_link'));
$card_link  = trim((string) niyom_option('niyom_event_more_link_text'));
$heading_id = wp_unique_id('event-more-heading-');
?>

<section class="article-related event-more"<?php echo $heading ? ' aria-labelledby="' . esc_attr($heading_id) . '"' : ''; ?>>
    <div class="article-related-inner">

        <?php if ($eyebrow !== '' || $heading || ($link_text !== '' && $link !== '')) : ?>
            <div class="article-related-intro">
                <div class="article-related-titles">
                    <?php if ($eyebrow !== '') : ?>
                        <p class="article-related-eyebrow eyebrow"><?php echo esc_html($eyebrow); ?></p>
                    <?php endif; ?>
                    <?php if ($heading) : ?>
                        <h2 class="article-related-heading heading-two" id="<?php echo esc_attr($heading_id); ?>"><?php echo $heading; // Escaped in niyom_inline_text(). ?></h2>
                    <?php endif; ?>
                </div>

                <?php if ($link_text !== '' && $link !== '') : ?>
                    <a class="link-arrow article-related-link" <?php echo niyom_link_attrs($link); ?>>
                        <span><?php echo esc_html($link_text); ?></span>
                        <?php echo niyom_icon('arrow-right', 'link-arrow-icon link-arrow-icon--lg'); ?>
                        <?php echo niyom_icon('arrow-right-sm', 'link-arrow-icon link-arrow-icon--sm'); ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <ul class="in-cards in-cards--scroll" role="list">
            <?php foreach ($posts as $post) :
                $card = niyom_event_card_data($post);
                $url  = $card['link'];
                ?>
                <li class="in-card">
                    <?php if ($card['image'] !== '') : ?>
                        <a class="in-card-media" href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true">
                            <img class="in-card-image" src="<?php echo esc_url($card['image']); ?>" alt="" loading="lazy" decoding="async">
                        </a>
                    <?php else : ?>
                        <span class="in-card-media in-card-media--empty" aria-hidden="true"></span>
                    <?php endif; ?>

                    <div class="in-card-body">
                        <div class="in-card-text">
                            <?php if ($card['start'] !== '' || $card['type'] !== '') : ?>
                                <p class="in-card-meta">
                                    <?php if ($card['start'] !== '') : ?>
                                        <time class="in-card-date" datetime="<?php echo esc_attr($card['start']); ?>"><?php echo esc_html(date_i18n('j M, Y', strtotime($card['start']))); ?></time>
                                    <?php endif; ?>
                                    <?php if ($card['start'] !== '' && $card['type'] !== '') : ?>
                                        <span class="in-card-dot" aria-hidden="true"></span>
                                    <?php endif; ?>
                                    <?php if ($card['type'] !== '') : ?>
                                        <span class="in-card-category"><?php echo esc_html($card['type']); ?></span>
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>

                            <h3 class="in-card-title">
                                <a href="<?php echo esc_url($url); ?>"><?php echo $card['title']; // Escaped in niyom_event_card_data(). ?></a>
                            </h3>
                        </div>

                        <?php if ($card_link !== '') : ?>
                            <a class="link-arrow in-card-link" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr($card_link . ': ' . wp_strip_all_tags($card['title'])); ?>">
                                <span><?php echo esc_html($card_link); ?></span>
                                <?php echo niyom_icon('arrow-right', 'link-arrow-icon link-arrow-icon--lg'); ?>
                                <?php echo niyom_icon('arrow-right-sm', 'link-arrow-icon link-arrow-icon--sm'); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

    </div>
</section>
