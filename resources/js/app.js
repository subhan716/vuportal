const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const setExpanded = (button, expanded) => {
    const panel = document.getElementById(button.getAttribute('aria-controls'));

    button.setAttribute('aria-expanded', String(expanded));
    panel.dataset.open = String(expanded);
    panel.inert = !expanded;
};
const isExpanded = (button) => button.getAttribute('aria-expanded') === 'true';

/** Header: condensed/solid on scroll, desktop menu panels and the mobile menu. */
function initHeader() {
    const header = document.querySelector('.site-header');
    if (!header) {
        return;
    }

    const buttons = Array.from(header.querySelectorAll('[data-menu-button]'));
    const overlay = header.dataset.solid === 'false';

    const paint = () => {
        const menuOpen = buttons.some(isExpanded);
        const scrolled = window.scrollY > 40;

        header.dataset.solid = String(!overlay || scrolled || menuOpen);
        header.dataset.condensed = String(scrolled || isExpanded(buttons.at(-1)));
        document.body.style.overflow = isExpanded(buttons.at(-1)) ? 'hidden' : '';
    };
    const toggle = (button, expanded) => {
        buttons.forEach((other) => setExpanded(other, other === button && expanded));
        paint();
    };

    buttons.forEach((button) => {
        const root = button.closest('[data-menu]');

        setExpanded(button, false);
        button.addEventListener('click', () => toggle(button, !isExpanded(button)));
        root.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isExpanded(button)) {
                toggle(button, false);
                button.focus();
            }
        });
        root.addEventListener('focusout', (event) => {
            if (event.relatedTarget && !root.contains(event.relatedTarget)) {
                toggle(button, false);
            }
        });
        document.getElementById(button.getAttribute('aria-controls')).addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                toggle(button, false);
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-menu]') && buttons.some(isExpanded)) {
            toggle(null, false);
        }
    });
    window.matchMedia('(min-width: 80rem)').addEventListener('change', () => toggle(null, false));
    window.addEventListener('scroll', paint, { passive: true });
    paint();
}

/** Hero slider: autoplay with a pause control; later images load only when needed. */
function initSlider(slider) {
    const slides = Array.from(slider.querySelectorAll('.slide'));
    const tabs = Array.from(slider.querySelectorAll('.slide-tab'));
    const caption = slider.querySelector('[data-slide-caption]');
    const pauseButton = slider.querySelector('[data-slide-pause]');
    const interval = 6500;

    if (slides.length < 2) {
        return;
    }

    let current = 0;
    let timer = null;
    let paused = reducedMotion.matches;
    let held = false;
    let onScreen = true;

    const load = (index) => {
        const image = slides[index % slides.length].querySelector('img');

        if (image.dataset.src) {
            image.srcset = image.dataset.srcset ?? '';
            image.src = image.dataset.src;
            delete image.dataset.src;
        }

        return image.decode().catch(() => {});
    };
    const schedule = () => {
        const playing = !paused && !held && onScreen && !document.hidden;

        clearTimeout(timer);
        slider.dataset.playing = String(playing);
        if (playing) {
            timer = setTimeout(() => show(current + 1), interval);
        }
    };
    const show = async (index) => {
        const next = (index + slides.length) % slides.length;

        clearTimeout(timer);
        current = next;
        await load(next);
        if (current !== next) {
            return;
        }
        slides.forEach((slide, position) => {
            slide.dataset.active = String(position === next);
            slide.setAttribute('aria-hidden', String(position !== next));
        });
        tabs.forEach((tab, position) => tab.setAttribute('aria-current', String(position === next)));
        caption.textContent = slides[next].dataset.caption;
        schedule();
        load(next + 1);
    };
    const setPaused = (value) => {
        paused = value;
        pauseButton.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
        pauseButton.querySelector('i').className = `fa ${paused ? 'fa-play' : 'fa-pause'}`;
        schedule();
    };

    slider.style.setProperty('--slide-time', `${interval}ms`);
    tabs.forEach((tab, index) => tab.addEventListener('click', () => show(index)));
    slider.querySelector('[data-slide-previous]').addEventListener('click', () => show(current - 1));
    slider.querySelector('[data-slide-next]').addEventListener('click', () => show(current + 1));
    pauseButton.addEventListener('click', () => setPaused(!paused));

    const controls = slider.querySelector('[data-slide-controls]');
    const hold = (value) => () => {
        held = value;
        schedule();
    };
    controls.addEventListener('focusin', (event) => event.target.matches(':focus-visible') && hold(true)());
    controls.addEventListener('focusout', hold(false));

    onSwipe(slider, (step) => show(current + step));

    new IntersectionObserver(([entry]) => {
        onScreen = entry.isIntersecting;
        schedule();
    }).observe(slider);
    document.addEventListener('visibilitychange', schedule);

    setPaused(paused);
    const preload = () => load(1);
    if (document.readyState === 'complete') {
        preload();
    } else {
        window.addEventListener('load', preload, { once: true });
    }
}

/** Programs explorer: accordion on small screens, list with a preview panel on large ones. */
function initExplorer(explorer) {
    const buttons = Array.from(explorer.querySelectorAll('.explorer-button'));
    const wide = window.matchMedia('(min-width: 64rem)');
    const activate = (button) => buttons.forEach((other) => setExpanded(other, other === button));

    buttons.forEach((button) => {
        button.addEventListener('click', () => activate(!wide.matches && isExpanded(button) ? null : button));
        button.addEventListener('pointerenter', (event) => {
            if (wide.matches && event.pointerType === 'mouse') {
                activate(button);
            }
        });
    });
    wide.addEventListener('change', () => wide.matches && !buttons.some(isExpanded) && activate(buttons[0]));

    const openFromHash = () => {
        const target = location.hash.startsWith('#faculty-') && document.getElementById(location.hash.slice(1));
        if (target) {
            activate(target.querySelector('.explorer-button'));
        }
    };
    activate(buttons[0]);
    window.addEventListener('hashchange', openFromHash);
    openFromHash();
}

/** Course outline: one button opens or closes every module, and follows modules opened by hand. */
function initOutline(outline) {
    const button = outline.querySelector('[data-outline-toggle]');
    const modules = Array.from(outline.querySelectorAll('details'));

    if (!button) {
        return;
    }

    const update = () => {
        const allOpen = modules.every((module) => module.open);
        button.firstElementChild.textContent = allOpen ? button.dataset.closeText : button.dataset.openText;
    };

    button.addEventListener('click', () => {
        const open = !modules.every((module) => module.open);
        modules.forEach((module) => (module.open = open));
    });
    modules.forEach((module) => module.addEventListener('toggle', update));
}

/** Event photographs: links open in a dialog with previous, next and swipe. */
function initGallery(gallery) {
    const items = Array.from(gallery.querySelectorAll('[data-gallery-item]'));
    const dialog = gallery.querySelector('[data-gallery-dialog]');
    const image = dialog.querySelector('[data-gallery-image]');
    let current = 0;

    const show = (index) => {
        current = (index + items.length) % items.length;
        image.src = items[current].href;
        image.alt = items[current].querySelector('img').alt;
        const count = dialog.querySelector('[data-gallery-count]');
        count.textContent = count.dataset.text.replace(':current', current + 1).replace(':total', items.length);
    };

    items.forEach((item, index) => item.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) {
            return;
        }
        event.preventDefault();
        show(index);
        dialog.showModal();
        document.body.style.overflow = 'hidden';
    }));
    dialog.querySelector('[data-gallery-previous]').addEventListener('click', () => show(current - 1));
    dialog.querySelector('[data-gallery-next]').addEventListener('click', () => show(current + 1));
    dialog.querySelector('[data-gallery-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => {
        document.body.style.overflow = '';
        items[current].focus();
    });
    dialog.addEventListener('keydown', (event) => {
        const step = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
        if (step) {
            show(current + step);
        }
    });
    onSwipe(dialog, (step) => show(current + step));
}

/** Calls back with 1 for a swipe to the left (next) and -1 for one to the right. */
function onSwipe(element, callback) {
    let start = 0;

    element.addEventListener('touchstart', (event) => (start = event.touches[0].clientX), { passive: true });
    element.addEventListener('touchend', (event) => {
        const distance = event.changedTouches[0].clientX - start;
        if (Math.abs(distance) > 50) {
            callback(distance < 0 ? 1 : -1);
        }
    });
}

function countUp(element) {
    const target = Number(element.dataset.count);
    const start = performance.now();
    const tick = (now) => {
        const progress = Math.min((now - start) / 1400, 1);

        element.textContent = String(Math.round(target * (1 - (1 - progress) ** 4)));
        if (progress < 1) {
            requestAnimationFrame(tick);
        }
    };
    requestAnimationFrame(tick);
}

/** Reveal elements, and run counters, the first time they enter the viewport. */
function initReveals() {
    const observer = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
            observer.unobserve(target);
            target.classList.add('is-visible');
            if (!reducedMotion.matches) {
                target.querySelectorAll('[data-count]').forEach(countUp);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    document.querySelectorAll('[data-reveal]').forEach((element) => observer.observe(element));
    document.documentElement.classList.add('ready');
}

function initScrollUp() {
    const button = document.querySelector('.scrollup');
    if (!button) {
        return;
    }

    const legalBarHeight = 150;
    window.addEventListener('scroll', () => {
        const remaining = document.documentElement.scrollHeight - window.innerHeight - window.scrollY;

        button.classList.toggle('hidden', window.scrollY <= 900 || remaining < legalBarHeight);
    }, { passive: true });
    button.addEventListener('click', (event) => {
        event.preventDefault();
        window.scrollTo({ top: 0 });
    });
}

initHeader();
document.querySelectorAll('[data-slider]').forEach(initSlider);
document.querySelectorAll('[data-explorer]').forEach(initExplorer);
document.querySelectorAll('[data-outline]').forEach(initOutline);
document.querySelectorAll('[data-section-tabs]').forEach((tabs) => {
    const active = tabs.querySelector('[aria-current]');
    if (active) {
        tabs.scrollLeft = active.offsetLeft - (tabs.clientWidth - active.offsetWidth) / 2;
    }
});
document.querySelectorAll('[data-gallery]').forEach(initGallery);
initReveals();
initScrollUp();
