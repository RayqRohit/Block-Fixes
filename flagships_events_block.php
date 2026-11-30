<?php
/**
 * Leadership / Flagship Events block  —  data from CPT `flagship_events`
 */

/* ---------- ACF field keys ---------- */
if (!defined('PU_LD_FK_TABS'))   { define('PU_LD_FK_TABS',   'field_6a8e6c8c2affc'); } // repeater: Events List
if (!defined('PU_LD_FK_TAB'))    { define('PU_LD_FK_TAB',    'field_6a8e6c8c2affd'); } // text:     Tab Title
if (!defined('PU_LD_FK_SLIDES')) { define('PU_LD_FK_SLIDES', 'field_6a8e6c8c2affe'); } // repeater: Events Slides

if (!function_exists('pu_ld_slide_row')) {
    function pu_ld_slide_row() {

        $yt_re = '~(?:youtu\\.be/|youtube\\.com/(?:watch\\?(?:.*&)?v=|embed/|shorts/|live/|v/))([A-Za-z0-9_-]{11})~';

        $s1_yt  = '';
        $s1_url = (string) get_sub_field('speaker1_video');
        if ($s1_url && preg_match($yt_re, $s1_url, $m1)) { $s1_yt = $m1[1]; }

        $s2_yt  = '';
        $s2_url = (string) get_sub_field('speaker2_video');
        if ($s2_url && preg_match($yt_re, $s2_url, $m2)) { $s2_yt = $m2[1]; }

        return array(
            's1_type'       => get_sub_field('speaker1_media_type') ?: 'image',
            's1_img'        => get_sub_field('speaker1_image'),
            's1_brand_logo' => get_sub_field('speaker1_brand_logo'),
            's1_yt'         => $s1_yt,
            's1_name'       => get_sub_field('speaker1_name'),
            's1_role'       => get_sub_field('speaker1_role'),
            's1_link'       => get_sub_field('speaker1_link'),
            'stat_num'      => get_sub_field('stat_number'),
            'stat_label'    => get_sub_field('stat_label'),
            's2_type'       => get_sub_field('speaker2_media_type') ?: 'image',
            's2_img'        => get_sub_field('speaker2_image'),
            's2_brand_logo' => get_sub_field('speaker2_brand_logo'),
            's2_yt'         => $s2_yt,
            's2_name'       => get_sub_field('speaker2_name'),
            's2_role'       => get_sub_field('speaker2_role'),
            's2_link'       => get_sub_field('speaker2_link'),
            'card_type'     => get_sub_field('card_display_type') ?: 'info',
            'card_img'      => get_sub_field('card_image'),
            'card_class'    => get_sub_field('card_theme_class'),
            'light_card'    => get_sub_field('is_light_card'),
            'card_title'    => get_sub_field('card_title'),
            'card_desc'     => get_sub_field('card_description'),
            'card_link'     => get_sub_field('card_link'),
            's3_brand_logo' => get_sub_field('speaker3_brand_logo'),
            'flower'        => get_sub_field('flower_icon'),
        );
    }
}

/* ---------- Block (page) fields ---------- */
$ld_label   = get_sub_field('leadership_label');
$ld_heading = get_sub_field('leadership_heading');
$ld_accent  = get_sub_field('leadership_heading_accent');
$ld_desc    = get_sub_field('leadership_description');

$flower_default = '/wp-content/uploads/2026/07/flower.svg';

/* ---------- Faculty ---------- */
$ld_faculty     = get_sub_field('leadership_faculty');
$ld_faculty_ids = array();
if ($ld_faculty) {
    foreach ((array) $ld_faculty as $f) {
        if (is_object($f) && isset($f->ID)) {
            $ld_faculty_ids[] = (int) $f->ID;
        } elseif (is_numeric($f)) {
            $ld_faculty_ids[] = (int) $f;
        }
    }
}
$ld_faculty_ids = array_values(array_filter(array_unique($ld_faculty_ids)));

$ld_limit = (int) get_sub_field('leadership_events_limit');
if ($ld_limit < 1) { $ld_limit = -1; }

/* ---------- Query flagship_events ---------- */
$ld_args = array(
    'post_type'              => 'flagship_events',
    'post_status'            => 'publish',
    'posts_per_page'         => $ld_limit,
    'orderby'                => array('menu_order' => 'ASC', 'date' => 'DESC'),
    'fields'                 => 'ids',
    'no_found_rows'          => true,
    'ignore_sticky_posts'    => true,
    'update_post_term_cache' => false,
);

if ($ld_faculty_ids) {
    // event_faculty multiple:1 -> serialized array tarike save thay che (s:2:"12"),
    // etle '=' branch single-value mate ane LIKE branch multiple mate.
    $ld_mq = array('relation' => 'OR');
    foreach ($ld_faculty_ids as $fid) {
        $ld_mq[] = array('key' => 'event_faculty', 'value' => $fid, 'compare' => '=');
        $ld_mq[] = array('key' => 'event_faculty', 'value' => '"' . $fid . '"', 'compare' => 'LIKE');
    }
    $ld_args['meta_query'] = $ld_mq;
}

$ld_event_ids = get_posts($ld_args);

/* ---------- Build $ld_events ---------- */
$ld_events = array();

foreach ($ld_event_ids as $ev_id) {

    $post_tab = get_field('tab_title', $ev_id);
    if (!$post_tab) { $post_tab = get_the_title($ev_id); }

    $flat_slides = array();

    if (have_rows(PU_LD_FK_TABS, $ev_id)):
        while (have_rows(PU_LD_FK_TABS, $ev_id)): the_row();

            /* IMPORTANT: aa have_rows() pehla vanchvu — have_rows() nested loop
               active kari de che, pachhi get_sub_field() a row mathi nahi vanche. */
            $row_tab = get_sub_field(PU_LD_FK_TAB);

            if (have_rows(PU_LD_FK_SLIDES)):

                /* NESTED: aa row ek TAB che */
                $tab_title = $row_tab ? $row_tab : $post_tab;

                $slides = array();
                while (have_rows(PU_LD_FK_SLIDES)): the_row();
                    $slides[] = pu_ld_slide_row();
                endwhile;

                if (!empty($slides)):
                    $ld_events[] = array('tab' => $tab_title, 'slides' => $slides);
                endif;

            else:

                /* FLAT: aa row j ek slide che */
                $flat_slides[] = pu_ld_slide_row();

            endif;

        endwhile;
    endif;

    if (!empty($flat_slides)) {
        $ld_events[] = array('tab' => $post_tab, 'slides' => $flat_slides);
    }
}

$arrow_svg ='<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4.8 13.2H14.4L10.2 17.4L11.904 19.104L19.008 12L11.904 4.896L10.2 6.6L14.4 10.8H4.8V13.2ZM24 12C24 13.5759 23.6896 15.1363 23.0866 16.5922C22.4835 18.0481 21.5996 19.371 20.4853 20.4853C19.371 21.5996 18.0481 22.4835 16.5922 23.0866C15.1363 23.6896 13.5759 24 12 24C8.8174 24 5.76515 22.7357 3.51472 20.4853C1.26428 18.2348 0 15.1826 0 12C0 10.4241 0.310387 8.86371 0.913445 7.4078C1.5165 5.95189 2.40042 4.62902 3.51472 3.51472C5.76515 1.26428 8.8174 0 12 0C15.1826 0 18.2348 1.26428 20.4853 3.51472C22.7357 5.76516 24 8.8174 24 12Z" fill="currentColor"/></svg>';
?>
<?php if(!empty($ld_events)): ?>
<section class="leadership-section text-white" id="leadership">
    <div class="container px-4">
        <!-- Header Row -->
        <div class="row align-items-end mb-4 mb-lg-5">
            <div class="col-md-9 text-start">
                <?php if($ld_label): ?>
                <span class="d-block text-28 text-white font-700 mb-2"><?php echo esc_html($ld_label); ?></span>
                <?php endif; ?>
                <h2 class="text-58 font-700 m-0 text-white mb-3 leadership-heading heading-title">
                    <?php echo esc_html($ld_heading); ?> <br class="d-none d-md-block">
                    <span class="text-warning-yellow"><?php echo esc_html($ld_accent); ?></span>
                </h2>
                <?php if($ld_desc): ?>
                <p class="text-18 text-white mb-0 lh-base max-w-900">
                    <?php echo esc_html($ld_desc); ?>
                </p>
                <?php endif; ?>
                <!-- Slider Navigation (Mobile) -->
                <div class="leadership-arrows d-flex align-items-center gap-2 mt-3 d-md-none">
                    <button type="button" class="slider-arrow-btn leadership-prev-btn" aria-label="Previous slide">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none" aria-hidden="true">
                            <path d="M8.97958 24.6939H26.9388L19.0816 32.551L22.2694 35.7388L35.5592 22.449L22.2694 9.15919L19.0816 12.3469L26.9388 20.2041H8.97958V24.6939ZM44.8979 22.449C44.8979 25.397 44.3173 28.3162 43.1891 31.0398C42.061 33.7635 40.4074 36.2382 38.3228 38.3228C36.2382 40.4074 33.7635 42.061 31.0398 43.1891C28.3162 44.3173 25.397 44.898 22.449 44.898C16.4951 44.898 10.7851 42.5328 6.57514 38.3228C2.36514 34.1128 0 28.4028 0 22.449C0 19.5009 0.580643 16.5818 1.70881 13.8581C2.83698 11.1345 4.49056 8.65974 6.57514 6.57515C10.7851 2.36515 16.4951 0 22.449 0C28.4028 0 34.1128 2.36515 38.3228 6.57515C42.5328 10.7852 44.8979 16.4951 44.8979 22.449Z" fill="currentColor"/>
                        </svg>
                    </button>
                    <button type="button" class="slider-arrow-btn leadership-next-btn" aria-label="Next slide">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none" aria-hidden="true">
                            <path d="M8.97958 24.6939H26.9388L19.0816 32.551L22.2694 35.7388L35.5592 22.449L22.2694 9.15919L19.0816 12.3469L26.9388 20.2041H8.97958V24.6939ZM44.8979 22.449C44.8979 25.397 44.3173 28.3162 43.1891 31.0398C42.061 33.7635 40.4074 36.2382 38.3228 38.3228C36.2382 40.4074 33.7635 42.061 31.0398 43.1891C28.3162 44.3173 25.397 44.898 22.449 44.898C16.4951 44.898 10.7851 42.5328 6.57514 38.3228C2.36514 34.1128 0 28.4028 0 22.449C0 19.5009 0.580643 16.5818 1.70881 13.8581C2.83698 11.1345 4.49056 8.65974 6.57514 6.57515C10.7851 2.36515 16.4951 0 22.449 0C28.4028 0 34.1128 2.36515 38.3228 6.57515C42.5328 10.7852 44.8979 16.4951 44.8979 22.449Z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Slider Navigation (Desktop) -->
            <div class="col-md-3 text-end d-none d-md-block">
                <div class="leadership-arrows d-flex align-items-center gap-2 justify-content-end">
                    <button type="button" class="slider-arrow-btn leadership-prev-btn" aria-label="Previous slide">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none" aria-hidden="true">
                            <path d="M8.97958 24.6939H26.9388L19.0816 32.551L22.2694 35.7388L35.5592 22.449L22.2694 9.15919L19.0816 12.3469L26.9388 20.2041H8.97958V24.6939ZM44.8979 22.449C44.8979 25.397 44.3173 28.3162 43.1891 31.0398C42.061 33.7635 40.4074 36.2382 38.3228 38.3228C36.2382 40.4074 33.7635 42.061 31.0398 43.1891C28.3162 44.3173 25.397 44.898 22.449 44.898C16.4951 44.898 10.7851 42.5328 6.57514 38.3228C2.36514 34.1128 0 28.4028 0 22.449C0 19.5009 0.580643 16.5818 1.70881 13.8581C2.83698 11.1345 4.49056 8.65974 6.57514 6.57515C10.7851 2.36515 16.4951 0 22.449 0C28.4028 0 34.1128 2.36515 38.3228 6.57515C42.5328 10.7852 44.8979 16.4951 44.8979 22.449Z" fill="currentColor"/>
                        </svg>
                    </button>
                    <button type="button" class="slider-arrow-btn leadership-next-btn" aria-label="Next slide">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none" aria-hidden="true">
                            <path d="M8.97958 24.6939H26.9388L19.0816 32.551L22.2694 35.7388L35.5592 22.449L22.2694 9.15919L19.0816 12.3469L26.9388 20.2041H8.97958V24.6939ZM44.8979 22.449C44.8979 25.397 44.3173 28.3162 43.1891 31.0398C42.061 33.7635 40.4074 36.2382 38.3228 38.3228C36.2382 40.4074 33.7635 42.061 31.0398 43.1891C28.3162 44.3173 25.397 44.898 22.449 44.898C16.4951 44.898 10.7851 42.5328 6.57514 38.3228C2.36514 34.1128 0 28.4028 0 22.449C0 19.5009 0.580643 16.5818 1.70881 13.8581C2.83698 11.1345 4.49056 8.65974 6.57514 6.57515C10.7851 2.36515 16.4951 0 22.449 0C28.4028 0 34.1128 2.36515 38.3228 6.57515C42.5328 10.7852 44.8979 16.4951 44.8979 22.449Z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <?php if(!empty($ld_events)): ?>
        <!-- ================= Desktop: Tabs + per-tab Slider ================= -->
        <div class="row leadership-main-row d-none d-lg-flex">
            <div class="col-lg-3 col-md-4">
                <div class="leadership-tabs-container d-flex flex-column gap-3">
                    <?php foreach($ld_events as $i => $ev): ?>
                    <button type="button" class="btn text-start leadership-tab-btn <?php echo ($i==0)?'active':''; ?>"
                            data-slide-index="<?php echo esc_attr($i); ?>">
                        <?php echo esc_html($ev['tab']); ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-9 col-md-8">
                <div class="leadership-slider-container position-relative">
                    <?php foreach($ld_events as $i => $ev): ?>
                    <div class="leadership-event-panel<?php echo ($i==0)?' is-active':''; ?>"
                         data-event-index="<?php echo esc_attr($i); ?>">
                        <div class="leadership-slider">
                            <?php foreach($ev['slides'] as $sl):
                                $flower     = $sl['flower'];
                                $flower_url = !empty($flower['url']) ? $flower['url'] : $flower_default;
                                $flower_alt = !empty($flower['alt']) ? $flower['alt'] : '';
                            ?>
                            <div class="leadership-slide">
                                <div class="row g-3 align-items-stretch">
									<?php
									$s1_link = $sl['s1_link'];
									$s1_url  = is_array($s1_link) ? ($s1_link['url'] ?? '') : (string) $s1_link;
									$s1_tgt  = (is_array($s1_link) && !empty($s1_link['target'])) ? ' target="_blank" rel="noopener"' : '';
									?>
                                    <!-- Col 1: Speaker 1 + Stat Box -->
                                    <div class="col-lg-4">

                                        <div class="d-flex flex-column h-100 leadership-slide-wrapper">

                                            <div class="speaker-card border rounded-4 position-relative overflow-hidden <?php if($sl['stat_num'] || $sl['stat_label'] ): ?>flex-grow-1 speaker-card-top <?php else: ?>speaker-card-tall<?php endif; ?>">
                                                <?php if($sl['s1_type'] === 'video' && $sl['s1_yt']):
                                                    $poster = !empty($sl['s1_img']['url'])
                                                        ? $sl['s1_img']['url']
                                                        : 'https://img.youtube.com/vi/' . $sl['s1_yt'] . '/maxresdefault.jpg';
                                                ?>
                                                    <div class="speaker-video" data-yt="<?php echo esc_attr($sl['s1_yt']); ?>">
                                                        <img src="<?php echo esc_url($poster); ?>" alt="<?php echo esc_attr($sl['s1_name']); ?>" class="speaker-media" loading="lazy">
                                                        <button type="button" class="speaker-video-btn" aria-label="Play video">
                                                            <svg viewBox="0 0 24 24" class="ico-play" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
                                                            <svg viewBox="0 0 24 24" class="ico-stop" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" fill="none"/></svg>
                                                        </button>
                                                    </div>
                                                <?php elseif($sl['s1_img']): ?>
                                                    <img src="<?php echo esc_url($sl['s1_img']['url']); ?>" alt="<?php echo esc_attr($sl['s1_name']); ?>" class="speaker-media">
                                                <?php endif; ?>
												<div class="speaker-overlay"></div>
                                                <div class="speaker-info p-3 position-absolute bottom-0 start-0 w-100">
													<div class="d-flex speaker-extra-info justify-content-between">
														<div>
														<h4 class="text-warning-yellow mb-0 fs-5 font-700"><?php echo esc_html($sl['s1_name']); ?></h4>
                                                    <p class="text-white text-16 mb-0 opacity-75"><?php echo esc_html($sl['s1_role']); ?></p>
															<?php if($sl['s1_brand_logo']): ?>
													  <img src="<?php echo esc_url($sl['s1_brand_logo']['url']); ?>" alt="<?php echo esc_attr($sl['s1_brand_logo']['alt']); ?>" class="speaker-logo">
													<?php endif; ?>
														</div>


													<div>
														<?php if ($s1_url): ?>
														<a href="<?php echo esc_url($s1_url); ?>"<?php echo $s1_tgt; ?> class="talks-readmore-link">
															<?php echo $arrow_svg; ?>
														</a>
														<?php endif; ?>
														</div>


													</div>
                                                </div>

                                            </div>
											<?php if($sl['stat_num'] || $sl['stat_label'] ): ?>
                                            <div class="stat-box-violet rounded-4 p-3 mt-3 d-flex flex-column justify-content-center">
                                                <h3 class="display-6 font-700 m-0 text-white"><?php echo esc_html($sl['stat_num']); ?></h3>
                                                <p class="text-white-50 m-0 text-16 font-700 uppercase"><?php echo esc_html($sl['stat_label']); ?></p>

                                            </div>
											<?php endif; ?>
                                        </div>

                                    </div>
                                    <!-- Col 2: Speaker 2 -->
                                    <div class="col-lg-4">
										<?php
										$s2_link = $sl['s2_link'];
										$s2_url  = is_array($s2_link) ? ($s2_link['url'] ?? '') : (string) $s2_link;
										$s2_tgt  = (is_array($s2_link) && !empty($s2_link['target'])) ? ' target="_blank" rel="noopener"' : '';
										?>

                                        <div class="speaker-card border rounded-4 position-relative overflow-hidden speaker-card-tall">
                                            <?php if($sl['s2_type'] === 'video' && $sl['s2_yt']):
                                                $poster = !empty($sl['s2_img']['url'])
                                                    ? $sl['s2_img']['url']
                                                    : 'https://img.youtube.com/vi/' . $sl['s2_yt'] . '/maxresdefault.jpg';
                                            ?>
                                                <div class="speaker-video" data-yt="<?php echo esc_attr($sl['s2_yt']); ?>">
                                                    <img src="<?php echo esc_url($poster); ?>" alt="<?php echo esc_attr($sl['s2_name']); ?>" class="speaker-media" loading="lazy">
                                                    <button type="button" class="speaker-video-btn" aria-label="Play video">
                                                        <svg viewBox="0 0 24 24" class="ico-play" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
                                                        <svg viewBox="0 0 24 24" class="ico-stop" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" fill="none"/></svg>
                                                    </button>
                                                </div>
                                            <?php elseif($sl['s2_img']): ?>
                                                <img src="<?php echo esc_url($sl['s2_img']['url']); ?>" alt="<?php echo esc_attr($sl['s2_name']); ?>" class="speaker-media">
                                            <?php endif; ?>
                                            <div class="speaker-overlay"></div>
                                            <div class="speaker-info p-3 position-absolute bottom-0 start-0 w-100">

												<div class="d-flex speaker-extra-info justify-content-between">
													<div class="w-75">

														<h4 class="text-warning-yellow mb-0 fs-5 font-700"><?php echo esc_html($sl['s2_name']); ?></h4>
                                                <p class="text-white text-16 mb-0 opacity-75"><?php echo esc_html($sl['s2_role']); ?></p>


													<?php if($sl['s2_brand_logo']): ?>
													  <img src="<?php echo esc_url($sl['s2_brand_logo']['url']); ?>" alt="<?php echo esc_attr($sl['s2_brand_logo']['alt']); ?>" class="speaker-logo mt-3">
													<?php endif; ?>

													</div>

													<div>
														<?php if ($s2_url): ?>
													<a href="<?php echo esc_url($s2_url); ?>"<?php echo $s2_tgt; ?> class="talks-readmore-link">
														<?php echo $arrow_svg; ?>
													</a>
													<?php endif; ?>
													</div>

												</div>
                                            </div>
                                        </div>

                                    </div>
                                    <!-- Col 3: Info Card -->
                                    <div class="col-lg-4">

									<?php

									$c_link = $sl['card_link'];
									$c_url  = is_array($c_link) ? ( isset($c_link['url']) ? $c_link['url'] : '' ) : (string) $c_link;
									$c_tgt  = ( is_array($c_link) && !empty($c_link['target']) ) ? ' target="_blank" rel="noopener"' : '';
									$c_ttl  = ( is_array($c_link) && !empty($c_link['title']) ) ? $c_link['title'] : 'Read more';

									?>
									<?php if ( $sl['card_type'] === 'image' && !empty($sl['card_img']['url']) ) : ?>
										<div class="speaker-card border rounded-4 position-relative overflow-hidden speaker-card-tall">
                                                <img src="<?php echo esc_url($sl['card_img']['url']); ?>" alt="<?php echo esc_attr( $sl['card_img']['alt'] ?: $sl['card_title'] ); ?>" class="info-card-media">

                                            <div class="speaker-overlay"></div>
                                            <div class="speaker-info p-3 position-absolute bottom-0 start-0 w-100">
												<div class="d-flex speaker-extra-info  justify-content-between">
													<div>
														<?php if ($sl['card_title']) : ?>
														<h4 class="text-warning-yellow mb-0 fs-5 font-700"><?php echo esc_html($sl['card_title']); ?></h4>
														<?php endif; ?>
														<?php if ($sl['card_desc']) : ?>
														<p class="text-white text-16 mb-0 opacity-75 bg-red"><?php echo esc_html($sl['card_desc']); ?></p>
														<?php endif; ?>
															<?php if($sl['s3_brand_logo']): ?>
															  <img src="<?php echo esc_url($sl['s3_brand_logo']['url']); ?>" alt="<?php echo esc_attr($sl['s3_brand_logo']['alt']); ?>" class="speaker-logo">
															<?php endif; ?>
													</div>
													<?php if ($c_url): ?>
													<a href="<?php echo esc_url($c_url); ?>"<?php echo $c_tgt; ?> class="talks-readmore-link">
														<?php echo $arrow_svg; ?>
													</a>
													<?php endif; ?>
												</div>
                                            </div>
                                        </div>
									<?php else : ?>
										<div class="info-card rounded-4 p-4 d-flex flex-column justify-content-between <?php echo esc_attr($sl['card_class']); ?> h-100">
											<div>
												<div class="info-card-inner">
													<div class="mb-4">
														<img src="<?php echo esc_url($flower_url); ?>"
															 alt="<?php echo esc_attr($flower_alt); ?>"
															 class="leadership-flower-icon<?php echo $sl['light_card'] ? '' : ' flower-icon-invert'; ?>"
															 loading="lazy">
													</div>
													<h3 class="font-700 mb-3 lab-card-title"><?php echo esc_html($sl['card_title']); ?></h3>
													<p class="text-16 mb-0 lh-base lab-card-desc <?php echo $sl['light_card'] ? 'opacity-90' : 'text-white-50'; ?>">
														<?php echo esc_html( $sl['card_desc'] ); ?>
													</p>
												</div>
											</div>
											<?php if ($c_url) : ?>
												<div class="talks-readmore">
													<a href="<?php echo esc_url($c_url); ?>"<?php echo $c_tgt; ?>
													   class="talks-readmore-link <?php echo $sl['light_card'] ? 'text-navy' : 'text-warning-yellow'; ?>"
													   aria-label="<?php echo esc_attr($c_ttl); ?>">
														<?php echo $arrow_svg; ?>
													</a>
												</div>
											<?php endif; ?>
										</div>
									<?php endif; ?>
								</div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <!-- ================= Mobile: Accordion + per-event Slider ================= -->
        <div class="d-block d-lg-none leadership-mobile-accordion">
		<?php foreach($ld_events as $i => $ev):
			$acc_id = 'acc-' . ($i + 1) . '-' . sanitize_title($ev['tab']);
		?>
		<div class="mobile-accordion-item mb-3">
			<button type="button" class="btn leadership-tab-btn mobile-accordion-btn <?php echo ($i==0)?'active ':''; ?>w-100 text-center"
					data-target="#<?php echo esc_attr($acc_id); ?>">
				<?php echo esc_html($ev['tab']); ?>
			</button>
			<div class="mobile-accordion-content mt-3<?php echo ($i==0)?'':' d-none'; ?>" id="<?php echo esc_attr($acc_id); ?>">
				<div class="leadership-mobile-slider">
					<?php foreach($ev['slides'] as $sl):
						$flower     = $sl['flower'];
						$flower_url = !empty($flower['url']) ? $flower['url'] : $flower_default;
						$flower_alt = !empty($flower['alt']) ? $flower['alt'] : '';
						/* card link */
						$c_link = $sl['card_link'];
						$c_url  = is_array($c_link) ? ( isset($c_link['url']) ? $c_link['url'] : '' ) : (string) $c_link;
						$c_tgt  = ( is_array($c_link) && !empty($c_link['target']) ) ? ' target="_blank" rel="noopener"' : '';
						$c_ttl  = ( is_array($c_link) && !empty($c_link['title']) ) ? $c_link['title'] : 'Read more';
					?>
					<div class="leadership-mobile-slide">
						<div class="row g-2">
							<!-- Speaker 1 -->
							<div class="col-6 <?php if($sl['stat_num'] || $sl['stat_label']): ?>d-flex flex-column gap-2<?php endif;?>">
								<?php
								$s1_link = $sl['s1_link'];
								$s1_url  = is_array($s1_link) ? ($s1_link['url'] ?? '') : (string) $s1_link;
								$s1_tgt  = (is_array($s1_link) && !empty($s1_link['target'])) ? ' target="_blank" rel="noopener"' : '';
								?>
								<div class="speaker-card border rounded-4 position-relative overflow-hidden <?php if($sl['stat_num'] || $sl['stat_label']): ?>card-170<?php endif;?>">
									<?php if($sl['s1_type'] === 'video' && $sl['s1_yt']):
										$poster = !empty($sl['s1_img']['url'])
											? $sl['s1_img']['url']
											: 'https://img.youtube.com/vi/' . $sl['s1_yt'] . '/maxresdefault.jpg';
									?>
										<div class="speaker-video" data-yt="<?php echo esc_attr($sl['s1_yt']); ?>">
											<img src="<?php echo esc_url($poster); ?>" alt="<?php echo esc_attr($sl['s1_name']); ?>" class="speaker-media" loading="lazy">
											<button type="button" class="speaker-video-btn" aria-label="Play video">
												<svg viewBox="0 0 24 24" class="ico-play" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
												<svg viewBox="0 0 24 24" class="ico-stop" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" fill="none"/></svg>
											</button>
										</div>
									<?php elseif($sl['s1_img']): ?>
										<img src="<?php echo esc_url($sl['s1_img']['url']); ?>" alt="<?php echo esc_attr($sl['s1_name']); ?>" class="speaker-media">
									<?php endif; ?>
									<div class="speaker-overlay"></div>
									<div class="speaker-info position-absolute bottom-0 start-0 w-100">

										<div class="d-flex speaker-extra-info  justify-content-between">
											<div class="speker-bio-content">
												<h4 class="text-warning-yellow mb-0 text-15 font-700"><?php echo esc_html($sl['s1_name']); ?></h4>
												<p class="text-white text-11 mb-0 opacity-85"><?php echo esc_html($sl['s1_role']); ?></p>
															<?php if($sl['s1_brand_logo']): ?>
															  <img src="<?php echo esc_url($sl['s1_brand_logo']['url']); ?>" alt="<?php echo esc_attr($sl['s1_brand_logo']['alt']); ?>" class="speaker-logo">
															<?php endif; ?>
											</div>
													<?php if ($s1_url): ?>
													<a href="<?php echo esc_url($s1_url); ?>"<?php echo $s1_tgt; ?> class="talks-readmore-link">
														<?php echo $arrow_svg; ?>
													</a>
													<?php endif; ?>
												</div>
									</div>
								</div>

								<?php if($sl['stat_num'] || $sl['stat_label']): ?>
								<div class="stat-box-violet stat-box-mobile rounded-4 p-3 d-flex flex-column justify-content-center">
									<h3 class="font-700 m-0 text-white mobile-stat-num"><?php echo esc_html($sl['stat_num']); ?></h3>
									<p class="text-white-50 m-0 font-700 uppercase mobile-stat-lbl"><?php echo esc_html($sl['stat_label']); ?></p>
								</div>
								<?php endif; ?>
							</div>
							<!-- Speaker 2 -->
							<div class="col-6">
								<?php
								$s2_link = $sl['s2_link'];
								$s2_url  = is_array($s2_link) ? ($s2_link['url'] ?? '') : (string) $s2_link;
								$s2_tgt  = (is_array($s2_link) && !empty($s2_link['target'])) ? ' target="_blank" rel="noopener"' : '';
								?>

								<div class="speaker-card border rounded-4 position-relative overflow-hidden h-220">
									<?php if($sl['s2_type'] === 'video' && $sl['s2_yt']):
										$poster = !empty($sl['s2_img']['url'])
											? $sl['s2_img']['url']
											: 'https://img.youtube.com/vi/' . $sl['s2_yt'] . '/maxresdefault.jpg';
									?>
										<div class="speaker-video" data-yt="<?php echo esc_attr($sl['s2_yt']); ?>">
											<img src="<?php echo esc_url($poster); ?>" alt="<?php echo esc_attr($sl['s2_name']); ?>" class="speaker-media" loading="lazy">
											<button type="button" class="speaker-video-btn" aria-label="Play video">
												<svg viewBox="0 0 24 24" class="ico-play" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
												<svg viewBox="0 0 24 24" class="ico-stop" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" fill="none"/></svg>
											</button>
										</div>
									<?php elseif($sl['s2_img']): ?>
										<img src="<?php echo esc_url($sl['s2_img']['url']); ?>" alt="<?php echo esc_attr($sl['s2_name']); ?>" class="speaker-media">
									<?php endif; ?>
									<div class="speaker-overlay"></div>
									<div class="speaker-info position-absolute bottom-0 start-0 w-100">

										<div class="d-flex speaker-extra-info  justify-content-between">
											<div class="speker-bio-content">
												<h4 class="text-warning-yellow mb-0 text-15 font-700"><?php echo esc_html($sl['s2_name']); ?></h4>
												<p class="text-white text-11 mb-0 opacity-85"><?php echo esc_html($sl['s2_role']); ?></p>
															<?php if($sl['s2_brand_logo']): ?>
															  <img src="<?php echo esc_url($sl['s2_brand_logo']['url']); ?>" alt="<?php echo esc_attr($sl['s2_brand_logo']['alt']); ?>" class="speaker-logo">
															<?php endif; ?>
											</div>
													<?php if ($s2_url): ?>
													<a href="<?php echo esc_url($s2_url); ?>"<?php echo $s2_tgt; ?> class="talks-readmore-link">
														<?php echo $arrow_svg; ?>
													</a>
													<?php endif; ?>
												</div>
									</div>

								</div>


							</div>


							<!-- Info card / Image card — full width -->
							<div class="col-12">
								<?php if ( $sl['card_type'] === 'image' && !empty($sl['card_img']['url']) ) : ?>
									<div class="speaker-card border rounded-4 position-relative overflow-hidden mobile-image-card">
										<img src="<?php echo esc_url($sl['card_img']['url']); ?>"
											 alt="<?php echo esc_attr( $sl['card_img']['alt'] ?: $sl['card_title'] ); ?>"
											 class="info-card-media">
										<div class="speaker-overlay"></div>

										<div class="speaker-info position-absolute bottom-0 start-0 w-100">

											<div class="d-flex speaker-extra-info  justify-content-between">
												<div class="speker-bio-content">
													<?php if ($sl['card_title']) : ?>
														<h4 class="text-warning-yellow mb-0 text-15 font-700"><?php echo esc_html($sl['card_title']); ?></h4>
													<?php endif; ?>
													<?php if ($sl['card_desc']) : ?>
														<p class="text-white text-11 mb-0 opacity-85"><?php echo esc_html($sl['card_desc']); ?></p>
													<?php endif; ?>
													<?php if($sl['s3_brand_logo']): ?>
														<img src="<?php echo esc_url($sl['s3_brand_logo']['url']); ?>" alt="<?php echo esc_attr($sl['s3_brand_logo']['alt']); ?>" class="speaker-logo">
													<?php endif; ?>
												</div>
												<?php if ($c_url): ?>
													<a href="<?php echo esc_url($c_url); ?>"<?php echo $c_tgt; ?> class="talks-readmore-link">
														<?php echo $arrow_svg; ?>
													</a>
												<?php endif; ?>
											</div>
										</div>
									</div>
								<?php else : ?>
									<div class="info-card info-card-mobile rounded-4 p-4 d-flex flex-column justify-content-between <?php echo esc_attr($sl['card_class']); ?>">
										<div class="info-card-inner">
											<div class="mb-3">
												<img src="<?php echo esc_url($flower_url); ?>"
													 alt="<?php echo esc_attr($flower_alt); ?>"
													 class="leadership-flower-icon<?php echo $sl['light_card'] ? '' : ' flower-icon-invert'; ?>"
													 loading="lazy">
											</div>
											<h3 class="font-700 mb-2 lab-card-title"><?php echo esc_html($sl['card_title']); ?></h3>
											<p class="text-16 mb-0 lh-base lab-card-desc <?php echo $sl['light_card'] ? 'opacity-90' : 'text-white-50'; ?>">
												<?php echo esc_html( $sl['card_desc'] ); ?>
											</p>
										</div>
										<?php if ($c_url) : ?>
											<div class="talks-readmore mt-3">
												<a href="<?php echo esc_url($c_url); ?>"<?php echo $c_tgt; ?>
												   class="talks-readmore-link <?php echo $sl['light_card'] ? 'text-navy' : 'text-warning-yellow'; ?>"
												   aria-label="<?php echo esc_attr($c_ttl); ?>">
													<?php echo $arrow_svg; ?>
												</a>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>