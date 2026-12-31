/**
 * HiaDigi theme — front-end behaviour. No dependencies.
 * Every module is idempotent (re-runnable inside the Elementor editor).
 */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var HD = window.HD || {};
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
	var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');

	root.classList.add('js');

	function $$(sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); }
	function once(el, key) { if (el['hd_' + key]) { return false; } el['hd_' + key] = true; return true; }
	function svg(path) { return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + path + '</svg>'; }
	var ICON = { plus: svg('<path d="M12 5v14M5 12h14"/>'), minus: svg('<path d="M5 12h14"/>') };

	/* ---------- Time helpers (office time zone) ---------- */
	var TZ = HD.tz || 'Asia/Kolkata';
	function zoned(date) {
		var parts = {};
		try {
			new Intl.DateTimeFormat('en-GB', { timeZone: TZ, hour12: false, weekday: 'short', year: 'numeric', month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit', second: '2-digit' })
				.formatToParts(date).forEach(function (p) { parts[p.type] = p.value; });
		} catch (e) {
			return zoned.fallback(date);
		}
		parts.hour = parts.hour === '24' ? '00' : parts.hour;
		return parts;
	}
	zoned.fallback = function (d) {
		var pad = function (n) { return (n < 10 ? '0' : '') + n; };
		return { hour: pad(d.getHours()), minute: pad(d.getMinutes()), second: pad(d.getSeconds()), weekday: d.toDateString().slice(0, 3), day: pad(d.getDate()), month: d.toDateString().slice(4, 7), year: String(d.getFullYear()) };
	};

	/** Visitor's own city from their time zone ("Europe/London" -> "London"). */
	function localCity() {
		try {
			var tz = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
			var city = tz.indexOf('/') > -1 ? tz.split('/').pop().replace(/_/g, ' ') : '';
			// Browsers still report some old zone names.
			var renamed = { Calcutta: 'Kolkata', Saigon: 'Ho Chi Minh City', Kiev: 'Kyiv', Rangoon: 'Yangon', Katmandu: 'Kathmandu', Ho_Chi_Minh: 'Ho Chi Minh City' };
			return renamed[city] || city;
		} catch (e) { return ''; }
	}

	/* Clocks show the visitor's local time (data-local) or the office time; we're available around the clock. */
	function initClocks() {
		var clocks = $$('[data-clock]'), dates = $$('[data-date]'), labels = $$('[data-tz-label]');
		if (!clocks.length && !dates.length) { return; }
		if (!initClocks.labelled) {
			initClocks.labelled = true;
			var city = localCity();
			labels.forEach(function (l) { l.textContent = city ? (l.hasAttribute('data-tz-plain') ? city : ' · ' + city) : ''; });
		}
		var office = zoned(new Date()), local = zoned.fallback(new Date());
		clocks.forEach(function (c) { var p = c.hasAttribute('data-local') ? local : office; c.textContent = p.hour + ':' + p.minute + (c.hasAttribute('data-seconds') ? ':' + p.second : ''); });
		dates.forEach(function (c) { var p = c.hasAttribute('data-local') ? local : office; c.textContent = p.weekday + ', ' + p.day + ' ' + p.month; });
		if (!initClocks.timer) { initClocks.timer = setInterval(initClocks, 1000); }
	}

	/* ---------- Header: scrolled / hide on scroll down ---------- */
	function initHeader() {
		var header = doc.querySelector('[data-header]');
		if (!header || !once(header, 'header')) { return; }
		var last = window.scrollY, ticking = false;
		function update() {
			var y = window.scrollY;
			header.classList.toggle('is-scrolled', y > 24);
			var menuOpen = root.classList.contains('menu-open') || header.querySelector('.nav__item--d0.is-open');
			header.classList.toggle('is-hidden', !menuOpen && y > 320 && y > last + 4);
			if (y < last - 4 || y < 320) { header.classList.remove('is-hidden'); }
			last = y; ticking = false;
		}
		window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
		update();
		header.addEventListener('focusin', function () { header.classList.remove('is-hidden'); });
	}

	/* ---------- Navigation dropdowns (desktop + mobile) ---------- */
	function setOpen(item, open) {
		item.classList.toggle('is-open', open);
		var t = item.querySelector(':scope > .nav__toggle, :scope > .nav__link[aria-expanded]');
		$$(':scope > [aria-expanded]', item).forEach(function (b) { b.setAttribute('aria-expanded', open ? 'true' : 'false'); });
		if (t) { t.setAttribute('aria-expanded', open ? 'true' : 'false'); }
	}
	function initNav() {
		$$('.nav, .mnav').forEach(function (nav) {
			if (!once(nav, 'nav')) { return; }
			var desktop = nav.classList.contains('nav');
			$$('.nav__item--d0.has-children', nav).forEach(function (item) {
				var timer;
				$$(':scope > .nav__toggle, :scope > button.nav__link', item).forEach(function (btn) {
					btn.addEventListener('click', function (e) {
						e.preventDefault();
						var open = !item.classList.contains('is-open');
						$$('.nav__item--d0.is-open', nav).forEach(function (o) { if (o !== item) { setOpen(o, false); } });
						setOpen(item, open);
					});
				});
				if (desktop) {
					item.addEventListener('mouseenter', function () { if (!finePointer.matches) { return; } clearTimeout(timer); $$('.nav__item--d0.is-open', nav).forEach(function (o) { if (o !== item) { setOpen(o, false); } }); setOpen(item, true); });
					item.addEventListener('mouseleave', function () { if (!finePointer.matches) { return; } timer = setTimeout(function () { setOpen(item, false); }, 180); });
					item.addEventListener('focusout', function (e) { if (!item.contains(e.relatedTarget)) { setOpen(item, false); } });
				}
				item.addEventListener('keydown', function (e) {
					if (e.key === 'Escape' && item.classList.contains('is-open')) {
						setOpen(item, false);
						var b = item.querySelector(':scope > .nav__toggle, :scope > .nav__link');
						if (b) { b.focus(); }
					}
				});
			});
			if (desktop) {
				doc.addEventListener('click', function (e) { if (!nav.contains(e.target)) { $$('.nav__item--d0.is-open', nav).forEach(function (o) { setOpen(o, false); }); } });
				initGlide(nav);
			}
		});
	}

	/* One highlight that slides to the hovered/focused top-level item (drawn by .nav::before). */
	function initGlide(nav) {
		var on = false;
		function moveTo(item) {
			var r = item.getBoundingClientRect(), n = nav.getBoundingClientRect();
			if (!on) { nav.classList.add('glide-instant'); }
			nav.style.setProperty('--gx', (r.left - n.left) + 'px');
			nav.style.setProperty('--gw', r.width + 'px');
			if (!on) { void nav.offsetWidth; nav.classList.remove('glide-instant'); }
			nav.classList.add('is-gliding');
			on = true;
		}
		function hide() { nav.classList.remove('is-gliding'); on = false; }
		nav.classList.add('has-glide');
		$$(':scope > .nav__item--d0', nav).forEach(function (item) {
			item.addEventListener('mouseenter', function () { if (finePointer.matches) { moveTo(item); } });
			item.addEventListener('focusin', function (e) { if (e.target.matches(':focus-visible')) { moveTo(item); } });
		});
		nav.addEventListener('mouseleave', hide);
		nav.addEventListener('focusout', function (e) { if (!nav.contains(e.relatedTarget)) { hide(); } });
	}

	/* ---------- Pricing slider: drag freely, snap to the nearest pack on release ---------- */
	function initKslider() {
		$$('[data-kslider]').forEach(function (k) {
			if (!once(k, 'kslider')) { return; }
			var input = k.querySelector('.kslider__range'), plans = $$('[data-kplan]', k), sides = $$('[data-kside]', k), ticks = $$('[data-ktick]', k);
			if (!input || !plans.length) { return; }
			var last = Math.max(1, plans.length - 1), cur = -1;
			function fill(v) { k.style.setProperty('--p', v / last); }
			function show(i) {
				if (i === cur) { return; }
				cur = i;
				plans.concat(sides).forEach(function (p) { var j = (p.hasAttribute('data-kside') ? sides : plans).indexOf(p); p.hidden = j !== i; p.classList.toggle('is-active', j === i); });
				ticks.forEach(function (t, j) { t.classList.toggle('is-active', j === i); });
				input.setAttribute('aria-valuetext', plans[i].getAttribute('data-label') || '');
			}
			function snap() { var i = Math.round(parseFloat(input.value)); input.value = i; fill(i); show(i); }
			input.addEventListener('input', function () { var v = parseFloat(input.value); fill(v); show(Math.round(v)); });
			input.addEventListener('change', snap);
			input.addEventListener('pointerup', snap);
			input.addEventListener('keydown', function (e) {
				var d = { ArrowRight: 1, ArrowUp: 1, ArrowLeft: -1, ArrowDown: -1 }[e.key];
				if (d) { e.preventDefault(); input.value = Math.max(0, Math.min(last, cur + d)); snap(); }
			});
			ticks.forEach(function (t, j) { t.addEventListener('click', function () { input.value = j; snap(); }); });
			$$('[data-kgo]', k).forEach(function (b) { b.addEventListener('click', function () { input.value = b.getAttribute('data-kgo'); snap(); input.focus(); }); });
			snap();
		});
	}

	/* ---------- Mobile menu ---------- */
	function initMobileMenu() {
		var btn = doc.querySelector('[data-menu-toggle]'), menu = doc.querySelector('[data-mobile-menu]');
		if (!btn || !menu || !once(btn, 'menu')) { return; }
		function set(open) {
			root.classList.toggle('menu-open', open);
			clearTimeout(set.t);
			if (open) {
				menu.hidden = false;
				requestAnimationFrame(function () { requestAnimationFrame(function () { menu.classList.add('is-open'); }); });
			} else {
				menu.classList.remove('is-open');
				set.t = setTimeout(function () { menu.hidden = true; }, reduce.matches ? 0 : 360);
			}
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) { var f = menu.querySelector('a, button'); if (f) { setTimeout(function () { f.focus(); }, 50); } }
		}
		menu.hidden = true;
		btn.addEventListener('click', function () { set(!root.classList.contains('menu-open')); });
		doc.addEventListener('keydown', function (e) { if (e.key === 'Escape' && root.classList.contains('menu-open')) { set(false); btn.focus(); } });
		menu.addEventListener('click', function (e) { var a = e.target.closest('a[href]'); if (a && a.getAttribute('href').charAt(0) !== '#') { set(false); } });
		window.addEventListener('resize', function () { if (window.innerWidth > 1024 && root.classList.contains('menu-open')) { set(false); } });
	}

	/* ---------- Reveal on scroll + count up ---------- */
	var io;
	function countUp(el) {
		var target = parseFloat(el.getAttribute('data-count'));
		if (isNaN(target) || el.hd_counted) { return; }
		el.hd_counted = true;
		var suffix = el.getAttribute('data-suffix') || '', dec = (String(target).split('.')[1] || '').length;
		if (reduce.matches) { el.textContent = target.toFixed(dec) + suffix; return; }
		var start = null, dur = 1400;
		function step(ts) {
			if (!start) { start = ts; }
			var k = Math.min(1, (ts - start) / dur), e = 1 - Math.pow(1 - k, 3);
			el.textContent = (target * e).toFixed(dec) + suffix;
			if (k < 1) { requestAnimationFrame(step); }
		}
		el.textContent = (0).toFixed(dec) + suffix;
		requestAnimationFrame(step);
	}
	function initReveal() {
		var els = $$('[data-reveal]:not(.is-in), [data-count]');
		if (!('IntersectionObserver' in window) || reduce.matches) {
			els.forEach(function (el) { el.classList.add('is-in'); if (el.hasAttribute('data-count')) { countUp(el); } });
			return;
		}
		io = io || new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) { return; }
				en.target.classList.add('is-in');
				if (en.target.hasAttribute('data-count')) { countUp(en.target); }
				io.unobserve(en.target);
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
		var vh = window.innerHeight;
		els.forEach(function (el) {
			if (!once(el, 'rv')) { return; }
			// Already on screen at load (e.g. the hero's bottom bar): reveal now.
			var r = el.getBoundingClientRect();
			if (r.top < vh && r.bottom > 0 && window.scrollY < 10) {
				el.classList.add('is-in');
				if (el.hasAttribute('data-count')) { countUp(el); }
				return;
			}
			io.observe(el);
		});
	}

	/* ---------- Hero: cursor ring + click ripples ---------- */
	/* ---------- Hero background video: pick the file, play only while visible ---------- */
	/* ---------- Hero title: wrap each word (highlighted words stay whole) for a staggered rise ---------- */
	/* Location heroes: scroll camera. The photo pushes in and drifts as the page scrolls. */
	function initPlaceCamera() {
		var hero = document.querySelector('.sp-hero--place');
		if (!hero || reduce.matches) { return; }
		var ticking = false;
		function update() {
			ticking = false;
			var h = hero.offsetHeight || 1;
			var p = Math.min(Math.max(window.scrollY / h, 0), 1);
			hero.style.setProperty('--cam', p.toFixed(4));
		}
		window.addEventListener('scroll', function () {
			if (!ticking) { ticking = true; requestAnimationFrame(update); }
		}, { passive: true });
		window.addEventListener('resize', update);
		update();
		hero.classList.add('has-cam');
	}

	/* Location heroes: the place name types in, then a line types through the services. */
	function initTypeHero() {
		var t = document.querySelector('.sp-hero__title[data-type]');
		var line = document.querySelector('.sp-hero__typed');
		if (!t || t.hasAttribute('data-typing') || reduce.matches) { return; }
		t.setAttribute('data-typing', '');
		var name = t.textContent, caret = document.createElement('span'), txt = document.createElement('span');
		caret.className = 'tw-caret';
		t.setAttribute('aria-label', name);
		txt.setAttribute('aria-hidden', 'true');
		t.textContent = '';
		t.appendChild(txt); t.appendChild(caret);
		var lineTxt = line && line.querySelector('.sp-hero__typed-txt');
		var lineCaret = line && line.querySelector('.tw-caret');
		var words = line ? line.getAttribute('data-typed').split('|') : [];
		if (line) { lineTxt.textContent = ''; line.classList.add('is-waiting'); }
		function type(el, str, speed, done) {
			var i = 0;
			(function step() {
				el.textContent = str.slice(0, ++i);
				if (i < str.length) { setTimeout(step, speed + Math.random() * speed * .6); } else if (done) { done(); }
			})();
		}
		function erase(el, done) {
			(function step() {
				el.textContent = el.textContent.slice(0, -1);
				if (el.textContent) { setTimeout(step, 32); } else { done(); }
			})();
		}
		function cycle(k) {
			type(lineTxt, words[k], 62, function () {
				setTimeout(function () {
					erase(lineTxt, function () { setTimeout(function () { cycle((k + 1) % words.length); }, 280); });
				}, 2000);
			});
		}
		setTimeout(function () {
			type(txt, name, 105, function () {
				if (!line) { return; }
				setTimeout(function () {
					caret.remove();
					line.classList.remove('is-waiting');
					lineCaret.classList.add('is-on');
					cycle(0);
				}, 500);
			});
		}, 350);
	}

	function initHeroWords() {
		var t = document.querySelector('.hero__title');
		if (!t || t.hasAttribute('data-words')) { return; }
		t.setAttribute('data-words', '');
		var i = 0;
		function wrap(node) {
			var outer = document.createElement('span'), inner = document.createElement('span');
			outer.className = 'hw'; inner.className = 'hw__i';
			inner.style.setProperty('--i', i++);
			outer.appendChild(inner);
			return { outer: outer, inner: inner };
		}
		Array.prototype.slice.call(t.childNodes).forEach(function (n) {
			if (n.nodeType === 3) {
				var frag = document.createDocumentFragment();
				n.textContent.split(/(\s+)/).forEach(function (part) {
					if (!part) { return; }
					if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
					var w = wrap(); w.inner.textContent = part; frag.appendChild(w.outer);
				});
				t.replaceChild(frag, n);
			} else if (n.nodeType === 1 && n.tagName !== 'BR') {
				var w = wrap(); t.replaceChild(w.outer, n); w.inner.appendChild(n);
			}
		});
		// Paint the words in their start position first, then play the rise.
		t.classList.remove('is-in');
		void t.offsetWidth;
		requestAnimationFrame(function () { requestAnimationFrame(function () { t.classList.add('is-in'); }); });
	}

	function initHeroVideo() {
		$$('[data-hero-video]').forEach(function (v) {
			if (!once(v, 'hvid')) { return; }
			var conn = navigator.connection || {};
			if (reduce.matches || conn.saveData) { return; } // keep the still frame
			// Screens up to ~1920 real pixels wide (phones, regular monitors) get the smaller file; Retina laptops and big screens the large one.
			var px = Math.max(window.innerWidth, 1) * Math.min(window.devicePixelRatio || 1, 2);
			var small = px <= 2000 && v.getAttribute('data-src-mobile');
			// Phones (up to ~1000 real pixels wide) get the 720p copy when there is one.
			var tiny = px <= 1000 && v.getAttribute('data-src-small');
			v.src = tiny || small || v.getAttribute('data-src');
			v.muted = true;
			function play() { var p = v.play(); if (p && p.catch) { p.catch(function () {}); } }
			if ('IntersectionObserver' in window) {
				new IntersectionObserver(function (en) { if (en[0].isIntersecting) { play(); } else { v.pause(); } }).observe(v);
			} else { play(); }
			doc.addEventListener('visibilitychange', function () { if (doc.hidden) { v.pause(); } });
		});
	}

	function initHero() {
		$$('[data-hero]').forEach(function (hero) {
			if (!once(hero, 'hero')) { return; }
			var cursor = hero.querySelector('.hero__cursor'), ripples = hero.querySelector('.hero__ripples');
			var hint = hero.querySelector('.hero__hint'), hintKey = 'hd_ripple_hint_done';
			// Mouse users: the hint travels with the cursor ring, shows only the action ("click to send a ripple"),
			// and retires after the first ripple for the rest of the visit.
			if (hint && cursor && finePointer.matches && !reduce.matches) {
				var parts = hint.textContent.split(' · ');
				hint.lastChild.textContent = parts[parts.length - 1];
				hero.classList.add('has-cursor-hint');
				try { if (sessionStorage.getItem(hintKey)) { hero.classList.add('hint-done'); } } catch (err) {}
			}
			hero.addEventListener('pointermove', function (e) {
				if (!cursor || e.pointerType !== 'mouse') { return; }
				var r = hero.getBoundingClientRect(), x = e.clientX - r.left, y = e.clientY - r.top;
				var overUi = e.target.closest('a, button, input, textarea, select');
				cursor.style.transform = 'translate(' + x + 'px,' + y + 'px)';
				cursor.style.left = '0'; cursor.style.top = '0';
				cursor.classList.toggle('is-on', !overUi);
				if (hint && hero.classList.contains('has-cursor-hint')) {
					var w = hint.offsetWidth, hx = x + 34 + w > r.width - 12 ? x - 34 - w : x + 34;
					hint.style.transform = 'translate(' + hx + 'px,' + (y - hint.offsetHeight / 2) + 'px)';
				}
			});
			hero.addEventListener('pointerleave', function () { if (cursor) { cursor.classList.remove('is-on'); } });
			hero.addEventListener('click', function (e) {
				if (!ripples || reduce.matches || e.target.closest('a, button')) { return; }
				var r = hero.getBoundingClientRect(), s = doc.createElement('span');
				s.className = 'hero__ripple';
				s.style.left = (e.clientX - r.left) + 'px'; s.style.top = (e.clientY - r.top) + 'px';
				ripples.appendChild(s);
				setTimeout(function () { s.remove(); }, 1700);
				if (!hero.classList.contains('hint-done')) {
					setTimeout(function () { hero.classList.add('hint-done'); }, 900);
					try { sessionStorage.setItem(hintKey, '1'); } catch (err) {}
				}
			});
		});
	}

	/* ---------- Radar: highlight points as the sweep passes ---------- */
	function initRadar() {
		$$('[data-radar]').forEach(function (radar) {
			if (!once(radar, 'radar')) { return; }
			var sweep = radar.querySelector('.radar__sweep');
			var pts = $$('.radar__pt', radar);
			var ping = radar.closest('section') && radar.closest('section').querySelector('[data-radar-ping]');
			if (!sweep || !pts.length) { return; }
			if (reduce.matches) { pts.forEach(function (p) { p.classList.add('is-hit'); }); return; }
			var visible = false, period = 7000, lastHit = null;
			new IntersectionObserver(function (en) { visible = en[0].isIntersecting; if (visible) { requestAnimationFrame(loop); } }).observe(radar);
			function loop() {
				if (!visible) { return; }
				var anim = sweep.getAnimations ? sweep.getAnimations()[0] : null;
				var t = anim && anim.currentTime != null ? anim.currentTime : performance.now();
				var a = ((t % period) / period) * 360;
				pts.forEach(function (p) {
					var d = (a - (+p.getAttribute('data-angle')) + 360) % 360;
					var hit = d < 75;
					if (hit && !p.classList.contains('is-hit') && d < 8 && ping && lastHit !== p) { ping.textContent = p.getAttribute('data-ping'); lastHit = p; }
					p.classList.toggle('is-hit', hit);
				});
				requestAnimationFrame(loop);
			}
		});
	}

	/* ---------- Presence globe: dotted earth, arcs from the office, tours each market ---------- */
	// Land as dots on a 1.5° grid (Natural Earth 110m, public domain), run-length encoded per latitude row.
	var GLOBE_LAND = {"step":1.5,"rows":120,"r":[[],[],[],[],[11,1],[8,8],[10,8,22,1,31,1],[11,10,25,1],[14,1,16,8],[10,1,14,1,20,6,39,1,45,3,52,1],[10,1,22,7,42,1,48,4],[11,2,14,2,18,2,25,6,46,1,49,1,51,10],[0,1,12,1,14,2,18,5,27,3,34,15,50,1,53,13,67,4],[4,5,11,1,13,1,15,3,19,1,24,2,29,7,46,3,55,1,57,21,81,1],[1,2,16,2,19,1,24,2,28,3,37,11,54,1,56,1],[2,3,26,2,31,2,38,13,58,1,66,1],[0,1,2,2,27,1,31,4,39,5,46,7,56,1,60,1],[6,20,27,1,32,2,38,3,47,1,56,3,60,46],[5,22,32,1,41,2,58,3,63,48],[5,5,11,17,33,3,44,1,60,4,65,44,110,4],[6,3,14,15,35,3,39,1,63,5,70,41,113,1,116,1],[8,2,16,15,37,5,62,1,68,2,73,41,120,2],[7,1,18,16,38,6,64,1,69,1,71,1,74,43,124,3],[6,1,19,19,39,8,66,1,68,1,76,46,130,2],[20,19,40,10,68,4,74,54,134,2],[22,19,42,9,72,3,76,58,139,1],[22,26,50,1,52,1,77,59,137,1],[24,27,53,2,77,65],[25,27,56,2,80,64],[26,30,83,14,99,1,101,5,108,39],[27,26,54,1,85,7,93,7,105,3,110,41,154,1],[27,26,84,5,92,3,97,5,108,3,114,38,156,2],[28,26,86,5,96,2,100,4,106,3,110,5,117,38,160,1],[29,25,88,4,103,1,106,12,120,34,155,1,157,1,164,1],[30,25,89,5,105,2,108,12,122,34,159,2,167,1],[31,25,93,2,98,4,111,3,115,46,163,2,169,2],[32,25,95,1,97,7,111,1,118,45,167,1,170,4],[34,22,96,10,120,47,172,1,174,2],[36,20,96,14,113,2,121,49,175,1],[38,18,97,16,114,58],[39,10,52,1,56,1,99,33,134,41],[39,1,41,8,57,2,98,28,127,8,137,40],[40,1,42,7,59,1,99,29,129,8,142,37],[41,1,44,6,100,30,132,8,142,1,150,31,182,1],[45,5,101,31,134,13,153,29,184,1],[46,5,62,2,101,33,136,12,155,12,168,13],[46,6,56,2,64,2,102,34,138,11,158,9,170,9],[48,5,56,2,68,2,103,34,139,10,159,8,173,7,182,1],[50,8,104,35,141,9,161,6,175,8,191,1],[53,1,55,6,105,36,143,6,163,4,178,7,192,2],[57,6,105,38,144,4,165,3,180,7,195,1],[60,3,106,40,166,3,181,1,183,5,197,1],[61,2,70,3,107,39,149,2,167,3,182,1,185,3,195,1,197,1,199,1],[62,2,69,2,72,6,109,43,169,2,183,1,188,1,196,1,199,1],[65,1,67,13,110,42,170,1,172,1,184,1,200,3],[68,13,111,41,172,1,185,1,196,1,201,2],[68,17,113,6,123,29,183,1,186,2,196,3],[68,18,126,25,184,1,186,2,195,3],[68,18,126,25,185,2,188,1,194,5],[67,20,126,23,186,3,193,6,200,3,205,1],[66,23,126,22,187,2,193,5,205,1,208,1],[66,24,126,21,187,3,193,5,199,2,209,1,211,2],[66,28,127,19,187,3,200,1,208,7],[66,30,127,18,189,1,211,5],[66,30,127,18,189,2,192,1,211,5,222,1],[67,29,128,17,193,2,210,4,216,1,224,1],[67,28,127,18,197,1,200,1,216,1],[67,26,126,18,210,1],[67,25,126,17,202,4,209,1],[67,24,124,19,148,1,198,1,200,4,208,2],[68,23,123,18,145,2,195,8,206,3],[69,21,122,17,143,3,192,11,204,3],[69,19,121,15,141,4,190,16],[69,18,121,13,140,3,187,18],[68,18,120,13,138,3,183,21,214,1],[67,16,119,13,137,3,180,23],[66,14,118,12,136,2,178,23],[65,13,116,11,175,24],[64,13,115,10,173,23],[63,13,114,9,171,23],[62,12,113,7,169,22],[61,11,112,6,167,6,177,11],[60,10,110,4,164,5,175,1,177,7],[59,8,173,7,192,1],[57,9,171,5],[56,8,168,1,170,1,185,2],[55,6,182,1],[53,4,162,2,176,2],[52,5,159,1,172,1],[50,5,166,2],[49,3,161,2],[48,4],[46,4],[44,3],[43,3,49,2],[42,3],[42,2],[],[],[]]};
	var globePts = null;
	function globeLand() {
		if (globePts) { return globePts; }
		var D = Math.PI / 180, rows = GLOBE_LAND.rows, step = GLOBE_LAND.step, xs = [], ys = [], zs = [];
		GLOBE_LAND.r.forEach(function (runs, ri) {
			var lat = 90 - (ri + 0.5) * 180 / rows, n = Math.max(1, Math.round(360 * Math.cos(lat * D) / step));
			for (var k = 0; k < runs.length; k += 2) {
				for (var ci = runs[k]; ci < runs[k] + runs[k + 1]; ci++) {
					var lng = -180 + (ci + 0.5) * 360 / n, c = Math.cos(lat * D);
					xs.push(c * Math.sin(lng * D)); ys.push(Math.sin(lat * D)); zs.push(c * Math.cos(lng * D));
				}
			}
		});
		globePts = { x: new Float32Array(xs), y: new Float32Array(ys), z: new Float32Array(zs), n: xs.length };
		return globePts;
	}

	function initGlobe() {
		$$('[data-globe]').forEach(function (box) {
			var canvas = box.querySelector('.globe__canvas'), stage = box.querySelector('.globe__stage');
			if (!canvas || !canvas.getContext || !stage || !once(box, 'globe')) { return; }
			var cfg;
			try { cfg = JSON.parse(box.getAttribute('data-globe')); } catch (e) { return; }
			var D = Math.PI / 180, ctx = canvas.getContext('2d'), land = globeLand();
			var items = $$('.globe__mkt', box), still = reduce.matches;
			function vec(lat, lng) { var c = Math.cos(lat * D); return [c * Math.sin(lng * D), Math.sin(lat * D), c * Math.cos(lng * D)]; }
			function dot3(a, b) { return a[0] * b[0] + a[1] * b[1] + a[2] * b[2]; }
			function slerp(a, b, t) {
				var w = Math.acos(Math.max(-1, Math.min(1, dot3(a, b))));
				if (w < 1e-4) { return a.slice(); }
				var s = Math.sin(w), p = Math.sin((1 - t) * w) / s, q = Math.sin(t * w) / s;
				return [a[0] * p + b[0] * q, a[1] * p + b[1] * q, a[2] * p + b[2] * q];
			}
			var hq = vec(cfg.hq.lat, cfg.hq.lng);
			var mkts = (cfg.markets || []).map(function (m) {
				var v = vec(m.lat, m.lng), ang = Math.acos(Math.max(-1, Math.min(1, dot3(hq, v)))), arc = [];
				if (ang > 2 * D) {
					var h = 0.06 + 0.22 * ang / Math.PI;
					for (var k = 0; k <= 64; k++) {
						var p = slerp(hq, v, k / 64), lift = 1 + h * Math.sin(Math.PI * k / 64);
						arc.push([p[0] * lift, p[1] * lift, p[2] * lift]);
					}
				}
				// View centre sits between the office and the market, so both ends of the arc show.
				var c = slerp(hq, v, 0.6);
				return { name: m.name, v: v, arc: arc, atHq: ang <= 2 * D, lat: Math.asin(c[1]) / D, lng: Math.atan2(c[0], c[2]) / D };
			});
			var projs = (cfg.projects || []).map(function (p) { return { name: p.name, v: vec(p.lat, p.lng) }; });

			var W = 0, H = 0, dpr = 1, cx = 0, cy = 0, R = 0;
			var rot = { r: 0, t: 0 }, aim = { r: 0, t: 0 }, active = -1, focusAt = 0, nextAt = 0, holdUntil = 0;
			var TOUR = 4800, visible = false, raf = 0, last = 0, drag = null, hover = false;

			function size() {
				var r = canvas.getBoundingClientRect();
				W = r.width; H = r.height; dpr = Math.min(window.devicePixelRatio || 1, 2);
				canvas.width = Math.round(W * dpr); canvas.height = Math.round(H * dpr);
				ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
				var s = stage.getBoundingClientRect();
				cx = s.left - r.left + s.width / 2; cy = s.top - r.top + s.height * 0.47;
				R = Math.min(s.width * 0.42, s.height * 0.41);
			}
			function project(v, out) {
				var cr = Math.cos(rot.r), sr = Math.sin(rot.r), ct = Math.cos(rot.t), st = Math.sin(rot.t);
				var x = v[0] * cr + v[2] * sr, z1 = v[2] * cr - v[0] * sr, y = v[1] * ct - z1 * st, z = v[1] * st + z1 * ct;
				out[0] = cx + x * R; out[1] = cy - y * R; out[2] = z; out[3] = x * x + y * y;
				return out;
			}
			function wrap(a) { while (a > Math.PI) { a -= 2 * Math.PI; } while (a < -Math.PI) { a += 2 * Math.PI; } return a; }

			function select(i, byUser) {
				if (!mkts[i]) { return; }
				active = i; focusAt = performance.now();
				aim.r = rot.r + wrap(-mkts[i].lng * D - rot.r);
				aim.t = Math.max(-0.75, Math.min(0.75, mkts[i].lat * D * 0.85));
				nextAt = focusAt + TOUR;
				if (byUser) { holdUntil = focusAt + 9000; }
				items.forEach(function (li, k) {
					li.classList.toggle('is-active', k === i);
					li.style.setProperty('--p', 0);
					var b = li.querySelector('button');
					if (b) { b.setAttribute('aria-pressed', k === i ? 'true' : 'false'); }
				});
				if (still) { rot.r = aim.r; rot.t = aim.t; draw(focusAt); }
				else { kick(); }
			}

			var P = [0, 0, 0, 0], queue = [];
			// Labels are queued while drawing, then placed by priority so they never overlap.
			function label(text, x, y, on, alpha, prio) { queue.push({ text: String(text).toUpperCase(), x: x, y: y, on: on, a: alpha, p: prio }); }
			function flushLabels() {
				var placed = [];
				queue.sort(function (m, n) { return n.p - m.p; });
				queue.forEach(function (q) {
					ctx.font = '500 ' + (q.on ? 11 : 10) + 'px "Geist Mono", ui-monospace, monospace';
					if ('letterSpacing' in ctx) { ctx.letterSpacing = '1px'; }
					var w = ctx.measureText(q.text).width + (q.on ? 16 : 2), h = 20;
					var spots = [[q.x + 10, q.y - 21], [q.x - 10 - w, q.y - 21], [q.x + 10, q.y + 3], [q.x - 10 - w, q.y + 3], [q.x - w / 2, q.y - 30], [q.x - w / 2, q.y + 10]];
					var pick = null;
					for (var i = 0; i < spots.length && !pick; i++) {
						var r = { l: spots[i][0], t: spots[i][1], r: spots[i][0] + w, b: spots[i][1] + h };
						if (r.l < 4 || r.r > W - 4 || r.t < 4 || r.b > H - 4) { continue; }
						var hit = placed.some(function (o) { return r.l < o.r + 4 && r.r > o.l - 4 && r.t < o.b && r.b > o.t; });
						if (!hit) { pick = r; }
					}
					if (!pick) { return; }
					placed.push(pick);
					ctx.globalAlpha = q.a;
					if (q.on) {
						ctx.fillStyle = '#F74D0B';
						ctx.beginPath();
						if (ctx.roundRect) { ctx.roundRect(pick.l, pick.t, w, h, 10); } else { ctx.rect(pick.l, pick.t, w, h); }
						ctx.fill();
						ctx.fillStyle = '#0C1A4D'; ctx.fillText(q.text, pick.l + 8, pick.t + 14);
					} else {
						ctx.fillStyle = 'rgba(255,255,255,.72)'; ctx.fillText(q.text, pick.l + 1, pick.t + 14);
					}
					ctx.globalAlpha = 1;
				});
				queue.length = 0;
			}

			function draw(now) {
				ctx.clearRect(0, 0, W, H);
				var t = now - focusAt;
				// Atmosphere + sphere.
				var gr = Math.max(R * 1.02, Math.min(R * 1.28, cy, H - cy, cx, W - cx));
				var g = ctx.createRadialGradient(cx, cy, R * 0.92, cx, cy, gr);
				g.addColorStop(0, 'rgba(140,159,224,.16)'); g.addColorStop(1, 'rgba(140,159,224,0)');
				ctx.fillStyle = g; ctx.beginPath(); ctx.arc(cx, cy, gr, 0, 6.2832); ctx.fill();
				g = ctx.createRadialGradient(cx - R * 0.35, cy - R * 0.45, R * 0.05, cx, cy, R);
				g.addColorStop(0, '#1B2D72'); g.addColorStop(1, '#0A1440');
				ctx.fillStyle = g; ctx.beginPath(); ctx.arc(cx, cy, R, 0, 6.2832); ctx.fill();
				ctx.strokeStyle = 'rgba(140,159,224,.3)'; ctx.lineWidth = 1; ctx.stroke();

				// Land dots, brighter toward the viewer; land near the active market glows orange.
				var cr = Math.cos(rot.r), sr = Math.sin(rot.r), ct = Math.cos(rot.t), st = Math.sin(rot.t);
				var av = active >= 0 ? mkts[active].v : null, near = Math.cos(4.5 * D), heat = Math.min(1, t / 700);
				var buckets = [[], [], [], []], hot = [];
				for (var i = 0; i < land.n; i++) {
					var x0 = land.x[i], y0 = land.y[i], z0 = land.z[i];
					var x = x0 * cr + z0 * sr, z1 = z0 * cr - x0 * sr, z = y0 * st + z1 * ct;
					if (z <= 0) { continue; }
					var px = cx + x * R, py = cy - (y0 * ct - z1 * st) * R;
					if (av && x0 * av[0] + y0 * av[1] + z0 * av[2] > near) { hot.push(px, py); continue; }
					buckets[z > 0.75 ? 3 : z > 0.5 ? 2 : z > 0.25 ? 1 : 0].push(px, py);
				}
				var alphas = [0.22, 0.38, 0.55, 0.72], s = R > 160 ? 1.8 : 1.5;
				buckets.forEach(function (b, k) {
					ctx.fillStyle = 'rgba(170,184,236,' + alphas[k] + ')';
					for (var j = 0; j < b.length; j += 2) { ctx.fillRect(b[j] - s / 2, b[j + 1] - s / 2, s, s); }
				});
				ctx.fillStyle = 'rgba(255,122,69,' + (0.35 + 0.6 * heat) + ')';
				for (var h = 0; h < hot.length; h += 2) { ctx.fillRect(hot[h] - s / 2, hot[h + 1] - s / 2, s, s); }

				// Arcs from the office.
				mkts.forEach(function (m, k) {
					if (!m.arc.length) { return; }
					var on = k === active, upto = on && !still ? Math.min(1, t / 1100) : 1, end = Math.round(upto * 64);
					ctx.beginPath();
					var pen = false;
					for (var j = 0; j <= end; j++) {
						project(m.arc[j], P);
						if (P[2] > 0 || P[3] > 1) { if (pen) { ctx.lineTo(P[0], P[1]); } else { ctx.moveTo(P[0], P[1]); pen = true; } } else { pen = false; }
					}
					ctx.strokeStyle = on ? 'rgba(247,77,11,.95)' : 'rgba(255,255,255,.16)';
					ctx.lineWidth = on ? 1.6 : 1;
					ctx.stroke();
					if (on && !still && upto >= 1) {
						var q = ((t - 1100) % 1600) / 1600, idx = Math.floor(q * 64);
						project(m.arc[idx], P);
						if (P[2] > 0 || P[3] > 1) {
							ctx.fillStyle = '#fff'; ctx.beginPath(); ctx.arc(P[0], P[1], 2.2, 0, 6.2832); ctx.fill();
						}
					}
				});

				// Client project countries: hollow rings.
				projs.forEach(function (p) {
					project(p.v, P);
					if (P[2] < 0.08) { return; }
					var a = Math.min(1, P[2] * 2.2);
					ctx.globalAlpha = a;
					ctx.strokeStyle = '#AAB8EC'; ctx.lineWidth = 1.4;
					ctx.beginPath(); ctx.arc(P[0], P[1], 3.4, 0, 6.2832); ctx.stroke();
					ctx.globalAlpha = 1;
					label(p.name, P[0], P[1], false, a * 0.8, 1);
				});

				// Markets.
				mkts.forEach(function (m, k) {
					if (m.atHq) { return; }
					project(m.v, P);
					if (P[2] < 0.05) { return; }
					var on = k === active, a = Math.min(1, P[2] * 2.2);
					if (on && !still) {
						var pr = (t % 1800) / 1800;
						ctx.strokeStyle = 'rgba(247,77,11,' + (0.7 * (1 - pr)) + ')'; ctx.lineWidth = 1.5;
						ctx.beginPath(); ctx.arc(P[0], P[1], 5 + pr * 16, 0, 6.2832); ctx.stroke();
					}
					ctx.globalAlpha = a;
					ctx.fillStyle = '#F74D0B';
					ctx.beginPath(); ctx.arc(P[0], P[1], on ? 5 : 3.6, 0, 6.2832); ctx.fill();
					ctx.globalAlpha = 1;
					label(m.name, P[0], P[1], on, a, on ? 4 : 2);
				});

				// Office.
				project(hq, P);
				if (P[2] > 0.05) {
					var hqOn = active >= 0 && mkts[active].atHq;
					if (!still) {
						var pq = (t % 2200) / 2200;
						ctx.strokeStyle = 'rgba(255,255,255,' + (0.5 * (1 - pq)) + ')'; ctx.lineWidth = 1.2;
						ctx.beginPath(); ctx.arc(P[0], P[1], 6 + pq * 18, 0, 6.2832); ctx.stroke();
					}
					ctx.fillStyle = '#F74D0B'; ctx.beginPath(); ctx.arc(P[0], P[1], 6.5, 0, 6.2832); ctx.fill();
					ctx.fillStyle = '#fff'; ctx.beginPath(); ctx.arc(P[0], P[1], 2.6, 0, 6.2832); ctx.fill();
					label(cfg.hq.name, P[0], P[1], hqOn, 1, 3);
				}
				flushLabels();
			}

			function frame(now) {
				raf = 0;
				if (!visible) { return; }
				var dt = last ? Math.min(64, now - last) : 16; last = now;
				var k = 1 - Math.pow(1 - 0.055, dt / 16.7);
				if (!drag) {
					rot.r += wrap(aim.r - rot.r) * k; rot.t += (aim.t - rot.t) * k;
					if (!hover && now > holdUntil && now >= nextAt && mkts.length > 1) { select((active + 1) % mkts.length, false); }
					else if (hover || now < holdUntil) { nextAt += dt; }
				}
				var li = items[active];
				if (li) { li.style.setProperty('--p', Math.max(0, Math.min(1, 1 - (nextAt - now) / TOUR)).toFixed(3)); }
				draw(now);
				kick();
			}
			function kick() { if (!raf && visible && !still) { raf = requestAnimationFrame(frame); } }

			items.forEach(function (li, i) {
				var b = li.querySelector('button');
				if (b) { b.addEventListener('click', function () { select(i, true); }); }
			});
			box.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { hover = true; } });
			box.addEventListener('pointerleave', function () { hover = false; });
			stage.addEventListener('pointerdown', function (e) {
				drag = { x: e.clientX, y: e.clientY, r: rot.r, t: rot.t, id: e.pointerId };
				stage.classList.add('is-dragging');
			});
			window.addEventListener('pointermove', function (e) {
				if (!drag || e.pointerId !== drag.id) { return; }
				rot.r = drag.r + (e.clientX - drag.x) * 0.006;
				rot.t = Math.max(-0.9, Math.min(0.9, drag.t + (e.clientY - drag.y) * 0.004));
				aim.r = rot.r; aim.t = rot.t;
				if (still) { draw(performance.now()); }
			});
			function endDrag() {
				if (!drag) { return; }
				drag = null; stage.classList.remove('is-dragging');
				holdUntil = performance.now() + 6000;
			}
			window.addEventListener('pointerup', endDrag);
			window.addEventListener('pointercancel', endDrag);

			size();
			select(0, false);
			rot.r = aim.r; rot.t = aim.t;
			draw(performance.now());
			var fontsReady = doc.fonts && doc.fonts.ready;
			if (fontsReady) { fontsReady.then(function () { draw(performance.now()); }); }
			if ('IntersectionObserver' in window) {
				new IntersectionObserver(function (en) {
					visible = en[0].isIntersecting && !doc.hidden;
					last = 0;
					if (visible) { nextAt = performance.now() + TOUR; kick(); }
				}).observe(box);
			} else { visible = true; kick(); }
			doc.addEventListener('visibilitychange', function () { if (doc.hidden) { visible = false; } });
			var rt;
			function resized() { clearTimeout(rt); rt = setTimeout(function () { size(); draw(performance.now()); }, 120); }
			if ('ResizeObserver' in window) { new ResizeObserver(resized).observe(stage); } else { window.addEventListener('resize', resized); }
		});
	}

	/* ---------- Live-site phones: tap to scroll the page inside a phone (touch has no hover) ---------- */
	function initSitecards() {
		var cards = $$('.sitecard');
		if (!cards.length || !once(doc.body, 'sitecards')) { return; }
		function closeAll(except) { $$('.sitecard.is-on').forEach(function (c) { if (c !== except) { c.classList.remove('is-on'); } }); }
		doc.addEventListener('pointerup', function (e) {
			if (e.pointerType === 'mouse') { return; }
			var card = e.target.closest ? e.target.closest('.sitecard') : null;
			closeAll(card);
			if (card) { card.classList.toggle('is-on'); }
		});
		doc.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeAll(null); } });
	}

	/* ---------- Showcase videos (services card): load + play only while that card is open and on screen ---------- */
	function initShowcase() {
		$$('[data-showcase]').forEach(function (box) {
			if (!once(box, 'showcase')) { return; }
			var vids = $$('video', box), card = box.closest('.svc__card'), seen = false, near = false;
			var still = reduce.matches || (navigator.connection && navigator.connection.saveData);
			function load() {
				vids.forEach(function (v) {
					if (!v.getAttribute('src')) { v.preload = 'auto'; v.src = v.getAttribute('data-src'); }
				});
			}
			function sync() {
				var open = !card || card.classList.contains('is-active');
				// start downloading a little before the card scrolls into view, so it plays straight away
				if (near && open && !still) { load(); }
				var on = seen && open && !still;
				vids.forEach(function (v) {
					if (on) {
						load();
						v.muted = true;
						var p = v.play(); if (p && p.catch) { p.catch(function () {}); }
					} else { v.pause(); }
				});
			}
			if ('IntersectionObserver' in window) {
				new IntersectionObserver(function (en) { seen = en[0].isIntersecting; sync(); }).observe(box);
				new IntersectionObserver(function (en) { near = en[0].isIntersecting; sync(); }, { rootMargin: '600px 0px' }).observe(box);
			} else { seen = true; }
			if (card && 'MutationObserver' in window) { new MutationObserver(sync).observe(card, { attributes: true, attributeFilter: ['class'] }); }
			sync();
		});
	}

	/* ---------- Services accordion ---------- */
	function initServices() {
		$$('[data-svc]').forEach(function (wrap) {
			if (!once(wrap, 'svc')) { return; }
			var cards = $$('[data-svc-card]', wrap);
			var sec = wrap.closest('section') || wrap.parentNode;
			var bars = $$('.svc__bars i', sec), count = sec.querySelector('[data-svc-count]'), name = sec.querySelector('[data-svc-name]');
			var pad = function (n) { return (n < 10 ? '0' : '') + n; };
			function activate(i, focus) {
				cards.forEach(function (c, k) {
					var on = k === i, rail = c.querySelector('.svc__rail'), plus = c.querySelector('.svc__plus');
					c.classList.toggle('is-active', on);
					if (rail) { rail.setAttribute('aria-expanded', on ? 'true' : 'false'); }
					if (plus) { plus.innerHTML = on ? ICON.minus : ICON.plus; }
				});
				bars.forEach(function (b, k) { b.classList.toggle('is-active', k === i); b.classList.toggle('is-done', k < i); });
				if (count) { count.textContent = pad(i + 1) + ' / ' + pad(cards.length); }
				if (name) { name.textContent = cards[i].getAttribute('data-name') || ''; }
				if (focus) { cards[i].querySelector('.svc__rail').focus(); }
			}
			cards.forEach(function (c, i) {
				var rail = c.querySelector('.svc__rail');
				if (!rail) { return; }
				rail.addEventListener('click', function () {
					var mobile = window.matchMedia('(max-width: 1024px)').matches;
					if (mobile && c.classList.contains('is-active')) {
						c.classList.remove('is-active'); rail.setAttribute('aria-expanded', 'false');
						var p = c.querySelector('.svc__plus'); if (p) { p.innerHTML = ICON.plus; }
						return;
					}
					activate(i);
				});
				rail.addEventListener('keydown', function (e) {
					var k = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
					if (e.key === 'Home') { e.preventDefault(); activate(0, true); }
					if (e.key === 'End') { e.preventDefault(); activate(cards.length - 1, true); }
					if (k) { e.preventDefault(); activate((i + k + cards.length) % cards.length, true); }
				});
			});
			var start = cards.findIndex(function (c) { return c.classList.contains('is-active'); });
			activate(start < 0 ? 0 : start);
		});
	}

	/* ---------- Work showcase tabs ---------- */
	function initTabs() {
		$$('[role="tablist"]').forEach(function (list) {
			if (!once(list, 'tabs')) { return; }
			var tabs = $$('[role="tab"]', list);
			function select(i, focus) {
				tabs.forEach(function (t, k) {
					var on = k === i, panel = doc.getElementById(t.getAttribute('aria-controls'));
					t.classList.toggle('is-active', on);
					t.setAttribute('aria-selected', on ? 'true' : 'false');
					t.tabIndex = on ? 0 : -1;
					if (panel) { panel.classList.toggle('is-active', on); panel.hidden = !on; }
				});
				if (focus) { tabs[i].focus(); }
			}
			tabs.forEach(function (t, i) {
				t.addEventListener('click', function () { select(i); });
				t.addEventListener('keydown', function (e) {
					var k = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
					if (k) { e.preventDefault(); select((i + k + tabs.length) % tabs.length, true); }
					if (e.key === 'Home') { e.preventDefault(); select(0, true); }
					if (e.key === 'End') { e.preventDefault(); select(tabs.length - 1, true); }
				});
			});
			var start = tabs.findIndex(function (t) { return t.getAttribute('aria-selected') === 'true'; });
			select(start < 0 ? 0 : start);
		});
	}

	/* ---------- Process: steps follow scroll (sticky) or hover/click ---------- */
	function initProcess() {
		$$('[data-process]').forEach(function (sec) {
			if (!once(sec, 'proc')) { return; }
			var steps = $$('[data-step]', sec), stages = $$('[data-stage]', sec), n = steps.length, cur = -1;
			if (!n) { return; }
			function set(i) {
				if (i === cur) { return; }
				cur = i;
				steps.forEach(function (s, k) { s.classList.toggle('is-active', k === i); s.classList.toggle('is-done', k < i); });
				stages.forEach(function (s, k) { s.classList.toggle('is-active', k === i); s.classList.toggle('is-done', k < i); });
			}
			steps.forEach(function (s, i) {
				s.addEventListener('click', function () { set(i); });
				s.addEventListener('mouseenter', function () { if (!sec.classList.contains('is-sticky') || !stickyOn()) { set(i); } });
			});
			function stickyOn() { return sec.classList.contains('is-sticky') && window.innerWidth > 1024 && window.innerHeight > 680; }
			var ticking = false;
			function onScroll() {
				ticking = false;
				if (!stickyOn()) { return; }
				var r = sec.getBoundingClientRect(), total = r.height - window.innerHeight;
				var p = Math.min(.999, Math.max(0, -r.top / Math.max(1, total)));
				set(Math.floor(p * n));
			}
			window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
			set(0); onScroll();
		});
	}

	/* ---------- FAQ accordion ---------- */
	function initAccordion() {
		$$('[data-accordion]').forEach(function (acc) {
			if (!once(acc, 'acc')) { return; }
			var items = $$('.faq__item', acc), line = acc.querySelector('.faq__line i');
			function progress() {
				if (!line) { return; }
				var openIdx = items.findIndex(function (it) { return it.classList.contains('is-open'); });
				line.style.setProperty('--p', openIdx < 0 ? '0%' : (((openIdx + 1) / items.length) * 100) + '%');
			}
			items.forEach(function (it) {
				var b = it.querySelector('.faq__q button');
				if (!b) { return; }
				b.addEventListener('click', function () {
					var open = !it.classList.contains('is-open');
					items.forEach(function (o) {
						var on = o === it ? open : false;
						o.classList.toggle('is-open', on);
						var ob = o.querySelector('.faq__q button');
						if (ob) { ob.setAttribute('aria-expanded', on ? 'true' : 'false'); }
					});
					progress();
				});
			});
			progress();
		});
	}

	/* ---------- Portfolio filters ---------- */
	function initFilters() {
		$$('[data-filters]').forEach(function (bar) {
			if (!once(bar, 'flt')) { return; }
			var grid = bar.parentNode.querySelector('[data-grid]');
			if (!grid) { return; }
			var btns = $$('[data-filter]', bar), cards = $$('[data-cats]', grid);
			btns.forEach(function (b) {
				b.addEventListener('click', function () {
					var f = b.getAttribute('data-filter');
					btns.forEach(function (o) { var on = o === b; o.classList.toggle('is-active', on); o.setAttribute('aria-pressed', on ? 'true' : 'false'); });
					cards.forEach(function (c) {
						var show = f === '*' || (' ' + c.getAttribute('data-cats') + ' ').indexOf(' ' + f + ' ') > -1;
						c.hidden = !show;
						if (show) { c.classList.add('is-in'); }
					});
				});
			});
		});
	}

	/* ---------- Footer wordmark: letters lift under the pointer ---------- */
	function initWordmark() {
		$$('[data-wordmark] .footer__wordmark').forEach(function (wm) {
			if (!once(wm, 'wm')) { return; }
			var text = wm.textContent;
			wm.textContent = '';
			text.split('').forEach(function (ch) {
				var s = doc.createElement('span');
				s.textContent = ch === ' ' ? '\u00a0' : ch;
				wm.appendChild(s);
			});
			if (reduce.matches || !finePointer.matches) { return; }
			var spans = $$('span', wm);
			wm.parentNode.addEventListener('pointermove', function (e) {
				spans.forEach(function (s) {
					var r = s.getBoundingClientRect();
					s.classList.toggle('is-up', e.clientX >= r.left - 8 && e.clientX <= r.right + 8);
				});
			});
			wm.parentNode.addEventListener('pointerleave', function () { spans.forEach(function (s) { s.classList.remove('is-up'); }); });
		});
	}

	function init() {
		initHeader();
		initNav();
		initKslider();
		initMobileMenu();
		initReveal();
		initHero();
		initHeroWords();
		initTypeHero();
		initPlaceCamera();
		initHeroVideo();
		initRadar();
		initGlobe();
		initSitecards();
		initServices();
		initShowcase();
		initTabs();
		initProcess();
		initAccordion();
		initFilters();
		initWordmark();
		initClocks();
	}

	if (doc.readyState === 'loading') { doc.addEventListener('DOMContentLoaded', init); } else { init(); }

	// Elementor editor: re-run when a widget is (re)rendered in the preview.
	window.addEventListener('elementor/frontend/init', function () {
		if (window.elementorFrontend && window.elementorFrontend.hooks) {
			window.elementorFrontend.hooks.addAction('frontend/element_ready/global', function () { setTimeout(init, 30); });
		}
	});
}());
