/**
 * React Bits for Bricks: elements dashboard.
 * Plain JavaScript, no build step, no dependency.
 */
(() => {
	'use strict';

	const dataNode = document.getElementById('rbb-data');
	const app = document.getElementById('rbb-app');
	if (!dataNode || !app) return;

	const data = JSON.parse(dataNode.textContent);
	const t = data.i18n;
	const elements = data.elements;
	const bySlug = new Map(elements.map(e => [e.slug, e]));
	const categoryLabel = Object.fromEntries(data.categories.map(c => [c.key, c.label]));
	const locale = document.documentElement.lang || undefined;
	const num = n => Number(n).toLocaleString(locale);

	/** sprintf for %s and %1$s placeholders. */
	const fmt = (s, ...args) => {
		let i = 0;
		return s.replace(/%(?:(\d+)\$)?s/g, (m, n) => String(n ? args[n - 1] : args[i++]));
	};

	/** Tiny element builder. */
	const h = (tag, attrs, ...children) => {
		const el = document.createElement(tag);
		for (const [k, v] of Object.entries(attrs || {})) {
			if (v === false || v === null || v === undefined) continue;
			if (k === 'class') el.className = v;
			else if (k === 'html') el.innerHTML = v;
			else if (k.startsWith('on')) el.addEventListener(k.slice(2), v);
			else el.setAttribute(k, v === true ? '' : v);
		}
		for (const c of children.flat()) if (c !== null && c !== undefined && c !== false) el.append(c instanceof Node ? c : String(c));
		return el;
	};

	const ICON = {
		search: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>',
		play: '<svg viewBox="0 0 12 12" aria-hidden="true"><path d="M3 1.8v8.4L10 6z"/></svg>',
		close: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>',
		prev: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>',
		next: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>',
		replay: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>',
		external: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg>'
	};
	const icon = name => h('span', { html: ICON[name], style: 'display:contents' });

	const state = { q: '', cat: 'all', show: 'all' };
	let visible = elements;

	/* ───────── Saving ───────── */

	let saveTimer = 0;
	let lastSaved = elements.filter(e => !e.enabled).map(e => e.slug);
	let pendingMessage = '';

	function save(message) {
		pendingMessage = message || t.saved;
		clearTimeout(saveTimer);
		saveTimer = setTimeout(async () => {
			const disabled = elements.filter(e => !e.enabled).map(e => e.slug);
			try {
				const res = await fetch(data.rest.url, {
					method: 'POST',
					credentials: 'same-origin',
					headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': data.rest.nonce },
					body: JSON.stringify({ disabled })
				});
				if (!res.ok) throw new Error(res.status);
				lastSaved = (await res.json()).disabled;
				toast(pendingMessage);
			} catch (e) {
				// Back to what the server has.
				const off = new Set(lastSaved);
				elements.forEach(el => (el.enabled = !off.has(el.slug)));
				refresh();
				toast(t.error, true);
			}
		}, 350);
	}

	function setEnabled(list, on) {
		list.forEach(e => (e.enabled = on));
		const message = list.length === 1 ? fmt(on ? t.savedOn : t.savedOff, list[0].label) : t.saved;
		refresh();
		save(message);
	}

	/** Turning off something in use asks first. */
	function requestOff(list) {
		const used = list.filter(e => e.enabled && e.uses > 0);
		if (!used.length) return setEnabled(list, false);
		const text =
			list.length === 1
				? fmt(t.confirmOne, used[0].label, used[0].uses > 1 ? fmt(t.manyPages, num(used[0].uses)) : t.onePage)
				: fmt(t.confirmMany, num(used.length));
		confirmDialog(text).then(ok => (ok ? setEnabled(list, false) : refresh()));
	}

	/* ───────── Layout ───────── */

	const onCount = () => elements.filter(e => e.enabled).length;
	const usedCount = () => elements.filter(e => e.uses > 0).length;

	const summaryValue = h('p', { class: 'rbb-tile__value' });
	const meter = h('span');
	const usedValue = h('p', { class: 'rbb-tile__value' });

	const stats = h(
		'section',
		{ class: 'rbb-stats' },
		h('div', { class: 'rbb-tile' }, summaryValue, h('div', { class: 'rbb-meter', 'aria-hidden': 'true' }, meter), h('p', { class: 'rbb-tile__hint' }, t.summaryHint)),
		h('div', { class: 'rbb-tile' }, usedValue, h('p', { class: 'rbb-tile__hint' }, t.usedHint))
	);

	const search = h('input', { type: 'search', placeholder: t.search, 'aria-label': t.search, autocomplete: 'off' });
	search.addEventListener('input', () => {
		state.q = search.value.trim().toLowerCase();
		renderGrid();
	});

	const chips = h('div', { class: 'rbb-chips', role: 'group' });
	const chipFor = (key, label, count) =>
		h(
			'button',
			{
				type: 'button',
				class: 'rbb-chip',
				'aria-pressed': String(state.cat === key),
				onclick: ev => {
					state.cat = key;
					chips.querySelectorAll('.rbb-chip').forEach(c => c.setAttribute('aria-pressed', String(c === ev.currentTarget)));
					renderGrid();
				}
			},
			label,
			h('small', null, num(count))
		);
	chips.append(chipFor('all', t.all, elements.length), ...data.categories.map(c => chipFor(c.key, c.label, c.count)));

	const show = h(
		'select',
		{ class: 'rbb-select', 'aria-label': t.show },
		[['all', t.filterAll], ['on', t.filterOn], ['off', t.filterOff], ['used', t.filterUsed], ['unused', t.filterUnused]].map(([v, l]) => h('option', { value: v }, l))
	);
	show.addEventListener('change', () => {
		state.show = show.value;
		renderGrid();
	});

	const bulk = h(
		'select',
		{ class: 'rbb-select', 'aria-label': t.bulk },
		h('option', { value: '' }, t.bulk),
		h('option', { value: 'on' }, t.bulkOn),
		h('option', { value: 'off' }, t.bulkOff),
		h('option', { value: 'unused' }, t.bulkUnused)
	);
	bulk.addEventListener('change', () => {
		const action = bulk.value;
		bulk.value = '';
		if (action === 'on') setEnabled(visible.filter(e => !e.enabled), true);
		if (action === 'off') requestOff(visible.filter(e => e.enabled));
		if (action === 'unused') setEnabled(elements.filter(e => e.enabled && !e.uses), false);
	});

	const toolbar = h(
		'div',
		{ class: 'rbb-toolbar' },
		h('label', { class: 'rbb-search' }, h('span', { html: ICON.search, style: 'display:contents' }), search),
		chips,
		h('div', { class: 'rbb-toolbar__end' }, show, bulk)
	);

	const count = h('p', { class: 'rbb-count', 'aria-live': 'polite' });
	const grid = h('div', { class: 'rbb-grid' });

	app.replaceChildren(stats, toolbar, count, grid);

	/* ───────── Cards ───────── */

	const cards = new Map();

	function card(e) {
		const thumb = h(
			'button',
			{ type: 'button', class: 'rbb-card__thumb', 'data-theme': e.theme, 'aria-label': `${t.preview}: ${e.label}` },
			e.thumb
				? h('img', { src: e.thumb, alt: '', loading: 'lazy', decoding: 'async', width: 560, height: 350 })
				: h('span', { class: 'rbb-card__placeholder' }, e.label),
			e.uses ? h('span', { class: 'rbb-card__badge' }, fmt(e.uses > 1 ? t.usedMany : t.usedOne, num(e.uses))) : null,
			h('span', { class: 'rbb-card__cta' }, icon('play'), t.preview)
		);
		thumb.addEventListener('click', () => openPreview(e.slug));

		const sw = h('input', { type: 'checkbox', role: 'switch', class: 'rbb-switch', 'aria-label': fmt(t.toggle, e.label) });
		sw.checked = e.enabled;
		sw.addEventListener('change', () => (sw.checked ? setEnabled([e], true) : requestOff([e])));

		const el = h(
			'article',
			{ class: 'rbb-card' + (e.enabled ? '' : ' is-off') },
			thumb,
			h('div', { class: 'rbb-card__body' }, h('div', { class: 'rbb-card__text' }, h('span', { class: 'rbb-card__name' }, e.label), h('span', { class: 'rbb-card__cat' }, categoryLabel[e.category] || '')), sw)
		);
		cards.set(e.slug, { el, sw });
		return el;
	}

	function matches(e) {
		if (state.cat !== 'all' && e.category !== state.cat) return false;
		if (state.show === 'on' && !e.enabled) return false;
		if (state.show === 'off' && e.enabled) return false;
		if (state.show === 'used' && !e.uses) return false;
		if (state.show === 'unused' && e.uses) return false;
		if (state.q && !`${e.label} ${e.slug} ${categoryLabel[e.category] || ''}`.toLowerCase().includes(state.q)) return false;
		return true;
	}

	function renderGrid() {
		visible = elements.filter(matches);
		count.textContent = fmt(visible.length === 1 ? t.countOne : t.count, num(visible.length));
		if (!visible.length) {
			grid.replaceChildren(
				h(
					'div',
					{ class: 'rbb-empty', style: 'grid-column:1/-1' },
					h('p', null, state.q ? fmt(t.empty, search.value.trim()) : t.emptyFilter),
					h('button', { type: 'button', class: 'rbb-btn', onclick: resetFilters }, t.reset)
				)
			);
			return;
		}
		const frag = document.createDocumentFragment();
		visible.forEach((e, i) => {
			const c = cards.get(e.slug)?.el || card(e);
			c.style.animationDelay = i < 24 ? `${i * 18}ms` : '0ms';
			frag.append(c);
		});
		grid.replaceChildren(frag);
	}

	function resetFilters() {
		state.q = '';
		state.cat = 'all';
		state.show = 'all';
		search.value = '';
		show.value = 'all';
		chips.querySelectorAll('.rbb-chip').forEach((c, i) => c.setAttribute('aria-pressed', String(i === 0)));
		renderGrid();
	}

	/** Syncs every view with the data after a change. */
	function refresh() {
		const on = onCount();
		summaryValue.replaceChildren(h('strong', null, num(on)), fmt(t.summary, '', num(elements.length)).replace(/^\s+/, ''));
		meter.style.width = `${(on / elements.length) * 100}%`;
		usedValue.replaceChildren(h('strong', null, num(usedCount())), t.usedTile);
		for (const [slug, c] of cards) {
			const e = bySlug.get(slug);
			c.sw.checked = e.enabled;
			c.el.classList.toggle('is-off', !e.enabled);
		}
		if (state.show === 'on' || state.show === 'off') renderGrid();
		if (modal.open) syncSide();
	}

	/* ───────── Toast ───────── */

	const toastEl = h('div', { class: 'rbb-toast', role: 'status' });
	let toastTimer = 0;
	function toast(message, error) {
		toastEl.textContent = message;
		toastEl.classList.toggle('is-error', !!error);
		toastEl.classList.add('is-visible');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(() => toastEl.classList.remove('is-visible'), error ? 4200 : 1800);
	}

	/* ───────── Confirm ───────── */

	const confirmText = h('p');
	const confirmEl = h(
		'dialog',
		{ class: 'rbb-confirm' },
		h('h2', null, t.confirmTitle),
		confirmText,
		h(
			'form',
			{ method: 'dialog', class: 'rbb-confirm__actions' },
			h('button', { class: 'rbb-btn', value: 'cancel' }, t.cancel),
			h('button', { class: 'rbb-btn rbb-btn--primary', value: 'ok' }, t.confirmOk)
		)
	);
	function confirmDialog(text) {
		confirmText.textContent = text;
		confirmEl.returnValue = '';
		confirmEl.showModal();
		return new Promise(resolve => confirmEl.addEventListener('close', () => resolve(confirmEl.returnValue === 'ok'), { once: true }));
	}

	/* ───────── Live preview ───────── */

	let current = null;
	let theme = 'dark';

	const frame = h('iframe', { title: t.livePreview, loading: 'eager' });
	const stage = h('div', { class: 'rbb-stage' }, h('div', { class: 'rbb-stage__spinner', 'aria-hidden': 'true' }), frame);
	frame.addEventListener('load', () => stage.classList.add('is-ready'));

	const themeButtons = ['light', 'dark'].map(v =>
		h('button', { type: 'button', 'data-theme': v, onclick: () => ((theme = v), load()) }, v === 'light' ? t.light : t.dark)
	);
	const openLink = h('a', { class: 'rbb-btn rbb-btn--icon', target: '_blank', rel: 'noopener', title: t.newTab, 'aria-label': t.newTab }, icon('external'));
	stage.append(
		h(
			'div',
			{ class: 'rbb-stage__bar' },
			h('div', { class: 'rbb-seg', role: 'group' }, themeButtons),
			h(
				'div',
				{ class: 'rbb-stage__tools' },
				h('button', { type: 'button', class: 'rbb-btn', onclick: () => load() }, icon('replay'), t.replay),
				openLink
			)
		)
	);

	const sideEyebrow = h('p', { class: 'rbb-side__eyebrow' });
	const sideTitle = h('h2', { class: 'rbb-side__title', id: 'rbb-modal-title' });
	const sideKind = h('p', { class: 'rbb-side__kind' });
	const sideSwitch = h('input', { type: 'checkbox', role: 'switch', class: 'rbb-switch' });
	const sideState = h('strong');
	const sideStateHint = h('span');
	const sideUses = h('div');
	sideSwitch.addEventListener('change', () => (sideSwitch.checked ? setEnabled([current], true) : requestOff([current])));

	const navButton = (dir, label) =>
		h('button', { type: 'button', class: 'rbb-btn rbb-btn--icon', 'aria-label': label, title: label, onclick: () => step(dir) }, icon(dir > 0 ? 'next' : 'prev'));

	const side = h(
		'aside',
		{ class: 'rbb-side' },
		h(
			'div',
			{ class: 'rbb-side__nav' },
			h('div', null, navButton(-1, t.previous), navButton(1, t.next)),
			h('button', { type: 'button', class: 'rbb-btn rbb-btn--icon', 'aria-label': t.close, title: t.close, onclick: () => modal.close() }, icon('close'))
		),
		h('div', null, sideEyebrow, sideTitle, sideKind),
		h('label', { class: 'rbb-side__row' }, h('div', null, sideState, sideStateHint), sideSwitch),
		sideUses,
		h('p', { class: 'rbb-side__muted rbb-side__foot' }, t.previewNote)
	);

	const modal = h('dialog', { class: 'rbb-modal', 'aria-labelledby': 'rbb-modal-title' }, h('div', { class: 'rbb-modal__inner' }, stage, side));
	modal.addEventListener('click', ev => ev.target === modal && modal.close());
	modal.addEventListener('close', () => {
		frame.src = 'about:blank';
		current = null;
		history.replaceState(null, '', location.pathname + location.search);
	});
	modal.addEventListener('keydown', ev => {
		if (ev.target instanceof HTMLInputElement) return;
		if (ev.key === 'ArrowRight') step(1);
		if (ev.key === 'ArrowLeft') step(-1);
	});

	function previewUrl(slug, withTheme) {
		return data.preview.replace('__slug__', encodeURIComponent(slug)) + (withTheme ? `&theme=${theme}` : '');
	}

	function load() {
		stage.classList.remove('is-ready');
		stage.dataset.theme = theme;
		themeButtons.forEach(b => b.setAttribute('aria-pressed', String(b.dataset.theme === theme)));
		const url = previewUrl(current.slug, true);
		openLink.href = url;
		frame.src = url;
	}

	function syncSide() {
		const e = current;
		sideEyebrow.textContent = categoryLabel[e.category] || '';
		sideTitle.textContent = e.label;
		sideKind.textContent = e.kind;
		sideSwitch.checked = e.enabled;
		sideSwitch.setAttribute('aria-label', fmt(t.toggle, e.label));
		sideState.textContent = e.enabled ? t.on : t.off;
		sideStateHint.textContent = e.enabled ? t.inBuilder : t.notInBuilder;

		const list = e.used.map(id => data.posts[id]).filter(Boolean);
		sideUses.replaceChildren(
			...[
			h('h3', null, t.usedOn),
			list.length
				? h(
						'ul',
						{ class: 'rbb-uses' },
						list.map(p =>
							h(
								'li',
								null,
								p.edit
									? h('a', { href: p.edit, target: '_blank', rel: 'noopener' }, h('span', null, p.title), h('small', null, p.type))
									: h('span', { class: 'rbb-uses__item' }, h('span', null, p.title), h('small', null, p.type))
							)
						)
					)
				: h('p', { class: 'rbb-side__muted' }, t.notUsed),
			e.uses > list.length ? h('p', { class: 'rbb-side__muted', style: 'margin-top:8px' }, fmt(t.more, num(e.uses - list.length))) : null
			].filter(Boolean)
		);
	}

	function openPreview(slug) {
		current = bySlug.get(slug);
		if (!current) return;
		theme = current.theme;
		syncSide();
		load();
		if (!modal.open) modal.showModal();
		history.replaceState(null, '', `#${encodeURIComponent(slug)}`);
	}

	function step(dir) {
		const list = visible.length ? visible : elements;
		const i = list.findIndex(e => e.slug === current.slug);
		const next = list[(i + dir + list.length) % list.length];
		openPreview(next.slug);
	}

	app.append(modal, confirmEl, toastEl);

	/* ───────── Start ───────── */

	document.addEventListener('keydown', ev => {
		if (ev.key === '/' && !modal.open && document.activeElement?.tagName !== 'INPUT' && document.activeElement?.tagName !== 'TEXTAREA') {
			ev.preventDefault();
			search.focus();
		}
	});

	renderGrid();
	refresh();
	const fromHash = decodeURIComponent(location.hash.slice(1));
	if (fromHash && bySlug.has(fromHash)) openPreview(fromHash);
})();
