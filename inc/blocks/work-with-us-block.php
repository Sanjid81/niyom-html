<?php
/**
 * Work With Us page + enquiry success page blocks (Carbon Fields), in page order.
 *
 * Pattern for each block:
 *   1. Block::make() here with its fields and default content.
 *   2. Markup in components/<Folder>/<name>.php, receiving fields as $args.
 *   3. Styles in src/styles/components/<folder>/_<name>.scss.
 *
 * Work With Us (Figma 305:9391):
 *   Hero    → components/About/hero.php (wrapped in .wwu-hero for the
 *             570px text column and 60px bottom spacing)
 *   Enquiry → components/WorkWithUs/enquiry.php — intro, safety notice,
 *             Contact Form 7 "Work With Us – Enquiry", "It helps to have" sidebar.
 *             After a successful send the page goes to the success page
 *             (src/scripts/components/work-with-us.js).
 *   FAQ     → components/Shared/faq.php
 *
 * Enquiry received (Figma 289:1974, page /work-with-us/thank-you/):
 *   Success → components/WorkWithUs/success.php
 *
 * The CF7 form markup uses the classes wwu-form, wwu-group, wwu-field …;
 * it is styled in src/styles/components/work-with-us/enquiry.scss.
 *
 * Hidden Figma layers (hero buttons, hero facts, consultation booking box,
 * direct contact box, "How did you hear about NIYOM?" field, reply-time
 * note) are not built.
 *
 * Defaults fill a new block with the Figma content. Any field left empty
 * is not shown on the page.
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/**
 * The CF7 enquiry form is written as clean markup (fieldsets, divs), so
 * CF7 must not add <p> and <br> tags to it. Applies only to forms whose
 * template contains the "wwu-form" class.
 */
add_filter('wpcf7_autop_or_not', function ($autop) {
    if (!class_exists('WPCF7_ContactForm')) {
        return $autop;
    }
    $form = WPCF7_ContactForm::get_current();
    if ($form && strpos((string) $form->prop('form'), 'wwu-form') !== false) {
        return false;
    }
    return $autop;
});

/**
 * Keep pages that hold the success block (a confirmation screen) out of
 * search engines.
 */
add_filter('wp_robots', function ($robots) {
    if (is_singular() && has_block('carbon-fields/niyom-wwu-success', get_queried_object_id())) {
        $robots['noindex']  = true;
        $robots['nofollow'] = true;
    }
    return $robots;
});


// =====================================================================
// Work With Us › Hero
// =====================================================================
/**
 * Figma: 02 — Hero (305:9393). Label, H1 left; text right (570px).
 * The hidden buttons and "Hero facts" row in Figma are not built.
 * Markup: components/About/hero.php · Styles: src/styles/components/about/hero.scss
 * Page tweaks: src/styles/components/work-with-us/hero.scss
 */
add_action('carbon_fields_register_fields', function () {

    Block::make('niyom_wwu_hero', __('Work With Us Hero', 'niyom'))
        ->set_description(__('Page intro: label, large heading left, text right.', 'niyom'))
        ->set_icon('cover-image')
        ->set_keywords([__('work with us', 'niyom'), __('hero', 'niyom'), __('intro', 'niyom')])
        ->set_category('niyom-work-with-us', __('Niyom — Work With Us', 'niyom'), 'email-alt')
        ->set_mode('both')
        ->add_fields([
            Field::make('text', 'hero_eyebrow', __('Label', 'niyom'))
                ->set_default_value('Work with us')
                ->set_help_text(__('Small label above the heading. Brackets are added automatically.', 'niyom')),

            Field::make('textarea', 'hero_title', __('Heading', 'niyom'))
                ->set_rows(2)
                ->set_default_value('Every project starts with a question.')
                ->set_help_text(__('Main page heading (H1). Press Enter for a new line. Links, <strong> and <em> are allowed.', 'niyom')),

            Field::make('rich_text', 'hero_text', __('Text', 'niyom'))
                ->set_default_value('Tell us what you are trying to find out. We will help you decide whether — and how — NIYOM can support it, before any commitment or data changes hands.')
                ->set_help_text(__('Shown to the right of the heading (below it on smaller screens). Paragraphs, line breaks, links and images all work.', 'niyom')),
        ])
        ->set_render_callback(function ($fields) {
            echo '<div class="wwu-hero">';
            get_template_part('components/About/hero', null, $fields);
            echo '</div>';
        });
});


// =====================================================================
// Work With Us › Project enquiry
// =====================================================================
/**
 * Figma: 03 — Project Enquiry (305:9674). Warm off-white section: white
 * form panel left (label, H3, text, safety notice, Contact Form 7 form),
 * "It helps to have" box right.
 * Markup: components/WorkWithUs/enquiry.php
 * Styles: src/styles/components/work-with-us/enquiry.scss
 * Script: src/scripts/components/work-with-us.js (upload box, redirect)
 */
add_action('carbon_fields_register_fields', function () {

    Block::make('niyom_wwu_enquiry', __('Work With Us Enquiry Form', 'niyom'))
        ->set_description(__('Project enquiry form (Contact Form 7) with a "before you enquire" box.', 'niyom'))
        ->set_icon('feedback')
        ->set_keywords([__('form', 'niyom'), __('enquiry', 'niyom'), __('contact', 'niyom')])
        ->set_category('niyom-work-with-us', __('Niyom — Work With Us', 'niyom'), 'email-alt')
        ->set_mode('both')
        ->add_fields([
            // ---------- Form intro ----------
            Field::make('text', 'enquiry_eyebrow', __('Eyebrow Label', 'niyom'))
                ->set_default_value('Project enquiry')
                ->set_help_text(__('Brackets are added automatically: "( PROJECT ENQUIRY )".', 'niyom')),

            Field::make('textarea', 'enquiry_heading', __('Heading', 'niyom'))
                ->set_rows(2)
                ->set_default_value('Tell us about your project.')
                ->set_help_text(__('Press Enter for a new line. Links, <strong> and <em> are allowed.', 'niyom')),

            Field::make('rich_text', 'enquiry_text', __('Text', 'niyom'))
                ->set_default_value('It takes around five minutes. Fields marked * are required.')
                ->set_help_text(__('Short line under the heading.', 'niyom')),

            Field::make('rich_text', 'enquiry_notice', __('Safety Notice', 'niyom'))
                ->set_default_value('Please do not include research data, patient or participant information, unpublished results or confidential files. This form is for a description of your project only — data is shared later, through a secure method agreed in writing.')
                ->set_help_text(__('Shown in a light teal box with an "i" mark. Leave empty to hide the box.', 'niyom')),

            // ---------- Form ----------
            Field::make('separator', 'enquiry_sep_form', __('Form', 'niyom')),

            Field::make('text', 'enquiry_form', __('Form Shortcode', 'niyom'))
                ->set_default_value('[contact-form-7 title="Work With Us – Enquiry"]')
                ->set_help_text(__('Contact Form 7 shortcode. Edit the fields and email settings under Contact → Contact Forms → "Work With Us – Enquiry".', 'niyom')),

            Field::make('text', 'enquiry_success_url', __('Page After Sending', 'niyom'))
                ->set_default_value('/work-with-us/thank-you/')
                ->set_help_text(__('Visitors go to this page after the enquiry is sent. Leave empty to stay on this page and show the message under the form.', 'niyom')),

            // ---------- Sidebar ----------
            Field::make('separator', 'enquiry_sep_sidebar', __('Sidebar Box', 'niyom')),

            Field::make('text', 'sidebar_label', __('Label', 'niyom'))
                ->set_default_value('Before you enquire')
                ->set_help_text(__('Small teal label, shown without brackets.', 'niyom')),

            Field::make('textarea', 'sidebar_heading', __('Heading', 'niyom'))
                ->set_rows(2)
                ->set_default_value('It helps to have:')
                ->set_help_text(__('Press Enter for a new line. Links, <strong> and <em> are allowed.', 'niyom')),

            Field::make('complex', 'sidebar_items', __('List', 'niyom'))
                ->set_layout('tabbed-horizontal')
                ->set_collapsed(false)
                ->setup_labels([
                    'plural_name'   => __('Items', 'niyom'),
                    'singular_name' => __('Item', 'niyom'),
                ])
                ->add_fields([
                    Field::make('textarea', 'text', __('Text', 'niyom'))
                        ->set_rows(2)
                        ->set_help_text(__('Shown after a teal arrow. Press Enter for a new line. Links, <strong> and <em> are allowed.', 'niyom')),
                ])
                ->set_header_template('<%- $_index + 1 %>')
                ->set_default_value([
                    [
                        '_id'   => 'wwu-have-summary',
                        '_type' => '_',
                        'text'  => 'A one-paragraph summary of your research question',
                    ],
                    [
                        '_id'   => 'wwu-have-design',
                        '_type' => '_',
                        'text'  => 'A rough idea of your study design and sample size',
                    ],
                    [
                        '_id'   => 'wwu-have-data',
                        '_type' => '_',
                        'text'  => 'The type and approximate volume of data — not the data itself',
                    ],
                    [
                        '_id'   => 'wwu-have-deadlines',
                        '_type' => '_',
                        'text'  => 'Any deadlines: submissions, grant reports or defences',
                    ],
                    [
                        '_id'   => 'wwu-have-people',
                        '_type' => '_',
                        'text'  => 'Who else is involved, and who makes decisions',
                    ],
                ])
                ->set_help_text(__('Each tab is one line. Drag tabs to reorder. Empty lines are hidden.', 'niyom')),
        ])
        ->set_render_callback(function ($fields) {
            get_template_part('components/WorkWithUs/enquiry', null, $fields);
        });
});


// =====================================================================
// Work With Us › FAQ
// =====================================================================
/**
 * Figma: 05 — FAQs (305:9826). Heading left, accordion right, on white.
 * Markup: components/Shared/faq.php · Styles: src/styles/components/shared/faq.scss
 * Script: src/scripts/components/shared-faq.js
 */
add_action('carbon_fields_register_fields', function () {

    Block::make('niyom_wwu_faq', __('Work With Us FAQ', 'niyom'))
        ->set_description(__('Heading left; questions that open to show their answers, right.', 'niyom'))
        ->set_icon('editor-help')
        ->set_keywords([__('faq', 'niyom'), __('questions', 'niyom'), __('accordion', 'niyom')])
        ->set_category('niyom-work-with-us', __('Niyom — Work With Us', 'niyom'), 'email-alt')
        ->set_mode('both')
        ->add_fields([
            Field::make('text', 'faq_eyebrow', __('Eyebrow Label', 'niyom'))
                ->set_default_value('FAQs')
                ->set_help_text(__('Brackets are added automatically: "( FAQS )".', 'niyom')),

            Field::make('textarea', 'faq_heading', __('Heading', 'niyom'))
                ->set_rows(2)
                ->set_default_value('Before you get in touch.')
                ->set_help_text(__('Press Enter for a new line. Links, <strong> and <em> are allowed.', 'niyom')),

            Field::make('checkbox', 'faq_open_first', __('Open the first question', 'niyom'))
                ->set_option_value('yes')
                ->set_default_value(true),

            Field::make('complex', 'faq_items', __('Questions', 'niyom'))
                ->set_layout('tabbed-horizontal')
                ->set_collapsed(false)
                ->setup_labels([
                    'plural_name'   => __('Questions', 'niyom'),
                    'singular_name' => __('Question', 'niyom'),
                ])
                ->add_fields([
                    Field::make('textarea', 'question', __('Question', 'niyom'))
                        ->set_rows(2),

                    Field::make('rich_text', 'answer', __('Answer', 'niyom'))
                        ->set_help_text(__('Paragraphs, line breaks, links and images all work.', 'niyom')),
                ])
                ->set_header_template('<%- $_index + 1 %>')
                ->set_default_value([
                    [
                        '_id'      => 'wwu-faq-after-submit',
                        '_type'    => '_',
                        'question' => 'What happens after I submit the form?',
                        'answer'   => 'We review your enquiry and reply to arrange a short scoping conversation, or to let you know honestly if NIYOM is not the right fit.',
                    ],
                    [
                        '_id'      => 'wwu-faq-cost',
                        '_type'    => '_',
                        'question' => 'Is there a cost for the scoping conversation?',
                        'answer'   => '[Confirm with NIYOM — initial scoping terms to be stated here.]',
                    ],
                    [
                        '_id'      => 'wwu-faq-team',
                        '_type'    => '_',
                        'question' => 'Can I enquire on behalf of a team or institution?',
                        'answer'   => 'Yes. Please name the lead researcher and who will make decisions about the project.',
                    ],
                    [
                        '_id'      => 'wwu-faq-confidentiality',
                        '_type'    => '_',
                        'question' => 'Do you sign confidentiality agreements?',
                        'answer'   => 'Confidentiality terms can be agreed as part of the written scope before any project details or data are shared.',
                    ],
                    [
                        '_id'      => 'wwu-faq-outside-bangladesh',
                        '_type'    => '_',
                        'question' => 'Do you work with researchers outside Bangladesh?',
                        'answer'   => 'Yes. NIYOM works with researchers and institutions in Bangladesh and internationally.',
                    ],
                ])
                ->set_help_text(__('Each tab is one question. Drag tabs to reorder. A question without an answer shows without the + icon.', 'niyom')),
        ])
        ->set_render_callback(function ($fields) {
            get_template_part('components/Shared/faq', null, $fields);
        });
});


// =====================================================================
// Enquiry received › Confirmation
// =====================================================================
/**
 * Figma: 09b — Work With Us / Success State › 02 — Confirmation (289:2010).
 * Warm off-white: check icon, label, D1 heading, text, "What happens next"
 * (3 numbered steps), two buttons; image right (560 × 680).
 * Pages using this block get a noindex robots tag (filter above).
 * Markup: components/WorkWithUs/success.php
 * Styles: src/styles/components/work-with-us/success.scss
 */
add_action('carbon_fields_register_fields', function () {

    Block::make('niyom_wwu_success', __('Enquiry Received', 'niyom'))
        ->set_description(__('Confirmation after sending the enquiry: icon, heading, next steps, buttons and image.', 'niyom'))
        ->set_icon('yes-alt')
        ->set_keywords([__('success', 'niyom'), __('thank you', 'niyom'), __('confirmation', 'niyom')])
        ->set_category('niyom-work-with-us', __('Niyom — Work With Us', 'niyom'), 'email-alt')
        ->set_mode('both')
        ->add_fields([
            // ---------- Text ----------
            Field::make('image', 'success_icon', __('Icon', 'niyom'))
                ->set_value_type('url')
                ->set_default_value(NIYOM_URI . '/assets/icons/success-check.svg')
                ->set_help_text(__('72 × 72 line icon. SVG recommended: it is shown in Research Teal.', 'niyom')),

            Field::make('text', 'success_eyebrow', __('Label', 'niyom'))
                ->set_default_value('Enquiry received')
                ->set_help_text(__('Brackets are added automatically: "( ENQUIRY RECEIVED )".', 'niyom')),

            Field::make('textarea', 'success_heading', __('Heading', 'niyom'))
                ->set_rows(2)
                ->set_default_value('Thank you. Your enquiry is with us.')
                ->set_help_text(__('Main page heading (H1). Press Enter for a new line. Links, <strong> and <em> are allowed.', 'niyom')),

            Field::make('rich_text', 'success_text', __('Text', 'niyom'))
                ->set_default_value('We will reply to the email address you gave us, usually to arrange a short scoping conversation. Please keep an eye on your inbox for any follow-up.')
                ->set_help_text(__('Paragraphs, line breaks, links and images all work.', 'niyom')),

            // ---------- Primary button (teal) ----------
            Field::make('separator', 'success_sep_primary', __('Primary Button', 'niyom')),

            Field::make('text', 'success_primary_text', __('Button Text', 'niyom'))
                ->set_width(40)
                ->set_default_value('Back to home'),
            Field::make('text', 'success_primary_link', __('Button Link', 'niyom'))
                ->set_width(40)
                ->set_default_value('/'),
            Field::make('checkbox', 'success_primary_new_tab', __('Open in new tab', 'niyom'))
                ->set_width(20),

            // ---------- Secondary button (outline) ----------
            Field::make('separator', 'success_sep_secondary', __('Secondary Button', 'niyom')),

            Field::make('text', 'success_secondary_text', __('Button Text', 'niyom'))
                ->set_width(40)
                ->set_default_value('Read insights'),
            Field::make('text', 'success_secondary_link', __('Button Link', 'niyom'))
                ->set_width(40)
                ->set_default_value('/insights/'),
            Field::make('checkbox', 'success_secondary_new_tab', __('Open in new tab', 'niyom'))
                ->set_width(20),

            // ---------- Image ----------
            Field::make('separator', 'success_sep_image', __('Image', 'niyom')),

            Field::make('image', 'success_image', __('Image', 'niyom'))
                ->set_value_type('url')
                ->set_default_value(NIYOM_URI . '/assets/images/home/contact-study-in-light.jpg')
                ->set_help_text(__('Shown 560 × 680 on desktop (cropped to fit). Use at least 1000 px tall.', 'niyom')),

            Field::make('text', 'success_image_alt', __('Image Alt Text', 'niyom'))
                ->set_default_value('A ginkgo leaf resting in a clear glass test tube against a soft green background')
                ->set_help_text(__('Describes the image for screen readers. Leave empty if the image is decorative.', 'niyom')),
        ])
        ->set_render_callback(function ($fields) {
            get_template_part('components/WorkWithUs/success', null, $fields);
        });
});
