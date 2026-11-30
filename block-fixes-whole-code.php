<?php
/**
 * Template Name: PiCET 2027
 * Template Post Type: page  
 *
 * Every visible value is read from the ACF field group "PiCET 2027 Page Content".
 * Static values in this file are limited to CSS classes, field names, element IDs,
 * ARIA roles and fallbacks used only when an optional field is empty.
 *
 * All styling lives in /css/pu-picet-2027.css — this file only outputs
 * markup, PHP/ACF wiring, and the small amount of JS the page needs
 * (countdown timer + Call for Papers tab/scroll handling + the
 * "View Gallery" popup added below).
 */

if (!defined('ABSPATH')) {
    exit;
}

/* =====================================================================
 * Helpers
 * ===================================================================== */
if (!function_exists('pu_picet_f')) {

    /** Read an ACF field for the current page (returns $default when empty). */
    function pu_picet_f($name, $default = '', $format = true)
    {
        if (!function_exists('get_field')) {
            return $default;
        }
        $v = get_field($name, get_queried_object_id(), $format);
        return (null === $v || false === $v || '' === $v || array() === $v) ? $default : $v;
    }

    /** Repeater rows as an array (always an array). */
    function pu_picet_rows($name)
    {
        $r = pu_picet_f($name, array());
        return is_array($r) ? $r : array();
    }

    /** Sub-value of a repeater row with fallback. */
    function pu_picet_v($row, $key, $default = '')
    {
        return (isset($row[$key]) && '' !== $row[$key] && false !== $row[$key] && null !== $row[$key]) ? $row[$key] : $default;
    }

    /** Optional per-section "enabled" switch: pu_picet_{slug}_enabled (ignored if that field does not exist). */
    function pu_picet_on($slug)
    {
        $n = 'pu_picet_' . $slug . '_enabled';
        if (!function_exists('acf_get_field') || !acf_get_field($n)) {
            return true;
        }
        return (bool) get_field($n, get_queried_object_id());
    }

    /** Lookup in a key/value repeater (shared labels / shared icons). */
    function pu_picet_map($repeater, $k, $v)
    {
        static $cache = array();
        if (!isset($cache[$repeater])) {
            $cache[$repeater] = array();
            foreach (pu_picet_rows($repeater) as $r) {
                if (!empty($r[$k])) {
                    $cache[$repeater][$r[$k]] = isset($r[$v]) ? $r[$v] : '';
                }
            }
        }
        return $cache[$repeater];
    }
    function pu_picet_label($key, $default = '')
    {
        $m = pu_picet_map('pu_picet_shared_labels', 'label_key', 'label_value');
        return !empty($m[$key]) ? $m[$key] : $default;
    }
    function pu_picet_icon($key, $default = '')
    {
        $m = pu_picet_map('pu_picet_shared_icons', 'icon_key', 'icon_class');
        return !empty($m[$key]) ? $m[$key] : $default;
    }

    /** Safe CSS class list. */
    function pu_picet_cls($c, $default = '')
    {
        $c = trim(preg_replace('/[^A-Za-z0-9_\- ]/', '', (string) $c));
        return '' !== $c ? $c : $default;
    }

    /** <i> icon tag (empty string when no class). */
    function pu_picet_i($class, $fallback = '', $style = '')
    {
        $c = pu_picet_cls($class, $fallback);
        if ('' === $c) {
            return '';
        }
        return '<i class="' . esc_attr($c) . '"' . ($style ? ' style="' . esc_attr($style) . '"' : '') . ' aria-hidden="true"></i>';
    }

    /** Normalise an ACF Image Array. */
    function pu_picet_image($img, $size = 'large')
    {
        if (is_string($img) && '' !== $img) {
            return array('url' => $img, 'alt' => '');
        }
        if (!is_array($img) || empty($img['url'])) {
            return null;
        }
        return array(
            'url' => !empty($img['sizes'][$size]) ? $img['sizes'][$size] : $img['url'],
            'alt' => isset($img['alt']) ? $img['alt'] : '',
        );
    }

    /** href (+ target/rel for external links). Output is already escaped. */
    function pu_picet_link_attrs($url, $new_tab = null)
    {
        $url = trim((string) $url);
        if (null === $new_tab) {
            $new_tab = (preg_match('#^(https?:)?//#i', $url) && wp_parse_url($url, PHP_URL_HOST) !== wp_parse_url(home_url(), PHP_URL_HOST));
        }
        $a = ' href="' . esc_url('' !== $url ? $url : '#') . '"';
        return $new_tab ? $a . ' target="_blank" rel="noopener noreferrer"' : $a;
    }

    /** Textarea -> escaped HTML with line breaks. */
    function pu_picet_nl($text)
    {
        return nl2br(esc_html($text));
    }

    /** 9th -> 9<sup>th</sup> (run on already-escaped text). */
    function pu_picet_sup($html)
    {
        return preg_replace('/\b(\d+)(st|nd|rd|th)\b/i', '$1<sup>$2</sup>', $html);
    }

    /** Optional aria-label attribute. */
    function pu_picet_aria($text)
    {
        return '' !== $text ? ' aria-label="' . esc_attr($text) . '"' : '';
    }

    /** YouTube / Vimeo / embed URL -> iframe src. */
    function pu_picet_video_src($url)
    {
        $url = trim((string) $url);
        if ('' === $url || false !== strpos($url, '/embed/') || false !== strpos($url, 'player.vimeo.com')) {
            return $url;
        }
        if (preg_match('#(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})#i', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }
        if (preg_match('#vimeo\.com/(\d+)#i', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }
        return $url;
    }

    /** Standard section heading block (eyebrow = h2, title = p, optional intro). */
    function pu_picet_header($eyebrow, $title, $intro = '', $accent = false)
    {
        if ('' === $eyebrow && '' === $title && '' === $intro) {
            return;
        }
        echo '<div class="pu-new-picet-section-header">';
        if ('' !== $eyebrow) {
            echo '<h2>' . esc_html($eyebrow) . '</h2>';
        }
        if ('' !== $title) {
            echo '<p>' . esc_html($title) . '</p>';
        }
        if ('' !== $intro) {
            echo '<span class="pu-new-picet-section-intro' . ($accent ? ' pu-new-picet-section-intro--accent' : '') . '">' . pu_picet_nl($intro) . '</span>';
        }
        echo '</div>';
    }
}

/* =====================================================================
 * Data needed before <head>
 * ===================================================================== */
$announcements = pu_picet_on('announcement') ? pu_picet_rows('pu_picet_announcements') : array();
$floating = pu_picet_on('floating') ? pu_picet_rows('pu_picet_floating_links') : array();
$has_ann = !empty($announcements);

add_filter(
    'body_class',
    function ($classes) use ($has_ann) {
        $classes[] = 'pu-picet-page';
        if (!$has_ann) {
            $classes[] = 'pu-picet-no-announcement';
        }
        return $classes;
    }
);

$pu_css_path = get_stylesheet_directory() . '/css/pu-picet-2027.css';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!current_theme_supports('title-tag')): ?>
        <title><?= esc_html(wp_get_document_title()) ?></title>
    <?php endif; ?>
    <?php wp_head(); ?>

    <!-- Google Fonts, Font Awesome, Bootstrap Icons, Bootstrap -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Nunito:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php if (file_exists($pu_css_path)): ?>
        <link rel="stylesheet"
            href="<?= esc_url(get_stylesheet_directory_uri() . '/css/pu-picet-2027.css') ?>?ver=<?= esc_attr(filemtime($pu_css_path)) ?>">
    <?php endif; ?>
</head>

<body <?php body_class(); ?>>
    <?php
    if (function_exists('wp_body_open')) {
        wp_body_open();
    }

    /* =====================================================================
     * 1. ANNOUNCEMENTS
     * ===================================================================== */
    if ($has_ann):
        $ann_badge_label = pu_picet_f('pu_picet_announcement_badge_label');
        $ann_badge_icon = pu_picet_f('pu_picet_announcement_badge_icon');
        $is_ann_green = (is_page(67430) || is_page(91884));
        ?>
        <section class="pu-new-picet-announcement-section<?= $is_ann_green ? ' pu-picet-theme-green' : '' ?>" <?= pu_picet_aria($ann_badge_label) ?>>
            <div class="pu-new-picet-announcement-badge">
                <?= pu_picet_i($ann_badge_icon, pu_picet_icon('announcement', 'bi bi-megaphone-fill')) ?>
                <?= esc_html($ann_badge_label) ?>
            </div>
            <div class="pu-new-picet-announcement-ticker">
                <div class="pu-new-picet-ticker-track">
                    <?php
                    foreach ($announcements as $ann):
                        $a_color = sanitize_hex_color(pu_picet_v($ann, 'announcement_icon_color'));
                        $a_url = pu_picet_v($ann, 'announcement_link');
                        $a_label = pu_picet_v($ann, 'announcement_link_label', pu_picet_label('read_more'));
                        ?>
                        <span class="pu-new-picet-ticker-item">
                            <?= pu_picet_i(pu_picet_v($ann, 'announcement_icon_class'), '', $a_color ? 'color: ' . $a_color . ';' : '') ?>
                            <?= esc_html(pu_picet_v($ann, 'announcement_text')) ?>
                            <?php if ($a_url): ?>
                                <a<?= pu_picet_link_attrs($a_url) ?>><?= esc_html($a_label) ?></a>
                                <?php endif; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <!-- End announcements section -->
    <?php endif; ?>

    <?php
    /* Floating side tabs */
    if (!empty($floating)):
        ?>
        <section class="pu-new-picet-floating-section" <?= pu_picet_aria(pu_picet_label('conference_links')) ?>>
            <?php foreach ($floating as $fl): ?>
                <a class="pu-new-picet-floating-tab" <?= pu_picet_link_attrs(pu_picet_v($fl, 'link_url'), !empty($fl['open_in_new_tab'])) ?>>
                    <?= pu_picet_i(pu_picet_v($fl, 'icon_class')) ?>         <?= esc_html(pu_picet_v($fl, 'link_label')) ?>
                </a>
            <?php endforeach; ?>
        </section>
        <!-- End floating links section -->
    <?php endif; ?>

    <?php
    /* =====================================================================
     * 2. HEADER & NAVIGATION
     * ===================================================================== */
    if (pu_picet_on('header')):
        $nav_logo = pu_picet_image(pu_picet_f('pu_picet_navigation_logo'), 'medium');
        if (!$nav_logo) {
            $nav_logo = pu_picet_image(pu_picet_f('pu_picet_logo'), 'medium');
        }
        $nav_alt = pu_picet_f('pu_picet_navigation_logo_alt', pu_picet_f('pu_picet_logo_alt', 'PiCET'));
        $nav_links = pu_picet_rows('pu_picet_navigation_links');
        $is_header_green = (is_page(67430) || is_page(91884));
        ?>
        <section class="pu-new-picet-header-section<?= $is_header_green ? ' pu-picet-theme-green' : '' ?>" <?= pu_picet_aria(pu_picet_label('main_navigation')) ?>>
            <div class="pu-new-picet-nav-container">
                <div class="pu-new-picet-logo-group">
                    <?php if ($nav_logo): ?>
                        <img src="<?= esc_url($nav_logo['url']) ?>" alt="<?= esc_attr($nav_alt) ?>"
                            style="height: 45px; width: auto; object-fit: contain;">
                    <?php endif; ?>
                </div>

                <!-- Mobile Hamburger Toggle -->
                <input type="checkbox" id="pu-menu-toggle" class="pu-menu-toggle-checkbox">
                <label for="pu-menu-toggle" class="pu-mobile-menu-btn" aria-label="Toggle Navigation">
                    <span class="hamburger-bar"></span>
                    <span class="hamburger-bar"></span>
                    <span class="hamburger-bar"></span>
                </label>

                <?php if ($nav_links): ?>
                    <ul class="pu-new-picet-nav-links">
                        <?php foreach ($nav_links as $nl): ?>
                            <li>
                                <a<?= pu_picet_link_attrs(pu_picet_v($nl, 'link_url'), false) ?>>
                                    <?= esc_html(pu_picet_v($nl, 'link_label')) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </section>
        <!-- End header section -->
    <?php endif; ?>

       <?php
/* =====================================================================
 * 3. HERO & COUNTDOWN
 * ===================================================================== */
if (pu_picet_on('hero')):
    $hero_bg = pu_picet_image(pu_picet_f('pu_picet_hero_background'), 'full');
    $hero_logo = pu_picet_image(pu_picet_f('pu_picet_hero_logo'), 'large');
    $hero_title = pu_picet_f('pu_picet_hero_title', '', false);
    $hero_sub = pu_picet_f('pu_picet_hero_subtitle');
    $event_date = pu_picet_f('pu_picet_event_date');
    $hero_btns = pu_picet_rows('pu_picet_hero_buttons');
    $hero_bg_url = (is_page(67430) || is_page(91884))
        ? 'https://www.paruluniversity.ac.in/wp-content/uploads/2026/11/Futuristic-Green-Digital-Technology-Landscape.webp'
        : ($hero_bg ? $hero_bg['url'] : '');
    $hero_style = $hero_bg_url ? 'background-image: linear-gradient(rgba(255, 255, 255, 0.82), rgba(255, 255, 255, 0.88)), url(\'' . esc_url($hero_bg_url) . '\');' : '';

    // Image shown just above the countdown card (ACF field, falls back to a default URL).
    $hero_cd_img = pu_picet_image(pu_picet_f('pu_picet_hero_countdown_image'), 'large');
    $hero_cd_img_url = $hero_cd_img ? $hero_cd_img['url'] : 'https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/Goals-e1790317936590.jpg';
    $hero_cd_img_alt = $hero_cd_img ? $hero_cd_img['alt'] : '';

    // Countdown target: stored value is "Y-m-d H:i:s" in the site timezone -> ISO 8601 with offset.
    $cd_raw = pu_picet_f('pu_picet_countdown_date', '', false);
    $cd_iso = '';
    if ($cd_raw) {
        try {
            $cd = new DateTimeImmutable($cd_raw, wp_timezone());
            $cd_iso = $cd->format('c');
        } catch (Exception $e) {
            $cd_iso = '';
        }
    }
    ?>
    <?php
    $is_green_theme = (is_page(67430) || is_page(91884));
    ?>
    <section class="pu-new-picet-hero-section<?= $is_green_theme ? ' pu-picet-page-67430 pu-picet-theme-green' : '' ?>"
        aria-labelledby="pu-new-picet-hero-title" <?= $hero_style ? ' style="' . esc_attr($hero_style) . '"' : '' ?>>
        <div class="pu-new-picet-hero-container">
            <div>
                <?php if ($hero_logo): ?>
                    <img src="<?= esc_url($hero_logo['url']) ?>" alt="<?= esc_attr($hero_logo['alt']) ?>">
                <?php endif; ?>
                <?php if ($hero_title): ?>
                    <h1 id="pu-new-picet-hero-title" class="pu-new-picet-hero-title" <?= $is_green_theme ? ' style="color: #3c773d !important;"' : '' ?>><?= wp_kses_post($hero_title) ?></h1>
                <?php endif; ?>
                <?php if ($hero_sub): ?>
                    <div class="pu-new-picet-hero-subtitle" <?= $is_green_theme ? ' style="color: #2b552c !important;"' : '' ?>>
                        <?= wp_kses_post($hero_sub) ?>
                    </div>
                <?php endif; ?>

                <?php if ($event_date): ?>
                    <div class="pu-new-picet-date-badge" <?= $is_green_theme ? ' style="color: #3c773d !important; border-left-color: #3c773d !important;"' : '' ?>>
                        <?= pu_picet_i(pu_picet_icon('event_date', 'bi bi-calendar-event')) ?>
                        <?= pu_picet_sup(esc_html($event_date)) ?>
                    </div>
                <?php endif; ?>

                <?php if ($hero_btns): ?>
                    <div class="pu-new-picet-cta-buttons">
                        <?php
                        foreach ($hero_btns as $hb):
                            $is_outline = ('outline' === pu_picet_v($hb, 'button_style', 'primary'));
                            $hb_class = $is_outline ? 'pu-new-picet-btn-outline-hero' : 'pu-new-picet-button-primary';
                            $btn_inline_style = '';
                            if ($is_green_theme) {
                                $btn_inline_style = $is_outline
                                    ? ' style="--btn-color: #3c773d; border-color: rgba(60, 119, 61, 0.4) !important;"'
                                    : ' style="background-color: #3c773d !important; box-shadow: 0 4px 15px rgba(60, 119, 61, 0.3) !important;"';
                            }
                            ?>
                            <a class="btn pu-new-picet-button <?= esc_attr($hb_class) ?>" <?= $btn_inline_style ?>
                                <?= pu_picet_link_attrs(pu_picet_v($hb, 'button_url')) ?>><?= esc_html(pu_picet_v($hb, 'button_label')) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($cd_iso): ?>
                <div class="pu-new-picet-hero-countdown-wrap">
                    <img class="pu-new-picet-hero-countdown-image" src="<?= esc_url($hero_cd_img_url) ?>"
                        alt="<?= esc_attr($hero_cd_img_alt) ?>" data-pu-picet-countdown-image>

                    <div class="pu-new-picet-countdown-card" data-pu-picet-countdown data-target="<?= esc_attr($cd_iso) ?>"
                        role="timer">
                        <h3<?= $is_green_theme ? ' style="color: #3c773d !important;"' : '' ?>>
                            <?= esc_html(pu_picet_f('pu_picet_countdown_title', 'Event Countdown')) ?></h3>
                            <div class="pu-new-picet-timer-grid">
                                <div class="pu-new-picet-timer-box"><span class="pu-new-picet-timer-number" <?= $is_green_theme ? ' style="color: #3c773d !important;"' : '' ?> id="pu-new-picet-days">00</span><span
                                        class="pu-new-picet-timer-label"><?= esc_html(pu_picet_f('pu_picet_countdown_days_label', 'Days')) ?></span>
                                </div>
                                <div class="pu-new-picet-timer-box"><span class="pu-new-picet-timer-number" <?= $is_green_theme ? ' style="color: #3c773d !important;"' : '' ?> id="pu-new-picet-hours">00</span><span
                                        class="pu-new-picet-timer-label"><?= esc_html(pu_picet_f('pu_picet_countdown_hours_label', 'Hours')) ?></span>
                                </div>
                                <div class="pu-new-picet-timer-box"><span class="pu-new-picet-timer-number" <?= $is_green_theme ? ' style="color: #3c773d !important;"' : '' ?> id="pu-new-picet-minutes">00</span><span
                                        class="pu-new-picet-timer-label"><?= esc_html(pu_picet_f('pu_picet_countdown_minutes_label', 'Minutes')) ?></span>
                                </div>
                                <div class="pu-new-picet-timer-box"><span class="pu-new-picet-timer-number" <?= $is_green_theme ? ' style="color: #3c773d !important;"' : '' ?> id="pu-new-picet-seconds">00</span><span
                                        class="pu-new-picet-timer-label"><?= esc_html(pu_picet_f('pu_picet_countdown_seconds_label', 'Seconds')) ?></span>
                                </div>
                            </div>
                            <div class="pu-new-picet-countdown-message">
                                <?= esc_html(pu_picet_f('pu_picet_countdown_completed_message', 'The Conference Has Begun!')) ?>
                            </div>
                            <?php
                            $credit_label = pu_picet_f('pu_picet_countdown_credit_label');
                            $credit_name = pu_picet_f('pu_picet_countdown_credit_name');
                            if ($credit_label || $credit_name):
                                ?>
                                <div class="pu-new-picet-countdown-credit">
                                    <span class="pu-new-picet-powered-by"><?= esc_html($credit_label) ?>
                                        <strong><?= esc_html($credit_name) ?></strong></span>
                                </div>
                            <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- End hero section -->
<?php endif; ?>

   <?php
/* =====================================================================
 * 4. ABOUT
 * ===================================================================== */
if (pu_picet_on('about')):
    $about_eyebrow = pu_picet_f('pu_picet_about_eyebrow');
    $about_title = pu_picet_f('pu_picet_about_title', '', false); // Set formatting to false to preserve raw HTML
    $about_intro = pu_picet_f('pu_picet_about_intro');
    $about_paras = pu_picet_rows('pu_picet_about_paragraphs');
    $about_b_label = pu_picet_f('pu_picet_about_button_label');
    $about_b_url = pu_picet_f('pu_picet_about_button_url');
    $about_b_icon = pu_picet_f('pu_picet_about_button_icon');
    $video_src = pu_picet_video_src(pu_picet_f('pu_picet_about_video_url'));
    $video_title = pu_picet_f('pu_picet_about_video_title');

    if ($about_eyebrow || $about_title || $about_intro || $about_paras || $about_b_label || $video_src):
        ?>
        <?php
        $is_about_green = (is_page(67430) || is_page(91884));
        ?>
        <section id="pu-new-picet-about"
            class="pu-new-picet-about-section<?= $is_about_green ? ' pu-picet-theme-green pu-picet-gallery-green' : '' ?>">
            <?php
            // Standard theme header wrapper with raw HTML support applied
            if (function_exists('pu_picet_header')) {
                pu_picet_header($about_eyebrow, pu_picet_sup(pu_picet_nl(wp_kses_post($about_title))));
            }
            ?>

            <div class="pu-new-picet-about-grid">
                <div>
                    <?php if ($about_intro): ?>
                        <div class="pu-new-picet-about-text"><?= wp_kses_post($about_intro) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($about_paras) && is_iterable($about_paras)): ?>
                        <?php foreach ($about_paras as $ap): ?>
                            <div class="pu-new-picet-about-text"><?= wp_kses_post(pu_picet_v($ap, 'paragraph_content')) ?></div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <?php if ($about_b_label): ?>
                        <?php
                        $about_btn_style = $is_about_green
                            ? ' style="background-color: #3c773d !important; color: #ffffff !important; box-shadow: 0 4px 15px rgba(60, 119, 61, 0.3) !important;"'
                            : '';
                        ?>
                        <a class="btn pu-new-picet-button pu-new-picet-button-primary" <?= $about_btn_style ?>
                            <?= pu_picet_link_attrs($about_b_url) ?>><?= esc_html($about_b_label) ?>
                            <?= pu_picet_i($about_b_icon) ?></a>
                    <?php endif; ?>
                </div>

                <?php if ($video_src): ?>
                    <div class="pu-new-picet-video-container">
                        <iframe src="<?= esc_url($video_src) ?>" title="<?= esc_attr($video_title) ?>" loading="lazy"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
<!-- End about section -->

    <?php
/* =====================================================================
 * 5. KEYNOTE SPEAKERS
 * ===================================================================== */
if (pu_picet_on('speakers')):
    $sp_eyebrow = pu_picet_f('pu_picet_speakers_eyebrow');
    $sp_title = pu_picet_f('pu_picet_speakers_title');
    $sp_intro = pu_picet_f('pu_picet_speakers_intro', '', false);
    $speakers = pu_picet_rows('pu_picet_speakers');
    $sp_count = count($speakers);

    if ($sp_eyebrow || $sp_title || $sp_intro || $sp_count):
        // Repeat the set so the seamless marquee (-50% loop) always fills the screen.
        $sp_repeat = $sp_count ? max(1, (int) ceil(6 / $sp_count)) : 1;
        $sp_duration = max(10, $sp_count * $sp_repeat * 4);
        ?>
        <?php
        $is_speakers_green = (is_page(67430) || is_page(91884));
        ?>
        <section id="pu-new-picet-speakers" class="pu-new-picet-speakers-section<?= $is_speakers_green ? ' pu-picet-theme-green' : '' ?>">
            <div class="pu-new-picet-speakers-container">
                <?php pu_picet_header($sp_eyebrow, $sp_title, $sp_intro, true); ?>

                <?php if ($sp_count): ?>
                    <div class="pu-new-picet-speakers-grid">
                        <div class="pu-new-picet-marquee-track" style="animation-duration: <?= (int) $sp_duration ?>s;">
                            <?php
                            for ($set = 0; $set < $sp_repeat * 2; $set++):
                                $dup = $set > 0;
                                foreach ($speakers as $sp):
                                    $sp_img = pu_picet_image(pu_picet_v($sp, 'speaker_image'), 'medium_large');
                                    $sp_name = pu_picet_v($sp, 'speaker_name');
                                    $sp_role = pu_picet_v($sp, 'speaker_role');
                                    $sp_url = pu_picet_v($sp, 'speaker_profile_url');
                                    $sp_btn = pu_picet_v($sp, 'pu_picet_speaker_profile_label', pu_picet_label('view_profile'));
                                    $sp_alt = pu_picet_v($sp, 'speaker_alt_text', $sp_name);
                                    $sp_alt = '' !== $sp_alt ? $sp_alt : ($sp_img ? $sp_img['alt'] : '');
                                    $sp_extra = $dup ? ' aria-hidden="true"' : '';
                                    ?>
                                    <div class="pu-new-picet-speaker-card" <?= $sp_extra ?>>
                                        <?php if ($sp_img): ?>
                                            <img src="<?= esc_url($sp_img['url']) ?>" class="pu-new-picet-speaker-image"
                                                alt="<?= esc_attr($sp_alt) ?>" loading="lazy">
                                        <?php endif; ?>
                                        <?php if ($sp_name || $sp_role || ($sp_url && $sp_btn)): ?>
                                            <div class="pu-new-picet-speaker-caption">
                                                <?php if ($sp_name): ?>
                                                    <h4><?= esc_html($sp_name) ?></h4><?php endif; ?>
                                                <?php if ($sp_role): ?>
                                                    <p><?= esc_html($sp_role) ?></p><?php endif; ?>
                                                <?php if ($sp_url && $sp_btn): ?>
                                                    <?php
                                                    $sp_btn_style = $is_speakers_green
                                                        ? ' style="background-color: #3c773d !important; color: #ffffff !important; box-shadow: 0 4px 15px rgba(60, 119, 61, 0.3) !important;"'
                                                        : '';
                                                    ?>
                                                    <a class="btn pu-new-picet-button pu-new-picet-button-primary"<?= $sp_btn_style ?> <?= pu_picet_link_attrs($sp_url) ?><?= $dup ? ' tabindex="-1"' : '' ?>><?= esc_html($sp_btn) ?></a>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php
                                endforeach;
                            endfor;
                            ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <!-- End speakers section -->
    <?php endif; ?>
<?php endif; ?>

    <?php
/* =====================================================================
 * 6. CONFERENCE TRACKS
 * ===================================================================== */
if (pu_picet_on('tracks')):
    $tr_eyebrow = pu_picet_f('pu_picet_tracks_eyebrow');
    $tr_title = pu_picet_f('pu_picet_tracks_title');
    $tr_intro = pu_picet_f('pu_picet_tracks_intro', '', false);
    $tracks = pu_picet_rows('pu_picet_tracks');

    if ($tr_eyebrow || $tr_title || $tr_intro || $tracks):
        $is_tracks_green = (is_page(67430) || is_page(91884));
        ?>
        <section id="pu-new-picet-tracks"
            class="pu-new-picet-tracks-section<?= $is_tracks_green ? ' pu-picet-theme-green' : '' ?>">
            <div style="max-width: 1200px; margin: 0 auto;">
                <?php pu_picet_header($tr_eyebrow, $tr_title, $tr_intro); ?>
                <?php if ($tracks): ?>
                    <div class="pu-new-picet-tracks-grid">
                        <?php
                        foreach ($tracks as $tr):
                            $tr_desc = pu_picet_v($tr, 'track_description');
                            $tr_url = pu_picet_v($tr, 'track_url');
                            $tr_link = pu_picet_v($tr, 'pu_picet_track_link_label', pu_picet_label('learn_more'));
                            $tr_title = pu_picet_v($tr, 'track_title');
                            ?>
                            <div class="pu-new-picet-track-card">
                                <?= pu_picet_i(pu_picet_v($tr, 'track_icon_class')) ?>
                                <?php if ($tr_title): ?>
                                    <h3><?= esc_html($tr_title) ?></h3><?php endif; ?>
                                <?php if ($tr_desc): ?>
                                    <div class="pu-new-picet-track-text"><?= wp_kses_post($tr_desc) ?></div><?php endif; ?>
                                <?php if ($tr_url && $tr_link): ?>
                                    <a class="pu-new-picet-track-link" <?= pu_picet_link_attrs($tr_url) ?>><?= esc_html($tr_link) ?></a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <!-- End tracks section -->
    <?php endif; ?>
<?php endif; ?>

    <?php
    /* =====================================================================
     * 7. IMPORTANT DATES
     * ===================================================================== */
    if (pu_picet_on('dates')):
        $dt_eyebrow = pu_picet_f('pu_picet_dates_eyebrow');
        $dt_title = pu_picet_f('pu_picet_dates_title');
        $dt_intro = pu_picet_f('pu_picet_dates_intro', '', false);
        $dt_h_subj = pu_picet_f('pu_picet_dates_subject_header');
        $dt_h_val = pu_picet_f('pu_picet_dates_value_header');
        $dt_rows = pu_picet_rows('pu_picet_important_dates');

        if ($dt_eyebrow || $dt_title || $dt_intro || $dt_rows):
	$is_dates_green = (is_page(67430) || is_page(91884));
            ?>
	
           <section id="pu-new-picet-dates"
            class="pu-new-picet-dates-section<?= $is_dates_green ? ' pu-picet-theme-green' : '' ?>">
                <div class="pu-new-picet-dates-container">
                    <?php pu_picet_header($dt_eyebrow, $dt_title, $dt_intro); ?>
                    <?php if ($dt_rows): ?>
                        <div class="pu-new-picet-table-responsive">
                            <table>
                                <?php if ($dt_h_subj || $dt_h_val): ?>
                                    <thead>
                                        <tr>
                                            <th><?= esc_html($dt_h_subj) ?></th>
                                            <th style="text-align: center;"><?= esc_html($dt_h_val) ?></th>
                                        </tr>
                                    </thead>
                                <?php endif; ?>
                                <tbody>
                                    <?php
                                    foreach ($dt_rows as $dr):
                                        $hl = !empty($dr['highlight_row']);
                                        $hl_c = sanitize_hex_color(pu_picet_v($dr, 'highlight_color'));
                                       $default_hl_color = $is_dates_green ? '#3c773d' : 'var(--highlight-color)';
                                    $color = $hl ? ($hl_c ? $hl_c : $default_hl_color) : '';
                                    $row_bg = $hl ? ($is_dates_green ? ' style="font-weight: bold; background-color: #f1f8f2;"' : ' style="font-weight: bold; background-color: #f0f4ff;"') : '';
                                        ?>
                                        <tr<?= $row_bg ?>>
                                            <td<?= $color ? ' style="color: ' . esc_attr($color) . ';"' : '' ?>>
                                                <?= esc_html(pu_picet_v($dr, 'date_label')) ?></td>
                                                <td
                                                    style="text-align: center;<?= $color ? ' color: ' . esc_attr($color) . ';' : '' ?>">
                                                    <?= esc_html(pu_picet_v($dr, 'date_value')) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            <!-- End dates section -->
        <?php endif; ?>
    <?php endif; ?>
    <?php
    /**
     * Dynamic Journal Publications Grid Section (Auto-Scrolling Slider)
     * Reads directly from the updated "PiCET 2027 Page Content" Field Group
     */
    if ((is_page(65442) || is_page(67430) || is_page(91884)) && pu_picet_on('pu_picet_journals_list')):
        $journals_title = pu_picet_f('pu_picet_journals_title', 'Publications');
        $journals_intro = pu_picet_f('pu_picet_journals_intro', 'Extended versions of selected papers will be invited for submission to the regular issue of the following journals:');
        $journals_rows = pu_picet_rows('pu_picet_journals_list');

        if (!empty($journals_rows)):
            // Duplicate row array to create a seamless infinite marquee animation loop
            $loop_rows = array_merge($journals_rows, $journals_rows);
            $is_journals_green = (is_page(67430) || is_page(91884));
            ?>
            <section id="pu-new-picet-journals" class="pu-new-picet-journals-section<?= $is_journals_green ? ' pu-picet-theme-green' : '' ?>">
                <div class="pu-new-picet-journals-container">

                    <div class="pu-new-picet-section-header">
                        <h2><?= esc_html($journals_title) ?></h2>
                        <p><?= esc_html($journals_intro) ?></p>
                    </div>

                    <!-- Slider Track Wrapper with Left/Right Gradient Masking -->
                    <div class="pu-new-picet-slider-wrapper">
                        <div class="pu-new-picet-slider-track">
                            <?php
                            $box_count = 1;
                            foreach ($loop_rows as $row):
                                $j_image = pu_picet_v($row, 'journal_image');
                                $j_title = pu_picet_v($row, 'journal_title');
                                $j_url = pu_picet_v($row, 'journal_link_url');
                                $j_label = pu_picet_v($row, 'journal_link_label', 'Visit Journal Website');
                                $j_note = pu_picet_v($row, 'journal_note');
                                $is_spec = pu_picet_v($row, 'is_special');

                                $card_classes = 'pu-new-picet-journal-card';
                                if ($is_spec) {
                                    $card_classes .= ' pu-new-picet-journal-card--special';
                                }

                                // Extract image URL safely whether ACF returns Array or URL string
                                $img_src = '';
                                if (is_array($j_image) && isset($j_image['url'])) {
                                    $img_src = $j_image['url'];
                                } elseif (is_string($j_image)) {
                                    $img_src = $j_image;
                                }
                                ?>
                                <div class="<?= esc_attr($card_classes) ?>">
                                    <div class="pu-new-picet-journal-badge"><?= $box_count ?></div>

                                    <?php if (!empty($img_src)): ?>
                                        <div class="pu-new-picet-card-image">
                                            <img src="<?= esc_url($img_src) ?>" alt="<?= esc_attr($j_title) ?>" loading="lazy" />
                                        </div>
                                    <?php endif; ?>

                                    <div class="pu-new-picet-card-body">
                                        <h3><?= esc_html($j_title) ?></h3>

                                        <?php if (!empty($j_note)): ?>
                                            <span class="pu-new-picet-journal-note"><?= esc_html($j_note) ?></span>
                                        <?php endif; ?>

                                        <?php if (!empty($j_url)): ?>
                                            <a<?= pu_picet_link_attrs($j_url) ?> class="pu-new-picet-journal-link">
                                                <i class="fas fa-external-link-alt" aria-hidden="true"></i> <?= esc_html($j_label) ?>
                                                </a>
                                            <?php endif; ?>
                                    </div>
                                </div>
                                <?php
                                $box_count++;
                            endforeach;
                            ?>
                        </div>
                    </div>

                </div>
            </section>
        <?php
        endif;
    endif;
    ?>


    <?php
/**
 * Publication Types & Indexed Channels Section
 * Displays exclusively when page ID is 67430 or 91884
 */
if (is_page(67430) || is_page(91884)):
    $is_pub_green = true;
    ?>
    <section id="pu-picet-pub-types" class="pu-picet-pub-types-section pu-picet-theme-green">
        <div class="pu-picet-pub-types-container">

            <!-- Header -->
            <div class="pu-new-picet-section-header">
                <h2>Publication Opportunities</h2>
                <p>Selected quality papers will have the opportunity to be published in:</p>
            </div>

            <!-- 3-Column Publication Cards Grid -->
            <div class="pu-picet-pub-types-grid">

                <!-- Card 1: Journal Publication -->
                <div class="pu-picet-pub-card pu-picet-pub-card--purple">
                    <div class="pu-picet-pub-card-top">
                        <div class="pu-picet-pub-icon-badge">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>
                        </div>
                    </div>

                    <h3 class="pu-picet-pub-card-title">Scopus / ABDC Indexed Journals &amp; Book Chapters</h3>

                    <ul class="pu-picet-pub-list">
                        <li>Papers selected for indexed journals will be published based on the journal's standard
                            criteria.</li>
                        <li>The Article Processing Charges (APC) (if applicable) for research papers accepted in Scopus
                            / ABDC journals will be communicated to the corresponding authors.</li>
                    </ul>

                    <div class="pu-picet-pub-card-footer">
                        <span class="pu-picet-pub-tag">Journal Publication</span>
                    </div>
                </div>

                <!-- Card 2: Book Chapters -->
                <div class="pu-picet-pub-card pu-picet-pub-card--green">
                    <div class="pu-picet-pub-card-top">
                        <div class="pu-picet-pub-icon-badge">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                                <path d="M6 6h10"></path>
                                <path d="M6 10h10"></path>
                            </svg>
                        </div>
                    </div>

                    <h3 class="pu-picet-pub-card-title">Book Chapter Publications</h3>

                    <ul class="pu-picet-pub-list">
                        <li>Selected Book Chapters will be published in Scopus Indexed Books.</li>
                        <li>These will be sent for Scopus indexing consideration.</li>
                        <li>The Article Processing Charges (APC) for the book chapters accepted in Scopus / ABDC books
                            will be included in the Registration Charges.</li>
                    </ul>

                    <div class="pu-picet-pub-card-footer">
                        <span class="pu-picet-pub-tag">Book Chapters</span>
                    </div>
                </div>

                <!-- Card 3: Conference Proceedings -->
                <div class="pu-picet-pub-card pu-picet-pub-card--amber">
                    <div class="pu-picet-pub-card-top">
                        <div class="pu-picet-pub-icon-badge">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                        </div>
                    </div>

                    <h3 class="pu-picet-pub-card-title">Proceedings Publication</h3>

                    <ul class="pu-picet-pub-list">
                        <li>All the shortlisted papers will undergo a double-blind peer review process. Acceptance of
                            the paper for presentation at the conference is no guarantee that the paper has been
                            accepted for publication.</li>
                        <li>Publication is based on further review and acceptance by the respective journal / discretion
                            of the Editor.</li>
                        <li>The registration fees includes the publication fees for the selected publication.
                            Correspondence related to the publication will be taken separately with the author(s) after
                            the conference.</li>
                    </ul>

                    <div class="pu-picet-pub-card-footer">
                        <span class="pu-picet-pub-tag">Conference Proceedings</span>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <?php
endif;
?>


    <?php
    /* =====================================================================
     * 10b. STEP PROGRESSION SYSTEM (Step 1, Step 2, Step 3)
     * ===================================================================== */
    if (is_page(65442) && pu_picet_on('steps_section')):

        ?>
        <section id="pu-new-picet-steps" class="pu-new-picet-steps-section">
            <div class="pu-new-picet-steps-container">

                <!-- Section Brand Header Title matched to dark blue theme palette -->
                <h2 class="pu-new-picet-steps-title">How to Register</h2>

                <div class="pu-new-picet-steps-important">
                    <strong>Important:</strong> Complete your official registration portfolio by following the condensed
                    tracking steps below:
                </div>

                <?php
                echo do_shortcode('[contact-form-7 id="97b1e74" title="Paper Submission Form"]');
                ?>

            </div>
        </section>
        <!-- End steps section -->

        <script>
            jQuery(document).ready(function ($) {
                function togglePaperFields() {
                    var selectedValue = $('select[name="paper-type-drpdwn"]').val();

                    if (selectedValue === 'Only Attendy') {
                        $('.paper-fields-row').slideUp(200); // Smooth hide
                        $('.paper-fields-row input').val(''); // Clear fields when hidden
                    } else {
                        $('.paper-fields-row').slideDown(200); // Smooth show
                    }
                }

                // Run on initial page load
                togglePaperFields();

                // Run on change event
                $(document).on('change', 'select[name="paper-type-drpdwn"]', function () {
                    togglePaperFields();
                });
            });
        </script>
    <?php endif; ?>

    <?php
    /* =====================================================================
     * 8. REGISTRATION & FEES
     * ===================================================================== */
    if (pu_picet_on('fees')):
        $fe_eyebrow = pu_picet_f('pu_picet_fees_eyebrow');
        $fe_title = pu_picet_f('pu_picet_fees_title');
        $fe_intro = pu_picet_f('pu_picet_fees_intro', '', false);
        $fe_heads = array(
            pu_picet_f('pu_picet_fees_category_header'),
            pu_picet_f('pu_picet_fees_attending_header'),
            pu_picet_f('pu_picet_fees_early_bird_header'),
            pu_picet_f('pu_picet_fees_regular_header'),
            pu_picet_f('pu_picet_fees_late_fee'),
        );
        $fe_cats = pu_picet_rows('pu_picet_registration_categories');
        $fe_btns = pu_picet_rows('pu_picet_registration_buttons');
        $fe_btn_map = array(
            'primary' => 'pu-new-picet-button-primary',
            'dark' => 'pu-new-picet-button-dark',
            'outline' => 'btn-outline-primary',
        );

        if ($fe_eyebrow || $fe_title || $fe_intro || $fe_cats || $fe_btns):
            ?>
            <section id="pu-new-picet-fees" class="pu-new-picet-fees-section">
                <?php pu_picet_header($fe_eyebrow, $fe_title, $fe_intro); ?>
                <?php if ($fe_cats): ?>
                    <div class="pu-new-picet-table-responsive">
                        <table>
                            <?php if (array_filter($fe_heads)): ?>
                                <thead>
                                    <tr>
                                        <?php foreach ($fe_heads as $fh): ?>
                                            <th><?= esc_html($fh) ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                            <?php endif; ?>
                            <tbody>
                                <?php foreach ($fe_cats as $fc): ?>
                                    <tr>
                                        <td><?= esc_html(pu_picet_v($fc, 'category_name')) ?></td>
                                        <td><?= esc_html(pu_picet_v($fc, 'attending_fee')) ?></td>
                                        <td><?= esc_html(pu_picet_v($fc, 'early_bird_fee')) ?></td>
                                        <td><?= esc_html(pu_picet_v($fc, 'regular_fee')) ?></td>
                                        <td><?= esc_html(pu_picet_v($fc, 'late_fee')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                <?php if ($fe_btns): ?>
                    <div class="pu-new-picet-fees-actions">
                        <?php
                        foreach ($fe_btns as $fb):
                            $fb_style = pu_picet_v($fb, 'button_style', 'primary');
                            $fb_class = isset($fe_btn_map[$fb_style]) ? $fe_btn_map[$fb_style] : $fe_btn_map['primary'];
                            ?>
                            <a class="btn pu-new-picet-button <?= esc_attr($fb_class) ?>" <?= pu_picet_link_attrs(pu_picet_v($fb, 'button_url')) ?>><?= esc_html(pu_picet_v($fb, 'button_label')) ?>
                                <?= pu_picet_i(pu_picet_v($fb, 'button_icon_class')) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
            <!-- End fees section -->
        <?php endif; ?>
    <?php endif; ?>


    <?php
    /* =====================================================================
     * 11. CALL FOR PAPERS
     * ===================================================================== */
    if (pu_picet_on('call_for_papers')):
        $cfp_eyebrow = pu_picet_f('pu_picet_call_for_papers_eyebrow', 'Authors');
        $cfp_title = pu_picet_f('pu_picet_call_for_papers_title', 'Call for Papers');
        $cfp_tabs = pu_picet_rows('pu_picet_call_for_papers_tabs');

        // Unique panel IDs from the tab labels, e.g. "Author Guidelines" -> pu-new-picet-author-guidelines
        $cfp_ids = array();
        $cfp_used = array();
        foreach ($cfp_tabs as $ti => $tab) {
            $slug = sanitize_title(pu_picet_v($tab, 'tab_label', pu_picet_v($tab, 'tab_title')));
            $slug = $slug ? $slug : 'tab-' . ($ti + 1);
            $base = $slug;
            $n = 2;
            while (isset($cfp_used[$slug])) {
                $slug = $base . '-' . $n++;
            }
            $cfp_used[$slug] = true;
            $cfp_ids[$ti] = 'pu-new-picet-' . $slug;
        }

        if ($cfp_eyebrow || $cfp_title || $cfp_tabs):
            ?>
            <section id="pu-new-picet-call-for-papers" class="pu-new-picet-call-for-papers-section"
                aria-labelledby="pu-new-picet-call-for-papers-title">
                <div class="pu-new-picet-call-for-papers-container">
                    <div class="pu-new-picet-call-for-papers-heading">
                        <?php if ($cfp_eyebrow): ?><span
                                class="pu-new-picet-call-for-papers-eyebrow"><?= esc_html($cfp_eyebrow) ?></span><?php endif; ?>
                        <h2 id="pu-new-picet-call-for-papers-title"><?= esc_html($cfp_title) ?></h2>
                    </div>

                    <?php if ($cfp_tabs): ?>
                        <div class="pu-new-picet-call-for-papers-layout">
                            <nav class="pu-new-picet-call-for-papers-tabs nav flex-column nav-pills" <?= pu_picet_aria($cfp_title) ?> role="tablist">
                                <?php
                                foreach ($cfp_tabs as $ti => $tab):
                                    $active = (0 === $ti);
                                    $tab_id = $cfp_ids[$ti];
                                    ?>
                                    <button class="pu-new-picet-call-for-papers-tab nav-link<?= $active ? ' active' : '' ?>"
                                        id="<?= esc_attr($tab_id) ?>-tab" data-bs-toggle="pill"
                                        data-bs-target="#<?= esc_attr($tab_id) ?>" type="button" role="tab"
                                        aria-controls="<?= esc_attr($tab_id) ?>"
                                        aria-selected="<?= $active ? 'true' : 'false' ?>"><?= esc_html(pu_picet_v($tab, 'tab_label', pu_picet_v($tab, 'tab_title'))) ?></button>
                                <?php endforeach; ?>
                            </nav>

                            <div class="pu-new-picet-call-for-papers-content tab-content">
                                <?php
                                foreach ($cfp_tabs as $ti => $tab):
                                    $active = (0 === $ti);
                                    $tab_id = $cfp_ids[$ti];
                                    $tab_head = pu_picet_v($tab, 'tab_title', pu_picet_v($tab, 'tab_label'));
                                    $tab_body = pu_picet_v($tab, 'tab_content');
                                    $tab_btns = (isset($tab['tab_buttons']) && is_array($tab['tab_buttons'])) ? $tab['tab_buttons'] : array();
                                    ?>
                                    <article
                                        class="pu-new-picet-call-for-papers-panel tab-pane fade<?= $active ? ' show active' : '' ?>"
                                        id="<?= esc_attr($tab_id) ?>" role="tabpanel" aria-labelledby="<?= esc_attr($tab_id) ?>-tab"
                                        tabindex="0">
                                        <?php if ($tab_head): ?>
                                            <h3><?= esc_html($tab_head) ?></h3><?php endif; ?>
                                        <?= wp_kses_post($tab_body) ?>
                                        <?php if (!empty($tab_btns)): ?>
                                            <div class="pu-new-picet-call-for-papers-actions">
                                                <?php foreach ($tab_btns as $tb): ?>
                                                    <a class="btn pu-new-picet-button btn-outline-primary" <?= pu_picet_link_attrs(pu_picet_v($tb, 'button_url')) ?>><?= esc_html(pu_picet_v($tb, 'button_label')) ?></a>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            <!-- End Call for Papers section -->
        <?php endif; ?>
    <?php endif; ?>






    <?php
    /* =====================================================================
     * 9. COMMITTEE
     * ===================================================================== */
    if (pu_picet_on('committee')):
        $cm_eyebrow = pu_picet_f('pu_picet_committee_eyebrow');
        $cm_title = pu_picet_f('pu_picet_committee_title');
        $cm_intro = pu_picet_f('pu_picet_committee_intro', '', false);
        $cm_groups = pu_picet_rows('pu_picet_committee_groups');

        if ($cm_eyebrow || $cm_title || $cm_intro || $cm_groups):
            $is_committee_green = (is_page(67430) || is_page(91884));
            ?>
            <section id="pu-new-picet-committee" class="pu-new-picet-committee-section<?= $is_committee_green ? ' pu-picet-theme-green' : '' ?>">
                <div style="max-width: 1200px; margin: 0 auto;">
                    <?php pu_picet_header($cm_eyebrow, $cm_title, $cm_intro); ?>

                    <?php
                    foreach ($cm_groups as $grp):
                        $g_title = pu_picet_v($grp, 'group_title');
                        $g_round = ('square' !== pu_picet_v($grp, 'group_layout', 'round'));
                        $g_members = isset($grp['group_members']) && is_array($grp['group_members']) ? $grp['group_members'] : array();
                        ?>
                        <div class="pu-new-picet-committee-group">
                            <?php if ($g_title): ?>
                                <h3 class="pu-new-picet-committee-group-title"><?= esc_html($g_title) ?></h3>
                            <?php endif; ?>
                            <div
                                class="<?= $g_round ? 'pu-new-picet-round-committee-grid' : 'pu-new-picet-square-committee-grid' ?>">
                                <?php
                                foreach ($g_members as $mb):
                                    $m_name = pu_picet_v($mb, 'member_name');
                                    $m_role = pu_picet_v($mb, 'member_role');
                                    $m_url = pu_picet_v($mb, 'member_profile_url');
                                    $m_img = pu_picet_image(pu_picet_v($mb, 'member_image'), 'medium');
                                    $m_alt = pu_picet_v($mb, 'member_alt_text', $m_name);
                                    $m_icon = pu_picet_i(pu_picet_v($mb, 'member_icon_class'));
                                    $m_html = esc_html($m_name);
                                    if ($m_url && $m_name) {
                                        $m_html = '<a class="pu-new-picet-member-link"' . pu_picet_link_attrs($m_url) . '>' . $m_html . '</a>';
                                    }
                                    ?>
                                    <div class="<?= $g_round ? 'pu-new-picet-round-member-card' : 'pu-new-picet-square-member-card' ?>">
                                        <?php if ($g_round && $m_img): ?>
                                            <img src="<?= esc_url($m_img['url']) ?>" class="pu-new-picet-round-avatar"
                                                alt="<?= esc_attr('' !== $m_alt ? $m_alt : $m_img['alt']) ?>" loading="lazy">
                                        <?php endif; ?>
                                        <?php if ($m_name || $m_icon): ?>
                                            <h4><?= $m_icon ?>                     <?= $m_html ?></h4>
                                        <?php endif; ?>
                                        <?php if ($m_role): ?>
                                            <p><?= esc_html($m_role) ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <!-- End committee section -->
        <?php endif; ?>
    <?php endif; ?>

    <?php
    /* =====================================================================
     * 10. FLEXIBLE ADDITIONAL CONTENT SECTIONS
     * ===================================================================== */
    if (pu_picet_on('content')):
        foreach (pu_picet_rows('pu_picet_content_sections') as $ci => $cs):
            $cs_id = sanitize_title(pu_picet_v($cs, 'section_id'));
            $cs_id = $cs_id ? $cs_id : 'pu-new-picet-content-' . ($ci + 1);
            $cs_intro = pu_picet_v($cs, 'section_intro');
            $cs_items = isset($cs['content_items']) && is_array($cs['content_items']) ? $cs['content_items'] : array();
            ?>
            <section id="<?= esc_attr($cs_id) ?>" class="pu-new-picet-content-section">
                <?php pu_picet_header(pu_picet_v($cs, 'eyebrow'), pu_picet_v($cs, 'section_title')); ?>
                <?php if ($cs_intro): ?>
                    <div class="pu-new-picet-content-intro"><?= wp_kses_post($cs_intro) ?></div>
                <?php endif; ?>
                <?php if ($cs_items): ?>
                    <div class="pu-new-picet-tracks-grid">
                        <?php
                        foreach ($cs_items as $it):
                            $it_title = pu_picet_v($it, 'item_title');
                            $it_content = pu_picet_v($it, 'item_content');
                            ?>
                            <div class="pu-new-picet-track-card">
                                <?= pu_picet_i(pu_picet_v($it, 'icon_class')) ?>
                                <?php if ($it_title): ?>
                                    <h3><?= esc_html($it_title) ?></h3><?php endif; ?>
                                <?php if ($it_content): ?>
                                    <div class="pu-new-picet-track-text"><?= wp_kses_post($it_content) ?></div><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
            <!-- End additional content section -->
            <?php
        endforeach;
    endif;
    ?>


    <?php
    /* =====================================================================
     * 12. FOOTER
     * ===================================================================== */
    if (pu_picet_on('footer')):
        $ft_blocks = pu_picet_rows('pu_picet_footer_contact_blocks');
        $ft_copyright = pu_picet_f('pu_picet_footer_copyright');
        // Fallback headings for the 1st / 2nd / 3rd block when a block has no heading of its own.
        $ft_heads = array(
            pu_picet_f('pu_picet_footer_address_heading'),
            pu_picet_f('pu_picet_footer_contact_heading'),
            pu_picet_f('pu_picet_footer_email_heading'),
        );

        if ($ft_blocks || $ft_copyright):
            $is_footer_green = (is_page(67430) || is_page(91884));
            ?>
            <footer class="pu-new-picet-footer-section<?= $is_footer_green ? ' pu-picet-theme-green' : '' ?>">
                <?php if ($ft_blocks): ?>
                    <div class="pu-new-picet-footer-content">
                        <div>
                            <table class="pu-new-picet-contact-table" width="100%" cellpadding="10" cellspacing="0" border="0">
                                <tbody>
                                    <?php
                                    $bi = 0;
                                    foreach (array_chunk($ft_blocks, 4) as $ft_row):
                                        ?>
                                        <tr>
                                            <?php
                                            foreach ($ft_row as $fb):
                                                $b_icon = trim((string) pu_picet_v($fb, 'block_icon'));
                                                $b_icon_h = '';
                                                if ('' !== $b_icon) {
                                                    $b_icon_h = preg_match('/^(bi|fa|fas|far|fab)[\s-]/i', $b_icon) ? pu_picet_i($b_icon) : esc_html($b_icon);
                                                }
                                                $b_head = pu_picet_v($fb, 'block_heading', isset($ft_heads[$bi]) ? $ft_heads[$bi] : '');
                                                $b_content = pu_picet_v($fb, 'block_content');
                                                $b_link = pu_picet_v($fb, 'block_link');
                                                $b_label = pu_picet_v($fb, 'block_link_label', preg_replace('#^mailto:|^tel:#i', '', (string) $b_link));
                                                $bi++;
                                                ?>
                                                <td class="pu-new-picet-contact-cell" width="25%" valign="top">
                                                    <?php if ($b_head || $b_icon_h): ?>
                                                        <h3><?= $b_icon_h ?>                         <?= esc_html($b_head) ?></h3>
                                                    <?php endif; ?>
                                                    <?= wp_kses_post($b_content) ?>
                                                    <?php if ($b_link): ?>
                                                        <p><a class="pu-new-picet-contact-link" <?= pu_picet_link_attrs($b_link) ?>><?= esc_html($b_label) ?></a></p>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($ft_copyright): ?>
                    <div class="pu-new-picet-footer-bottom"><?= wp_kses_post($ft_copyright) ?></div>
                <?php endif; ?>
            </footer>
            <!-- End footer section -->
        <?php endif; ?>
    <?php endif; ?>

    <?php
    /* ============================================/* =========================================================================
     * GALLERY POPUP (Modal) — triggered by any "View Gallery" button
     * ---------------------------------------------------------------------
     * Nothing above this comment was changed. This block is purely
     * additive: it outputs a hidden modal (Instagram-style + YouTube-style
     * cards, filterable by All / Images / Videos), matching the reference
     * screenshot. The JS further down auto-detects ANY link or button
     * anywhere on the page whose visible text is exactly "View Gallery"
     * (case-insensitive) and wires it to open this modal instead of
     * navigating — so no other section's markup needed to change.
     *
     * ACF field group to add (repeater: pu_picet_gallery_items):
     *   item_type      (select: instagram | youtube)
     *   ig_permalink   (url)   the Instagram post URL — everything else
     *                          (avatar, name, likes, image) is fetched
     *                          live by Instagram's own embed script.
     *   yt_video_url   (url)   normal YouTube watch URL — embedded directly
     *                          via iframe, no thumbnail/title fields needed.
     * Plus top-level fields: pu_picet_gallery_eyebrow, pu_picet_gallery_title
     * (and the usual pu_picet_gallery_enabled switch, optional).
     * ===================================================================== */
    if (pu_picet_on('gallery')):
        $gal_eyebrow = pu_picet_f('pu_picet_gallery_eyebrow', 'Gallery');
        $gal_title = pu_picet_f('pu_picet_gallery_title', 'Glimpses of PiCET');
        $gal_items = pu_picet_rows('pu_picet_gallery_items');

        if ($gal_items):
            ?>
            <div id="pu-picet-gallery-modal" class="pu-new-picet-gallery-modal" aria-hidden="true" role="dialog"
                aria-modal="true" aria-labelledby="pu-picet-gallery-title">
                <div class="pu-new-picet-gallery-backdrop" data-pu-picet-gallery-close></div>
                <div class="pu-new-picet-gallery-dialog">
                    <button type="button" class="pu-new-picet-gallery-close" data-pu-picet-gallery-close
                        aria-label="Close gallery">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>

                    <div class="pu-new-picet-gallery-head">
                        <span class="pu-new-picet-gallery-eyebrow"><?= esc_html($gal_eyebrow) ?></span>
                        <h2 id="pu-picet-gallery-title"><?= esc_html($gal_title) ?></h2>

                        <div class="pu-new-picet-gallery-filters" role="tablist">
                            <button type="button" class="pu-new-picet-gallery-filter active"
                                data-pu-picet-gallery-filter="all">All</button>
                            <button type="button" class="pu-new-picet-gallery-filter"
                                data-pu-picet-gallery-filter="image">Images</button>
                            <button type="button" class="pu-new-picet-gallery-filter"
                                data-pu-picet-gallery-filter="video">Videos</button>
                        </div>
                    </div>

                    <div class="pu-new-picet-gallery-grid">
                        <?php
                        foreach ($gal_items as $gi):
                            $g_type = pu_picet_v($gi, 'item_type', 'instagram');

                            if ('youtube' === $g_type):
                                $yt_url = pu_picet_v($gi, 'yt_video_url');
                                $yt_embed = $yt_url ? pu_picet_video_src($yt_url) : '';
                                if (!$yt_embed) {
                                    continue;
                                }
                                ?>
                                <div class="pu-new-picet-gallery-item pu-new-picet-gallery-item--video"
                                    data-pu-picet-gallery-type="video">
                                    <div class="pu-new-picet-gallery-yt-card">
                                        <div class="pu-new-picet-gallery-yt-media">
                                            <iframe data-pu-picet-gallery-src="<?= esc_url($yt_embed) ?>"
                                                src="<?= esc_url($yt_embed) ?>" title="YouTube video" loading="lazy"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                allowfullscreen frameborder="0"></iframe>
                                        </div>
                                    </div>
                                </div>
                            <?php else:  // instagram ?>
                                <?php
                                $ig_permalink = pu_picet_v($gi, 'ig_permalink');
                                if (!$ig_permalink) {
                                    continue;
                                }
                                ?>
                                <div class="pu-new-picet-gallery-item pu-new-picet-gallery-item--image"
                                    data-pu-picet-gallery-type="image">
                                    <div class="pu-new-picet-gallery-ig-card">
                                        <blockquote class="instagram-media" data-instgrm-permalink="<?= esc_url($ig_permalink) ?>"
                                            data-instgrm-version="14" style="margin:0;width:100%;">
                                            <a href="<?= esc_url($ig_permalink) ?>" target="_blank"
                                                rel="noopener"><?= esc_html($ig_permalink) ?></a>
                                        </blockquote>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <!-- End gallery popup -->
            <?php
        endif;
    endif;
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script async src="//www.instagram.com/embed.js"></script>
    <script>
        (function () {
            'use strict';

            /* ---------- 1. Event countdown ---------- */
            var card = document.querySelector('[data-pu-picet-countdown]');
            if (card) {
                var target = new Date(card.getAttribute('data-target')).getTime();
                var elDays = document.getElementById('pu-new-picet-days');
                var elHours = document.getElementById('pu-new-picet-hours');
                var elMinutes = document.getElementById('pu-new-picet-minutes');
                var elSeconds = document.getElementById('pu-new-picet-seconds');
                var grid = card.querySelector('.pu-new-picet-timer-grid');
                var doneMsg = card.querySelector('.pu-new-picet-countdown-message');
                var timer = null;

                var pad = function (n) { return n < 10 ? '0' + n : String(n); };

                var tick = function () {
                    var diff = target - Date.now();
                    if (diff <= 0) {
                        if (grid) { grid.style.display = 'none'; }
                        if (doneMsg) { doneMsg.style.display = 'block'; }
                        if (timer) { clearInterval(timer); timer = null; }
                        return;
                    }
                    var s = Math.floor(diff / 1000);
                    if (elDays) elDays.textContent = pad(Math.floor(s / 86400));
                    if (elHours) elHours.textContent = pad(Math.floor((s % 86400) / 3600));
                    if (elMinutes) elMinutes.textContent = pad(Math.floor((s % 3600) / 60));
                    if (elSeconds) elSeconds.textContent = pad(s % 60);
                };

                if (!isNaN(target)) {
                    tick();
                    if (target > Date.now()) { timer = setInterval(tick, 1000); }
                }
            }
            /* ---------- 1b. Match hero image height to countdown card height ---------- */
            // 	var syncHeroCountdownImage = function () {
            // 		var img = document.querySelector('[data-pu-picet-countdown-image]');
            // 		var cardEl = document.querySelector('.pu-new-picet-countdown-card');
            // 		if (!img || !cardEl) { return; }
            // 		img.style.height = cardEl.offsetHeight + 'px';
            // 	};

            // 	if (document.querySelector('[data-pu-picet-countdown-image]')) {
            // 		window.addEventListener('load', syncHeroCountdownImage);
            // 		window.addEventListener('resize', syncHeroCountdownImage);
            // 		// Re-check shortly after load in case web fonts/images shift the card's height.
            // 		setTimeout(syncHeroCountdownImage, 300);
            // 	}

            /* ---------- 2. Tab & Scroll Handler ---------- */
            var header = document.querySelector('.pu-new-picet-header-section');

            var safeIdSelector = function (id) {
                if (window.CSS && typeof CSS.escape === 'function') {
                    return CSS.escape(id);
                }
                return String(id).replace(/([^a-zA-Z0-9_-])/g, '\\$1');
            };

            var findTabTrigger = function (id) {
                if (!id) { return null; }
                try {
                    var escaped = safeIdSelector(id);
                    return document.querySelector('.pu-new-picet-call-for-papers-tabs button[data-bs-target="#' + escaped + '"]') ||
                        document.getElementById(escaped + '-tab');
                } catch (err) {
                    return null;
                }
            };

            var activateTabByTargetId = function (id) {
                var tabTrigger = findTabTrigger(id);
                if (!tabTrigger) { return null; }
                if (window.bootstrap && window.bootstrap.Tab) {
                    window.bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
                } else {
                    tabTrigger.click();
                }
                return tabTrigger;
            };

            var scrollToElement = function (el) {
                var offset = header ? header.getBoundingClientRect().bottom : 0;
                var targetTop = el.getBoundingClientRect().top + window.pageYOffset - offset;
                window.scrollTo({ top: targetTop, behavior: 'smooth' });
            };

            var removeHashFromUrl = function () {
                if (window.history && history.pushState) {
                    var cleanUrl = window.location.pathname + window.location.search;
                    history.pushState('', document.title, cleanUrl);
                }
            };

            document.addEventListener('click', function (e) {
                var a = e.target.closest ? e.target.closest('a[href]') : null;
                if (!a || a.target === '_blank' || !a.hash || a.hash.length < 2) { return; }
                if (a.origin !== window.location.origin || a.pathname !== window.location.pathname || a.search !== window.location.search) { return; }

                var id = decodeURIComponent(a.hash.slice(1));
                var tabTrigger = activateTabByTargetId(id);

                var el = document.getElementById(id);
                var scrollTarget = tabTrigger ? (tabTrigger.closest('section') || el) : el;
                if (scrollTarget) {
                    e.preventDefault();
                    scrollToElement(scrollTarget);
                    removeHashFromUrl();
                }
            });

            /* ---------- 3. Initialization ---------- */
            var initTabs = function () {
                var firstTabBtn = document.querySelector('.pu-new-picet-call-for-papers-tab');
                var firstPanel = document.querySelector('.pu-new-picet-call-for-papers-panel');
                if (firstTabBtn && !firstTabBtn.classList.contains('active')) {
                    firstTabBtn.classList.add('active');
                }
                if (firstPanel && !firstPanel.classList.contains('active')) {
                    firstPanel.classList.add('show', 'active');
                }

                var hash = window.location.hash ? decodeURIComponent(window.location.hash.slice(1)) : '';
                if (!hash) { return; }

                var tabTrigger = activateTabByTargetId(hash);
                if (!tabTrigger) {
                    var targetEl = document.getElementById(hash);
                    if (targetEl) {
                        scrollToElement(targetEl);
                    }
                }

                removeHashFromUrl();
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initTabs);
            } else {
                initTabs();
            }

            /* ---------- 4. "View Gallery" Popup ----------
             * Any link/button anywhere on the page whose visible text is
             * exactly "View Gallery" (case-insensitive, icons ignored since
             * they carry no text) is auto-detected and wired to open this
             * modal instead of navigating. No other section had to change.
             *
             * Instagram posts are rendered by Instagram's own embed.js — it
             * fetches the avatar, name, caption, likes and image live from
             * ig_permalink. YouTube videos are straight iframes built from
             * yt_video_url. Nothing is entered manually.
             */
            var galleryModal = document.getElementById('pu-picet-gallery-modal');
            if (galleryModal) {
                var openGallery = function () {
                    galleryModal.classList.add('is-open');
                    galleryModal.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('pu-picet-gallery-lock');

                    // Ask Instagram's embed script to (re)process any posts
                    // that weren't rendered yet (e.g. script loaded late, or
                    // the modal was hidden when it first ran).
                    if (window.instgrm && window.instgrm.Embeds) {
                        window.instgrm.Embeds.process();
                    }
                };

                var stopGalleryVideos = function () {
                    // Reset each YouTube iframe's src to its original value —
                    // this stops playback without removing/re-adding the iframe.
                    galleryModal.querySelectorAll('.pu-new-picet-gallery-yt-media iframe[data-pu-picet-gallery-src]').forEach(function (f) {
                        var src = f.getAttribute('data-pu-picet-gallery-src');
                        f.src = src;
                    });
                };

                var closeGallery = function () {
                    galleryModal.classList.remove('is-open');
                    galleryModal.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('pu-picet-gallery-lock');
                    stopGalleryVideos();
                };

                // Close interactions (backdrop click + close button)
                galleryModal.querySelectorAll('[data-pu-picet-gallery-close]').forEach(function (el) {
                    el.addEventListener('click', closeGallery);
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && galleryModal.classList.contains('is-open')) { closeGallery(); }
                });

                // All / Images / Videos filter tabs
                var filterBtns = galleryModal.querySelectorAll('[data-pu-picet-gallery-filter]');
                filterBtns.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        filterBtns.forEach(function (b) { b.classList.remove('active'); });
                        btn.classList.add('active');
                        var type = btn.getAttribute('data-pu-picet-gallery-filter');
                        galleryModal.querySelectorAll('.pu-new-picet-gallery-item').forEach(function (item) {
                            var show = (type === 'all' || item.getAttribute('data-pu-picet-gallery-type') === type);
                            item.style.display = show ? '' : 'none';
                        });
                    });
                });

                // Auto-detect "View Gallery" triggers anywhere on the page
                document.querySelectorAll('a, button').forEach(function (el) {
                    if (el.closest('#pu-picet-gallery-modal')) { return; }
                    var text = (el.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
                    if (text === 'view gallery') {
                        el.setAttribute('data-pu-picet-gallery-trigger', '');
                        el.addEventListener('click', function (e) {
                            e.preventDefault();
                            e.stopPropagation();
                            openGallery();
                        });
                    }
                });
            }

        })();

        document.getElementById("current-year").textContent = new Date().getFullYear();

    </script>
    <?php wp_footer(); ?>
</body>

</html>