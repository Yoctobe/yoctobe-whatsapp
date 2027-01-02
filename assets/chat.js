/* Yoctobe WhatsApp: opens the panel, writes the message with its reference code, and reports clicks. */
(function () {
	'use strict';
	var root = document.getElementById('ywa');
	if (!root) {
		return;
	}
	var cfg;
	try {
		cfg = JSON.parse(root.getAttribute('data-ywa'));
	} catch (e) {
		return;
	}
	if (!cfg || !cfg.n || !cfg.intents || !cfg.intents.length) {
		return;
	}

	var panel = root.querySelector('.ywa-panel');
	var launch = root.querySelector('.ywa-launch');
	var teaser = root.querySelector('.ywa-teaser');
	/* Desktop means a wide screen whose main pointer is not a finger. */
	var desktop = window.matchMedia('(min-width: 783px)').matches && !window.matchMedia('(pointer: coarse)').matches;
	var opened = false;
	var slot = null;
	var slotAsked = false;
	var qrShown = -1;
	var qrWanted = 0;
	var qrQueue = [];
	var teaserTimer = 0;
	var home = root.querySelector('.ywa-home');
	var talk = cfg.talk ? root.querySelector('.ywa-talk') : null;
	var live = cfg.talk ? root.querySelector('.ywa-live') : null;
	var talking = false;
	var turn = 0;

	launch.setAttribute('role', 'button');
	launch.setAttribute('aria-expanded', 'false');

	function store(key, value) {
		try {
			if (value === undefined) {
				return window.sessionStorage.getItem(key);
			}
			window.sessionStorage.setItem(key, value);
		} catch (e) {}
		return null;
	}

	/* Google Analytics when it is on the page, a data layer entry otherwise, and a page event for anything else. */
	function report(name, data) {
		try {
			if (typeof window.gtag === 'function') {
				window.gtag('event', 'whatsapp_' + name, data);
			} else {
				var row = { event: 'whatsapp_' + name };
				for (var k in data) {
					if (Object.prototype.hasOwnProperty.call(data, k)) {
						row[k] = data[k];
					}
				}
				window.dataLayer = window.dataLayer || [];
				window.dataLayer.push(row);
			}
		} catch (e) {}
		try {
			document.dispatchEvent(new CustomEvent('ywa:' + name, { detail: data }));
		} catch (e) {}
	}

	function clickId() {
		var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
		var out = '';
		var bytes = new Uint8Array(4);
		window.crypto.getRandomValues(bytes);
		for (var i = 0; i < 4; i++) {
			out += chars.charAt(bytes[i] % chars.length);
		}
		return out;
	}

	function ref(i, extra) {
		return cfg.code + '-' + cfg.intents[i].k + '-' + cfg.lang.toUpperCase() + '-' + cfg.id + (extra ? '-' + extra : '');
	}

	function link(i, extra, note) {
		return 'https://wa.me/' + cfg.n + '?text=' + encodeURIComponent(cfg.intents[i].m + (note ? ' ' + note : '') + ' (ref ' + ref(i, extra) + ')');
	}

	function slotText(date, full) {
		var o = { weekday: 'short', hour: '2-digit', minute: '2-digit' };
		if (full || date.getTime() - Date.now() > 6 * 864e5) {
			o.day = 'numeric';
			o.month = 'short';
		}
		try {
			return new Intl.DateTimeFormat(cfg.lang === 'fr' ? 'fr-FR' : 'en-GB', o).format(date);
		} catch (e) {
			return date.toLocaleString();
		}
	}

	function zone() {
		try {
			return Intl.DateTimeFormat().resolvedOptions().timeZone || '';
		} catch (e) {
			return '';
		}
	}

	function utm() {
		var out = {};
		try {
			var q = new URLSearchParams(window.location.search);
			['source', 'medium', 'campaign', 'content', 'term'].forEach(function (k) {
				var v = q.get('utm_' + k);
				if (v) {
					out[k] = v.slice(0, 120);
				}
			});
		} catch (e) {}
		return out;
	}

	function beacon(data) {
		if (!cfg.track) {
			return;
		}
		try {
			var body = JSON.stringify(data);
			if (navigator.sendBeacon) {
				navigator.sendBeacon(cfg.track, new Blob([body], { type: 'text/plain' }));
			} else {
				window.fetch(cfg.track, { method: 'POST', body: body, keepalive: true, mode: 'no-cors', credentials: 'omit' });
			}
		} catch (e) {}
	}

	/* Runs on the click itself: the link is rewritten before the browser follows it, so nothing is blocked as a popup. */
	function go(a) {
		var i = parseInt(a.getAttribute('data-ywa-i'), 10);
		if (isNaN(i) || !cfg.intents[i]) {
			return;
		}
		var place = a.getAttribute('data-ywa-p') || '';
		var withSlot = a.hasAttribute('data-ywa-slot') && slot;
		var note = withSlot ? cfg.slotMsg + (cfg.lang === 'fr' ? ' : ' : ': ') + slotText(slot, true) + (zone() ? ' (' + zone() + ')' : '') + '.' : '';
		var id = cfg.track ? clickId() : '';
		a.href = link(i, id, note);
		var code = ref(i, id);
		report('click', { intent: cfg.intents[i].k, ref: code, placement: place, language: cfg.lang });
		beacon({
			ref: code,
			click: id,
			intent: cfg.intents[i].k,
			lang: cfg.lang,
			site: window.location.hostname,
			page: cfg.id,
			path: window.location.pathname,
			placement: place,
			slot: withSlot ? slot.toISOString() : null,
			utm: utm(),
			from: document.referrer ? document.referrer.split('/').slice(0, 3).join('/') : '',
			at: new Date().toISOString()
		});
	}

	function hideTeaser() {
		if (teaser) {
			teaser.hidden = true;
		}
		window.clearTimeout(teaserTimer);
	}

	function showTeaser(trigger) {
		if (!teaser || opened) {
			return;
		}
		teaser.hidden = false;
		teaserTimer = window.setTimeout(hideTeaser, 15000);
		report('teaser', { trigger: trigger });
	}

	function open(trigger, quiet) {
		if (opened) {
			return;
		}
		opened = true;
		hideTeaser();
		panel.hidden = false;
		root.classList.add('is-open');
		launch.setAttribute('aria-expanded', 'true');
		if (!quiet) {
			var first = panel.querySelector('.ywa-int');
			if (first) {
				first.focus({ preventScroll: true });
			}
		}
		report('open', { trigger: trigger, language: cfg.lang });
		askSlot();
		if (desktop && cfg.qr) {
			showQr(0);
		}
	}

	function close(byVisitor) {
		if (!opened) {
			return;
		}
		opened = false;
		show(home);
		var inside = panel.contains(document.activeElement);
		panel.hidden = true;
		root.classList.remove('is-open');
		launch.setAttribute('aria-expanded', 'false');
		if (byVisitor) {
			store('ywa_auto', '1');
		}
		if (inside) {
			launch.focus({ preventScroll: true });
		}
	}

	/* Free slot: the slots address answers {"slots":["2027-01-05T10:00:00Z", ...]} or {"next":"..."}. */
	function askSlot() {
		if (!cfg.slots || slotAsked) {
			return;
		}
		slotAsked = true;
		var cached = store('ywa_slot');
		if (cached) {
			try {
				var c = JSON.parse(cached);
				if (Date.now() - c.t < 300000 && useSlots([c.s], false)) {
					return;
				}
			} catch (e) {}
		}
		window.fetch(cfg.slots, { credentials: 'omit' }).then(function (r) {
			return r.ok ? r.json() : null;
		}).then(function (j) {
			if (j) {
				useSlots(Array.isArray(j.slots) ? j.slots : (j.next ? [j.next] : []), true);
			}
		}).catch(function () {});
	}

	/* Shows the first slot that is at least 15 minutes away. */
	function useSlots(list, remember) {
		var soon = Date.now() + 15 * 60000;
		for (var i = 0; i < list.length; i++) {
			var d = new Date(list[i]);
			if (!isNaN(d.getTime()) && d.getTime() > soon) {
				slot = d;
				if (remember) {
					store('ywa_slot', JSON.stringify({ t: Date.now(), s: d.toISOString() }));
				}
				var els = document.querySelectorAll('.ywa-slot');
				for (var n = 0; n < els.length; n++) {
					els[n].querySelector('b').textContent = slotText(d, false);
					els[n].hidden = false;
				}
				return true;
			}
		}
		return false;
	}

	/* The code holds the same link as the button, marked Q, so a desktop visitor can carry on from a phone. */
	function showQr(i) {
		var box = panel.querySelector('.ywa-qr');
		if (!box) {
			return;
		}
		qrWanted = i;
		needQr(cfg.qr, function () {
			if (qrWanted !== qrShown && drawQr(box.querySelector('.ywa-qr-img'), link(qrWanted, 'Q'))) {
				box.hidden = false;
				qrShown = qrWanted;
			}
		});
	}

	/* Loads the QR script once, then runs what was waiting for it. */
	function needQr(src, then) {
		if (typeof window.qrcode === 'function') {
			then();
			return;
		}
		qrQueue.push(then);
		if (qrQueue.length > 1) {
			return;
		}
		var s = document.createElement('script');
		s.src = src;
		s.async = true;
		s.onload = function () {
			qrQueue.splice(0).forEach(function (f) {
				f();
			});
		};
		s.onerror = function () {
			qrQueue = [];
		};
		document.head.appendChild(s);
	}

	function drawQr(el, text) {
		try {
			var q = window.qrcode(0, 'L');
			q.addData(text);
			q.make();
			var n = q.getModuleCount();
			var d = '';
			for (var r = 0; r < n; r++) {
				for (var c = 0; c < n; c++) {
					if (q.isDark(r, c)) {
						d += 'M' + c + ' ' + r + 'h1v1h-1z';
					}
				}
			}
			var size = n + 8;
			el.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 -4 ' + size + ' ' + size + '" shape-rendering="crispEdges" role="img" aria-label="QR"><rect x="-4" y="-4" width="' + size + '" height="' + size + '" fill="#fff"/><path d="' + d + '" fill="#000"/></svg>';
			return true;
		} catch (e) {
			return false;
		}
	}

	/* One view at a time: the buttons, the details form, or the agent. Leaving the agent's view ends the talk. */
	function show(view) {
		turn++;
		if (!talk) {
			return;
		}
		if (talking && view !== live) {
			live.querySelector('.ywa-stage').innerHTML = '';
			talking = false;
		}
		home.hidden = view !== home;
		talk.hidden = view !== talk;
		live.hidden = view !== live;
		panel.classList.toggle('is-live', view === live);
	}

	function part(name, on) {
		live.querySelector(name).hidden = !on;
	}

	function newId() {
		if (window.crypto.randomUUID) {
			return window.crypto.randomUUID();
		}
		var b = window.crypto.getRandomValues(new Uint8Array(16));
		b[6] = b[6] & 15 | 64;
		b[8] = b[8] & 63 | 128;
		var h = Array.prototype.map.call(b, function (x) {
			return (x + 256).toString(16).slice(1);
		}).join('');
		return [h.slice(0, 8), h.slice(8, 12), h.slice(12, 16), h.slice(16, 20), h.slice(20)].join('-');
	}

	/* The visitor number Rayan BI's own script keeps, when it is on the site. Otherwise a new one, which is stored nowhere. */
	function visitorId() {
		try {
			var known = window.localStorage.getItem('rayanbi');
			if (/^[0-9a-f-]{36}$/i.test(known || '')) {
				return known;
			}
		} catch (e) {}
		return newId();
	}

	function withQuery(address, data) {
		var u = new URL(address, window.location.href);
		for (var k in data) {
			if (Object.prototype.hasOwnProperty.call(data, k)) {
				u.searchParams.set(k, data[k]);
			}
		}
		return u.href;
	}

	function pageUrl() {
		return window.location.href.slice(0, 1000);
	}

	/* Creates the contact. The talk opens with the same visitor number, so the agent knows who it is talking to. */
	function sendDetails(id) {
		var body = new URLSearchParams();
		['first_name', 'email', 'phone'].forEach(function (k) {
			body.append(k, talk.elements[k].value.trim());
		});
		return window.fetch(withQuery(cfg.talk.f, { url: pageUrl(), visitor: id }), {
			method: 'POST',
			mode: 'no-cors',
			credentials: 'omit',
			keepalive: true,
			body: body
		}).catch(function () {});
	}

	function startTalk(id, ready) {
		show(live);
		var mine = turn;
		part('.ywa-wait', true);
		part('.ywa-stage', false);
		part('.ywa-scan', false);
		var opens = function () {
			if (mine !== turn || talking) {
				return;
			}
			talking = true;
			var stage = live.querySelector('.ywa-stage');
			var f = document.createElement('iframe');
			f.title = stage.getAttribute('data-title');
			f.allow = 'microphone; autoplay';
			f.src = withQuery(cfg.talk.u, { url: pageUrl(), visitor: id, lang: cfg.lang });
			stage.innerHTML = '';
			stage.appendChild(f);
			part('.ywa-wait', false);
			part('.ywa-stage', true);
		};
		/* The details usually take a second or two to arrive. Never keep the visitor longer than six. */
		ready.then(opens);
		window.setTimeout(opens, 6000);
	}

	/* WhatsApp opens call links on phones only, so a desktop visitor gets the link as a QR code. */
	function startCall() {
		var to = 'https://wa.me/call/' + cfg.n + '?biz_payload=' + encodeURIComponent(cfg.code + '-TALK-' + cfg.lang.toUpperCase() + '-' + cfg.id);
		if (!desktop) {
			window.open(to, '_blank', 'noopener');
			return;
		}
		show(live);
		var mine = turn;
		part('.ywa-wait', true);
		part('.ywa-stage', false);
		part('.ywa-scan', false);
		needQr(cfg.talk.q, function () {
			if (mine === turn && drawQr(live.querySelector('.ywa-scan .ywa-qr-img'), to)) {
				part('.ywa-wait', false);
				part('.ywa-scan', true);
			}
		});
	}

	function openTalk(trigger) {
		if (!opened) {
			open(trigger, true);
		}
		if (talking) {
			return;
		}
		report('talk', { step: 'open', language: cfg.lang });
		if (!cfg.talk.f) {
			startTalk(visitorId(), Promise.resolve());
			return;
		}
		show(talk);
		talk.elements.first_name.focus({ preventScroll: true });
	}

	if (talk) {
		talk.addEventListener('submit', function (e) {
			e.preventDefault();
			var call = e.submitter && e.submitter.value === 'call';
			var id = visitorId();
			var sent = sendDetails(id);
			report('talk', { step: call ? 'call' : 'here', language: cfg.lang });
			if (call) {
				startCall();
			} else {
				startTalk(id, sent);
			}
		});
	}

	function onIntentHover(e) {
		var a = e.target && e.target.closest ? e.target.closest('.ywa-int') : null;
		if (a && desktop && cfg.qr && opened) {
			var i = parseInt(a.getAttribute('data-ywa-i'), 10);
			if (!isNaN(i) && cfg.intents[i]) {
				showQr(i);
			}
		}
	}
	panel.addEventListener('mouseover', onIntentHover);
	panel.addEventListener('focusin', onIntentHover);

	function isHash(a, hash) {
		return a.hash === hash && a.pathname === window.location.pathname && a.hostname === window.location.hostname;
	}

	document.addEventListener('click', function (e) {
		var t = e.target;
		if (!t || !t.closest) {
			return;
		}
		if (t.closest('.ywa-x')) {
			close(true);
			return;
		}
		if (teaser && t.closest('.ywa-teaser')) {
			open('teaser');
			return;
		}
		if (t.closest('.ywa-back')) {
			show(cfg.talk.f && !live.hidden ? talk : home);
			return;
		}
		var a = t.closest('a');
		if (talk && a && (a.hasAttribute('data-ywa-talk') || isHash(a, '#talk'))) {
			e.preventDefault();
			openTalk('link');
			return;
		}
		if (a === launch) {
			e.preventDefault();
			if (opened) {
				close(true);
			} else {
				open('click');
			}
			return;
		}
		if (a && a.hasAttribute('data-ywa-i')) {
			go(a);
			return;
		}
		if (a && isHash(a, '#whatsapp')) {
			e.preventDefault();
			open('link');
			return;
		}
		/* A click on the page does not cut a conversation. Only the panel's own buttons do. */
		if (opened && !talking && !root.contains(t)) {
			close(true);
		}
	});

	document.addEventListener('keydown', function (e) {
		if (opened && !talking && (e.key === 'Escape' || e.key === 'Esc')) {
			close(true);
		}
	});

	if (window.location.hash === '#whatsapp') {
		open('link', true);
	} else if (talk && window.location.hash === '#talk') {
		openTalk('link');
	}

	/* Another floating button or bar in the same corner (back to top, a phone toolbar): sit just above it. */
	var lifted = 0;
	var shift = 0;
	var liftTimer = 0;
	function fixedParent(el) {
		for (var i = 0; el && el !== document.body && i < 8; i++, el = el.parentElement) {
			if (window.getComputedStyle(el).position === 'fixed') {
				return el;
			}
		}
		return null;
	}
	function clearance() {
		var r = launch.getBoundingClientRect();
		if (!r.width || !document.elementsFromPoint) {
			return;
		}
		if (!lifted) {
			shift = 0;
		}
		var base = window.innerHeight - r.bottom - shift;
		var points = [];
		for (var col = 0; col < 6; col++) {
			for (var row = 0; row < 3; row++) {
				points.push([r.left + 3 + (r.width - 6) * col / 5, r.top + 3 + (r.height - 6) * row / 2]);
			}
		}
		var need = 0;
		var seen = [];
		for (var p = 0; p < points.length; p++) {
			var stack = document.elementsFromPoint(points[p][0], Math.min(points[p][1] + shift, window.innerHeight - 1));
			for (var n = 0; n < stack.length; n++) {
				if (root.contains(stack[n])) {
					continue;
				}
				var f = fixedParent(stack[n]);
				if (!f || seen.indexOf(f) >= 0) {
					continue;
				}
				seen.push(f);
				var b = f.getBoundingClientRect();
				var cs = window.getComputedStyle(f);
				if (b.height < 20 || b.height > 160 || b.top < window.innerHeight * 0.5 || cs.visibility === 'hidden' || parseFloat(cs.opacity) < 0.05) {
					continue;
				}
				need = Math.max(need, Math.round(window.innerHeight - b.top));
			}
		}
		if (need !== lifted) {
			lifted = need;
			shift = need ? Math.max(0, need + 12 - base) : 0;
			root.style.bottom = need ? need + 12 + 'px' : '';
			root.style.setProperty('--ywa-lift', shift + 'px');
		}
	}
	function clearanceSoon() {
		window.clearTimeout(liftTimer);
		liftTimer = window.setTimeout(clearance, 250);
	}
	window.addEventListener('scroll', clearanceSoon, { passive: true });
	window.addEventListener('resize', clearanceSoon);
	window.addEventListener('load', clearanceSoon);
	clearanceSoon();

	/* Opening by itself: once per visit, never after the visitor has closed the panel. On phones only a small prompt appears. */
	function auto(trigger) {
		if (opened || store('ywa_auto')) {
			return;
		}
		store('ywa_auto', '1');
		if (desktop) {
			open(trigger, true);
		} else {
			showTeaser(trigger);
		}
	}

	if (cfg.auto && !store('ywa_auto')) {
		var started = Date.now();
		var waiting = false;
		var check = function () {
			waiting = false;
			var doc = document.documentElement;
			var room = doc.scrollHeight - window.innerHeight;
			if (room >= 200 && (window.pageYOffset || doc.scrollTop) / room * 100 >= cfg.scroll) {
				window.removeEventListener('scroll', onScroll);
				auto('scroll');
			}
		};
		var onScroll = function () {
			if (!waiting) {
				waiting = true;
				window.requestAnimationFrame(check);
			}
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		window.setTimeout(function () {
			if (document.documentElement.scrollHeight - window.innerHeight < 200) {
				auto('time');
			}
		}, 20000);
		if (cfg.exit && desktop) {
			document.documentElement.addEventListener('mouseleave', function (e) {
				if (e.clientY <= 0 && Date.now() - started > 5000) {
					auto('exit');
				}
			});
		}
	}
})();
