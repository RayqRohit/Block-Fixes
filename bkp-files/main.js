jQuery(function ($) {
	/* ---- 3D Full-Width Arc Slider ---- */
	(function () {
		var stage = document.getElementById('life3dStage');
		var track = document.getElementById('life3dTrack');
		var thumb = document.getElementById('lifeProgressThumb');
		var progressWrap = document.getElementById('lifeProgressWrap');
		var btnPrev = document.getElementById('lifeBtnPrev');
		var btnNext = document.getElementById('lifeBtnNext');

		if (!stage || !track) return;

		var rawCards = Array.from(track.querySelectorAll('.life-3d-card'));
		var originalCount = rawCards.length;
		if (originalCount === 0) return;

		// Clone cards for infinite 3D rolling (3 sets)
		for (var s = 0; s < 2; s++) {
			rawCards.forEach(function (c) {
				var clone = c.cloneNode(true);
				track.appendChild(clone);
			});
		}

		var allCards = Array.from(track.querySelectorAll('.life-3d-card'));
		var totalCards = allCards.length;

		var cardWidth = 246;
		var cardGap = 24;
		var pitch = cardWidth + cardGap;
		var singleLoopWidth = originalCount * pitch;

		var currentX = singleLoopWidth;
		var targetX = currentX;
		var isDragging = false;
		var startDragX = 0;
		var startPosX = 0;
		var lastDragX = 0;
		var velocity = 0;
		var isHovered = false;
		var autoSpeed = 0.6;
		var isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		function measure() {
			var stageWidth = stage.offsetWidth || window.innerWidth;
			if (stageWidth < 480) {
				cardWidth = 185;
				cardGap = 14;
			} else if (stageWidth < 768) {
				cardWidth = 210;
				cardGap = 18;
			} else if (stageWidth < 1200) {
				cardWidth = 236;
				cardGap = 22;
			} else {
				cardWidth = 250;
				cardGap = 26;
			}
			pitch = cardWidth + cardGap;
			singleLoopWidth = originalCount * pitch;

			allCards.forEach(function (card) {
				card.style.width = cardWidth + 'px';
				card.style.marginRight = cardGap + 'px';
			});
		}

		measure();
		window.addEventListener('resize', measure);

		stage.addEventListener('mouseenter', function () { isHovered = true; });
		stage.addEventListener('mouseleave', function () { if (!isDragging) isHovered = false; });

		function onPointerDown(e) {
			isDragging = true;
			isHovered = true;
			startDragX = e.clientX || (e.touches && e.touches[0].clientX) || 0;
			startPosX = targetX;
			lastDragX = startDragX;
			velocity = 0;
			stage.classList.add('is-dragging');
		}

		function onPointerMove(e) {
			if (!isDragging) return;
			var clientX = e.clientX || (e.touches && e.touches[0].clientX) || 0;
			var dx = clientX - startDragX;
			targetX = startPosX - dx;
			velocity = (lastDragX - clientX);
			lastDragX = clientX;
		}

		function onPointerUp() {
			if (!isDragging) return;
			isDragging = false;
			stage.classList.remove('is-dragging');
			targetX += velocity * 5;
			setTimeout(function () { isHovered = false; }, 800);
		}

		stage.addEventListener('mousedown', onPointerDown);
		window.addEventListener('mousemove', onPointerMove);
		window.addEventListener('mouseup', onPointerUp);

		stage.addEventListener('touchstart', onPointerDown, { passive: true });
		window.addEventListener('touchmove', onPointerMove, { passive: true });
		window.addEventListener('touchend', onPointerUp, { passive: true });

		if (btnPrev) {
			btnPrev.addEventListener('click', function () {
				targetX -= pitch;
			});
		}
		if (btnNext) {
			btnNext.addEventListener('click', function () {
				targetX += pitch;
			});
		}

		if (progressWrap) {
			progressWrap.addEventListener('click', function (e) {
				var rect = progressWrap.getBoundingClientRect();
				var clickRatio = (e.clientX - rect.left) / rect.width;
				var targetLoopPos = clickRatio * singleLoopWidth;
				var currentLoopPos = (currentX % singleLoopWidth);
				targetX += (targetLoopPos - currentLoopPos);
			});
		}

		allCards.forEach(function (card, idx) {
			card.addEventListener('click', function () {
				if (Math.abs(velocity) > 2) return;
				var stageCenter = (stage.offsetWidth || window.innerWidth) * 0.5;
				var cardCenter = (idx * pitch) + (cardWidth * 0.5) - currentX;
				var diff = cardCenter - stageCenter;
				targetX += diff;
			});
		});

		function update3D() {
			if (!isDragging && !isHovered && !isReducedMotion) {
				targetX += autoSpeed;
			}

			currentX += (targetX - currentX) * 0.095;

			while (currentX < singleLoopWidth * 0.5) {
				currentX += singleLoopWidth;
				targetX += singleLoopWidth;
			}
			while (currentX >= singleLoopWidth * 1.5) {
				currentX -= singleLoopWidth;
				targetX -= singleLoopWidth;
			}

			var stageWidth = stage.offsetWidth || window.innerWidth;
			var stageCenter = stageWidth * 0.5;

			for (var i = 0; i < totalCards; i++) {
				var card = allCards[i];
				var offsetFromCenter = (i * pitch) - currentX;
				var cardLeft = stageCenter + offsetFromCenter - (cardWidth * 0.5);
				var normDist = offsetFromCenter / (stageWidth * 0.44);

				if (cardLeft < -cardWidth * 1.5 || cardLeft > stageWidth + cardWidth * 0.5) {
					card.style.visibility = 'hidden';
					continue;
				}
				card.style.visibility = 'visible';

				var clampedNorm = Math.max(-2, Math.min(2, normDist));
				var rotY = -clampedNorm * 30;
				var rotZ = clampedNorm * 1.2;
				var tz = -Math.pow(Math.abs(clampedNorm), 1.25) * 120;
				/* Inverted scale: center card is the SMALLEST, cards grow
				   larger toward the left/right edges (per Figma spec). */
				var scale = 0.8 + (Math.abs(clampedNorm) / 2) * 0.42;
				var brightness = Math.max(0.7, 1 - Math.abs(clampedNorm) * 0.22);

				card.style.transform = 'translate3d(' + cardLeft.toFixed(1) + 'px, 0px, ' + tz.toFixed(1) + 'px) rotateY(' + rotY.toFixed(2) + 'deg) rotateZ(' + rotZ.toFixed(2) + 'deg) scale(' + scale.toFixed(3) + ')';
				card.style.filter = 'brightness(' + brightness.toFixed(2) + ')';
				card.style.zIndex = Math.round(scale * 100);
			}

			if (thumb && singleLoopWidth > 0) {
				var progress = ((currentX % singleLoopWidth) / singleLoopWidth);
				var thumbWidthPercent = (1 / originalCount) * 100;
				var leftPercent = progress * (100 - thumbWidthPercent);
				thumb.style.width = Math.max(16, thumbWidthPercent) + '%';
				thumb.style.left = leftPercent.toFixed(2) + '%';
			}

			requestAnimationFrame(update3D);
		}

		requestAnimationFrame(update3D);
	})();

	/* ---- Life at PU: flagship slider, driven by .life-bar ---- */
	var $flagship = $('#lifeFlagship');
	if (!$flagship.length) return;

	var $bar  = $('.life-bar');
	var $fill = $bar.find('.life-bar-fill');
	var $prev = $bar.find('.life-prev');
	var $next = $bar.find('.life-next');

	$flagship.slick({
		slidesToShow: 1,
		slidesToScroll: 1,
		infinite: false,
		arrows: false,
		dots: false,
		speed: 500,
		adaptiveHeight: true
	});

	function updateBar(slick, currentSlide) {
		var total = slick.slideCount;
		var pct = total > 1 ? (currentSlide / (total - 1)) * 100 : 100;
		$fill.css('width', Math.max(0, Math.min(100, pct)) + '%');
		$prev.prop('disabled', currentSlide <= 0);
		$next.prop('disabled', currentSlide >= total - 1);
	}

	updateBar($flagship.slick('getSlick'), 0);

	$flagship.on('afterChange', function (event, slick, currentSlide) {
		updateBar(slick, currentSlide);
	});

	$prev.on('click', function () { $flagship.slick('slickPrev'); });
	$next.on('click', function () { $flagship.slick('slickNext'); });

	/* Single flagship event — nothing to page through, hide the bar
	   instead of showing dead controls. */
	if ($flagship.slick('getSlick').slideCount < 2) {
		$bar.hide();
	}
});