<?php
/**
 * Events: event fields, shared settings and helpers.
 *
 *   Post meta  "Event details" box on every Event (date, place, registration,
 *              about, speakers, schedule, links, host, recap).
 *              Title = event title, featured image = header image, the
 *              editor content = the "About this event" text.
 *   Settings   Events › Event Settings — labels, "More events" and the
 *              CTA band, shared by every event.
 *
 * Template: single-events.php + components/EventDetails/*.php (same design as
 * the Insight article).
 * The Events & Partnerships page lists these posts (components/EventsHub/events.php).
 *
 * @package niyom
 */

defined('ABSPATH') || exit;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

// =====================================================================
// Fields: "Event details" (per event) + "Event Settings" (all events)
// =====================================================================

add_action('carbon_fields_register_fields', function () {

    Container::make('post_meta', 'niyom_event_details', __('Event details', 'niyom'))
        ->where('post_type', '=', 'events')

        // ---------- Date & place ----------
        ->add_tab(__('Date & place', 'niyom'), [
            Field::make('date', 'event_date', __('Date', 'niyom'))
                ->set_width(50)
                ->set_storage_format('Y-m-d')
                ->set_help_text(__('Decides Upcoming / Past and the order of the list.', 'niyom')),
            Field::make('date', 'event_end_date', __('End date (optional)', 'niyom'))
                ->set_width(50)
                ->set_storage_format('Y-m-d')
                ->set_help_text(__('For events over several days: stays "Upcoming" until this date.', 'niyom')),
            Field::make('text', 'event_type', __('Type label', 'niyom'))
                ->set_width(50)
                ->set_default_value('University seminar')
                ->set_help_text(__('Teal label on the card and the pill above the title.', 'niyom')),
            Field::make('text', 'event_category', __('Filter category', 'niyom'))
                ->set_width(50)
                ->set_default_value('Seminars')
                ->set_help_text(__('Filter pill on the Events page and the middle of the breadcrumb. Empty = the type label.', 'niyom')),
            Field::make('text', 'event_time', __('Time', 'niyom'))
                ->set_width(33)
                ->set_default_value('[Start – end, local time]'),
            Field::make('text', 'event_format', __('Format', 'niyom'))
                ->set_width(33)
                ->set_default_value('In person'),
            Field::make('text', 'event_venue', __('Venue', 'niyom'))
                ->set_width(34)
                ->set_default_value('[Host institution, city]'),
            Field::make('text', 'event_card_meta', __('Card line (venue · format)', 'niyom'))
                ->set_default_value('[Host institution] · In person')
                ->set_help_text(__('Small line under the title on event cards. Empty = venue · format.', 'niyom')),
            Field::make('image', 'event_card_image', __('Card image (optional)', 'niyom'))
                ->set_value_type('url')
                ->set_help_text(__('Size: 260 × 170 px', 'niyom')),
            Field::make('text', 'event_image_caption', __('Image caption', 'niyom'))
                ->set_help_text(__('Small text under the featured image on the event page. Empty = no caption.', 'niyom')),
        ])

        // ---------- Event box (right of the article) ----------
        ->add_tab(__('Registration', 'niyom'), [
            Field::make('text', 'event_box_heading', __('Box heading', 'niyom'))
                ->set_default_value('Join this session')
                ->set_help_text(__('Large white heading at the top of the dark box. Date & time and venue & format are added under it.', 'niyom')),
            Field::make('text', 'event_button_text', __('Button text', 'niyom'))
                ->set_width(40)
                ->set_default_value('Contact us'),
            Field::make('text', 'event_button_link', __('Button link', 'niyom'))
                ->set_width(40)
                ->set_default_value('/work-with-us/')
                ->set_help_text(__('Contact page. Leave text or link empty to hide the button.', 'niyom')),
            Field::make('checkbox', 'event_button_new_tab', __('Open in new tab', 'niyom'))
                ->set_width(20),
        ])

        // ---------- About, speakers, schedule ----------
        ->add_tab(__('About & schedule', 'niyom'), [
            Field::make('html', 'event_about_note')
                ->set_html('<p>' . esc_html__('The large intro is the "Lead text"; the paragraph under it is the main editor content.', 'niyom') . '</p>'),
            Field::make('textarea', 'event_lead', __('Lead text', 'niyom'))
                ->set_rows(3)
                ->set_default_value('A practical seminar on keeping biological analyses traceable — from the moment raw data arrives to the final published figure.'),
            Field::make('complex', 'event_takeaways', __('What participants will take away', 'niyom'))
                ->set_layout('tabbed-horizontal')
                ->set_collapsed(false)
                ->setup_labels(['plural_name' => __('Points', 'niyom'), 'singular_name' => __('Point', 'niyom')])
                ->add_fields([
                    Field::make('text', 'text', __('Point', 'niyom')),
                ])
                ->set_header_template('<%- $_index + 1 %>')
                ->set_default_value([
                    ['_id' => 'ev-take-1', '_type' => '_', 'text' => 'A simple project structure that keeps data, code and outputs separate'],
                    ['_id' => 'ev-take-2', '_type' => '_', 'text' => 'How to move from manual steps to scripted, repeatable analysis'],
                    ['_id' => 'ev-take-3', '_type' => '_', 'text' => 'Practical ways to record environments and decisions'],
                    ['_id' => 'ev-take-4', '_type' => '_', 'text' => 'A checklist to review before sharing results'],
                ]),
            Field::make('complex', 'event_speakers', __('Speakers', 'niyom'))
                ->set_layout('tabbed-horizontal')
                ->set_collapsed(false)
                ->setup_labels(['plural_name' => __('Speakers', 'niyom'), 'singular_name' => __('Speaker', 'niyom')])
                ->add_fields([
                    Field::make('image', 'photo', __('Photo', 'niyom'))
                        ->set_value_type('url')
                        ->set_help_text(__('Size: 88 × 88 px', 'niyom')),
                    Field::make('text', 'name', __('Name', 'niyom'))->set_width(50),
                    Field::make('text', 'role', __('Role', 'niyom'))->set_width(50),
                ])
                ->set_header_template('<%- name || ($_index + 1) %>')
                ->set_default_value([
                    ['_id' => 'ev-spk-1', '_type' => '_', 'photo' => '', 'name' => '[Speaker name]', 'role' => 'Founder & Principal Scientific Consultant, NIYOM'],
                    ['_id' => 'ev-spk-2', '_type' => '_', 'photo' => '', 'name' => '[Guest speaker name]', 'role' => '[Role, institution — to be confirmed]'],
                ]),
            Field::make('complex', 'event_schedule', __('Schedule', 'niyom'))
                ->set_layout('tabbed-horizontal')
                ->set_collapsed(false)
                ->setup_labels(['plural_name' => __('Items', 'niyom'), 'singular_name' => __('Item', 'niyom')])
                ->add_fields([
                    Field::make('text', 'time', __('Time', 'niyom'))->set_width(20),
                    Field::make('text', 'title', __('Title', 'niyom'))->set_width(50),
                    Field::make('text', 'note', __('Note', 'niyom'))->set_width(30),
                ])
                ->set_header_template('<%- time || ($_index + 1) %>')
                ->set_default_value([
                    ['_id' => 'ev-sch-1', '_type' => '_', 'time' => '00:00', 'title' => 'Welcome and introductions', 'note' => 'Host institution'],
                    ['_id' => 'ev-sch-2', '_type' => '_', 'time' => '00:10', 'title' => 'Why reproducibility matters in biology', 'note' => 'Talk'],
                    ['_id' => 'ev-sch-3', '_type' => '_', 'time' => '00:40', 'title' => 'Worked example: from raw files to a figure', 'note' => 'Live demonstration'],
                    ['_id' => 'ev-sch-4', '_type' => '_', 'time' => '01:20', 'title' => 'Discussion and questions', 'note' => 'Open session'],
                    ['_id' => 'ev-sch-5', '_type' => '_', 'time' => '01:45', 'title' => 'Resources and close', 'note' => '—'],
                ]),
            Field::make('textarea', 'event_schedule_note', __('Schedule note', 'niyom'))
                ->set_rows(2)
                ->set_default_value('Times are shown relative to the session start and will be confirmed with the host.'),
        ])

        // ---------- Hosted by ----------
        ->add_tab(__('Host', 'niyom'), [
            Field::make('separator', 'event_host_sep', __('Hosted by (band under the article)', 'niyom')),
            Field::make('text', 'event_host_name', __('Host name', 'niyom'))
                ->set_default_value('[Host institution / department]')
                ->set_help_text(__('Leave empty to hide the band.', 'niyom')),
            Field::make('image', 'event_host_photo', __('Host logo / photo', 'niyom'))
                ->set_value_type('url')
                ->set_help_text(__('Size: 140 × 140 px', 'niyom')),
            Field::make('textarea', 'event_host_text', __('Text', 'niyom'))
                ->set_rows(2)
                ->set_default_value('Interested in a similar session at your institution?'),
            Field::make('text', 'event_host_link_text', __('Link text', 'niyom'))
                ->set_width(40)
                ->set_default_value('Request a seminar'),
            Field::make('text', 'event_host_link', __('Link', 'niyom'))
                ->set_width(40)
                ->set_default_value('/scientific-engagement/'),
            Field::make('checkbox', 'event_host_new_tab', __('Open in new tab', 'niyom'))
                ->set_width(20),
        ])

        // ---------- Recap (after the event) ----------
        ->add_tab(__('Recap', 'niyom'), [
            Field::make('html', 'event_recap_note')
                ->set_html('<p>' . esc_html__('The recap section appears only once the event date has passed. Leave everything empty to never show it.', 'niyom') . '</p>'),
            Field::make('textarea', 'event_recap_headline', __('Headline', 'niyom'))
                ->set_rows(2),
            Field::make('textarea', 'event_recap_text', __('Text', 'niyom'))
                ->set_rows(3),
            Field::make('complex', 'event_recap_takeaways', __('Key takeaways', 'niyom'))
                ->set_layout('tabbed-horizontal')
                ->setup_labels(['plural_name' => __('Takeaways', 'niyom'), 'singular_name' => __('Takeaway', 'niyom')])
                ->add_fields([
                    Field::make('text', 'text', __('Takeaway', 'niyom')),
                ])
                ->set_header_template('<%- $_index + 1 %>'),
            Field::make('complex', 'event_recap_images', __('Photos', 'niyom'))
                ->set_layout('tabbed-horizontal')
                ->setup_labels(['plural_name' => __('Photos', 'niyom'), 'singular_name' => __('Photo', 'niyom')])
                ->add_fields([
                    Field::make('image', 'image', __('Photo', 'niyom'))
                        ->set_value_type('url')
                        ->set_help_text(__('Size: 264 × 198 px', 'niyom')),
                    Field::make('text', 'alt', __('Alt text', 'niyom')),
                ])
                ->set_header_template('<%- $_index + 1 %>')
                ->set_help_text(__('Only photos approved by the host. Shown three per row.', 'niyom')),
        ]);

    // ---------- Shared by every event (Events › Event Settings) ----------
    Container::make('theme_options', 'niyom_event_settings', __('Event Settings', 'niyom'))
        ->set_page_parent('edit.php?post_type=events')
        ->set_page_file('niyom-event-settings')
        ->add_tab(__('Labels', 'niyom'), [
            Field::make('text', 'niyom_event_toc_label', __('"On this page" label', 'niyom'))
                ->set_width(50)
                ->set_default_value('On this page')
                ->set_help_text(__('Built from the section headings. Leave empty to hide the list.', 'niyom')),
            Field::make('text', 'niyom_event_share_label', __('"Share" label', 'niyom'))
                ->set_width(50)
                ->set_default_value('Share')
                ->set_help_text(__('Leave empty to hide the share buttons.', 'niyom')),
            Field::make('text', 'niyom_event_label_when', __('Box: "Date & time" label', 'niyom'))->set_width(50)->set_default_value('Date & time'),
            Field::make('text', 'niyom_event_label_where', __('Box: "Venue & format" label', 'niyom'))->set_width(50)->set_default_value('Venue & format'),
            Field::make('text', 'niyom_event_label_time', __('Schedule: "Time" column', 'niyom'))->set_width(33)->set_default_value('Time'),
            Field::make('text', 'niyom_event_label_session', __('Schedule: "Session" column', 'niyom'))->set_width(33)->set_default_value('Session'),
            Field::make('text', 'niyom_event_label_note', __('Schedule: "Note" column', 'niyom'))->set_width(34)->set_default_value('Details'),
        ])
        ->add_tab(__('Section labels', 'niyom'), [
            Field::make('text', 'niyom_event_label_about', __('About', 'niyom'))->set_width(50)->set_default_value('About this event'),
            Field::make('text', 'niyom_event_label_takeaways', __('Takeaways', 'niyom'))->set_width(50)->set_default_value('What participants will take away'),
            Field::make('text', 'niyom_event_label_speakers', __('Speakers', 'niyom'))->set_width(50)->set_default_value('Speakers'),
            Field::make('text', 'niyom_event_label_schedule', __('Schedule', 'niyom'))->set_width(50)->set_default_value('Schedule'),
            Field::make('text', 'niyom_event_label_host', __('Host box', 'niyom'))->set_width(50)->set_default_value('Hosted by'),
            Field::make('text', 'niyom_event_label_recap', __('Recap', 'niyom'))->set_width(50)->set_default_value('Event recap'),
            Field::make('text', 'niyom_event_label_recap_takeaways', __('Recap takeaways', 'niyom'))->set_width(50)->set_default_value('Key takeaways'),
        ])
        ->add_tab(__('More events', 'niyom'), [
            Field::make('text', 'niyom_event_more_eyebrow', __('Eyebrow Label', 'niyom'))
                ->set_default_value('More events'),
            Field::make('textarea', 'niyom_event_more_heading', __('Heading', 'niyom'))
                ->set_rows(2)
                ->set_default_value('You may also be interested in.'),
            Field::make('text', 'niyom_event_more_button_text', __('Link text', 'niyom'))
                ->set_width(50)
                ->set_default_value('All events'),
            Field::make('text', 'niyom_event_more_button_link', __('Link', 'niyom'))
                ->set_width(50)
                ->set_default_value('/events-and-partnershiphubs/'),
            Field::make('text', 'niyom_event_more_link_text', __('Card link text', 'niyom'))
                ->set_width(50)
                ->set_default_value('View event'),
            Field::make('text', 'niyom_event_more_count', __('Number of events', 'niyom'))
                ->set_width(50)
                ->set_attribute('type', 'number')
                ->set_default_value('4')
                ->set_help_text(__('Upcoming events first, then the latest past ones. 0 = hide the section.', 'niyom')),
        ])
        ->add_tab(__('CTA band', 'niyom'), [
            Field::make('text', 'niyom_event_cta_eyebrow', __('Eyebrow Label', 'niyom'))
                ->set_default_value('Bring a session to your institution'),
            Field::make('textarea', 'niyom_event_cta_heading', __('Heading', 'niyom'))
                ->set_rows(2)
                ->set_default_value('Interested in a seminar or workshop like this one?')
                ->set_help_text(__('Leave heading, label and buttons empty to hide the band.', 'niyom')),
            Field::make('image', 'niyom_event_cta_image', __('Background Image', 'niyom'))
                ->set_value_type('url')
                ->set_default_value(NIYOM_URI . '/assets/images/home/expertise-bg.jpg')
                ->set_help_text(__('Size: 1920 × 430 px', 'niyom')),
            Field::make('separator', 'niyom_event_cta_sep_primary', __('Primary Button (white)', 'niyom')),
            Field::make('text', 'niyom_event_cta_primary_text', __('Button Text', 'niyom'))
                ->set_width(40)
                ->set_default_value('Request a seminar'),
            Field::make('text', 'niyom_event_cta_primary_link', __('Button Link', 'niyom'))
                ->set_width(40)
                ->set_default_value('/work-with-us/'),
            Field::make('checkbox', 'niyom_event_cta_primary_new_tab', __('Open in new tab', 'niyom'))
                ->set_width(20),
            Field::make('separator', 'niyom_event_cta_sep_secondary', __('Secondary Button (outline)', 'niyom')),
            Field::make('text', 'niyom_event_cta_secondary_text', __('Button Text', 'niyom'))->set_width(40),
            Field::make('text', 'niyom_event_cta_secondary_link', __('Button Link', 'niyom'))->set_width(40),
            Field::make('checkbox', 'niyom_event_cta_secondary_new_tab', __('Open in new tab', 'niyom'))
                ->set_width(20),
        ]);
});

// =====================================================================
// Helpers
// =====================================================================

/**
 * Read an Event's Carbon Fields value ('' when Carbon Fields is not loaded).
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field name.
 * @return mixed
 */
function niyom_event_meta($post_id, $key)
{
    return function_exists('carbon_get_post_meta') ? carbon_get_post_meta($post_id, $key) : '';
}

/**
 * Valid Y-m-d date or ''.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function niyom_event_clean_date($value)
{
    $value = trim((string) $value);
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : '';
}

/**
 * Start and end date of an event (end '' when missing or before the start).
 *
 * @param int $post_id Post ID.
 * @return array{0: string, 1: string}
 */
function niyom_event_dates($post_id)
{
    $start = niyom_event_clean_date(niyom_event_meta($post_id, 'event_date'));
    $end   = niyom_event_clean_date(niyom_event_meta($post_id, 'event_end_date'));
    if ($end !== '' && ($start === '' || $end < $start)) {
        $end = '';
    }
    return [$start, $end];
}

/**
 * True when the event's last day is before today (site time zone).
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function niyom_event_is_past($post_id)
{
    [$start, $end] = niyom_event_dates($post_id);
    $last          = $end ?: $start;
    return $last !== '' && $last < current_time('Y-m-d');
}

/**
 * True when the event has recap content.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function niyom_event_has_recap($post_id)
{
    return trim((string) niyom_event_meta($post_id, 'event_recap_headline')) !== ''
        || trim((string) niyom_event_meta($post_id, 'event_recap_text')) !== ''
        || !empty(niyom_event_meta($post_id, 'event_recap_takeaways'))
        || !empty(niyom_event_meta($post_id, 'event_recap_images'));
}

/**
 * Filter category of an event (falls back to the type label).
 *
 * @param int $post_id Post ID.
 * @return string
 */
function niyom_event_category($post_id)
{
    $category = trim((string) niyom_event_meta($post_id, 'event_category'));
    return $category !== '' ? $category : trim((string) niyom_event_meta($post_id, 'event_type'));
}

/**
 * Card data for components/EventsHub/card.php.
 *
 * @param WP_Post|int $post      Event.
 * @param string      $link_text "View details" text ('' = no link text).
 * @return array
 */
function niyom_event_card_data($post, $link_text = '')
{
    $post_id       = (int) (is_object($post) ? $post->ID : $post);
    [$start, $end] = niyom_event_dates($post_id);
    $category      = niyom_event_category($post_id);

    $meta = trim((string) niyom_event_meta($post_id, 'event_card_meta'));
    if ($meta === '') {
        $meta = implode(' · ', array_filter([
            trim((string) niyom_event_meta($post_id, 'event_venue')),
            trim((string) niyom_event_meta($post_id, 'event_format')),
        ]));
    }

    $image = trim((string) niyom_event_meta($post_id, 'event_card_image'));
    if ($image === '' && has_post_thumbnail($post_id)) {
        $image = (string) get_the_post_thumbnail_url($post_id, 'large');
    }

    $last = $end ?: $start;

    return [
        'start'     => $start,
        'end'       => $end,
        'day'       => $start ? date_i18n('j', strtotime($start)) : '',
        'month'     => $start ? date_i18n('M Y', strtotime($start)) : '',
        'type'      => trim((string) niyom_event_meta($post_id, 'event_type')),
        'category'  => $category !== '' ? sanitize_title($category) : '',
        'category_label' => $category,
        'title'     => esc_html(get_the_title($post_id)),
        'meta'      => $meta,
        'image'     => $image,
        'link'      => (string) get_permalink($post_id),
        'link_text' => $link_text,
        'new_tab'   => false,
        'status'    => $last === '' ? '' : ($last >= current_time('Y-m-d') ? 'upcoming' : 'past'),
    ];
}

/**
 * Published events: upcoming ones first (soonest first), then past ones
 * (latest first), then events without a date.
 *
 * @param int[] $exclude Post IDs to leave out.
 * @param int   $limit   Max number (-1 = all).
 * @return WP_Post[]
 */
function niyom_events_sorted($exclude = [], $limit = -1)
{
    $posts = get_posts([
        'post_type'        => 'events',
        'post_status'      => 'publish',
        'posts_per_page'   => 200,
        'post__not_in'     => array_values(array_filter(array_map('absint', (array) $exclude))),
        'orderby'          => 'menu_order date',
        'order'            => 'ASC',
        'suppress_filters' => false,
    ]);

    $today = current_time('Y-m-d');
    $rows  = [];
    foreach ($posts as $index => $post) {
        [$start, $end] = niyom_event_dates($post->ID);
        $last          = $end ?: $start;
        $group         = $last === '' ? 2 : ($last >= $today ? 0 : 1);
        $rows[]        = [$group, $start, $index, $post];
    }

    usort($rows, static function ($a, $b) {
        if ($a[0] !== $b[0]) {
            return $a[0] <=> $b[0];
        }
        // Upcoming: soonest first. Past: latest first.
        $cmp = $a[0] === 1 ? strcmp($b[1], $a[1]) : strcmp($a[1], $b[1]);
        return $cmp !== 0 ? $cmp : $a[2] <=> $b[2];
    });

    $sorted = array_column($rows, 3);
    return $limit > -1 ? array_slice($sorted, 0, $limit) : $sorted;
}
