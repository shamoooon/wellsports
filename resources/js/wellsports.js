document.addEventListener('DOMContentLoaded', () => {
    const navigation = document.getElementById('site-navigation');
    const menuToggle = document.querySelector('[aria-controls="site-navigation"]');

    if (navigation && menuToggle) {
        const disclosures = [...navigation.querySelectorAll('[data-nav-disclosure]')];
        const setMenuOpen = (open) => {
            navigation.classList.toggle('is-open', open);
            menuToggle.setAttribute('aria-expanded', String(open));
            if (!open) disclosures.forEach((disclosure) => { disclosure.open = false; });
        };

        disclosures.forEach((disclosure) => {
            disclosure.addEventListener('toggle', () => {
                if (disclosure.open) {
                    disclosures.filter((other) => other !== disclosure).forEach((other) => { other.open = false; });
                }
            });
        });
        menuToggle.addEventListener('click', () => setMenuOpen(!navigation.classList.contains('is-open')));
        navigation.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                setMenuOpen(false);
            }
        });
        document.addEventListener('click', (event) => {
            if (!navigation.contains(event.target) && !menuToggle.contains(event.target)) {
                setMenuOpen(false);
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            const current = disclosures.find((disclosure) => disclosure.open);
            if (current) {
                current.open = false;
                current.querySelector('summary')?.focus();
            } else if (navigation.classList.contains('is-open')) {
                setMenuOpen(false);
                menuToggle.focus();
            }
        });
    }

    // Collection mega menu: columns follow the pointer on desktop, accordion on small screens
    const mega = document.querySelector('[data-mega]');
    if (mega) {
        const item = mega.closest('.collection-menu');
        const disclosure = mega.closest('details');
        const stacked = window.matchMedia('(max-width: 1100px)');
        let openTimer;
        let rowTimer;
        let openedAt = 0;

        const activate = (row) => {
            [...row.parentElement.children].forEach((other) => other.classList.toggle('on', other === row));
        };

        // Open on hover like the other menus; the short delay lets the pointer cross the header.
        item.addEventListener('pointerenter', (event) => {
            if (event.pointerType !== 'mouse' || stacked.matches) return;
            clearTimeout(openTimer);
            if (!disclosure.open) {
                disclosure.open = true;
                openedAt = Date.now();
            }
        });
        item.addEventListener('pointerleave', (event) => {
            if (event.pointerType !== 'mouse' || stacked.matches) return;
            clearTimeout(rowTimer);
            openTimer = setTimeout(() => { disclosure.open = false; }, 250);
        });
        disclosure.querySelector('summary').addEventListener('click', (event) => {
            // Hovering has just opened it, so this click should not close it again.
            if (disclosure.open && Date.now() - openedAt < 600) event.preventDefault();
        });

        mega.querySelectorAll('.mega-list > li:not(.mega-head)').forEach((row) => {
            const link = row.querySelector(':scope > a');
            link.addEventListener('pointerenter', (event) => {
                if (event.pointerType !== 'mouse' || stacked.matches) return;
                clearTimeout(rowTimer);
                rowTimer = setTimeout(() => activate(row), 90);
            });
            link.addEventListener('focus', () => {
                if (!stacked.matches && link.matches(':focus-visible')) activate(row);
            });
            if (!row.classList.contains('has')) return;
            link.addEventListener('click', (event) => {
                if (stacked.matches) {
                    link.setAttribute('aria-expanded', String(row.classList.toggle('open')));
                } else if (event.pointerType === 'touch' && !row.classList.contains('on')) {
                    activate(row);
                } else {
                    return;
                }
                event.preventDefault();
                event.stopPropagation();
            });
        });
        mega.querySelector('.mega-nav').addEventListener('pointerleave', () => clearTimeout(rowTimer));
    }

    // Header product search
    const headerSearch = document.querySelector('[data-header-search]');
    if (headerSearch) {
        headerSearch.addEventListener('toggle', () => {
            if (headerSearch.open) headerSearch.querySelector('input').focus();
        });
        document.addEventListener('click', (event) => {
            if (!headerSearch.contains(event.target)) headerSearch.open = false;
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && headerSearch.open) {
                headerSearch.open = false;
                headerSearch.querySelector('summary').focus();
            }
        });
    }

    // Catalogue filters: always open beside the grid, collapsed above it on small screens
    const catalogueFilters = document.querySelector('.cat-filters');
    if (catalogueFilters) {
        const stacked = window.matchMedia('(max-width: 960px)');
        const syncFilters = () => {
            catalogueFilters.open = !stacked.matches || window.location.hash === '#catalogue-categories';
        };
        stacked.addEventListener('change', syncFilters);
        syncFilters();
    }

    // Product quantity: highlights the matching price tier and pre-fills the quote form
    const quantityInput = document.querySelector('[data-buy] [data-qty]');
    if (quantityInput) {
        const minimum = Number(quantityInput.min) || 1;
        const quantity = () => Math.max(minimum, Math.floor(Number(quantityInput.value)) || minimum);
        const highlightTier = () => {
            document.querySelectorAll('.tier').forEach((tier) => {
                const max = tier.dataset.max ? Number(tier.dataset.max) : Infinity;
                tier.classList.toggle('on', quantity() >= Number(tier.dataset.min) && quantity() <= max);
            });
        };
        document.querySelectorAll('[data-qty-step]').forEach((button) => {
            button.addEventListener('click', () => {
                quantityInput.value = Math.max(minimum, quantity() + Number(button.dataset.qtyStep));
                highlightTier();
            });
        });
        quantityInput.addEventListener('input', highlightTier);
        quantityInput.addEventListener('change', () => {
            quantityInput.value = quantity();
            highlightTier();
        });
        document.querySelectorAll('[data-qty-quote]').forEach((link) => {
            link.addEventListener('click', () => {
                const field = document.getElementById('q-quantity');
                if (field) field.value = Math.max(quantity(), Number(link.dataset.min) || 0);
            });
        });
        highlightTier();
    }

    // Hero slider with 6s auto-advance, progress bars, and sport tab cards
    (() => {
        const slides = Array.from(document.querySelectorAll('.slide'));
        const bars = Array.from(document.querySelectorAll('#bars button'));
        const tabs = Array.from(document.querySelectorAll('#hero-tabs .hero-tab'));
        const counter = document.getElementById('cnt');

        if (!slides.length || !bars.length || !counter) {
            return;
        }

        let current = 0;
        let timer;

        const go = (next) => {
            slides[current].classList.remove('act');
            bars[current].classList.remove('act');
            if (tabs[current]) {
                tabs[current].classList.remove('act');
                tabs[current].setAttribute('aria-selected', 'false');
            }
            slides[current].style.position = 'absolute';

            current = next;
            slides[current].classList.add('act');
            slides[current].style.position = 'relative';

            void bars[current].offsetWidth;
            bars[current].classList.add('act');
            if (tabs[current]) {
                tabs[current].classList.add('act');
                tabs[current].setAttribute('aria-selected', 'true');
            }
            counter.textContent = `${String(current + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;

            clearTimeout(timer);
            timer = setTimeout(() => go((current + 1) % slides.length), 6000);
        };

        bars.forEach((btn, idx) => {
            btn.addEventListener('click', () => go(idx));
        });

        tabs.forEach((tab, idx) => {
            tab.addEventListener('click', () => go(idx));
        });

        timer = setTimeout(() => go(1 % slides.length), 6000);
    })();

    // Reveal-on-scroll observer
    const revealTargets = document.querySelectorAll('.rv, .dline');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 }
        );

        revealTargets.forEach((el) => observer.observe(el));
    } else {
        revealTargets.forEach((el) => el.classList.add('in'));
    }

    // Shipping option card state and live price summary
    const shippingRadios = Array.from(document.querySelectorAll('input[name="shipping_option"]'));
    const shippingSummary = document.getElementById('ship-summary');

    if (shippingRadios.length && shippingSummary) {
        const updateShippingState = () => {
            let selected = null;
            shippingRadios.forEach((radio) => {
                const card = radio.closest('.ship-card');
                if (card) {
                    card.classList.toggle('is-selected', radio.checked);
                }
                if (radio.checked) {
                    selected = radio;
                }
            });

            if (selected) {
                const { label, sale, regular } = selected.dataset;
                shippingSummary.innerHTML = '';
                shippingSummary.append('Selected shipping: ');
                const labelEl = document.createElement('strong');
                labelEl.textContent = label;
                const priceEl = document.createElement('strong');
                priceEl.textContent = sale;
                shippingSummary.append(labelEl, ' — ', priceEl, ` sale (regular ${regular})`);
            }
        };

        shippingRadios.forEach((radio) => {
            radio.addEventListener('change', updateShippingState);
        });
        updateShippingState();
    }

    // Collection sidebar filters & sorting
    const filterSidebar = document.getElementById('filterSidebar');
    const mobileFilter = document.getElementById('mobileFilter');
    const productGrid = document.getElementById('productGrid');
    const sortProducts = document.getElementById('sortProducts');

    if (filterSidebar && mobileFilter) {
        mobileFilter.addEventListener('click', () => {
            const open = filterSidebar.classList.toggle('open');
            mobileFilter.setAttribute('aria-expanded', String(open));
        });
    }

    if (sortProducts && productGrid) {
        sortProducts.addEventListener('change', (e) => {
            const cards = [...productGrid.children];
            if (e.target.value === 'Name: A to Z') {
                cards.sort((a, b) => a.querySelector('h3').innerText.localeCompare(b.querySelector('h3').innerText));
            } else if (e.target.value === 'Name: Z to A') {
                cards.sort((a, b) => b.querySelector('h3').innerText.localeCompare(a.querySelector('h3').innerText));
            } else {
                cards.sort((a, b) => Number(a.dataset.catalogueOrder) - Number(b.dataset.catalogueOrder));
            }
            cards.forEach((c) => productGrid.appendChild(c));
        });
    }

    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const main = gallery.querySelector('[data-gallery-main]');
        const thumbnails = gallery.querySelectorAll('button[data-src]');

        thumbnails.forEach((thumbnail) => {
            thumbnail.addEventListener('click', () => {
                main.src = thumbnail.dataset.src;
                main.alt = thumbnail.dataset.alt;
                gallery.querySelector('[aria-pressed="true"]')?.setAttribute('aria-pressed', 'false');
                thumbnail.setAttribute('aria-pressed', 'true');
            });
        });

        // Arrows on the main image step through the same thumbnails, wrapping at the ends.
        gallery.querySelectorAll('[data-gallery-step]').forEach((arrow) => {
            arrow.addEventListener('click', () => {
                const all = Array.from(thumbnails);
                const current = all.findIndex((t) => t.getAttribute('aria-pressed') === 'true');
                all[(current + Number(arrow.dataset.galleryStep) + all.length) % all.length]?.click();
            });
        });
    });

    // Multi-file uploads: show selected files with per-file remove, and warn on server limits.
    document.querySelectorAll('input[type="file"][data-max-bytes]').forEach((input) => {
        const list = input.parentElement?.querySelector('[data-file-list]');
        let buffer = new DataTransfer();

        const validate = () => {
            const files = Array.from(input.files || []);
            const maxFiles = Number(input.dataset.maxFiles);
            const maxBytes = Number(input.dataset.maxBytes);
            const size = files.reduce((sum, file) => sum + file.size, 0);
            let message = '';
            if (maxFiles && files.length > maxFiles) {
                message = `Please attach no more than ${maxFiles} files at once, or email us the rest.`;
            } else if (maxBytes && size > maxBytes * 0.95) {
                message = 'These files are too large to send together. Please attach fewer, or email us the rest.';
            }
            input.setCustomValidity(message);
            if (message) input.reportValidity();
        };

        const render = () => {
            if (!list) return;
            list.replaceChildren();
            const files = Array.from(input.files || []);
            files.forEach((file, index) => {
                const chip = document.createElement('span');
                chip.className = 'file-chip';

                const name = document.createElement('span');
                name.className = 'file-name';
                name.textContent = file.name;

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'file-remove';
                remove.setAttribute('aria-label', `Remove ${file.name}`);
                remove.textContent = '×';
                remove.addEventListener('click', () => {
                    const next = new DataTransfer();
                    Array.from(input.files).forEach((f, i) => {
                        if (i !== index) next.items.add(f);
                    });
                    buffer = next;
                    input.files = buffer.files;
                    validate();
                    render();
                });

                chip.append(name, remove);
                list.append(chip);
            });

            if (files.length > 1) {
                const clear = document.createElement('button');
                clear.type = 'button';
                clear.className = 'file-clear';
                clear.textContent = 'Clear all';
                clear.addEventListener('click', () => {
                    buffer = new DataTransfer();
                    input.files = buffer.files;
                    validate();
                    render();
                });
                list.append(clear);
            }
        };

        input.addEventListener('change', () => {
            const incoming = Array.from(input.files || []);
            incoming.forEach((file) => {
                const exists = Array.from(buffer.files).some(
                    (f) => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified
                );
                if (!exists) buffer.items.add(file);
            });
            input.files = buffer.files;
            validate();
            render();
        });
    });

    // WhatsApp popup: close on close button, outside click, or Escape.
    const waChat = document.querySelector('[data-wa-chat]');
    if (waChat) {
        waChat.querySelector('[data-wa-close]')?.addEventListener('click', () => {
            waChat.open = false;
            waChat.querySelector('summary')?.focus();
        });
        document.addEventListener('click', (event) => {
            if (!waChat.contains(event.target)) waChat.open = false;
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && waChat.open) {
                waChat.open = false;
                waChat.querySelector('summary').focus();
            }
        });
    }

    // How We Work FAQ accordion
    document.querySelectorAll('#faq-list .faq-q').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            const isOpen = item.classList.toggle('act');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    // Inside Well Sports craftsmanship tabs
    const craftTabs = Array.from(document.querySelectorAll('#craft-tabs .col-tab'));
    const craftPanels = Array.from(document.querySelectorAll('#craft-panels .craft-panel'));
    if (craftTabs.length && craftPanels.length) {
        craftTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.panel;
                craftTabs.forEach((t) => {
                    const active = t.dataset.panel === target;
                    t.classList.toggle('act', active);
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                craftPanels.forEach((p) => {
                    p.classList.toggle('act', p.dataset.panel === target);
                });
            });
        });
    }

    // Size Guide measurement tabs
    const sizeTabs = Array.from(document.querySelectorAll('#size-tabs .col-tab'));
    const sizePanels = Array.from(document.querySelectorAll('#size-panels .size-panel'));
    if (sizeTabs.length && sizePanels.length) {
        sizeTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.size;
                sizeTabs.forEach((t) => {
                    const active = t.dataset.size === target;
                    t.classList.toggle('act', active);
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                sizePanels.forEach((p) => {
                    p.classList.toggle('act', p.dataset.size === target);
                });
            });
        });
    }
});
