// Kit builder (/design-your-kit): tabs, five-step wizard, live preview and pricing.
const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

document.addEventListener('DOMContentLoaded', () => {
    const root = $('[data-kit-builder]');
    if (!root) return;

    const currency = root.dataset.currency || '£';
    const money = (n) => `${currency}${Number(n).toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    initTabs(root);
    initNotice(root);
    $$('[data-file-preview]', root).forEach(initFilePreview);
    $$('[data-optional-colour]', root).forEach(initOptionalColour);
    $$('[data-kb-simple]', root).forEach(initSimpleForm);
    initRequestChips(root);

    const wizard = $('[data-kb-wizard]', root);
    if (wizard) initWizard(wizard, money);
});

/* ---------- Tabs ---------- */
function initTabs(root) {
    const tabs = $$('[data-kb-tab]', root);
    const panels = $$('[data-kb-panel]', root);
    const show = (mode, focus = false) => {
        tabs.forEach((t) => {
            const on = t.dataset.kbTab === mode;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            if (on && focus) t.focus();
        });
        panels.forEach((p) => { p.hidden = p.dataset.kbPanel !== mode; });
        const url = new URL(window.location.href);
        url.searchParams.set('mode', mode);
        window.history.replaceState({}, '', url);
    };
    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => show(tab.dataset.kbTab));
        tab.addEventListener('keydown', (e) => {
            if (!['ArrowLeft', 'ArrowRight'].includes(e.key)) return;
            const next = tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
            show(next.dataset.kbTab, true);
        });
    });
    // Buttons elsewhere on the page (e.g. the empty state) that open a tab.
    $$('[data-kb-switch]', root).forEach((btn) => btn.addEventListener('click', () => {
        const tab = tabs.find((t) => t.dataset.kbTab === btn.dataset.kbSwitch);
        if (tab) { tab.click(); tab.focus(); }
    }));
}

/* ---------- Dismissible sign-in notice ---------- */
function initNotice(root) {
    const notice = $('[data-kb-notice]', root);
    if (!notice) return;
    const key = 'kb_notice_dismissed';
    let dismissed = false;
    try { dismissed = window.localStorage.getItem(key) === '1'; } catch { /* private mode */ }
    notice.hidden = dismissed;
    $('[data-kb-notice-close]', notice)?.addEventListener('click', () => {
        notice.hidden = true;
        try { window.localStorage.setItem(key, '1'); } catch { /* ignore */ }
    });
}

/* ---------- File inputs: list chosen files with thumbnails ---------- */
function initFilePreview(input) {
    const drop = input.closest('.kb-drop');
    const list = drop?.querySelector('[data-file-list]');
    const max = parseInt(input.dataset.maxFiles || '0', 10);
    const render = () => {
        if (!list) return;
        list.replaceChildren();
        let files = Array.from(input.files || []);
        if (max && files.length > max) {
            const dt = new DataTransfer();
            files.slice(0, max).forEach((f) => dt.items.add(f));
            input.files = dt.files;
            files = files.slice(0, max);
        }
        files.forEach((file) => {
            const chip = document.createElement('span');
            chip.className = 'kb-file';
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = '';
                chip.append(img);
            }
            const name = document.createElement('span');
            name.textContent = file.name;
            chip.append(name);
            list.append(chip);
        });
    };
    input.addEventListener('change', render);
    ['dragenter', 'dragover'].forEach((ev) => input.addEventListener(ev, () => drop?.classList.add('is-drag')));
    ['dragleave', 'drop'].forEach((ev) => input.addEventListener(ev, () => drop?.classList.remove('is-drag')));
}

/* Optional colour inputs on the request form: empty until the user picks one. */
function initOptionalColour(picker) {
    const hidden = picker.parentElement.querySelector('input[type=hidden]');
    const text = picker.parentElement.querySelector('[data-colour-text]');
    picker.addEventListener('input', () => {
        hidden.value = picker.value;
        text.textContent = picker.value;
    });
}

/* Request & vote forms: native validation + double-submit guard. */
function initSimpleForm(form) {
    form.addEventListener('submit', (e) => {
        if (!form.checkValidity()) {
            e.preventDefault();
            form.reportValidity();
            return;
        }
        const btn = form.querySelector('button[type=submit]');
        if (btn) {
            btn.disabled = true;
            btn.querySelector('span').textContent = 'Sending…';
        }
    });
}

/* Request form: only show kit chips offered for the chosen sport. */
function initRequestChips(root) {
    const select = $('[data-sport-select]', root);
    const chips = $$('[data-kit-chips] [data-sports]', root);
    if (!select || !chips.length) return;
    const apply = () => {
        const id = select.value;
        chips.forEach((chip) => {
            const ids = chip.dataset.sports ? chip.dataset.sports.split(',') : [];
            const ok = !id || ids.length === 0 || ids.includes(id);
            chip.hidden = !ok;
            if (!ok) chip.querySelector('input').checked = false;
        });
    };
    select.addEventListener('change', apply);
    apply();
}

/* ---------- Design Yourself wizard ---------- */
function initWizard(form, money) {
    const steps = $$('[data-step]', form);
    const keys = steps.map((s) => s.dataset.step);
    const dots = $$('[data-step-dot]', form);
    const back = $('[data-kb-back]', form);
    const next = $('[data-kb-next]', form);
    const nextLabel = $('[data-next-label]', form);
    let current = Math.max(0, keys.indexOf(form.dataset.startStep));
    let furthest = current;

    const sportInputs = $$('input[name="sport_id"]', form);
    const kitCards = $$('[data-kit-card]', form);
    const kitInputs = kitCards.map((c) => c.querySelector('input'));
    const qtyRows = $$('[data-qty-row]', form);

    const selectedSport = () => sportInputs.find((i) => i.checked);
    const selectedKits = () => kitInputs.filter((i) => i.checked && !i.closest('[data-kit-card]').hidden);

    /* Card selected state */
    const syncCards = () => {
        sportInputs.forEach((i) => i.closest('.kb-sport').classList.toggle('is-selected', i.checked));
        kitCards.forEach((c) => c.classList.toggle('is-selected', c.querySelector('input').checked));
    };

    /* Only show kits offered for the chosen sport */
    const filterKits = () => {
        const id = selectedSport()?.value;
        kitCards.forEach((card) => {
            const ids = card.dataset.sports ? card.dataset.sports.split(',') : [];
            const ok = !id || ids.length === 0 || ids.includes(id);
            card.hidden = !ok;
            if (!ok) card.querySelector('input').checked = false;
        });
        let any = false;
        $$('[data-kit-group]', form).forEach((g) => {
            const visible = $$('[data-kit-card]', g).some((c) => !c.hidden);
            g.hidden = !visible;
            any = any || visible;
        });
        const none = $('[data-no-kits]', form);
        if (none) none.hidden = any;
    };

    /* Quantities & pricing */
    const recalc = () => {
        const chosen = new Set(selectedKits().map((i) => i.value));
        let grand = 0;
        let priced = false;
        qtyRows.forEach((row) => {
            const on = chosen.has(row.dataset.qtyRow);
            row.hidden = !on;
            if (!on) return;
            const kids = parseInt($('[data-qty=kids]', row).value || '0', 10) || 0;
            const adult = parseInt($('[data-qty=adult]', row).value || '0', 10) || 0;
            const kp = row.dataset.kidsPrice === '' ? null : parseFloat(row.dataset.kidsPrice);
            const ap = row.dataset.adultPrice === '' ? null : parseFloat(row.dataset.adultPrice);
            const out = $('[data-line-total]', row);
            if (kp === null && ap === null) {
                out.textContent = 'On request';
                return;
            }
            const line = kids * (kp || 0) + adult * (ap || 0);
            grand += line;
            priced = true;
            out.textContent = money(line);
        });
        const total = $('[data-grand-total]', form);
        if (total) total.textContent = priced ? money(grand) : '—';
        return { grand, priced };
    };

    /* Colours & live preview */
    const colourFields = $$('[data-colour-field]', form);
    const colourValue = (name) => $(`[data-colour-field="${name}"] [data-colour-input]`, form)?.value || '';
    const colourName = (name) => {
        const hex = colourValue(name).toLowerCase();
        if (!hex) return '';
        const sw = $(`[data-colour-field="${name}"] .kb-swatch[data-hex="${hex}"]`, form);
        return sw ? sw.dataset.name : hex;
    };
    const preview = $('[data-kit-preview]', form);
    const updatePreview = () => {
        if (!preview) return;
        const primary = colourValue('primary_colour') || '#1f2a6b';
        const secondary = colourValue('secondary_colour') || '#ffffff';
        const accent = colourValue('accent_colour') || secondary;
        $$('[data-fill="primary"]', preview).forEach((el) => el.setAttribute('fill', primary));
        $$('[data-fill="sleeve"]', preview).forEach((el) => el.setAttribute('fill', primary));
        $$('[data-fill="accent"]', preview).forEach((el) => el.setAttribute('fill', accent));
        $$('[data-fill="shorts"]', preview).forEach((el) => el.setAttribute('fill', secondary));
        $$('[data-fill-group="secondary"]', preview).forEach((el) => el.setAttribute('fill', secondary));
        $('[data-grad-a]', preview)?.setAttribute('stop-color', primary);
        $('[data-grad-b]', preview)?.setAttribute('stop-color', secondary);
        const pattern = ($('input[name="pattern"]:checked', form)?.value || '').toLowerCase().replace(/[^a-z]/g, '');
        $$('[data-pattern]', preview).forEach((g) => { g.toggleAttribute('hidden', g.dataset.pattern !== pattern); });
        const num = $('[data-preview-number]', preview);
        if (num) {
            num.toggleAttribute('hidden', !$('[data-toggle-number]', form)?.checked);
            // Outlined in the main colour so it stays readable on stripes, hoops and halves.
            num.setAttribute('fill', accent === primary ? secondary : accent);
            num.setAttribute('stroke', primary);
        }
    };
    colourFields.forEach((field) => {
        const input = $('[data-colour-input]', field);
        const label = $('[data-colour-label]', field);
        const custom = $('[data-colour-custom]', field);
        const swatches = $$('.kb-swatch[data-hex]', field);
        const clear = $('[data-colour-clear]', field);
        const sync = () => {
            const hex = (input.value || '').toLowerCase();
            let matched = false;
            swatches.forEach((s) => {
                const on = s.dataset.hex === hex;
                matched = matched || on;
                s.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            custom?.closest('.kb-swatch-custom')?.classList.toggle('is-on', !!hex && !matched);
            clear?.classList.toggle('is-on', !hex);
            if (label) label.textContent = hex ? (swatches.find((s) => s.dataset.hex === hex)?.dataset.name || hex.toUpperCase()) : 'None';
            updatePreview();
        };
        swatches.forEach((s) => s.addEventListener('click', () => { input.value = s.dataset.hex; sync(); }));
        custom?.addEventListener('input', () => { input.value = custom.value.toLowerCase(); sync(); });
        clear?.addEventListener('click', () => { input.value = ''; sync(); });
        sync();
    });
    $$('input[name="pattern"], [data-toggle-number]', form).forEach((i) => i.addEventListener('change', updatePreview));

    /* Summary on the confirm step */
    const summary = $('[data-kb-summary]', form);
    const row = (label, value, step) => {
        const r = document.createElement('div');
        r.className = 'kb-sum-row';
        const l = document.createElement('span');
        l.textContent = label;
        if (step) {
            const edit = document.createElement('button');
            edit.type = 'button';
            edit.className = 'kb-sum-edit';
            edit.textContent = 'Edit';
            edit.addEventListener('click', () => go(keys.indexOf(step)));
            l.append(edit);
        }
        const v = document.createElement('span');
        if (value instanceof Node) v.append(value); else v.textContent = value;
        r.append(l, v);
        return r;
    };
    const swatchText = (name) => {
        const hex = colourValue(name);
        const frag = document.createDocumentFragment();
        if (!hex) { frag.append('—'); return frag; }
        const dot = document.createElement('i');
        dot.className = 'kb-sum-sw';
        dot.style.background = hex;
        frag.append(dot, colourName(name));
        return frag;
    };
    const buildSummary = () => {
        if (!summary) return;
        summary.replaceChildren();
        const h = document.createElement('h3');
        h.textContent = 'Your kit';
        summary.append(h);
        summary.append(row('Sport', selectedSport()?.dataset.sportName || '—', 'sport'));

        const list = document.createElement('ul');
        list.className = 'kb-sum-kits';
        selectedKits().forEach((input) => {
            const r = qtyRows.find((q) => q.dataset.qtyRow === input.value);
            const kids = parseInt($('[data-qty=kids]', r)?.value || '0', 10) || 0;
            const adult = parseInt($('[data-qty=adult]', r)?.value || '0', 10) || 0;
            const li = document.createElement('li');
            li.textContent = input.dataset.kitName;
            const small = document.createElement('small');
            small.textContent = `${kids} kids · ${adult} adult — ${$('[data-line-total]', r)?.textContent || ''}`;
            li.append(small);
            list.append(li);
        });
        summary.append(row('Kit', list, 'kit'));

        const crest = $('input[name="crest"]', form)?.files?.length || 0;
        const sponsors = $('input[name="sponsors[]"]', form)?.files?.length || 0;
        const designCrest = $('input[name="design_crest"]', form)?.checked;
        const logoBits = [];
        if (crest) logoBits.push('Crest uploaded');
        if (designCrest) logoBits.push('Crest to be designed');
        if (sponsors) logoBits.push(`${sponsors} sponsor logo${sponsors > 1 ? 's' : ''}`);
        summary.append(row('Logos', logoBits.join(', ') || 'None yet', 'logos'));
        const positions = $$('input[name="logo_positions[]"]:checked', form).map((i) => i.value);
        if (positions.length) summary.append(row('Placement', positions.join(', '), 'logos'));

        summary.append(row('Main colour', swatchText('primary_colour'), 'playing_kit'));
        if (colourValue('secondary_colour')) summary.append(row('Second colour', swatchText('secondary_colour'), 'playing_kit'));
        if (colourValue('accent_colour')) summary.append(row('Trim colour', swatchText('accent_colour'), 'playing_kit'));
        const pattern = $('input[name="pattern"]:checked', form)?.value;
        if (pattern) summary.append(row('Style', pattern, 'playing_kit'));
        const extras = [];
        if ($('input[name="player_names"]', form)?.checked) extras.push('Player names');
        if ($('input[name="player_numbers"]', form)?.checked) extras.push('Shirt numbers');
        summary.append(row('Personalisation', extras.join(', ') || 'None', 'playing_kit'));

        const { grand, priced } = recalc();
        if (priced && $('[data-grand-total]', form)) {
            const t = document.createElement('div');
            t.className = 'kb-sum-total';
            const l = document.createElement('span');
            l.textContent = 'Estimated total';
            const v = document.createElement('b');
            v.textContent = money(grand);
            t.append(l, v);
            summary.append(t);
        }
    };

    /* Per-step validation; returns an error message or '' */
    const validate = (key) => {
        switch (key) {
            case 'sport':
                return selectedSport() ? '' : 'Please choose your sport to continue.';
            case 'kit':
                return selectedKits().length ? '' : 'Please choose at least one kit to continue.';
            case 'playing_kit': {
                if (!colourValue('primary_colour')) return 'Please choose your main colour.';
                for (const input of selectedKits()) {
                    const r = qtyRows.find((q) => q.dataset.qtyRow === input.value);
                    const total = (parseInt($('[data-qty=kids]', r).value || '0', 10) || 0) + (parseInt($('[data-qty=adult]', r).value || '0', 10) || 0);
                    const min = parseInt(r.dataset.min || '0', 10);
                    if (total <= 0) return `Please enter how many ${r.dataset.name} you need.`;
                    if (min && total < min) return `${r.dataset.name} has a minimum order of ${min}.`;
                }
                return '';
            }
            default:
                return '';
        }
    };
    const showError = (key, msg) => {
        const el = $(`[data-step="${key}"] [data-step-error]`, form);
        if (el) el.textContent = msg;
    };

    const go = (index, scroll = true) => {
        current = Math.max(0, Math.min(keys.length - 1, index));
        furthest = Math.max(furthest, current);
        steps.forEach((s, i) => { s.hidden = i !== current; });
        dots.forEach((d, i) => {
            d.classList.toggle('is-done', i < current);
            d.classList.toggle('is-current', i === current);
            const btn = $('button', d);
            btn.disabled = i >= current && i > furthest;
            if (i === current) btn.setAttribute('aria-current', 'step'); else btn.removeAttribute('aria-current');
        });
        back.disabled = current === 0;
        const last = current === keys.length - 1;
        const progress = $('[data-kb-progress]', form);
        if (progress) {
            const step = document.createElement('b');
            step.textContent = `Step ${current + 1} of ${keys.length}`;
            const sport = current > 0 ? selectedSport()?.dataset.sportName : '';
            progress.replaceChildren(step, sport ? ` · ${sport}` : '');
        }
        nextLabel.textContent = last ? 'Submit request' : 'Continue';
        if (keys[current] === 'playing_kit') recalc();
        if (last) buildSummary();
        if (scroll) form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    next.addEventListener('click', () => {
        const key = keys[current];
        const msg = validate(key);
        showError(key, msg);
        if (msg) return;
        if (current < keys.length - 1) {
            go(current + 1);
            return;
        }
        // Final step: let the browser check the contact fields, then submit.
        const fields = $$('input, select, textarea', steps[current]);
        const invalid = fields.find((f) => !f.checkValidity());
        if (invalid) {
            invalid.reportValidity();
            return;
        }
        // Re-check every step in case something was changed after visiting it.
        for (let i = 0; i < keys.length; i++) {
            const m = validate(keys[i]);
            if (m) { go(i); showError(keys[i], m); return; }
        }
        next.disabled = true;
        nextLabel.textContent = 'Sending…';
        form.submit();
    });
    back.addEventListener('click', () => go(current - 1));
    dots.forEach((d, i) => $('button', d).addEventListener('click', () => { if (i <= furthest) go(i); }));

    sportInputs.forEach((i) => i.addEventListener('change', () => {
        syncCards();
        filterKits();
        showError('sport', '');
        // Choosing a sport moves straight on to the kits, like the original flow.
        if (current === keys.indexOf('sport')) setTimeout(() => go(keys.indexOf('kit')), 180);
    }));
    kitInputs.forEach((i) => i.addEventListener('change', () => { syncCards(); recalc(); showError('kit', ''); }));
    $$('[data-qty]', form).forEach((i) => i.addEventListener('input', () => { recalc(); showError('playing_kit', ''); }));
    // Enter in a field should not submit the wizard early.
    form.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
            e.preventDefault();
            next.click();
        }
    });

    syncCards();
    filterKits();
    recalc();
    updatePreview();
    // If we land past step 1 (preselected sport or a server error), earlier steps count as visited.
    furthest = Math.max(current, form.querySelector('.kb-error:not(:empty)') ? keys.length - 1 : current);
    go(current, false);
}
