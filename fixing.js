
// ==========================================================================
// How To Apply - Smooth Scroll-Driven Step Pinning & Activation
// ==========================================================================

document.addEventListener('DOMContentLoaded', () => {
    const pinContainer = document.querySelector('.how-to-apply-steps-pin-container');
    const stepCards = document.querySelectorAll('.how-to-apply-step-card');

    if (!pinContainer || stepCards.length === 0) return;

    const totalSteps = stepCards.length;
    let currentActiveIndex = 0;

    function setActiveStep(index) {
        if (index < 0) index = 0;
        if (index >= totalSteps) index = totalSteps - 1;

        if (index === currentActiveIndex) return;

        currentActiveIndex = index;
        stepCards.forEach((card, i) => {
            if (i === index) {
                card.classList.add('how-to-apply-step-card-active');
            } else {
                card.classList.remove('how-to-apply-step-card-active');
            }
        });
    }

    function onScroll() {
        if (window.innerWidth <= 480) return;
        const stickyTop = 120;
        const rect = pinContainer.getBoundingClientRect();
        const visibleHeight = window.innerHeight - stickyTop;
        const scrollDistance = pinContainer.offsetHeight - visibleHeight;

        if (scrollDistance <= 0) return;

        // Scrolled distance from the exact moment the section stops at 120px
        const scrolled = stickyTop - rect.top;

        if (scrolled <= 0) {
            setActiveStep(0);
        } else if (scrolled >= scrollDistance) {
            setActiveStep(totalSteps - 1);
        } else {
            // Fraction of progress through the pinned zone
            const progress = scrolled / scrollDistance;
            
            // Map progress evenly to 0, 1, 2, 3, 4
            const stepIndex = Math.min(Math.floor(progress * totalSteps), totalSteps - 1);
            setActiveStep(stepIndex);
        }
    }

    // Scroll listener with requestAnimationFrame
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                onScroll();
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });

    // Click support
    stepCards.forEach((card, index) => {
        card.addEventListener('click', () => {
            setActiveStep(index);
        });
    });

    onScroll();

    /* =========================================================
       FAQ SMOOTH ACCORDION & VIEW MORE / VIEW LESS
       ========================================================= */
    const viewMoreBtn = document.getElementById('how-to-apply-faq-view-more-btn');
    const hiddenFaqs = document.querySelectorAll('.how-to-apply-faq-hidden');
    const allDetails = document.querySelectorAll('.how-to-apply-faq-details');

    // Toggle View More / View Less
    if (viewMoreBtn) {
        viewMoreBtn.addEventListener('click', function (e) {
            e.preventDefault();
            let isHidden = false;
            hiddenFaqs.forEach(function (faq) {
                if (faq.classList.contains('d-none')) {
                    faq.classList.remove('d-none');
                    isHidden = true;
                } else {
                    faq.classList.add('d-none');
                    faq.removeAttribute('open');
                }
            });
            if (isHidden) {
                viewMoreBtn.innerHTML = 'View less &uarr;';
            } else {
                viewMoreBtn.innerHTML = 'View more &darr;';
            }
        });
    }

    // Smooth Accordion Animation
    allDetails.forEach((detail) => {
        const summary = detail.querySelector('.how-to-apply-faq-summary');
        const content = detail.querySelector('.how-to-apply-faq-details-content');

        if (!summary || !content) return;

        summary.addEventListener('click', (e) => {
            e.preventDefault(); // Stop instant native toggle so we can animate smoothly

            if (detail.open) {
                // Smooth closing
                closeDetail(detail, content);
            } else {
                // Close other open details smoothly
                allDetails.forEach((other) => {
                    if (other !== detail && other.open) {
                        const otherContent = other.querySelector('.how-to-apply-faq-details-content');
                        if (otherContent) closeDetail(other, otherContent);
                    }
                });
                // Smooth opening
                openDetail(detail, content);
            }
        });
    });

    function openDetail(detail, content) {
        detail.setAttribute('open', '');
        content.style.maxHeight = '0px';
        content.style.opacity = '0';
        content.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            content.style.transition = 'max-height 0.35s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease, padding 0.35s ease';
            content.style.maxHeight = content.scrollHeight + 30 + 'px';
            content.style.opacity = '1';
        });

        const onTransitionEnd = () => {
            content.style.maxHeight = 'none';
            content.removeEventListener('transitionend', onTransitionEnd);
        };
        content.addEventListener('transitionend', onTransitionEnd);
    }

    function closeDetail(detail, content) {
        content.style.maxHeight = content.scrollHeight + 30 + 'px';
        content.style.opacity = '1';
        content.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            content.style.transition = 'max-height 0.3s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.25s ease, padding 0.3s ease';
            content.style.maxHeight = '0px';
            content.style.opacity = '0';
            content.style.paddingBottom = '0px';
        });

        const onTransitionEnd = () => {
            detail.removeAttribute('open');
            content.style.maxHeight = '';
            content.style.opacity = '';
            content.style.paddingBottom = '';
            content.style.transition = '';
            content.removeEventListener('transitionend', onTransitionEnd);
        };
        content.addEventListener('transitionend', onTransitionEnd);
    }

    // Mini cards scroll indicator update
    const miniRow = document.querySelector('.how-to-apply-mini-cards-row');
    const miniDots = document.querySelectorAll('.how-to-apply-mini-dot');
    if (miniRow && miniDots.length > 0) {
        miniRow.addEventListener('scroll', () => {
            const cardWidth = miniRow.firstElementChild ? miniRow.firstElementChild.offsetWidth : 1;
            const scrollIndex = Math.min(
                Math.round(miniRow.scrollLeft / cardWidth),
                miniDots.length - 1
            );
            miniDots.forEach((dot, idx) => {
                dot.classList.toggle('active', idx === scrollIndex);
            });
        }, { passive: true });
    }
});