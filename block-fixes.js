/**
 * Parul University CIRR - Pathway & Exchange Hero Section
 * Smooth anchor scrolling only (No hover/motion animations)
 * Prefix: pu-cirr-
 */

document.addEventListener('DOMContentLoaded', () => {
    const heroSection = document.getElementById('pu-cirr-hero');

    if (!heroSection) return;

    // Smooth scroll for anchor buttons
    const heroButtons = heroSection.querySelectorAll('a.pu-cirr-btn[href^="#"]');

    heroButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const targetId = btn.getAttribute('href');

            if (targetId && targetId !== '#') {
                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    e.preventDefault();

                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
});


$(document).ready(function () {

    // =========================================================
    // Reusable function to initialize slick slider with
    // progress bar and custom navigation
    // =========================================================
    function setupSlickWithProgress(
        $slider,
        $progressBar,
        $prev,
        $next,
        slickConfig,
        sliderType
    ) {

        if (!$slider.length) return;

        // ===== Multiple blocks on same page: init each one separately =====
        // Controls (prev/next/progress) are searched only inside that
        // slider's own wrapper, so blocks don't hijack each other.
        if ($slider.length > 1) {
            $slider.each(function () {
                var $one = $(this);
                var $scope = $one.closest('.staff-mobility-faculty-slider-wrapper, [class*="-slider-wrapper"]');
                if (!$scope.length || !$scope.find($prev).length) {
                    $scope = $one.parent();
                }
                if (!$scope.find($prev).length) {
                    $scope = $one.closest('section, .container');
                }

                var $scopedProgress = $scope.find($progressBar);
                var $scopedPrev     = $scope.find($prev);
                var $scopedNext     = $scope.find($next);

                setupSlickWithProgress(
                    $one,
                    $scopedProgress.length ? $scopedProgress : $progressBar,
                    $scopedPrev.length     ? $scopedPrev     : $prev,
                    $scopedNext.length     ? $scopedNext     : $next,
                    $.extend(true, {}, slickConfig), // deep copy per slider
                    sliderType
                );
            });
            return;
        }

        // Prevent double initialization
        if ($slider.hasClass('slick-initialized')) return;


        // =====================================================
        // Special check for Inbound Slider
        // Display as grid if 3 or fewer cards
        // =====================================================
        if (sliderType === 'inbound') {

            var slideCount = $slider
                .children('.student-mobility-slide')
                .length;

            if (slideCount <= 3) {

                $slider
                    .addClass('row g-4')
                    .removeClass('student-mobility-inbound-slider');

                $slider
                    .find('.student-mobility-slide')
                    .addClass('col-lg-4 col-md-6')
                    .removeClass('px-2 student-mobility-slide');

                $slider
                    .siblings('.student-mobility-slider-controls')
                    .removeClass('d-flex')
                    .addClass('d-none');

                return;
            }
        }


        // =====================================================
        // Special check for Students Grid Slider
        // Display as static grid if 8 or fewer cards
        // =====================================================
        if (sliderType === 'students' || sliderType === 'abroad') {

            var slideClass =
                sliderType === 'students'
                    ? '.student-mobility-students-slide'
                    : '.student-mobility-abroad-slide';

            var sliderClass =
                sliderType === 'students'
                    ? 'student-mobility-students-slider'
                    : 'student-mobility-abroad-slider';

            var studentSlideCount = $slider
                .children(slideClass)
                .length;

            if (studentSlideCount <= 8 && window.innerWidth >= 992) {

                $slider
                    .addClass('row g-4')
                    .removeClass(sliderClass);

                $slider
                    .find(slideClass)
                    .addClass('col-lg-4 col-md-6 col-sm-6')
                    .removeClass(
                        'px-2 mb-4 ' + slideClass.substring(1)
                    );

                $slider
                    .siblings('.student-mobility-slider-controls')
                    .removeClass('d-flex')
                    .addClass('d-none');

                return;
            }
        }


        // =====================================================
        // Special check for Outbound Slider
        // Display as grid if 3 or fewer cards
        // =====================================================
        if (sliderType === 'outbound') {

            var outboundSlideCount = $slider
                .children('.student-mobility-outbound-slide')
                .length;

            if (outboundSlideCount <= 3 && window.innerWidth >= 992) {

                $slider
                    .addClass('row g-4')
                    .removeClass('student-mobility-outbound-slider');

                $slider
                    .find('.student-mobility-outbound-slide')
                    .addClass('col-lg-4 col-md-6')
                    .removeClass(
                        'px-2 mb-4 student-mobility-outbound-slide'
                    );

                $slider
                    .siblings('.student-mobility-slider-controls')
                    .removeClass('d-flex')
                    .addClass('d-none');

                return;
            }
        }


        // =====================================================
        // Special check for Value Slider
        // Display as grid if 4 or fewer cards
        // =====================================================
        if (
            sliderType === 'value' ||
            sliderType === 'research-partners' ||
            sliderType === 'pathway-value'
        ) {

            var slideClass =
                sliderType === 'value'
                    ? '.student-mobility-value-slide'
                    : (
                        sliderType === 'pathway-value'
                            ? '.pathway-exchange-value-slide'
                            : '.research-mobility-partner-slide'
                    );

            var sliderClass =
                sliderType === 'value'
                    ? 'student-mobility-value-slider'
                    : (
                        sliderType === 'pathway-value'
                            ? 'pathway-exchange-value-slider'
                            : 'research-mobility-partners-slider'
                    );

            var valueSlideCount = $slider
                .children(slideClass)
                .length;

            if (valueSlideCount <= 4 && window.innerWidth >= 992) {

                $slider
                    .addClass('row g-4')
                    .removeClass(sliderClass);

                $slider
                    .find(slideClass)
                    .addClass('col-lg-3 col-md-6')
                    .removeClass(
                        'px-2 mb-4 ' + slideClass.substring(1)
                    );

                $slider
                    .siblings(
                        '.student-mobility-slider-controls, ' +
                        '.research-mobility-slider-controls, ' +
                        '.pathway-exchange-value-slider-controls'
                    )
                    .removeClass('d-flex')
                    .addClass('d-none');

                return;
            }
        }


        // =====================================================
        // Special check for Other Projects Slider
        // Display as grid if 3 or fewer cards
        // =====================================================
        if (sliderType === 'other-projects') {

            var otherSlideCount = $slider
                .children('.research-mobility-other-slide')
                .length;

            if (otherSlideCount <= 3 && window.innerWidth >= 992) {

                $slider
                    .addClass('row g-4')
                    .removeClass(
                        'research-mobility-other-slider mx-n2'
                    );

                $slider
                    .find('.research-mobility-other-slide')
                    .addClass('col-lg-4 col-md-6')
                    .removeClass(
                        'px-2 mb-4 research-mobility-other-slide'
                    );

                $slider
                    .siblings('.research-mobility-other-controls')
                    .removeClass('d-flex')
                    .addClass('d-none');

                return;
            }
        }


        // =====================================================
        // Special check for Staff Mobility Slider
        // Display as grid if 3 or fewer cards
        // =====================================================
        if (sliderType === 'staff-mobility') {

            var staffSlideCount = $slider
                .children('.staff-mobility-slide')
                .length;

            if (staffSlideCount <= 3 && window.innerWidth >= 992) {

                $slider
                    .addClass('row g-4')
                    .removeClass(
                        'staff-mobility-slider mx-n2'
                    );

                $slider
                    .find('.staff-mobility-slide')
                    .addClass('col-lg-4 col-md-6')
                    .removeClass(
                        'px-2 mb-4 staff-mobility-slide'
                    );

                $slider
                    .siblings('.staff-mobility-controls')
                    .removeClass('d-flex')
                    .addClass('d-none');

                return;
            }
        }


        // =====================================================
        // Special check for Gateway Slider
        // Display as grid if 3 or fewer cards
        // =====================================================
        if (sliderType === 'gateway') {

            var gatewaySlideCount = $slider
                .children()
                .length;

            if (gatewaySlideCount <= 3 && window.innerWidth >= 992) {

                $slider
                    .addClass('row g-4')
                    .removeClass(
                        'pathway-exchange-gateway-slider mx-n3'
                    );

                $slider
                    .children()
                    .addClass('col-lg-4 col-md-6')
                    .removeClass('px-3 pb-2');

                $slider
                    .siblings('.pathway-exchange-gateway-controls')
                    .removeClass('d-flex')
                    .addClass('d-none');

                return;
            }
        }


        // =====================================================
        // Special check for Outbound Faculty / Team Grid
        // Display as grid if 8 or fewer cards
        // =====================================================
        if (sliderType === 'outbound-faculty') {

            var teamSlideCount = $slider
                .children()
                .length;

            if (teamSlideCount <= 8 && window.innerWidth >= 992) {

                if (
                    $slider.hasClass(
                        'staff-mobility-faculty-slider'
                    )
                ) {

                    $slider
                        .addClass('row g-4')
                        .removeClass(
                            'staff-mobility-faculty-slider'
                        );

                    $slider
                        .siblings(
                            '.staff-mobility-faculty-controls'
                        )
                        .removeClass('d-flex')
                        .addClass('d-none');

                } else if (
                    $slider.hasClass(
                        'international-relations-team-slider'
                    )
                ) {

                    $slider
                        .addClass('row g-4')
                        .removeClass(
                            'international-relations-team-slider'
                        );

                    $slider
                        .siblings(
                            '.international-relations-team-controls'
                        )
                        .removeClass('d-flex')
                        .addClass('d-none');
                }

                $slider
                    .children()
                    .addClass(
                        'col-xl-3 col-lg-4 col-md-6'
                    )
                    .removeClass('px-2 mb-4');

                return;
            }
        }


        // =====================================================
        // Progress Bar Function
        // =====================================================
        function updateProgress(slick, currentSlide) {

            var progress = 0;


            // Helper to get current responsive setting
            function getSetting(key, defaultValue) {

                var value = slick.options
                    ? slick.options[key]
                    : defaultValue;

                if (slick.activeBreakpoint) {

                    var responsiveSettings =
                        slick.options.responsive.find(
                            function (r) {
                                return r.breakpoint ===
                                    slick.activeBreakpoint;
                            }
                        );

                    if (
                        responsiveSettings &&
                        responsiveSettings.settings[key] !== undefined
                    ) {

                        value =
                            responsiveSettings.settings[key];
                    }
                }

                return value;
            }


            // Standard sliders
            if (
                sliderType === 'inbound' ||
                sliderType === 'outbound' ||
                sliderType === 'value' ||
                sliderType === 'research-partners' ||
                sliderType === 'other-projects' ||
                sliderType === 'staff-mobility' ||
                sliderType === 'gateway' ||
                sliderType === 'pathway-value'
            ) {

                var slidesToShow = getSetting(
                    'slidesToShow',
                    (
                        sliderType === 'value' ||
                        sliderType === 'research-partners' ||
                        sliderType === 'pathway-value'
                    )
                        ? 4
                        : 3
                );

                var totalSteps = Math.max(
                    slick.slideCount -
                    slidesToShow +
                    1,
                    1
                );

                progress =
                    ((currentSlide + 1) /
                        totalSteps) *
                    100;

            } else if (
                sliderType === 'students' ||
                sliderType === 'abroad' ||
                sliderType === 'outbound-faculty'
            ) {

                var totalSteps = Math.ceil(
                    slick.slideCount /
                    getSetting('slidesToShow', 3)
                );

                progress =
                    ((Math.floor(
                        currentSlide /
                        getSetting('slidesToShow', 3)
                    ) + 1) /
                        totalSteps) *
                    100;
            }

            progress = Math.min(
                Math.max(progress, 0),
                100
            );

            $progressBar.css(
                'width',
                progress + '%'
            );
        }


        // =====================================================
        // Slick Events
        // =====================================================
        $slider.on(
            'init',
            function (event, slick) {
                updateProgress(slick, 0);
            }
        );

        $slider.on(
            'beforeChange',
            function (
                event,
                slick,
                currentSlide,
                nextSlide
            ) {
                updateProgress(
                    slick,
                    nextSlide
                );
            }
        );


        // =====================================================
        // Attach custom controls
        // =====================================================
        slickConfig.prevArrow = $prev;
        slickConfig.nextArrow = $next;


        // =====================================================
        // Initialize Slick
        // =====================================================
        $slider.slick(slickConfig);
    }


    // =========================================================
    // 1. Inbound Student Mobility Slider
    // =========================================================
    setupSlickWithProgress(
        $('.student-mobility-inbound-slider'),
        $('.student-mobility-progress-bar'),
        $('.student-mobility-prev'),
        $('.student-mobility-next'),
        {
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        },
        'inbound'
    );


    // =========================================================
    // 2. International Students Grid Slider
    // =========================================================
    setupSlickWithProgress(
        $('.student-mobility-students-slider'),
        $('.student-mobility-students-progress-bar'),
        $('.student-mobility-students-prev'),
        $('.student-mobility-students-next'),
        {
            rows: 2,
            slidesToShow: 3,
            slidesToScroll: 3,
            infinite: false,
            arrows: true,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        rows: 2,
                        slidesToShow: 2,
                        slidesToScroll: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        rows: 1,
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        },
        'students'
    );


    // =========================================================
    // 3. Outbound Track Record Slider
    // =========================================================
    setupSlickWithProgress(
        $('.student-mobility-outbound-slider'),
        $('.student-mobility-outbound-progress-bar'),
        $('.student-mobility-outbound-prev'),
        $('.student-mobility-outbound-next'),
        {
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        },
        'outbound'
    );


    // =========================================================
    // 4. Abroad Students Grid Slider
    // =========================================================
    setupSlickWithProgress(
        $('.student-mobility-abroad-slider'),
        $('.student-mobility-abroad-progress-bar'),
        $('.student-mobility-abroad-prev'),
        $('.student-mobility-abroad-next'),
        {
            rows: 2,
            slidesToShow: 3,
            slidesToScroll: 3,
            infinite: false,
            arrows: true,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        rows: 2,
                        slidesToShow: 2,
                        slidesToScroll: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        rows: 2,
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        },
        'abroad'
    );


    // =========================================================
    // 5. Value of Mobility Slider
    // =========================================================
    setupSlickWithProgress(
        $('.student-mobility-value-slider'),
        $('.student-mobility-value-progress-bar'),
        $('.student-mobility-value-prev'),
        $('.student-mobility-value-next'),
        {
            slidesToShow: 4,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        },
        'value'
    );


    // =========================================================
    // 5b. Pathway Exchange Value of Mobility Slider
    // =========================================================
    setupSlickWithProgress(
        $('.pathway-exchange-value-slider'),
        $('.pathway-exchange-value-progress-bar'),
        $('.pathway-exchange-value-prev'),
        $('.pathway-exchange-value-next'),
        {
            slidesToShow: 4,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        },
        'pathway-value'
    );


    // =========================================================
    // 6. Research Mobility Partners Slider
    // =========================================================
    setupSlickWithProgress(
        $('.research-mobility-partners-slider'),
        $('.research-mobility-partners-progress-bar'),
        $('.research-mobility-partners-prev'),
        $('.research-mobility-partners-next'),
        {
            slidesToShow: 4,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        },
        'research-partners'
    );


    // =========================================================
    // 7. Research Mobility Other Projects Slider
    // =========================================================
    setupSlickWithProgress(
        $('.research-mobility-other-slider'),
        $('.research-mobility-other-progress-bar'),
        $('.research-mobility-other-prev'),
        $('.research-mobility-other-next'),
        {
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            dots: false,

            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        },
        'other-projects'
    );


    // =========================================================
    // 8. Staff Mobility Slider
    // =========================================================
    setupSlickWithProgress(
        $('.staff-mobility-slider'),
        $('.staff-mobility-progress-bar'),
        $('.staff-mobility-prev'),
        $('.staff-mobility-next'),
        {
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        },
        'staff-mobility'
    );


    // =========================================================
    // 9. Outbound Faculty Slider
    // =========================================================
    setupSlickWithProgress(
        $('.staff-mobility-faculty-slider'),
        $('.staff-mobility-faculty-progress-bar'),
        $('.staff-mobility-faculty-prev'),
        $('.staff-mobility-faculty-next'),
        {
            rows: 2,
            slidesToShow: 3,
            slidesToScroll: 3,
            infinite: false,
            arrows: true,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        rows: 2,
                        slidesToShow: 2,
                        slidesToScroll: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        rows: 1,
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        },
        'outbound-faculty'
    );


    // =========================================================
    // 10. Student Voices Slider
    // =========================================================
    $('.international-relations-voices-slider, .pu-cirr-voices-slider')
        .each(function () {

            var $slider = $(this);

            // Prevent double initialization
            if ($slider.hasClass('slick-initialized')) {
                return;
            }

            var slideCount = $slider.children().length;

            $slider.slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                infinite: slideCount > 3,
                arrows: false,

                // Show dots on desktop only if more than 3 cards
                dots: slideCount > 3,

                autoplay: false,

                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                            dots: true
                        }
                    }
                ]
            });
        });


    // =========================================================
    // 11. Our Team Slider
    // =========================================================
    setupSlickWithProgress(
        $('.international-relations-team-slider'),
        $('.international-relations-team-progress-bar'),
        $('.international-relations-team-prev'),
        $('.international-relations-team-next'),
        {
            rows: 2,
            slidesToShow: 3,
            slidesToScroll: 3,
            infinite: false,
            arrows: true,
            dots: false,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        rows: 2,
                        slidesToShow: 2,
                        slidesToScroll: 2,
                        dots: false
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        rows: 1,
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: false
                    }
                }
            ]
        },
        'outbound-faculty'
    );


    // =========================================================
    // 12. Student Success Stories (Video) Slider
    // =========================================================

    var $videoSlider = $('.international-relations-video-slider');

    if ($videoSlider.length) {

        $videoSlider.slick({
            centerMode: true,
            centerPadding: '17%',
            slidesToShow: 1,
            infinite: true,
            arrows: false,
            dots: true,
            swipe: true,
            draggable: true,
            touchMove: true,
            swipeToSlide: true,
            touchThreshold: 10,

            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        centerPadding: '10%'
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        centerMode: false,
                        centerPadding: '0',
                        swipe: true,
                        draggable: true,
                        touchMove: true,
                        swipeToSlide: true
                    }
                }
            ]
        });


        // =====================================================
        // Function to pause all YouTube videos
        // =====================================================

        function pauseAllVideos() {

            $videoSlider.find('iframe').each(function () {

                try {

                    this.contentWindow.postMessage(
                        JSON.stringify({
                            event: 'command',
                            func: 'pauseVideo',
                            args: []
                        }),
                        '*'
                    );

                } catch (e) { }

            });
        }


        // =====================================================
        // Pause video on slide change
        // =====================================================

        $videoSlider.on(
            'beforeChange',
            function (event, slick, currentSlide, nextSlide) {

                pauseAllVideos();

            }
        );


        // =====================================================
        // Mobile YouTube / Swipe Handling
        // =====================================================

        if (window.matchMedia('(max-width: 767.98px)').matches) {

            $videoSlider
                .find('.international-relations-video-card')
                .each(function () {

                    var $card = $(this);

                    // Don't add layer twice
                    if ($card.find('.international-relations-video-touch-layer').length) {
                        return;
                    }

                    var $iframe = $card.find('iframe');

                    if (!$iframe.length) {
                        return;
                    }

                    // Create transparent touch layer
                    var $touchLayer = $('<div>', {
                        class: 'international-relations-video-touch-layer'
                    });

                    $card.append($touchLayer);


                    var startX = 0;
                    var startY = 0;
                    var moved = false;


                    // ---------------------------------------------
                    // Touch Start
                    // ---------------------------------------------

                    $touchLayer.on('touchstart', function (e) {

                        var touch = e.originalEvent.touches[0];

                        startX = touch.clientX;
                        startY = touch.clientY;
                        moved = false;

                    });


                    // ---------------------------------------------
                    // Touch Move
                    // ---------------------------------------------

                    $touchLayer.on('touchmove', function (e) {

                        var touch = e.originalEvent.touches[0];

                        var diffX = Math.abs(
                            touch.clientX - startX
                        );

                        var diffY = Math.abs(
                            touch.clientY - startY
                        );

                        /*
                         * Horizontal movement means
                         * user is trying to swipe slider.
                         */
                        if (diffX > 10 && diffX > diffY) {

                            moved = true;

                            // Temporarily hide layer so Slick
                            // can receive the gesture
                            $touchLayer.css(
                                'pointer-events',
                                'none'
                            );

                        }

                    });


                    // ---------------------------------------------
                    // Touch End
                    // ---------------------------------------------

                    $touchLayer.on('touchend', function () {

                        /*
                         * If user simply tapped the video,
                         * open/play the YouTube iframe.
                         */
                        if (!moved) {

                            var iframe = $iframe[0];

                            if (iframe && iframe.contentWindow) {

                                iframe.contentWindow.postMessage(
                                    JSON.stringify({
                                        event: 'command',
                                        func: 'playVideo',
                                        args: []
                                    }),
                                    '*'
                                );

                            }

                        }

                        // Enable layer again after gesture
                        setTimeout(function () {

                            $touchLayer.css(
                                'pointer-events',
                                'auto'
                            );

                        }, 50);

                    });

                });
        }


        // =====================================================
        // Pause video when section scrolls out of view
        // =====================================================

        if ('IntersectionObserver' in window) {

            var videoSectionObserver =
                new IntersectionObserver(
                    function (entries) {

                        entries.forEach(function (entry) {

                            if (!entry.isIntersecting) {
                                pauseAllVideos();
                            }

                        });

                    },
                    {
                        threshold: 0.1
                    }
                );


            var videoSection =
                document.querySelector(
                    '.international-relations-video-section'
                );


            if (videoSection) {

                videoSectionObserver.observe(
                    videoSection
                );

            }
        }
    }


    // =========================================================
    // 13. Pathway Exchange Gateway Slider
    // =========================================================
    setupSlickWithProgress(
        $('.pathway-exchange-gateway-slider'),
        $('.pathway-exchange-gateway-progress-bar'),
        $('.pathway-exchange-gateway-prev'),
        $('.pathway-exchange-gateway-next'),
        {
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            dots: false,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        },
        'gateway'
    );






    // =========================================================
    // 15. Pathway Exchange Success Stories Slider
    // =========================================================
    $('.pathway-exchange-success-slider').each(function () {
        var $slider = $(this);

        if ($slider.hasClass('slick-initialized')) {
            return;
        }

        var slideCount = $slider.children().length;

        $slider.slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            dots: slideCount > 3,
            arrows: false,
            infinite: slideCount > 3,
            autoplay: slideCount > 3,
            autoplaySpeed: 3000,

            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                        dots: slideCount > 2,
                        infinite: slideCount > 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: slideCount > 1,
                        infinite: slideCount > 1
                    }
                }
            ]
        });
    });



    // =========================================================
    // 16. Pathway Exchange Route Slider (Images & YouTube Videos)
    // =========================================================
    var $routeSlider =
        $('.pathway-exchange-route-carousel');

    var $routeProgress =
        $('.pathway-exchange-route-progress-bar');


    if ($routeSlider.length) {

        // Function to pause all playing YouTube iframe videos
        function pauseAllRouteVideos() {
            $routeSlider.find('iframe').each(function () {
                try {
                    this.contentWindow.postMessage(
                        JSON.stringify({
                            event: 'command',
                            func: 'pauseVideo',
                            args: []
                        }),
                        '*'
                    );
                } catch (e) { }
            });
        }

        $routeSlider.on(
            'init reInit afterChange',
            function (
                event,
                slick,
                currentSlide
            ) {

                var i =
                    (currentSlide
                        ? currentSlide
                        : 0
                    ) + 1;

                var calc =
                    (i / slick.slideCount) * 100;

                $routeProgress.css(
                    'width',
                    calc + '%'
                );

            }
        );

        // Pause video whenever slides change
        $routeSlider.on(
            'beforeChange',
            function (event, slick, currentSlide, nextSlide) {
                pauseAllRouteVideos();
            }
        );

        $routeSlider.slick({

            centerMode: true,
            centerPadding: '20%',
            slidesToShow: 1,

            arrows: true,

            prevArrow:
                $('.pathway-exchange-route-prev'),

            nextArrow:
                $('.pathway-exchange-route-next'),

            dots: false,
            infinite: true,

            responsive: [

                {
                    breakpoint: 992,
                    settings: {
                        centerPadding: '10%'
                    }
                },

                {
                    breakpoint: 768,
                    settings: {
                        centerPadding: '40px'
                    }
                }

            ]
        });

        // Pause video when route section scrolls out of view
        if ('IntersectionObserver' in window) {
            var routeSectionObserver = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) {
                            pauseAllRouteVideos();
                        }
                    });
                },
                {
                    threshold: 0.1
                }
            );

            var routeSection = document.querySelector('.pathway-exchange-route-section');
            if (routeSection) {
                routeSectionObserver.observe(routeSection);
            }
        }
    }


    // =========================================================
    // 17. Pathway Exchange Prep Slider
    // =========================================================
    var $prepSlider =
        $('.pathway-exchange-prep-carousel');

    var $prepProgress =
        $('.pathway-exchange-prep-progress-bar');


    if ($prepSlider.length) {

        $prepSlider.on(
            'init reInit afterChange',
            function (
                event,
                slick,
                currentSlide
            ) {

                // When not infinite,
                // currentSlide goes from
                // 0 to slideCount - slidesToShow

                var slidesVisible =
                    slick.options.slidesToShow;

                var maxIndex =
                    slick.slideCount -
                    slidesVisible;

                if (maxIndex <= 0) {
                    maxIndex = 1;
                }


                var i =
                    currentSlide || 0;

                var calc =
                    (
                        (i + 1) /
                        (maxIndex + 1)
                    ) * 100;


                // Prevent going over 100%
                if (calc > 100) {
                    calc = 100;
                }


                $prepProgress.css(
                    'width',
                    calc + '%'
                );

            }
        );


        $prepSlider.slick({

            slidesToShow: 3,
            slidesToScroll: 1,

            arrows: true,

            prevArrow:
                $('.pathway-exchange-prep-prev'),

            nextArrow:
                $('.pathway-exchange-prep-next'),

            dots: false,
            infinite: false,

            responsive: [

                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },

                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }

            ]
        });
    }


    // =========================================================
    // 18. Routes & Programme Types Mobile Slider
    // =========================================================
    var $routesSlider =
        $('#routes-slider-row');

    var $routesImgCol =
        $('#routes-image-col');


    if ($routesSlider.length) {

        function initRoutesSlider() {

            // =================================================
            // Mobile
            // =================================================
            if (
                window.innerWidth <= 991 &&
                !$routesSlider.hasClass(
                    'slick-initialized'
                )
            ) {

                // Move image out to avoid it becoming
                // a slide and keep it static

                $routesImgCol.insertAfter(
                    $routesSlider
                );

                $routesImgCol.addClass(
                    'mobile-static-img'
                );


                $routesSlider.slick({

                    slidesToShow: 1,
                    slidesToScroll: 1,

                    dots: true,
                    arrows: false,
                    infinite: false

                });


                // =================================================
                // Desktop
                // =================================================
            } else if (
                window.innerWidth > 991 &&
                $routesSlider.hasClass(
                    'slick-initialized'
                )
            ) {

                $routesSlider.slick(
                    'unslick'
                );


                // Move image back to original position

                $routesImgCol.removeClass(
                    'mobile-static-img'
                );

                $routesImgCol.insertAfter(
                    $routesSlider
                        .children(
                            '.col-lg-4'
                        )
                        .first()
                );
            }
        }


        initRoutesSlider();


        $(window).on(
            'resize',
            initRoutesSlider
        );
    }

});

$(document).ready(function () {
    var $teamGrid = $('.international-relations-team-grid');

    function initTeamResponsiveSlider() {
        if (!$teamGrid.length) return;

        var windowWidth = window.innerWidth || $(window).width();

        if (windowWidth < 992) {
            // Initialize 2x2 Slider on Mobile & Tablet (< 992px)
            if (!$teamGrid.hasClass('slick-initialized')) {
                $teamGrid.slick({
                    rows: 2,
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    infinite: false,
                    dots: true,
                    arrows: false,
                    adaptiveHeight: false
                });
            }
        } else {
            // Destroy Slider on Desktop (>= 992px) to keep static 4-column grid
            if ($teamGrid.hasClass('slick-initialized')) {
                $teamGrid.slick('unslick');
            }
        }
    }

    // Initialize on page load
    initTeamResponsiveSlider();

    // Re-check on window resize with debounce
    var resizeTimer;
    $(window).on('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            initTeamResponsiveSlider();
        }, 150);
    });
});

$(document).ready(function () {
    var $trackGrid = $('.pathway-exchange-track-grid');

    function initTrackResponsiveSlider() {
        if (!$trackGrid.length) return;

        var windowWidth = window.innerWidth || $(window).width();

        if (windowWidth < 768) {
            // Initialize 4-stacked cards slider on Mobile (< 768px)
            if (!$trackGrid.hasClass('slick-initialized')) {
                $trackGrid.slick({
                    rows: 4,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    infinite: false,
                    dots: true,
                    arrows: false,
                    adaptiveHeight: true
                });
            }
        } else {
            // Desktop & Tablet (>= 768px): Static Grid
            if ($trackGrid.hasClass('slick-initialized')) {
                $trackGrid.slick('unslick');
            }
        }
    }

    // Initialize on page load
    initTrackResponsiveSlider();

    // Re-check on window resize with debounce
    var resizeTimer;
    $(window).on('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            initTrackResponsiveSlider();
        }, 150);
    });
});

// =========================================================
// Pathway Route Finder - Filter & Show More Functionality
// =========================================================
document.addEventListener('DOMContentLoaded', function () {
    const countryFilter = document.getElementById('country-filter');
    const facultyFilter = document.getElementById('faculty-filter');
    const resetBtn = document.getElementById('reset-filters');
    const loadMoreBtn = document.getElementById('load-more-btn');
    const loadMoreWrap = document.getElementById('load-more-wrapper');
    const allCards = document.querySelectorAll('.pathway-card-item');
    const cardsGrid = document.getElementById('pathway-cards-grid');

    if (!cardsGrid || allCards.length === 0) return;

    const ITEMS_PER_PAGE = 6;
    let visibleCount = ITEMS_PER_PAGE;
    let filteredCards = [];

    let noResultsMsg = document.getElementById('no-faculty-found-msg');
    if (!noResultsMsg) {
        noResultsMsg = document.createElement('div');
        noResultsMsg.id = 'no-faculty-found-msg';
        noResultsMsg.className = 'col-12 text-center py-5';
        noResultsMsg.innerHTML = '<h4 class="text-white fw-bold">Faculty Not Found...</h4>';
        noResultsMsg.style.display = 'none';
        cardsGrid.appendChild(noResultsMsg);
    }

    function updateCardDisplay() {
        const selectedCountry = countryFilter ? countryFilter.value.toLowerCase().trim() : '';
        const selectedFaculty = facultyFilter ? facultyFilter.value.toLowerCase().trim() : '';

        filteredCards = [];
        allCards.forEach(card => {
            const cardCountry = (card.getAttribute('data-country') || '').toLowerCase().trim();
            const cardFaculty = (card.getAttribute('data-faculty') || '').toLowerCase().trim();

            const matchCountry = !selectedCountry || cardCountry === selectedCountry;
            const matchFaculty = !selectedFaculty || cardFaculty === selectedFaculty;

            if (matchCountry && matchFaculty) {
                filteredCards.push(card);
            } else {
                card.style.display = 'none';
            }
        });

        if (filteredCards.length === 0) {
            noResultsMsg.style.display = 'block';
            if (loadMoreWrap) loadMoreWrap.style.display = 'none';
            return;
        } else {
            noResultsMsg.style.display = 'none';
        }

        filteredCards.forEach((card, index) => {
            if (index < visibleCount) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });

        if (loadMoreWrap && loadMoreBtn) {
            if (filteredCards.length <= ITEMS_PER_PAGE) {
                loadMoreWrap.style.display = 'none';
            } else {
                loadMoreWrap.style.display = 'block';

                if (visibleCount >= filteredCards.length) {
                    loadMoreBtn.textContent = 'Show Less';
                    loadMoreBtn.setAttribute('data-state', 'less');
                } else {
                    loadMoreBtn.textContent = 'Show More';
                    loadMoreBtn.setAttribute('data-state', 'more');
                }
            }
        }
    }

    if (countryFilter) {
        countryFilter.addEventListener('change', function () {
            visibleCount = ITEMS_PER_PAGE;
            updateCardDisplay();
        });
    }

    if (facultyFilter) {
        facultyFilter.addEventListener('change', function () {
            visibleCount = ITEMS_PER_PAGE;
            updateCardDisplay();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (countryFilter) countryFilter.value = '';
            if (facultyFilter) facultyFilter.value = '';
            visibleCount = ITEMS_PER_PAGE;
            updateCardDisplay();
        });
    }

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            const currentState = loadMoreBtn.getAttribute('data-state');

            if (currentState === 'less') {
                visibleCount = ITEMS_PER_PAGE;
                updateCardDisplay();

                if (cardsGrid) {
                    cardsGrid.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            } else {
                visibleCount += ITEMS_PER_PAGE;
                updateCardDisplay();
            }
        });
    }

    updateCardDisplay();
});

// =========================================================
// 19. Pathway Programmes Table - Filter & Read More / View Less
// =========================================================
document.addEventListener('DOMContentLoaded', function () {
    const countryFilter = document.getElementById('programme-country-filter');
    const resetBtn = document.getElementById('reset-programme-filter');
    const loadMoreBtn = document.getElementById('programme-load-more-btn');
    const loadMoreWrap = document.getElementById('programme-load-more-wrapper');
    const tableBody = document.getElementById('programme-table-body');
    const tableRows = document.querySelectorAll('.programme-row-item');

    if (!tableBody || tableRows.length === 0) return;

    const ITEMS_PER_PAGE = 5;
    let visibleCount = ITEMS_PER_PAGE;
    let filteredRows = [];

    // Create No Results Row if not already present
    let noResultsRow = document.getElementById('programme-no-results-row');
    if (!noResultsRow) {
        noResultsRow = document.createElement('tr');
        noResultsRow.id = 'programme-no-results-row';
        noResultsRow.innerHTML = '<td colspan="4" class="text-center py-4 fw-bold text-muted">No programme records found for the selected country.</td>';
        noResultsRow.style.display = 'none';
        tableBody.appendChild(noResultsRow);
    }

    function updateTableDisplay() {
        const selectedVal = countryFilter ? countryFilter.value.toLowerCase().trim() : '';

        // 1. Filter rows by country
        filteredRows = [];
        tableRows.forEach(row => {
            const rowCountry = (row.getAttribute('data-country') || '').toLowerCase().trim();
            if (!selectedVal || rowCountry === selectedVal) {
                filteredRows.push(row);
            } else {
                row.style.display = 'none';
            }
        });

        // 2. Check if results exist
        if (filteredRows.length === 0) {
            noResultsRow.style.display = '';
            if (loadMoreWrap) loadMoreWrap.style.display = 'none';
            return;
        } else {
            noResultsRow.style.display = 'none';
        }

        // 3. Paginate / limit visible rows
        filteredRows.forEach((row, index) => {
            if (index < visibleCount) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        // 4. Toggle Read More / View Less Button
        if (loadMoreWrap && loadMoreBtn) {
            if (filteredRows.length <= ITEMS_PER_PAGE) {
                // If total records <= 5, no button needed
                loadMoreWrap.style.display = 'none';
            } else {
                loadMoreWrap.style.display = 'block';

                if (visibleCount >= filteredRows.length) {
                    loadMoreBtn.textContent = 'Show Less';
                    loadMoreBtn.setAttribute('data-state', 'less');
                } else {
                    loadMoreBtn.textContent = 'Show More';
                    loadMoreBtn.setAttribute('data-state', 'more');
                }
            }
        }
    }

    // Country Filter Event
    if (countryFilter) {
        countryFilter.addEventListener('change', function () {
            visibleCount = ITEMS_PER_PAGE;
            updateTableDisplay();
        });
    }

    // Reset Button Event
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (countryFilter) countryFilter.value = '';
            visibleCount = ITEMS_PER_PAGE;
            updateTableDisplay();
        });
    }

    // Read More / View Less Click Event
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            const currentState = loadMoreBtn.getAttribute('data-state');

            if (currentState === 'less') {
                // Reset back to initial 5 records
                visibleCount = ITEMS_PER_PAGE;
                updateTableDisplay();

                // Smooth scroll back to table header
                const tableSection = document.querySelector('.pathway-exchange-programs-section');
                if (tableSection) {
                    tableSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            } else {
                // Show next 5 records
                visibleCount += ITEMS_PER_PAGE;
                updateTableDisplay();
            }
        });
    }

    // Initial Display
    updateTableDisplay();
});

// =========================================================
// 14. Pathway Exchange Partners Slider (Custom, no Slick)
// =========================================================
(function () {
    'use strict';

    var DOT_STEP = 33;      // 25px dot + 4px margin each side (same as the CSS)
    var DURATION = 500;
    var fxMs = DURATION, fxEase = 'ease';
    function fx() { return 'transform ' + fxMs + 'ms ' + fxEase; }

    function boot() {
        var root = document.querySelector('.pathway-exchange-partners-slider');
        if (!root) return;

        var originals = [].slice.call(root.querySelectorAll('.pathway-exchange-partners-slide'));
        if (!originals.length) return;

        var ui = {
            input: document.getElementById('pathway-partner-search-input'),
            clear: document.querySelector('.pathway-partners-search-clear'),
            empty: document.querySelector('.pathway-partners-no-results'),
            wrapper: document.querySelector('.pathway-exchange-partners-slider-wrapper'),
            showcase: document.querySelector('.pathway-partners-showcase-container'),
            showRow: document.querySelector('.pathway-partners-showcase-row')
        };


        // Searchable index built once from the untouched originals
        var index = originals.map(function (el) {
            return {
                el: el,
                hay: [
                    el.getAttribute('data-name') || '',
                    el.getAttribute('data-country') || '',
                    el.textContent || ''
                ].join(' ').toLowerCase()
            };
        });

        // ---------- DOM skeleton: root > viewport > rail ----------
        var viewport = document.createElement('div');
        viewport.className = 'slick-list';
        viewport.style.position = 'relative';

        var rail = document.createElement('div');
        rail.style.cssText = 'display:flex;flex-wrap:nowrap;align-items:stretch;will-change:transform;';
        viewport.appendChild(rail);

        root.textContent = '';
        root.appendChild(viewport);
        root.classList.add('slick-slider');
        root.style.position = 'relative';
        root.style.touchAction = 'pan-y';
        root.style.userSelect = 'none';
        root.style.webkitUserSelect = 'none';
        root.setAttribute('tabindex', '0');

        // ---------- state ----------
        var S = {
            list: [],        // real slides currently shown
            count: 0,
            show: 3,
            pad: 150,
            loop: false,
            lead: 0,         // clones before the first real slide
            pos: 0,          // rail index of the centered slide
            shift: 0,        // current translateX in px
            busy: false
        };
        var dotsBox = null, dotsUl = null;
        var settleTimer = 0;

        function wrap(n, m) { return ((n % m) + m) % m; }

        function readBreakpoint() {
            var w = window.innerWidth;
            var show = w < 992 ? 1 : 3;
            var pad = w < 768 ? 40 : (w < 992 ? 60 : (w < 1200 ? 100 : 150));
            return { show: show, pad: pad };
        }

        function currentLogical() {
            return S.loop ? wrap(S.pos - S.lead, S.count) : S.pos - S.lead;
        }

        // ---------- (re)build ----------
        function mount(slides, startAt) {
            window.clearTimeout(settleTimer); S.busy = false; fxMs = DURATION; fxEase = 'ease';

            var bp = readBreakpoint();
            S.list = slides;
            S.count = slides.length;
            S.show = bp.show;
            S.pad = bp.pad;
            S.loop = S.count > S.show;

            rail.textContent = '';

            var extra = S.loop ? S.show + 2 : 0;
            var i;

            for (i = extra; i >= 1; i--) rail.appendChild(ghost(slides[wrap(-i, S.count)]));
            slides.forEach(function (s) { rail.appendChild(s); });
            for (i = 0; i < extra; i++) rail.appendChild(ghost(slides[i % S.count]));

            S.lead = extra;
            S.pos = extra + (S.loop ? wrap(startAt || 0, S.count) : Math.floor((S.count - 1) / 2));

            size();
            buildDots();
        }

        function ghost(src) {
            var c = src.cloneNode(true);
            c.classList.remove('slick-active', 'slick-center');
            c.classList.add('slick-cloned');
            c.setAttribute('aria-hidden', 'true');
            return c;
        }

        // ---------- sizing & placement ----------
        function size() {
            var each = (root.clientWidth - S.pad * 2) / S.show;

            [].forEach.call(rail.children, function (el) {
                el.style.flex = '0 0 ' + each + 'px';
                el.style.width = each + 'px';
                el.style.maxWidth = each + 'px';
                el.style.boxSizing = 'border-box';
                el.style.transition = fx();
            });

            tag();
            place(false);
        }

        function place(animated) {
            var cur = rail.children[S.pos];
            if (!cur) return;

            S.shift = viewport.clientWidth / 2 - (cur.offsetLeft + cur.offsetWidth / 2);
            rail.style.transition = animated ? fx() : 'none';
            rail.style.transform = 'translate3d(' + S.shift + 'px,0,0)';
        }

        function tag(centerPos) {
            var cp = (typeof centerPos === 'number') ? centerPos : S.pos;
            var reach = Math.floor(S.show / 2);
            [].forEach.call(rail.children, function (el, i) {
                var on = Math.abs(i - cp) <= reach;
                el.classList.toggle('slick-active', on);
                el.classList.toggle('slick-center', i === cp);
                el.setAttribute('aria-hidden', on ? 'false' : 'true');
            });
        }

        // ---------- movement ----------
        function goTo(railIndex) {
            if (!S.loop || S.busy) return;
            var n = S.count;
            var d = wrap(railIndex - S.pos, n);          // shortest way round the loop
            if (d > n / 2) d -= n;
            if (d === 0) return;
            var dir = d > 0 ? 1 : -1, count = Math.abs(d);
            fxMs = count === 1 ? DURATION : Math.max(90, Math.min(200, Math.round(900 / count)));
            fxEase = count === 1 ? 'ease' : 'linear';
            S.busy = true;
            hop(dir, count);
        }

        function hop(dir, left) {
            S.pos += dir;
            var kids = [].slice.call(rail.children);
            kids.forEach(function (el) { el.style.transition = fx(); });
            tag(); place(true); syncDots();
            window.clearTimeout(settleTimer);
            settleTimer = window.setTimeout(function () { landed(dir, left - 1); }, fxMs + 30);
        }

        function landed(dir, left) {
            var first = S.lead, last = S.lead + S.count - 1;
            if (S.pos < first || S.pos > last) {
                S.pos = S.lead + wrap(S.pos - S.lead, S.count);
                var kids = [].slice.call(rail.children);
                kids.forEach(function (el) { el.style.transition = 'none'; });
                tag(); place(false); void rail.offsetWidth;
                kids.forEach(function (el) { el.style.transition = fx(); });
                syncDots();
            }
            if (left > 0) { hop(dir, left); return; }
            S.busy = false;
            fxMs = DURATION; fxEase = 'ease';
            [].forEach.call(rail.children, function (el) { el.style.transition = fx(); });
        }

        function step(dir) { goTo(S.pos + dir); }

        // tap a side card to bring it to the center
        rail.addEventListener('click', function (e) {
            if (dragged) return;
            var card = e.target.closest('.pathway-exchange-partners-slide');
            if (!card) return;
            var i = [].indexOf.call(rail.children, card);
            if (i > -1) goTo(i);
        });

        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') step(-1);
            if (e.key === 'ArrowRight') step(1);
        });

        // ---------- dots ----------
        function buildDots() {
            if (dotsBox && dotsBox.parentNode) dotsBox.parentNode.removeChild(dotsBox);
            dotsBox = dotsUl = null;

            if (!S.loop) { root.classList.remove('slick-dotted'); return; }
            root.classList.add('slick-dotted');

            dotsBox = document.createElement('div');
            dotsBox.className = 'pathway-sliding-dots-window';
            dotsBox.style.justifyContent = 'flex-start'; // stop the row overflowing on both sides

            dotsUl = document.createElement('ul');
            dotsUl.className = 'slick-dots';

            for (var i = 0; i < S.count; i++) {
                var li = document.createElement('li');
                var b = document.createElement('button');
                b.type = 'button';
                b.setAttribute('data-go', i);
                b.setAttribute('aria-label', 'Go to slide ' + (i + 1));

                // real element for the yellow fill (inline styles, can't be overridden by CSS)
                var fill = document.createElement('span');
                fill.className = 'pw-fill';
                fill.style.cssText =
                    'position:absolute;top:0;left:0;width:100%;height:100%;' +
                    'border-radius:4px;background:#ffc107;opacity:0;' +
                    'transition:opacity .3s ease;pointer-events:none;';
                b.appendChild(fill);

                li.appendChild(b);
                dotsUl.appendChild(li);
            }

            dotsUl.addEventListener('click', function (e) {
                var b = e.target.closest('button[data-go]');
                if (b) goTo(S.lead + parseInt(b.getAttribute('data-go'), 10));
            });

            dotsBox.appendChild(dotsUl);
            root.appendChild(dotsBox);
            syncDots();
        }

        function syncDots() {
            if (!dotsUl) return;

            var now = currentLogical();
            var cap = window.innerWidth < 576 ? 5 : 7;
            var shown = Math.min(S.count, cap);

            dotsBox.style.width = (shown * DOT_STEP) + 'px';

            var from = 0;
            if (S.count > shown) {
                from = Math.max(0, Math.min(now - Math.floor(shown / 2), S.count - shown));
            }
            dotsUl.style.transform = 'translateX(' + (-from * DOT_STEP) + 'px)';

            [].forEach.call(dotsUl.children, function (li, i) {
                var on = (i === now);
                li.classList.toggle('slick-active', on);
                var fill = li.querySelector('.pw-fill');
                if (fill) fill.style.opacity = on ? '1' : '0';
            });
        }

        // ---------- drag / swipe ----------
        var press = null;
        var dragged = false;

        viewport.addEventListener('pointerdown', function (e) {
            if (!S.loop || S.busy) return;
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            press = { id: e.pointerId, x0: e.clientX, dx: 0, live: false, dragPos: S.pos };
        });

        viewport.addEventListener('pointermove', function (e) {
            if (!press || e.pointerId !== press.id) return;
            var dx = e.clientX - press.x0;

            if (!press.live) {
                if (Math.abs(dx) < 6) return;
                press.live = true;
                try { viewport.setPointerCapture(e.pointerId); } catch (_) { }
            }
            press.dx = dx;
            rail.style.transition = 'none';
            rail.style.transform = 'translate3d(' + (S.shift + dx) + 'px,0,0)';

            // Dynamically update the active center card as the rail is dragged
            var slideWidth = (root.clientWidth - S.pad * 2) / S.show;
            if (slideWidth > 0) {
                var approxPos = Math.round(S.pos - (dx / slideWidth));
                approxPos = Math.max(0, Math.min(rail.children.length - 1, approxPos));
                if (approxPos !== press.dragPos) {
                    press.dragPos = approxPos;
                    tag(approxPos);
                }
            }
        });

        function release(abort) {
            if (!press) return;
            var p = press;
            press = null;
            if (!p.live) return;

            dragged = true;
            window.setTimeout(function () { dragged = false; }, 0);

            var slideWidth = (root.clientWidth - S.pad * 2) / S.show;
            var threshold = slideWidth ? Math.min(viewport.clientWidth / 5, slideWidth * 0.3) : viewport.clientWidth / 5;

            if (!abort && p.dx <= -threshold) {
                step(1);
            } else if (!abort && p.dx >= threshold) {
                step(-1);
            } else {
                tag();
                place(true);
            }
        }

        viewport.addEventListener('pointerup', function () { release(false); });
        viewport.addEventListener('pointercancel', function () { release(true); });
        viewport.addEventListener('dragstart', function (e) { e.preventDefault(); });
        viewport.addEventListener('click', function (e) {
            if (dragged) { e.preventDefault(); e.stopPropagation(); }
        }, true);

        // ---------- search ----------
        function applySearch(raw) {
            var q = (raw || '').toLowerCase().trim();

            if (ui.clear) ui.clear.classList.toggle('d-none', !q);

            var hideAll = function () {
                if (ui.empty) ui.empty.classList.add('d-none');
                if (ui.showcase) ui.showcase.classList.add('d-none');
                if (ui.showRow) ui.showRow.textContent = '';
            };

            if (!q) {
                hideAll();
                if (ui.wrapper) ui.wrapper.classList.remove('d-none');
                mount(originals, 0);
                return;
            }

            var hits = index.filter(function (r) { return r.hay.indexOf(q) !== -1; });

            hideAll();

            if (hits.length === 0) {
                if (ui.wrapper) ui.wrapper.classList.add('d-none');
                if (ui.empty) ui.empty.classList.remove('d-none');
            } else if (hits.length < 3) {
                if (ui.wrapper) ui.wrapper.classList.add('d-none');
                hits.forEach(function (r) {
                    var card = r.el.querySelector('.pathway-exchange-partners-card');
                    if (!card || !ui.showRow) return;
                    var box = document.createElement('div');
                    box.className = 'pathway-partners-showcase-item';
                    box.appendChild(card.cloneNode(true));
                    ui.showRow.appendChild(box);
                });
                if (ui.showcase) ui.showcase.classList.remove('d-none');
            } else {
                if (ui.wrapper) ui.wrapper.classList.remove('d-none');
                mount(hits.map(function (r) { return r.el; }), 0);
            }
        }

        var typingTimer = 0;
        if (ui.input) {
            ui.input.addEventListener('input', function () {
                window.clearTimeout(typingTimer);
                typingTimer = window.setTimeout(function () { applySearch(ui.input.value); }, 200);
            });
        }
        if (ui.clear) {
            ui.clear.addEventListener('click', function () {
                if (!ui.input) return;
                ui.input.value = '';
                applySearch('');
                ui.input.focus();
            });
        }

        // ---------- resize ----------
        var resizeTimer = 0;
        function onResize() {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(function () {
                if (!S.list.length) return;
                if (ui.wrapper && ui.wrapper.classList.contains('d-none')) return;
                mount(S.list, currentLogical());
            }, 120);
        }
        window.addEventListener('resize', onResize);
        window.addEventListener('orientationchange', onResize);
        window.addEventListener('load', function () { if (S.list.length) size(); });

        // ---------- go ----------
        mount(originals, 0);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
