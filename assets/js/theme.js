/**
 * Penalis Theme — Vanilla JS interactions (zero jQuery).
 *
 * Handles: Dual Light/Dark Mode toggle, Mobile Offcanvas Drawer + submenu toggles,
 * Search Modal, Scroll-to-Top button, and YouTube Lite Podcast facade.
 */
(function () {
	'use strict';

	var THEME_KEY = 'penalis_theme';
	var root = document.documentElement;

	function getTheme() {
		return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
	}

	function syncThemeUI(mode) {
		var isDark = mode === 'dark';
		var meta = document.querySelector('meta[name="theme-color"]');
		if (meta) {
			meta.setAttribute('content', isDark ? '#121316' : '#EFB93F');
		}

		document.querySelectorAll('[data-pn-theme-toggle]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
			btn.setAttribute('title', isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap');
		});

		document.querySelectorAll('[data-pn-theme-label]').forEach(function (el) {
			el.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
		});
	}

	function applyTheme(mode, persist) {
		root.setAttribute('data-theme', mode);
		if (persist) {
			try {
				window.localStorage.setItem(THEME_KEY, mode);
			} catch (e) {
				// Ignore storage errors in private browsing.
			}
		}
		syncThemeUI(mode);
	}

	// 1. Dual Light/Dark Mode toggle & system preference listener.
	syncThemeUI(getTheme());

	document.addEventListener('click', function (e) {
		var toggle = e.target.closest('[data-pn-theme-toggle]');
		if (!toggle) return;
		var next = getTheme() === 'dark' ? 'light' : 'dark';
		applyTheme(next, true);
	});

	if (window.matchMedia) {
		var mql = window.matchMedia('(prefers-color-scheme: dark)');
		var onMediaChange = function (ev) {
			try {
				if (!window.localStorage.getItem(THEME_KEY)) {
					applyTheme(ev.matches ? 'dark' : 'light', false);
				}
			} catch (e) {
				// Ignore storage access errors.
			}
		};
		if (mql.addEventListener) {
			mql.addEventListener('change', onMediaChange);
		}
	}

	// 2. Mobile Offcanvas Drawer.
	var drawer = document.getElementById('pn-mobile-drawer');
	var drawerOpenBtn = document.querySelector('[data-pn-drawer-open]');

	function setDrawerOpen(open) {
		if (!drawer) return;
		if (open) {
			drawer.hidden = false;
			drawer.inert = false;
			drawer.setAttribute('aria-hidden', 'false');
			document.body.classList.add('pn-no-scroll');
			if (drawerOpenBtn) drawerOpenBtn.setAttribute('aria-expanded', 'true');
			requestAnimationFrame(function () {
				drawer.classList.add('is-open');
			});
		} else {
			if (drawer.contains(document.activeElement)) {
				if (drawerOpenBtn && drawerOpenBtn.offsetParent !== null) {
					drawerOpenBtn.focus();
				} else if (document.activeElement && typeof document.activeElement.blur === 'function') {
					document.activeElement.blur();
				}
			}
			drawer.classList.remove('is-open');
			drawer.setAttribute('aria-hidden', 'true');
			drawer.inert = true;
			document.body.classList.remove('pn-no-scroll');
			if (drawerOpenBtn) drawerOpenBtn.setAttribute('aria-expanded', 'false');
			setTimeout(function () {
				if (!drawer.classList.contains('is-open')) {
					drawer.hidden = true;
				}
			}, 200);
		}
	}

	if (drawer) {
		document.querySelectorAll('[data-pn-drawer-open]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				setDrawerOpen(true);
			});
		});

		drawer.querySelectorAll('[data-pn-drawer-close]').forEach(function (el) {
			el.addEventListener('click', function () {
				setDrawerOpen(false);
			});
		});

		// Inject submenu accordion buttons for mobile menu items with children.
		drawer.querySelectorAll('.menu-item-has-children').forEach(function (item) {
			var link = item.querySelector(':scope > a');
			var sub = item.querySelector(':scope > .sub-menu');
			if (!link || !sub) return;

			var btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'pn-submenu-toggle';
			btn.setAttribute('aria-expanded', 'false');
			btn.setAttribute('aria-label', 'Buka submenu ' + link.textContent.trim());
			btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';

			btn.addEventListener('click', function () {
				var expanded = item.classList.toggle('is-expanded');
				btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
			});

			link.insertAdjacentElement('afterend', btn);

			// If parent link has no href or '#', make clicking it also toggle submenu.
			var href = (link.getAttribute('href') || '').trim();
			if (!href || href === '#') {
				link.addEventListener('click', function (ev) {
					ev.preventDefault();
					btn.click();
				});
			}
		});
	}

	// 3. Search Modal.
	var searchModal = document.getElementById('pn-search-modal');
	var searchOpenBtn = document.querySelector('[data-pn-search-open]');

	function setSearchOpen(open) {
		if (!searchModal) return;
		if (open) {
			searchModal.hidden = false;
			searchModal.inert = false;
			searchModal.setAttribute('aria-hidden', 'false');
			document.body.classList.add('pn-no-scroll');
			if (searchOpenBtn) searchOpenBtn.setAttribute('aria-expanded', 'true');
			requestAnimationFrame(function () {
				searchModal.classList.add('is-open');
				var input = searchModal.querySelector('input[type="search"]');
				if (input) input.focus();
			});
		} else {
			if (searchModal.contains(document.activeElement)) {
				if (searchOpenBtn && searchOpenBtn.offsetParent !== null) {
					searchOpenBtn.focus();
				} else if (document.activeElement && typeof document.activeElement.blur === 'function') {
					document.activeElement.blur();
				}
			}
			searchModal.classList.remove('is-open');
			searchModal.setAttribute('aria-hidden', 'true');
			searchModal.inert = true;
			document.body.classList.remove('pn-no-scroll');
			if (searchOpenBtn) {
				searchOpenBtn.setAttribute('aria-expanded', 'false');
			}
			setTimeout(function () {
				if (!searchModal.classList.contains('is-open')) {
					searchModal.hidden = true;
				}
			}, 180);
		}
	}

	if (searchModal) {
		document.querySelectorAll('[data-pn-search-open]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				setSearchOpen(true);
			});
		});

		searchModal.querySelectorAll('[data-pn-search-close]').forEach(function (el) {
			el.addEventListener('click', function () {
				setSearchOpen(false);
			});
		});
	}

	// Global Escape handler for drawer and search modal.
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') return;
		if (searchModal && !searchModal.hidden) setSearchOpen(false);
		if (drawer && !drawer.hidden) setDrawerOpen(false);
	});

	// 4. Scroll-to-Top button.
	var scrollBtn = document.getElementById('pn-scroll-top');
	if (scrollBtn) {
		var onScroll = function () {
			var show = window.scrollY > 360;
			scrollBtn.hidden = !show;
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();

		scrollBtn.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

	// 5. YouTube Lite Podcast facade & vertical playlist switcher (mouse & keyboard).
	var mountYouTubeIframe = function (playerEl, ytId, title) {
		if (!playerEl || !ytId || !/^[A-Za-z0-9_-]{6,20}$/.test(ytId)) return;

		var iframe = document.createElement('iframe');
		iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(ytId) + '?autoplay=1&rel=0';
		iframe.title = title || 'Penalis Podcast';
		iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
		iframe.allowFullscreen = true;
		iframe.className = 'pn-podcast-iframe';

		playerEl.innerHTML = '';
		playerEl.appendChild(iframe);
		playerEl.setAttribute('data-pn-playing', '1');
		playerEl.removeAttribute('role');
		playerEl.removeAttribute('tabindex');
	};

	document.querySelectorAll('[data-pn-podcast-widget]').forEach(function (widget) {
		var playerEl = widget.querySelector('[data-pn-youtube-id]');
		if (!playerEl) return;

		var items = widget.querySelectorAll('[data-pn-podcast-item]');

		var setActiveItem = function (activeBtn, isPlaying) {
			items.forEach(function (btn) {
				var active = btn === activeBtn;
				btn.classList.toggle('is-active', active);
				btn.classList.toggle('is-playing', active && isPlaying);
				if (active) {
					btn.setAttribute('aria-current', 'true');
				} else {
					btn.removeAttribute('aria-current');
				}
				var stateEl = btn.querySelector('[data-pn-podcast-state]');
				if (stateEl) {
					stateEl.textContent = active ? (isPlaying ? 'Diputar' : 'Aktif') : '';
				}
			});
		};

		var activateCurrent = function () {
			if (playerEl.getAttribute('data-pn-playing') === '1') return;
			var ytId = playerEl.getAttribute('data-pn-youtube-id');
			var title = playerEl.getAttribute('data-pn-youtube-title') || 'Penalis Podcast';
			mountYouTubeIframe(playerEl, ytId, title);

			var activeBtn = widget.querySelector('[data-pn-podcast-item].is-active');
			if (activeBtn) {
				setActiveItem(activeBtn, true);
			}
		};

		playerEl.addEventListener('click', activateCurrent);
		playerEl.addEventListener('keydown', function (ev) {
			if (ev.key === 'Enter' || ev.key === ' ') {
				ev.preventDefault();
				activateCurrent();
			}
		});

		items.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var ytId = btn.getAttribute('data-yt-id');
				var title = btn.getAttribute('data-yt-title') || 'Penalis Podcast';
				if (!ytId || !/^[A-Za-z0-9_-]{6,20}$/.test(ytId)) return;

				if (btn.classList.contains('is-active') && playerEl.getAttribute('data-pn-playing') === '1') {
					return;
				}

				playerEl.setAttribute('data-pn-youtube-id', ytId);
				playerEl.setAttribute('data-pn-youtube-title', title);
				playerEl.setAttribute('aria-label', 'Putar video: ' + title);

				setActiveItem(btn, true);
				mountYouTubeIframe(playerEl, ytId, title);
			});
		});
	});

	// Fallback for any standalone YouTube Lite trigger outside a podcast widget.
	document.querySelectorAll('[data-pn-youtube-id]').forEach(function (trigger) {
		if (trigger.closest('[data-pn-podcast-widget]')) return;
		var activate = function () {
			if (trigger.getAttribute('data-pn-playing') === '1') return;
			mountYouTubeIframe(
				trigger,
				trigger.getAttribute('data-pn-youtube-id'),
				trigger.getAttribute('data-pn-youtube-title') || 'Penalis Podcast'
			);
		};
		trigger.addEventListener('click', activate, { once: true });
		trigger.addEventListener('keydown', function (ev) {
			if (ev.key === 'Enter' || ev.key === ' ') {
				ev.preventDefault();
				activate();
			}
		});
	});
})();
