/**
 * TASUED LIS front end: header, menu, search, filters, tabs, counters, reveal,
 * copy buttons, lightbox. No dependencies.
 */
(function () {
	'use strict';

	var i18n = (window.tlTheme && window.tlTheme.i18n) || {};
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (sel, root) { return (root || document).querySelector(sel); };
	var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
	var fmt = function (str, a, b) { return String(str || '').replace('%1$d', a).replace('%2$d', b).replace('%d', a); };
	var isDesktop = function () { return window.matchMedia('(min-width: 1100px)').matches; };

	/* ------------------------------------------------------------ Header */
	function initHeader(root) {
		$$('[data-header]', root).forEach(function (header) {
			if (header.dataset.tlReady) { return; }
			header.dataset.tlReady = '1';
			var topbar = $('.tl-topbar', header);
			var nav = $('.tl-nav', header);
			var openBtn = $('[data-nav-open]', header);
			var closeBtn = $('[data-nav-close]', header);
			var scrim = $('[data-scrim]', header);
			var search = $('[data-search]', header);
			var lastFocus = null;

			if (topbar) {
				header.style.setProperty('--tl-topbar-h', topbar.offsetHeight + 'px');
			}
			var bar = $('.tl-bar', header);
			var setSticky = function () {
				// The top strip slides away once the page is scrolled, so it only counts while shown.
				var h = (bar ? bar.offsetHeight : 76) + (topbar && !header.classList.contains('is-scrolled') ? topbar.offsetHeight : 0);
				document.documentElement.style.setProperty('--tl-sticky-top', (header.classList.contains('tl-header--sticky') || header.closest('.elementor-widget-tl-site-header') ? h : 0) + 'px');
			};
			setSticky();
			var ticking = false;
			window.addEventListener('scroll', function () {
				if (ticking) { return; }
				ticking = true;
				window.requestAnimationFrame(function () {
					header.classList.toggle('is-scrolled', window.scrollY > 60);
					setSticky();
					ticking = false;
				});
			}, { passive: true });

			// Drawer (small screens).
			function openNav() {
				lastFocus = document.activeElement;
				nav.classList.add('is-open');
				if (scrim) { scrim.hidden = false; requestAnimationFrame(function () { scrim.classList.add('is-on'); }); }
				openBtn.setAttribute('aria-expanded', 'true');
				document.body.style.overflow = 'hidden';
				var first = $('.tl-nav__link', nav) || closeBtn;
				setTimeout(function () { if (first) { first.focus(); } }, 50);
			}
			function closeNav() {
				if (!nav.classList.contains('is-open')) { return; }
				nav.classList.remove('is-open');
				if (scrim) { scrim.classList.remove('is-on'); setTimeout(function () { scrim.hidden = true; }, 300); }
				openBtn.setAttribute('aria-expanded', 'false');
				document.body.style.overflow = '';
				if (lastFocus) { lastFocus.focus(); }
			}
			if (openBtn && nav) { openBtn.addEventListener('click', openNav); }
			if (closeBtn) { closeBtn.addEventListener('click', closeNav); }
			if (scrim) { scrim.addEventListener('click', closeNav); }
			nav && nav.addEventListener('keydown', function (e) {
				if (e.key !== 'Tab' || !nav.classList.contains('is-open')) { return; }
				var f = $$('a[href], button:not([disabled])', nav).filter(function (el) { return el.offsetParent !== null; });
				if (!f.length) { return; }
				if (e.shiftKey && document.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
				else if (!e.shiftKey && document.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
			});
			window.addEventListener('resize', function () { if (isDesktop()) { closeNav(); } setSticky(); });

			// Sub-menus.
			$$('.tl-nav__toggle', header).forEach(function (btn) {
				var panel = document.getElementById(btn.getAttribute('aria-controls'));
				btn.addEventListener('click', function () {
					var open = btn.getAttribute('aria-expanded') === 'true';
					$$('.tl-nav__toggle[aria-expanded="true"]', header).forEach(function (o) {
						if (o !== btn) { o.setAttribute('aria-expanded', 'false'); var p = document.getElementById(o.getAttribute('aria-controls')); if (p) { p.classList.remove('is-open'); } }
					});
					btn.setAttribute('aria-expanded', open ? 'false' : 'true');
					if (panel) { panel.classList.toggle('is-open', !open); }
				});
			});
			document.addEventListener('click', function (e) {
				if (!isDesktop() || e.target.closest('.tl-nav__item')) { return; }
				$$('.tl-nav__toggle[aria-expanded="true"]', header).forEach(function (o) { o.setAttribute('aria-expanded', 'false'); var p = document.getElementById(o.getAttribute('aria-controls')); if (p) { p.classList.remove('is-open'); } });
			});

			// Search.
			function openSearch() {
				if (!search) { return; }
				lastFocus = document.activeElement;
				search.hidden = false;
				var input = $('input[type="search"]', search);
				if (input) { input.focus(); }
			}
			function closeSearch() {
				if (!search || search.hidden) { return; }
				search.hidden = true;
				if (lastFocus) { lastFocus.focus(); }
			}
			$$('[data-search-open]', header).forEach(function (b) { b.addEventListener('click', function () { search && search.hidden ? openSearch() : closeSearch(); }); });
			$$('[data-search-close]', header).forEach(function (b) { b.addEventListener('click', closeSearch); });
			document.addEventListener('click', function (e) {
				if (search && !search.hidden && !e.target.closest('[data-search]') && !e.target.closest('[data-search-open]')) { closeSearch(); }
			});
			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape') {
					closeSearch();
					closeNav();
					$$('.tl-nav__toggle[aria-expanded="true"]', header).forEach(function (o) { o.setAttribute('aria-expanded', 'false'); var p = document.getElementById(o.getAttribute('aria-controls')); if (p) { p.classList.remove('is-open'); } o.focus(); });
				}
				if (e.key === '/' && !/input|textarea|select/i.test(document.activeElement.tagName) && search) { e.preventDefault(); openSearch(); }
			});
		});
	}

	/* ------------------------------------------------------------ Filters */
	function initFilters(root) {
		$$('[data-filter-scope]', root).forEach(function (scope) {
			if (scope.dataset.tlReady) { return; }
			var list = $('[data-filter-list]', scope);
			var bar = $('.tl-filters', scope);
			if (!list || !bar) { return; }
			scope.dataset.tlReady = '1';
			var items = Array.prototype.slice.call(list.children);
			var text = $('[data-filter-text]', bar);
			var selects = $$('select[data-filter]', bar);
			var count = $('.tl-filters__count', bar);
			var empty = list.nextElementSibling && list.nextElementSibling.classList.contains('tl-empty--filtered') ? list.nextElementSibling : null;
			var params = new URLSearchParams(window.location.search);

			// Restore filters from the address (shareable filtered views).
			selects.forEach(function (s) { var v = params.get(s.dataset.filter); if (v && $('option[value="' + CSS.escape(v) + '"]', s)) { s.value = v; } });
			if (text && params.get('q')) { text.value = params.get('q'); }

			function apply(push) {
				var words = text ? text.value.toLowerCase().trim().split(/\s+/).filter(Boolean) : [];
				var shown = 0;
				items.forEach(function (it) {
					var target = it.matches('[data-text]') ? it : $('[data-text]', it) || it;
					var hay = target.getAttribute('data-text') || target.textContent.toLowerCase();
					var ok = words.every(function (w) { return hay.indexOf(w) !== -1; });
					selects.forEach(function (s) {
						if (!ok || !s.value) { return; }
						var vals = (target.getAttribute('data-' + s.dataset.filter) || '').split(' ');
						ok = vals.indexOf(s.value) !== -1;
					});
					it.hidden = !ok;
					if (ok) { shown++; }
				});
				selects.forEach(function (s) { s.classList.toggle('is-set', !!s.value); });
				var active = words.length || selects.some(function (s) { return s.value; });
				if (count) {
					count.textContent = active ? fmt(i18n.showing || 'Showing %1$d of %2$d', shown, items.length) : '';
					if (active) {
						var clear = document.createElement('button');
						clear.type = 'button';
						clear.textContent = i18n.clear || 'Clear filters';
						clear.addEventListener('click', function () { if (text) { text.value = ''; } selects.forEach(function (s) { s.value = ''; }); apply(true); });
						count.appendChild(clear);
					}
				}
				if (empty) { empty.hidden = shown !== 0; }
				if (push && window.history && window.history.replaceState) {
					var p = new URLSearchParams(window.location.search);
					selects.forEach(function (s) { s.value ? p.set(s.dataset.filter, s.value) : p.delete(s.dataset.filter); });
					text && text.value.trim() ? p.set('q', text.value.trim()) : p.delete('q');
					var qs = p.toString();
					window.history.replaceState(null, '', window.location.pathname + (qs ? '?' + qs : '') + window.location.hash);
				}
			}
			var t;
			if (text) { text.addEventListener('input', function () { clearTimeout(t); t = setTimeout(function () { apply(true); }, 120); }); }
			selects.forEach(function (s) { s.addEventListener('change', function () { apply(true); }); });
			if (selects.some(function (s) { return s.value; }) || (text && text.value)) { apply(false); }
		});
	}

	/* ------------------------------------------------------------ Tabs */
	function initTabs(root) {
		$$('[data-tabs]', root).forEach(function (wrap) {
			if (wrap.dataset.tlReady) { return; }
			wrap.dataset.tlReady = '1';
			var tabs = $$('[role="tab"]', wrap);
			function select(tab, focus) {
				tabs.forEach(function (t) {
					var on = t === tab;
					t.setAttribute('aria-selected', on ? 'true' : 'false');
					t.tabIndex = on ? 0 : -1;
					var panel = document.getElementById(t.getAttribute('aria-controls'));
					if (panel) { panel.hidden = !on; }
				});
				if (focus) { tab.focus(); }
			}
			tabs.forEach(function (tab, i) {
				tab.addEventListener('click', function () { select(tab); });
				tab.addEventListener('keydown', function (e) {
					var n = null;
					if (e.key === 'ArrowRight') { n = tabs[(i + 1) % tabs.length]; }
					if (e.key === 'ArrowLeft') { n = tabs[(i - 1 + tabs.length) % tabs.length]; }
					if (e.key === 'Home') { n = tabs[0]; }
					if (e.key === 'End') { n = tabs[tabs.length - 1]; }
					if (n) { e.preventDefault(); select(n, true); }
				});
			});
		});
	}

	/* ------------------------------------------------------------ Counters */
	function animateCount(el) {
		var raw = el.textContent.trim();
		var m = raw.match(/^([^\d]*)([\d,.]+)(.*)$/);
		if (!m || reduceMotion) { return; }
		var target = parseFloat(m[2].replace(/,/g, ''));
		if (!isFinite(target) || target === 0) { return; }
		var decimals = (m[2].split('.')[1] || '').length;
		var comma = m[2].indexOf(',') !== -1;
		var start = null;
		var dur = Math.min(1800, 700 + target * 4);
		el.style.minWidth = el.offsetWidth + 'px';
		function frame(ts) {
			if (!start) { start = ts; }
			var p = Math.min(1, (ts - start) / dur);
			var v = target * (1 - Math.pow(1 - p, 3));
			var s = v.toFixed(decimals);
			if (comma) { s = Number(s).toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals }); }
			el.textContent = m[1] + s + m[3];
			if (p < 1) { requestAnimationFrame(frame); } else { el.textContent = raw; }
		}
		requestAnimationFrame(frame);
	}

	/* ------------------------------------------------------------ Reveal */
	var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (!e.isIntersecting) { return; }
			var el = e.target;
			io.unobserve(el);
			if (el.hasAttribute('data-count')) { animateCount(el); return; }
			el.classList.add('is-in');
		});
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 }) : null;

	function initReveal(root) {
		var vh = window.innerHeight;
		$$('.tl-reveal:not(.is-in)', root).forEach(function (el) {
			var parent = el.parentElement;
			if (parent && !el.style.getPropertyValue('--tl-delay')) {
				var idx = Array.prototype.indexOf.call(parent.children, el) % 4;
				el.style.setProperty('--tl-delay', (idx * 0.07) + 's');
			}
			if (!io || el.getBoundingClientRect().top < vh * 0.92) { el.classList.add('is-in'); } else { io.observe(el); }
		});
		$$('[data-count]', root).forEach(function (el) {
			if (el.dataset.tlCounted) { return; }
			el.dataset.tlCounted = '1';
			if (io) { io.observe(el); }
		});
	}

	/* ------------------------------------------------------------ Copy */
	function initCopy(root) {
		$$('[data-copy]', root).forEach(function (btn) {
			if (btn.dataset.tlReady) { return; }
			btn.dataset.tlReady = '1';
			btn.addEventListener('click', function () {
				var value = btn.getAttribute('data-copy');
				var done = function () {
					btn.classList.add('is-done');
					var label = btn.getAttribute('aria-label');
					btn.setAttribute('aria-label', i18n.copied || 'Copied');
					var live = document.getElementById('tl-live');
					if (live) { live.textContent = i18n.copied || 'Copied'; }
					setTimeout(function () { btn.classList.remove('is-done'); if (label) { btn.setAttribute('aria-label', label); } }, 1800);
				};
				if (navigator.clipboard && window.isSecureContext) {
					navigator.clipboard.writeText(value).then(done);
				} else {
					var ta = document.createElement('textarea');
					ta.value = value; ta.style.position = 'fixed'; ta.style.opacity = '0';
					document.body.appendChild(ta); ta.select();
					try { document.execCommand('copy'); done(); } catch (e) {}
					ta.remove();
				}
			});
		});
	}

	/* ------------------------------------------------------------ Lightbox (with next / previous) */
	function initLightbox(root) {
		$$('[data-lightbox]', root).forEach(function (a) {
			if (a.dataset.tlReady) { return; }
			a.dataset.tlReady = '1';
			a.addEventListener('click', function (e) {
				e.preventDefault();
				var group = a.getAttribute('data-lightbox');
				var items = group ? $$('[data-lightbox="' + group + '"]') : [a];
				if (!items.length) { items = [a]; }
				var index = Math.max(0, items.indexOf(a));
				var box = document.createElement('div');
				box.className = 'tl-lightbox';
				box.setAttribute('role', 'dialog');
				box.setAttribute('aria-modal', 'true');
				var svg = function (d) { return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="' + d + '"/></svg>'; };
				box.innerHTML = '<figure><img alt=""><figcaption></figcaption></figure>' +
					'<button type="button" class="tl-iconbtn tl-lightbox__close">' + svg('M18 6 6 18M6 6l12 12') + '</button>' +
					(items.length > 1 ? '<button type="button" class="tl-iconbtn tl-lightbox__prev">' + svg('m15 18-6-6 6-6') + '</button><button type="button" class="tl-iconbtn tl-lightbox__next">' + svg('m9 18 6-6-6-6') + '</button><p class="tl-lightbox__count"></p>' : '');
				var img = box.querySelector('img');
				var cap = box.querySelector('figcaption');
				var count = box.querySelector('.tl-lightbox__count');
				box.querySelector('.tl-lightbox__close').setAttribute('aria-label', i18n.closeImg || 'Close');
				function show(i) {
					index = (i + items.length) % items.length;
					var it = items[index];
					var thumb = it.querySelector('img');
					var fig = it.closest('figure');
					var figcap = fig ? fig.querySelector('figcaption') : null;
					img.src = it.getAttribute('href');
					img.alt = thumb ? thumb.alt : '';
					cap.textContent = it.getAttribute('data-caption') || (figcap ? figcap.textContent : '');
					if (count) { count.textContent = (index + 1) + ' / ' + items.length; }
				}
				var close = function () { box.classList.remove('is-on'); setTimeout(function () { box.remove(); }, 250); document.removeEventListener('keydown', key); items[index].focus(); document.body.style.overflow = ''; };
				var key = function (ev) {
					if (ev.key === 'Escape') { close(); }
					if (ev.key === 'ArrowRight' && items.length > 1) { show(index + 1); }
					if (ev.key === 'ArrowLeft' && items.length > 1) { show(index - 1); }
				};
				box.addEventListener('click', function (ev) {
					if (ev.target.closest('.tl-lightbox__next')) { show(index + 1); return; }
					if (ev.target.closest('.tl-lightbox__prev')) { show(index - 1); return; }
					if (ev.target === box || ev.target.closest('.tl-lightbox__close')) { close(); }
				});
				var startX = null;
				box.addEventListener('touchstart', function (ev) { startX = ev.touches[0].clientX; }, { passive: true });
				box.addEventListener('touchend', function (ev) {
					if (startX === null || items.length < 2) { return; }
					var dx = ev.changedTouches[0].clientX - startX;
					if (Math.abs(dx) > 40) { show(index + (dx < 0 ? 1 : -1)); }
					startX = null;
				});
				if (items.length > 1) {
					box.querySelector('.tl-lightbox__prev').setAttribute('aria-label', 'Previous photo');
					box.querySelector('.tl-lightbox__next').setAttribute('aria-label', 'Next photo');
				}
				show(index);
				document.addEventListener('keydown', key);
				document.body.appendChild(box);
				document.body.style.overflow = 'hidden';
				requestAnimationFrame(function () { box.classList.add('is-on'); });
				box.querySelector('.tl-lightbox__close').focus();
			});
		});
	}

	/* ------------------------------------------------------------ Jump navigation */
	function initJumpNav(root) {
		$$('.tl-jumpnav, .tl-onpage', root).forEach(function (nav) {
			if (nav.dataset.tlReady || !io) { return; }
			nav.dataset.tlReady = '1';
			var links = $$('a[href^="#"]', nav);
			var map = {};
			var spy = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (e.isIntersecting && map[e.target.id]) {
						links.forEach(function (l) { l.classList.remove('is-active'); });
						map[e.target.id].classList.add('is-active');
					}
				});
			}, { rootMargin: '-30% 0px -60% 0px' });
			links.forEach(function (l) {
				var target = document.getElementById(l.getAttribute('href').slice(1));
				if (target) { map[target.id] = l; spy.observe(target); }
			});
		});
	}

	/* ------------------------------------------------------------ Misc */
	function initMisc(root) {
		$$('[data-totop]', root).forEach(function (a) {
			a.addEventListener('click', function (e) {
				e.preventDefault();
				window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
				var main = document.getElementById('main');
				if (main) { main.focus({ preventScroll: true }); }
			});
		});
		// After a form is sent, move focus to the confirmation.
		var done = $('.tl-form-done, .tl-form-error', root);
		if (done && /tl_sent=/.test(window.location.search)) { done.setAttribute('tabindex', '-1'); done.focus(); }
	}

	/* ------------------------------------------------------------ Donation amount */
	function initDonate(root) {
		$$('.tl-donate form', root).forEach(function (f) {
			var other = $('.tl-donate__other', f);
			if (!other) { return; }
			var sync = function () {
				var on = f.querySelector('input[name="amount"]:checked');
				var isOther = on && on.value === 'other';
				other.hidden = !isOther;
				$('input', other).required = !!isOther;
			};
			$$('input[name="amount"]', f).forEach(function (r) { r.addEventListener('change', sync); });
			sync();
		});
	}

	function init(root) {
		root = root || document;
		initHeader(root);
		initFilters(root);
		initTabs(root);
		initReveal(root);
		initCopy(root);
		initLightbox(root);
		initJumpNav(root);
		initDonate(root);
		initMisc(root);
	}

	if (!document.getElementById('tl-live')) {
		var live = document.createElement('div');
		live.id = 'tl-live';
		live.className = 'screen-reader-text';
		live.setAttribute('aria-live', 'polite');
		document.body.appendChild(live);
	}
	window.tlInit = init;
	window.tlReady = true;
	init(document);
})();
