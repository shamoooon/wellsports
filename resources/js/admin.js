/* Well Sports admin panel interactions (no external dependencies). */
const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
const csrf = () => $('meta[name="csrf-token"]')?.content;

/* ---------- Toasts ---------- */
function toast(message, type = 'success') {
    let host = $('.toasts');
    if (!host) {
        host = document.createElement('div');
        host.className = 'toasts';
        document.body.append(host);
    }
    const el = document.createElement('div');
    el.className = `toast ${type}`;
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');
    const ico = document.createElement('span');
    ico.className = 't-ico';
    ico.innerHTML = type === 'error'
        ? '<svg class="i sm" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>'
        : '<svg class="i sm" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>';
    const text = document.createElement('div');
    text.textContent = message;
    const close = document.createElement('button');
    close.type = 'button';
    close.setAttribute('aria-label', 'Dismiss');
    close.textContent = '✕';
    close.addEventListener('click', () => el.remove());
    el.append(ico, text, close);
    host.append(el);
    setTimeout(() => {
        el.classList.add('hide');
        setTimeout(() => el.remove(), 350);
    }, type === 'error' ? 8000 : 4500);
}
window.adminToast = toast;

/* ---------- Confirm modal ---------- */
function confirmDialog({ title, message, confirmLabel = 'Delete', danger = true }) {
    return new Promise((resolve) => {
        const back = $('#confirm-modal');
        if (!back) {
            resolve(true);
            return;
        }
        $('[data-confirm-title]', back).textContent = title || 'Are you sure?';
        $('[data-confirm-message]', back).textContent = message || 'This action cannot be undone.';
        const ok = $('[data-confirm-ok]', back);
        ok.textContent = confirmLabel;
        ok.className = `btn ${danger ? 'btn-danger-solid' : 'btn-primary'}`;
        $('.m-ico', back).style.display = danger ? '' : 'none';
        back.classList.add('open');
        ok.focus();

        const done = (value) => {
            back.classList.remove('open');
            ok.removeEventListener('click', onOk);
            back.removeEventListener('click', onBack);
            document.removeEventListener('keydown', onKey);
            resolve(value);
        };
        const onOk = () => done(true);
        const onBack = (e) => {
            if (e.target === back || e.target.closest('[data-confirm-cancel]')) done(false);
        };
        const onKey = (e) => {
            if (e.key === 'Escape') done(false);
        };
        ok.addEventListener('click', onOk);
        back.addEventListener('click', onBack);
        document.addEventListener('keydown', onKey);
    });
}

document.addEventListener('submit', async (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    const message = form.dataset.confirm;
    if (message && form.dataset.confirmed !== '1') {
        e.preventDefault();
        const ok = await confirmDialog({
            title: form.dataset.confirmTitle,
            message,
            confirmLabel: form.dataset.confirmLabel || 'Delete',
            danger: form.dataset.confirmTone !== 'neutral',
        });
        if (ok) {
            form.dataset.confirmed = '1';
            form.requestSubmit(e.submitter || undefined);
        }
        return;
    }
    // Prevent double submits
    const btn = e.submitter;
    if (btn && !form.dataset.noLock) {
        setTimeout(() => {
            btn.disabled = true;
        }, 0);
        setTimeout(() => {
            btn.disabled = false;
        }, 6000);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    /* ---------- Flash messages → toasts ---------- */
    $$('[data-flash]').forEach((el) => toast(el.dataset.flash, el.dataset.type || 'success'));

    /* ---------- Sidebar (mobile) ---------- */
    const sidebar = $('.sidebar');
    const backdrop = $('.side-backdrop');
    $$('[data-menu-toggle]').forEach((btn) =>
        btn.addEventListener('click', () => {
            sidebar?.classList.toggle('open');
            backdrop?.classList.toggle('open');
        }),
    );
    backdrop?.addEventListener('click', () => {
        sidebar?.classList.remove('open');
        backdrop.classList.remove('open');
    });

    /* ---------- Dropdowns ---------- */
    $$('[data-dropdown]').forEach((trigger) => {
        const menu = $(trigger.dataset.dropdown);
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            $$('.dropdown.open').forEach((d) => d !== menu && d.classList.remove('open'));
            menu?.classList.toggle('open');
            trigger.setAttribute('aria-expanded', menu?.classList.contains('open') ? 'true' : 'false');
        });
    });
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.dropdown')) $$('.dropdown.open').forEach((d) => d.classList.remove('open'));
    });

    /* ---------- Global search shortcut ---------- */
    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            $('#global-search')?.focus();
        }
    });

    /* ---------- Tabs ---------- */
    $$('[data-tabs]').forEach((tabs) => {
        const buttons = $$('[data-tab]', tabs);
        const scope = tabs.closest('[data-tabs-scope]') || document;
        const show = (name) => {
            buttons.forEach((b) => b.classList.toggle('on', b.dataset.tab === name));
            $$('[data-tab-panel]', scope).forEach((p) => p.classList.toggle('on', p.dataset.tabPanel === name));
        };
        buttons.forEach((b) =>
            b.addEventListener('click', (e) => {
                e.preventDefault();
                show(b.dataset.tab);
                history.replaceState(null, '', `#${b.dataset.tab}`);
            }),
        );
        const fromHash = location.hash.slice(1);
        // Jump to the first tab containing a validation error, else the hash, else the first tab.
        const errPanel = $$('[data-tab-panel]', scope).find((p) => p.querySelector('.error'));
        show(errPanel?.dataset.tabPanel || (buttons.some((b) => b.dataset.tab === fromHash) ? fromHash : buttons[0]?.dataset.tab));
    });

    /* ---------- Auto-submit filters ---------- */
    $$('[data-autosubmit]').forEach((el) => el.addEventListener('change', () => el.form?.requestSubmit()));

    /* ---------- Slug generation ---------- */
    const slugify = (v) =>
        v.toString().normalize('NFKD').replace(/[̀-ͯ]/g, '').toLowerCase().trim()
            .replace(/[^a-z0-9\s-]/g, '').replace(/[\s_-]+/g, '-').replace(/^-+|-+$/g, '');
    $$('[data-slug-from]').forEach((slug) => {
        const source = $(slug.dataset.slugFrom);
        if (!source) return;
        let touched = slug.value !== '';
        slug.addEventListener('input', () => {
            touched = slug.value !== '';
        });
        slug.addEventListener('blur', () => {
            slug.value = slugify(slug.value);
            slug.dispatchEvent(new Event('change'));
        });
        source.addEventListener('input', () => {
            if (!touched) {
                slug.value = slugify(source.value);
                slug.dispatchEvent(new Event('input'));
                touched = false;
            }
        });
    });

    /* ---------- Character counters ---------- */
    $$('[data-count]').forEach((input) => {
        const max = parseInt(input.dataset.count, 10);
        const counter = document.createElement('span');
        counter.className = 'counter';
        const label = input.closest('.field')?.querySelector('label');
        label?.append(counter);
        const update = () => {
            const n = input.value.length;
            counter.textContent = `${n} / ${max}`;
            counter.classList.toggle('warn', n > max * 0.9 && n <= max);
            counter.classList.toggle('over', n > max);
        };
        input.addEventListener('input', update);
        update();
    });

    /* ---------- SERP preview ---------- */
    $$('[data-serp]').forEach((serp) => {
        const scope = serp.closest('form') || document;
        const title = $('[name="meta_title"]', scope);
        const desc = $('[name="meta_description"]', scope);
        const slug = $('[name="slug"]', scope);
        const fallbackTitle = $(serp.dataset.titleFrom || '[name="name"],[name="title"]', scope);
        const fallbackDesc = $(serp.dataset.descFrom || '[name="short_description"],[name="excerpt"],[name="description"]', scope);
        const suffix = serp.dataset.suffix || '';
        const base = serp.dataset.base || '';
        const update = () => {
            const t = title?.value || ((fallbackTitle?.value || 'Page title') + suffix);
            const d = desc?.value || (fallbackDesc?.value || 'Add a meta description to control how this page appears in search results.').slice(0, 158);
            $('.s-title', serp).textContent = t;
            $('.s-desc', serp).textContent = d;
            $('.s-path', serp).textContent = base + (slug?.value || '');
        };
        [title, desc, slug, fallbackTitle, fallbackDesc].forEach((el) => el?.addEventListener('input', update));
        update();
    });

    /* ---------- Single image previews ---------- */
    $$('input[type=file][data-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const target = $(input.dataset.preview);
            const file = input.files?.[0];
            if (!target || !file) return;
            const url = URL.createObjectURL(file);
            target.innerHTML = '';
            const img = document.createElement('img');
            img.src = url;
            img.alt = '';
            target.append(img);
            const name = input.closest('[data-file-wrap]')?.querySelector('[data-file-name]');
            if (name) name.textContent = file.name;
        });
    });

    /* ---------- Multi-file dropzones ---------- */
    $$('.dropzone').forEach((zone) => {
        const input = $('input[type=file]', zone);
        const list = $('.dz-files', zone);
        const label = $('[data-dz-label]', zone);
        ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.add('over')));
        ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.remove('over')));
        input?.addEventListener('change', () => {
            if (!list) return;
            list.innerHTML = '';
            Array.from(input.files).forEach((file) => {
                if (!file.type.startsWith('image/')) return;
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                list.append(img);
            });
            if (label) label.textContent = `${input.files.length} file(s) selected`;
            if (zone.dataset.autosubmit !== undefined && input.files.length) zone.closest('form')?.requestSubmit();
        });
    });

    /* ---------- Repeaters ---------- */
    $$('[data-repeater]').forEach((rep) => {
        const list = $('[data-repeater-list]', rep);
        const tpl = $('template', rep);
        const max = parseInt(rep.dataset.max || '50', 10);
        let index = parseInt(rep.dataset.next || `${list.children.length}`, 10);
        const refresh = () => {
            const add = $('[data-repeater-add]', rep);
            if (add) add.disabled = list.children.length >= max;
            $$('[data-row-number]', list).forEach((el, i) => {
                el.textContent = String(i + 1).padStart(2, '0');
            });
        };
        $('[data-repeater-add]', rep)?.addEventListener('click', () => {
            if (list.children.length >= max) return;
            const html = tpl.innerHTML.replaceAll('__INDEX__', String(index++));
            list.insertAdjacentHTML('beforeend', html);
            const row = list.lastElementChild;
            row.querySelector('input,textarea,select')?.focus();
            bindRowPreviews(row);
            refresh();
        });
        rep.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-repeater-remove]');
            if (!btn) return;
            btn.closest('[data-row]')?.remove();
            refresh();
        });
        refresh();
    });
    function bindRowPreviews(row) {
        $$('input[type=file][data-row-preview]', row).forEach((input) => {
            input.addEventListener('change', () => {
                const box = input.closest('[data-row-image]')?.querySelector('.preview');
                const file = input.files?.[0];
                if (box && file) box.innerHTML = `<img src="${URL.createObjectURL(file)}" alt="">`;
            });
        });
    }
    $$('[data-row]').forEach(bindRowPreviews);

    /* ---------- Drag & drop sorting ---------- */
    $$('[data-sortable]').forEach((container) => {
        const url = container.dataset.sortable;
        let dragged = null;
        // Lists can nest (categories > subcategories): each container only handles its own items.
        const items = () => $$(`:scope > ${container.dataset.sortableItems || ''}[data-id]`, container);
        items().forEach((item) => {
            item.setAttribute('draggable', 'true');
            item.addEventListener('dragstart', (e) => {
                e.stopPropagation();
                dragged = item;
                item.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
            });
            item.addEventListener('dragend', (e) => {
                e.stopPropagation();
                item.classList.remove('dragging');
                dragged = null;
                save();
            });
            item.addEventListener('dragover', (e) => {
                e.preventDefault();
                if (!dragged || dragged === item) return;
                const rect = item.getBoundingClientRect();
                const horizontal = container.dataset.axis === 'x';
                const after = horizontal ? e.clientX > rect.left + rect.width / 2 : e.clientY > rect.top + rect.height / 2;
                item.parentNode.insertBefore(dragged, after ? item.nextSibling : item);
            });
        });
        let last = items().map((i) => i.dataset.id).join(',');
        async function save() {
            const ids = items().map((i) => i.dataset.id);
            if (ids.join(',') === last) return;
            last = ids.join(',');
            items().map((item) => $('[data-position]', item)).forEach((el, i) => {
                if (el) el.textContent = String(i + 1).padStart(2, '0');
            });
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
                    body: JSON.stringify({ ids }),
                });
                if (!res.ok) throw new Error();
                toast('New order saved — live on the website.');
            } catch {
                toast('Could not save the new order. Please refresh and try again.', 'error');
            }
        }
    });

    /* ---------- Bulk selection ---------- */
    $$('[data-bulk]').forEach((scope) => {
        const all = $('[data-bulk-all]', scope);
        const boxes = () => $$('[data-bulk-item]', scope);
        const bar = $('.bulkbar', scope);
        const count = $('[data-bulk-count]', scope);
        const update = () => {
            const n = boxes().filter((b) => b.checked).length;
            bar?.classList.toggle('show', n > 0);
            if (count) count.textContent = n;
            if (all) {
                all.checked = n > 0 && n === boxes().length;
                all.indeterminate = n > 0 && n < boxes().length;
            }
        };
        all?.addEventListener('change', () => {
            boxes().forEach((b) => {
                b.checked = all.checked;
            });
            update();
        });
        scope.addEventListener('change', (e) => {
            if (e.target.matches('[data-bulk-item]')) update();
        });
        $('[data-bulk-clear]', scope)?.addEventListener('click', () => {
            boxes().forEach((b) => {
                b.checked = false;
            });
            update();
        });
        update();
    });

    /* ---------- Inline alt-text editing (media library / gallery) ---------- */
    $$('[data-alt-form]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = $('button[type=submit]', form);
            btn && (btn.disabled = true);
            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
                    body: new FormData(form),
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) throw new Error(data.message || 'Could not save.');
                const altInput = form.querySelector('[name="alt"]') || document.querySelector(`[form="${form.id}"][name="alt"]`);
                altInput?.classList.toggle('warn-alt', !altInput.value.trim());
                toast('Alt text saved.');
            } catch (err) {
                toast(err.message || 'Could not save alt text.', 'error');
            } finally {
                btn && (btn.disabled = false);
            }
        });
    });

    /* ---------- Toggle visibility helpers ---------- */
    $$('[data-show-when]').forEach((el) => {
        const [name, value] = el.dataset.showWhen.split('=');
        const inputs = $$(`[name="${name}"]`);
        const update = () => {
            const current = inputs.find((i) => (i.type === 'radio' ? i.checked : true))?.value;
            el.style.display = current === value ? '' : 'none';
        };
        inputs.forEach((i) => i.addEventListener('change', update));
        update();
    });

    /* ---------- Copy buttons ---------- */
    $$('[data-copy]').forEach((btn) =>
        btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btn.dataset.copy);
                toast('Copied to clipboard.');
            } catch {
                toast('Copy failed.', 'error');
            }
        }),
    );

    /* ---------- Reply templates ---------- */
    $$('[data-template-target]').forEach((sel) =>
        sel.addEventListener('change', () => {
            const target = $(sel.dataset.templateTarget);
            if (target && sel.value) {
                target.value = sel.value;
                target.focus();
            }
            sel.selectedIndex = 0;
        }),
    );
});
