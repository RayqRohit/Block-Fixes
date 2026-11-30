<?php
    $eyebrow     = get_sub_field('eyebrow');
    $heading     = get_sub_field('heading');
    $description = get_sub_field('description');
    $photos      = get_sub_field('photos');
    $flagship_events = get_sub_field('flagship_events');
?>
<!-- ==================== LIFE AT PU ==================== -->
<section class="life">
    <!-- Concentric Orbital Glow Rings -->
    <div class="life-bg-rings" aria-hidden="true">
        <div class="life-ring life-ring-1"></div>
        <div class="life-ring life-ring-2"></div>
        <div class="life-ring life-ring-3"></div>
        <div class="life-ring life-ring-4"></div>
    </div>

    <div class="container">
        <div class="life-head">
            <?php if ($eyebrow) : ?>
                <span class="life-eyebrow mb-2 mb-lg-3 text-28 text-white font-700 d-block font-figtree text-center"><?php echo esc_html($eyebrow); ?></span>
            <?php endif; ?>
            <?php if ($heading) : ?>
                <h2 class="life-h mb-3 mb-lg-4 text-warning heading-title font-700 text-36 text-lg-58 text-center"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if ($description) : ?>
                <p class="life-p mb-3 mb-lg-0 text-white text-16 text-lg-18 font-400 text-center"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($photos)) : ?>
        <!-- 3D Full-Width Arc Slider -->
        <div class="life-3d-stage" id="life3dStage">
            <div class="life-3d-viewport">
                <div class="life-3d-track" id="life3dTrack">
                    <?php foreach ($photos as $i => $item) :
                        $img = $item['image'] ?? '';
                        if (!$img) continue;
                    ?>
                        <div class="life-3d-card" data-index="<?php echo esc_attr($i); ?>">
                            <div class="life-3d-card-inner">
                                <img
                                    src="<?php echo esc_url($img['url']); ?>"
                                    alt="<?php echo esc_attr($img['alt'] ?? ''); ?>"
                                    loading="eager"
                                >
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Bottom interactive progress control -->
<!--             <div class="life-slider-control">
                <div class="life-slider-progress" id="lifeProgressWrap">
                    <div class="life-slider-thumb" id="lifeProgressThumb"></div>
                </div>
                <div class="life-slider-arrows">
                    <button type="button" class="life-slider-btn life-prev" id="lifeBtnPrev" aria-label="Previous Slide"></button>
                    <button type="button" class="life-slider-btn life-next" id="lifeBtnNext" aria-label="Next Slide"></button>
                </div>
            </div> -->
        </div>
    <?php endif; ?>

    <div class="container-xxl">
        <?php if (!empty($flagship_events)) : ?>
            <div class="life-flagship-row" id="lifeFlagship">
                <?php foreach ($flagship_events as $event) :
                    $tag      = $event['tag'] ?? '';
                    $title    = $event['title'] ?? '';
                    $meta     = $event['meta'] ?? '';
                    $desc     = $event['description'] ?? '';
                    $cta_button = $event['cta_button'] ?? '';
                    $photo    = $event['photo'] ?? '';
                ?>
                    <div class="life-flagship-slide">
                        <div class="life-flagship">
                            <div class="row g-0">
                                <div class="col-md-6">
                                    <div class="lf-text">
                                        <?php if ($tag) : ?>
                                            <span class="lf-tag"><?php echo esc_html($tag); ?></span>
                                        <?php endif; ?>
                                        <?php if ($title) : ?>
                                            <h3><?php echo esc_html($title); ?></h3>
                                        <?php endif; ?>
                                        <?php if ($meta) : ?>
                                            <p class="lf-meta"><?php echo esc_html($meta); ?></p>
                                        <?php endif; ?>
                                        <?php if ($desc) : ?>
                                            <p class="lf-desc"><?php echo esc_html($desc); ?></p>
                                        <?php endif; ?>
                                         <?php if ($cta_button) : ?>
                                            <a href="<?php echo esc_url($cta_button['url'] ?? '#'); ?>" class="btn btn-pu btn-life-at-pu">
                                                <?php echo esc_html($cta_button['title']); ?> &rarr;
                                            </a>
                                        <?php endif; ?>
                                        
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <?php if ($photo) : ?>
                                        <div class="lf-photo">
                                            <img
                                                src="<?php echo esc_url($photo['url']); ?>"
                                                alt="<?php echo esc_attr($photo['alt'] ?? ''); ?>"
                                            >
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="life-bar">
                <span class="life-bar-track"><span class="life-bar-fill"></span></span>
                <div class="life-bar-arrows">
                    <button type="button" class="life-prev" aria-label="Previous">
						<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"></path></svg>
					</button>
                    <button type="button" class="life-next" aria-label="Next"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>