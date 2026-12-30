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
    // Photos can't be saved with a right click or by dragging them out.
    ['contextmenu', 'dragstart'].forEach((type) => gallery.addEventListener(type, (event) => event.preventDefault()));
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

/** Search suggestions: the closest matches in a list below the search box, for mouse, touch and arrow keys. */
function initSuggestions(form) {
    const input = form.querySelector('input[type="search"]');
    const panel = document.createElement('div');
    const status = document.createElement('p');
    const answers = new Map();
    let options = [];
    let active = -1;
    let timer = null;
    let request = null;

    const element = (tag, className, text = '') => Object.assign(document.createElement(tag), { className, textContent: text });
    const typed = () => input.value.trim().replace(/\s+/g, ' ');

    panel.id = `${input.id}-suggestions`;
    panel.className = 'suggestions';
    panel.hidden = true;
    panel.setAttribute('role', 'listbox');
    panel.setAttribute('aria-label', 'Suggestions');
    status.className = 'sr-only';
    status.setAttribute('role', 'status');
    form.append(panel, status);
    Object.entries({ role: 'combobox', 'aria-autocomplete': 'list', 'aria-expanded': 'false', 'aria-controls': panel.id }).forEach(([name, value]) => input.setAttribute(name, value));

    const close = () => {
        clearTimeout(timer);
        request?.abort();
        panel.hidden = true;
        activate(-1);
        input.setAttribute('aria-expanded', 'false');
    };
    const activate = (index) => {
        active = index;
        options.forEach((option, position) => option.setAttribute('aria-selected', String(position === index)));
        if (index < 0) {
            input.removeAttribute('aria-activedescendant');
        } else {
            input.setAttribute('aria-activedescendant', options[index].id);
            options[index].scrollIntoView({ block: 'nearest' });
        }
    };
    const option = (url, className) => {
        const link = element('a', `suggestion ${className}`);

        link.href = url;
        link.id = `${panel.id}-${options.length}`;
        link.tabIndex = -1;
        link.setAttribute('role', 'option');
        if (link.origin !== location.origin) {
            link.target = '_blank';
            link.rel = 'noopener';
        }
        options.push(link);

        return link;
    };
    const show = (query, { groups }) => {
        options = [];
        panel.replaceChildren(...groups.map(({ label, results }) => {
            const group = element('div', 'suggestion-group');

            group.setAttribute('role', 'group');
            group.setAttribute('aria-label', label);
            const heading = element('p', 'suggestion-heading', label);
            heading.setAttribute('aria-hidden', 'true');
            group.append(heading, ...results.map(({ title, detail, url }) => {
                const link = option(url, '');
                const name = element('span', 'block');

                name.append(...title.map(([text, isMatch]) => (isMatch ? element('b', '', text) : text)));
                link.append(name);
                if (detail) {
                    link.append(element('span', 'suggestion-detail', detail));
                }

                return link;
            }));

            return group;
        }));
        status.textContent = '';
        if (options.length === 0) {
            close();

            return;
        }

        const all = option(`${form.action}?${new URLSearchParams({ query })}`, 'suggestion-all');
        all.textContent = form.dataset.suggestAll.replace(':query', () => query);
        panel.append(all);
        panel.hidden = false;
        panel.scrollTop = 0;
        activate(-1);
        input.setAttribute('aria-expanded', 'true');
        status.textContent = `${options.length - 1} suggestions`;
    };
    const load = async () => {
        const query = typed();

        request?.abort();
        if (query.length < 2) {
            close();

            return;
        }
        try {
            if (!answers.has(query)) {
                request = new AbortController();
                const response = await fetch(`${form.dataset.suggest}?${new URLSearchParams({ query })}`, { signal: request.signal });
                if (!response.ok) {
                    throw new Error(response.statusText);
                }
                answers.set(query, await response.json());
            }
            if (query === typed() && document.activeElement === input) {
                show(query, answers.get(query));
            }
        } catch (error) {
            // Without suggestions the search itself still works.
            if (error.name !== 'AbortError') {
                close();
            }
        }
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(load, 120);
    });
    input.addEventListener('focus', () => typed().length >= 2 && load());
    input.addEventListener('blur', close);
    input.addEventListener('keydown', (event) => {
        if (panel.hidden) {
            if (event.key === 'ArrowDown') {
                load();
            }

            return;
        }
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            const step = event.key === 'ArrowDown' ? 1 : -1;
            activate(active < 0 && step < 0 ? options.length - 1 : active + step >= options.length ? -1 : active + step);
        } else if (event.key === 'Enter' && active >= 0) {
            event.preventDefault();
            options[active].click();
        } else if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
            close();
        }
    });
    // Keep the focus in the box, so the list is still open when the click arrives.
    panel.addEventListener('mousedown', (event) => event.preventDefault());
    panel.addEventListener('click', (event) => event.target.closest('a') && close());
    form.addEventListener('submit', close);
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
document.querySelectorAll('[data-suggest]').forEach(initSuggestions);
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

// A form is sent once, however often its button is pressed, and never while offline, which would lose what was typed.
document.querySelectorAll('form[data-send-once]').forEach((form) => {
    const button = form.querySelector('[type="submit"]');
    const problem = form.querySelector('[data-send-error]');

    form.addEventListener('submit', (event) => {
        problem.hidden = navigator.onLine;
        problem.textContent = navigator.onLine ? '' : form.dataset.offline;
        if (navigator.onLine) {
            button.disabled = true;
        } else {
            event.preventDefault();
        }
    });
    window.addEventListener('pageshow', () => (button.disabled = false));
});

const POPUP_PAUSE = 5 * 60 * 1000;

/** The announcement popup opens with the homepage, then rests for five minutes. An admin's preview always opens. */
function initPopup(popup) {
    const key = `popup-${popup.dataset.popup}`;
    const isDue = () => {
        try {
            const sinceShown = Date.now() - Number(localStorage.getItem(key));
            if (sinceShown >= 0 && sinceShown < POPUP_PAUSE) {
                return false;
            }
            localStorage.setItem(key, Date.now());

            return true;
        } catch {
            return true;
        }
    };

    popup.querySelector('[data-popup-close]').addEventListener('click', () => popup.close());
    popup.addEventListener('click', (event) => event.target === popup && popup.close());

    const open = () => {
        if ('popupAlways' in popup.dataset || isDue()) {
            popup.showModal();
            // The popup itself is focused, so no button looks selected before someone uses the keyboard.
            popup.focus({ preventScroll: true });
        }
    };
    const images = [...popup.querySelectorAll('img')];
    images.forEach((image) => (image.loading = 'eager'));
    // The pictures get a moment to load, so the opening animation doesn't play over an empty space.
    Promise.race([
        Promise.allSettled(images.map((image) => image.decode())),
        new Promise((resolve) => setTimeout(resolve, 1500)),
    ]).then(open);
}

document.querySelectorAll('[data-popup]').forEach(initPopup);
