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

	var DAYS = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
	/** Parses "Mon-Fri 09:00-18:00" (also "9 AM - 6 PM"). Returns null when unparseable. */
	function parseHours(str) {
		if (!str) { return null; }
		var s = String(str).toLowerCase();
		var d = s.match(/(sun|mon|tue|wed|thu|fri|sat)[a-z]*\s*[-–to]+\s*(sun|mon|tue|wed|thu|fri|sat)/);
		var t = s.match(/(\d{1,2})(?::(\d{2}))?\s*(am|pm)?\s*[-–to]+\s*(\d{1,2})(?::(\d{2}))?\s*(am|pm)?/);
		if (!t) { return null; }
		function mins(h, m, ap) { h = +h; if (ap === 'pm' && h < 12) { h += 12; } if (ap === 'am' && h === 12) { h = 0; } return h * 60 + (+m || 0); }
		var from = d ? DAYS.indexOf(d[1]) : 1, to = d ? DAYS.indexOf(d[2]) : 5, days = [];
		for (var i = from; ; i = (i + 1) % 7) { days.push(i); if (i === to || days.length > 7) { break; } }
		return { days: days, open: mins(t[1], t[2], t[3]), close: mins(t[4], t[5], t[6] || (t[3] && +t[4] < +t[1] ? 'pm' : t[6])) };
	}
	function isOpen(hours, p) {
		if (!hours) { return null; }
		var day = DAYS.indexOf(String(p.weekday).toLowerCase().slice(0, 3));
		var now = (+p.hour) * 60 + (+p.minute);
		return hours.days.indexOf(day) > -1 && now >= hours.open && now < hours.close;
	}

	function initClocks() {
		var clocks = $$('[data-clock]'), dates = $$('[data-date]'), status = $$('[data-open-status]');
		if (!clocks.length && !dates.length && !status.length) { return; }
		function tick() {
			var p = zoned(new Date());
			clocks.forEach(function (c) { c.textContent = p.hour + ':' + p.minute + (c.hasAttribute('data-seconds') ? ':' + p.second : ''); });
			dates.forEach(function (c) { c.textContent = p.weekday + ', ' + p.day + ' ' + p.month; });
			status.forEach(function (el) {
				var holder = el.closest('[data-hours]');
				var open = isOpen(parseHours((holder && holder.getAttribute('data-hours')) || HD.open), p);
				if (open === null) { return; }
				el.textContent = open ? 'Open now' : 'Closed now · replies next working day';
				el.classList.toggle('is-open', open);
				var dot = el.parentNode && el.parentNode.querySelector('.dot');
				if (dot) { dot.classList.toggle('dot--accent', open); dot.classList.toggle('dot--off', !open); }
			});
		}
		tick();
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
			}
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
	function initHero() {
		$$('[data-hero]').forEach(function (hero) {
			if (!once(hero, 'hero')) { return; }
			var cursor = hero.querySelector('.hero__cursor'), ripples = hero.querySelector('.hero__ripples');
			hero.addEventListener('pointermove', function (e) {
				if (!cursor || e.pointerType !== 'mouse') { return; }
				var r = hero.getBoundingClientRect();
				var overUi = e.target.closest('a, button, input, textarea, select');
				cursor.style.transform = 'translate(' + (e.clientX - r.left) + 'px,' + (e.clientY - r.top) + 'px)';
				cursor.style.left = '0'; cursor.style.top = '0';
				cursor.classList.toggle('is-on', !overUi);
			});
			hero.addEventListener('pointerleave', function () { if (cursor) { cursor.classList.remove('is-on'); } });
			hero.addEventListener('click', function (e) {
				if (!ripples || reduce.matches || e.target.closest('a, button')) { return; }
				var r = hero.getBoundingClientRect(), s = doc.createElement('span');
				s.className = 'hero__ripple';
				s.style.left = (e.clientX - r.left) + 'px'; s.style.top = (e.clientY - r.top) + 'px';
				ripples.appendChild(s);
				setTimeout(function () { s.remove(); }, 1700);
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

	/* ---------- Crowd canvas: drifting dots that gather into groups ---------- */
	function initCrowd() {
		$$('[data-crowd]').forEach(function (box) {
			var canvas = box.querySelector('canvas');
			if (!canvas || !canvas.getContext || !once(box, 'crowd')) { return; }
			var ctx = canvas.getContext('2d'), dpr = Math.min(window.devicePixelRatio || 1, 2);
			var W = 0, H = 0, dots = [], visible = false, groups = [];
			function targets() {
				groups = $$('.crowd__group', box).map(function (g) {
					var gr = g.getBoundingClientRect(), br = box.getBoundingClientRect();
					// Cluster sits just above and right of the tag, like a group forming in the crowd.
					return { x: gr.left - br.left + 70, y: Math.max(48, gr.top - br.top - 56) };
				});
			}
			function size() {
				var r = box.getBoundingClientRect();
				W = r.width; H = r.height;
				canvas.width = W * dpr; canvas.height = H * dpr;
				ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
				targets();
				var n = Math.round(Math.min(1200, (W * H) / 600));
				dots = [];
				for (var i = 0; i < n; i++) {
					var g = groups.length && i % 20 === 0 ? groups[(i / 20) % groups.length] : null;
					var a = Math.random() * 6.2832, rr = Math.sqrt(Math.random());
					var sx = g ? g.x + (Math.random() - .5) * 260 : Math.random() * W, sy = g ? g.y + (Math.random() - .5) * 200 : Math.random() * H;
					dots.push({ x: sx, y: sy, vx: (Math.random() - .5) * .22, vy: (Math.random() - .5) * .22, g: g, ox: Math.cos(a) * rr * 38, oy: Math.sin(a) * rr * 30, r: g ? 2.2 : (Math.random() < .06 ? 1.8 : 1.1), accent: !g && Math.random() < .012 });
				}
			}
			function draw(still) {
				ctx.clearRect(0, 0, W, H);
				for (var i = 0; i < dots.length; i++) {
					var d = dots[i];
					if (!still) {
						if (d.g) {
							d.x += ((d.g.x + d.ox + Math.sin((t + i) * .002) * 3) - d.x) * .045; d.y += ((d.g.y + d.oy + Math.cos((t + i) * .002) * 3) - d.y) * .045;
						} else {
							d.x += d.vx; d.y += d.vy;
							if (d.x < 0 || d.x > W) { d.vx *= -1; }
							if (d.y < 0 || d.y > H) { d.vy *= -1; }
						}
					}
					ctx.beginPath();
					ctx.arc(d.x, d.y, d.r, 0, 6.2832);
					ctx.fillStyle = (d.g || d.accent) ? 'rgba(247, 77, 11,' + (d.g ? .95 : .7) + ')' : 'rgba(255,255,255,' + (d.r > 1.5 ? .4 : .2) + ')';
					ctx.fill();
				}
			}
			var t = 0;
			function loop() { if (!visible) { return; } t += 16; draw(false); requestAnimationFrame(loop); }
			size();
			if (reduce.matches) {
				dots.forEach(function (d) { if (d.g) { d.x = d.g.x + d.ox; d.y = d.g.y + d.oy; } });
				draw(true);
			}
			new IntersectionObserver(function (en) {
				visible = en[0].isIntersecting && !reduce.matches;
				if (visible) { requestAnimationFrame(loop); }
			}).observe(box);
			var rt;
			window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(function () { size(); draw(reduce.matches); }, 150); });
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
			function stickyOn() { return sec.classList.contains('is-sticky') && window.innerWidth > 1024; }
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
		initMobileMenu();
		initReveal();
		initHero();
		initRadar();
		initCrowd();
		initServices();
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
