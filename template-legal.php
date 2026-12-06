<?php
/**
 * Template Name: Legal page
 *
 * Privacy Policy, Cookie Policy, Terms & Conditions (footer "Legal" links).
 * Eyebrow, H1 (page title), "Last updated" date (page modified date) and the
 * page text, written in the rich text (classic) editor.
 * Styles: src/styles/components/legal/page.scss
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
    the_post();
    $content = trim((string) apply_filters('the_content', get_the_content()));
    ?>

    <article class="legal-page" id="post-<?php the_ID(); ?>">
        <header class="legal-page-header">
            <div class="legal-page-inner">
                <p class="legal-page-eyebrow eyebrow"><?php esc_html_e('Legal', 'niyom'); ?></p>
                <h1 class="legal-page-title heading-one"><?php the_title(); ?></h1>
                <p class="legal-page-updated">
                    <?php
                    /* translators: %s: date the page was last changed. */
                    printf(esc_html__('Last updated: %s', 'niyom'), esc_html(get_the_modified_date()));
                    ?>
                </p>
            </div>
        </header>

        <?php if ($content !== '') : ?>
            <div class="legal-page-body">
                <div class="legal-page-inner">
                    <div class="legal-page-content rich-text body-large">
                        <?php echo $content; // the_content filters. ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </article>

    <?php
endwhile;

get_footer();
