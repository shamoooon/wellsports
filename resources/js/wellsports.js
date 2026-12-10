document.addEventListener('DOMContentLoaded', () => {
    // Hero slider with 6s auto-advance and manual progress bar selection
    (() => {
        const slides = Array.from(document.querySelectorAll('.slide'));
        const bars = Array.from(document.querySelectorAll('#bars button'));
        const counter = document.getElementById('cnt');

        if (!slides.length || !bars.length || !counter) {
            return;
        }

        let current = 0;
        let timer;

        const go = (next) => {
            slides[current].classList.remove('act');
            bars[current].classList.remove('act');
            slides[current].style.position = 'absolute';

            current = next;
            slides[current].classList.add('act');
            slides[current].style.position = 'relative';

            void bars[current].offsetWidth;
            bars[current].classList.add('act');
            counter.textContent = `0${current + 1} / 0${slides.length}`;

            clearTimeout(timer);
            timer = setTimeout(() => go((current + 1) % slides.length), 6000);
        };

        bars.forEach((btn, idx) => {
            btn.addEventListener('click', () => go(idx));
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
});

// Product gallery thumbnails
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const main = gallery.querySelector('[data-gallery-main]');
        const thumbs = gallery.querySelectorAll('.g-thumbs button');
        if (!main) {
            return;
        }
        thumbs.forEach((btn) => {
            btn.addEventListener('click', () => {
                main.src = btn.dataset.src;
                main.alt = btn.dataset.alt || '';
                thumbs.forEach((b) => b.classList.toggle('on', b === btn));
            });
        });
    });
});
