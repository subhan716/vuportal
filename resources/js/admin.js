/** Sidebar drawer on small screens. */
function initSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const opener = document.querySelector('[data-sidebar-open]');
    if (!sidebar) {
        return;
    }

    // The menu has no visible scrollbar, so make sure the current page's link is in view.
    sidebar.querySelector('[aria-current="page"]')?.scrollIntoView({ block: 'nearest' });

    const setOpen = (open) => {
        sidebar.dataset.open = String(open);
        backdrop.hidden = !open;
        opener.setAttribute('aria-expanded', String(open));
        document.body.style.overflow = open ? 'hidden' : '';
        (open ? sidebar.querySelector('a, button') : opener).focus();
    };

    opener.addEventListener('click', () => setOpen(true));
    backdrop.addEventListener('click', () => setOpen(false));
    sidebar.querySelector('[data-sidebar-close]').addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar.dataset.open === 'true') {
            setOpen(false);
        }
    });
    window.matchMedia('(min-width: 64rem)').addEventListener('change', () => {
        if (sidebar.dataset.open === 'true') {
            setOpen(false);
        }
    });
}

/** Dark mode. The choice is kept in this browser, and the layout applies it before the page is painted. */
function initTheme() {
    const button = document.querySelector('[data-theme-toggle]');
    const root = document.documentElement;
    const apply = (theme) => {
        root.dataset.theme = theme;
        button?.setAttribute('aria-pressed', String(theme === 'dark'));
    };

    apply(root.dataset.theme === 'dark' ? 'dark' : 'light');
    button?.addEventListener('click', () => {
        apply(root.dataset.theme === 'dark' ? 'light' : 'dark');
        try {
            localStorage.setItem('admin-theme', root.dataset.theme);
        } catch {
            // Without storage, the choice lasts until the next page.
        }
    });
    // Other open tabs follow.
    window.addEventListener('storage', (event) => event.key === 'admin-theme' && apply(event.newValue === 'dark' ? 'dark' : 'light'));
}

/** Remembers which groups of the menu are folded. The layout applies it before the page is painted. */
function initNavGroups() {
    document.querySelectorAll('[data-nav-group] > summary').forEach((summary) => summary.addEventListener('click', () => {
        const group = summary.parentElement;
        try {
            const saved = JSON.parse(localStorage.getItem('admin-menu')) ?? {};
            // The click has not changed the group yet.
            localStorage.setItem('admin-menu', JSON.stringify({ ...saved, [group.dataset.navGroup]: !group.open }));
        } catch {
            // Without storage, the groups still fold on this page.
        }
    }));
}

/** Search box over any page, opened with its button or Ctrl+K. Arrow keys choose a result and Enter opens it. */
function initQuickSearch() {
    const dialog = document.querySelector('[data-quick-search]');
    if (!dialog) {
        return;
    }

    const input = dialog.querySelector('input');
    const results = dialog.querySelector('#quick-results');
    const hint = dialog.querySelector('[data-quick-hint]');
    const status = dialog.querySelector('[data-quick-status]');
    const hintText = hint.textContent;
    let timer = null;
    let request = null;
    let isLoading = false;
    let opensFirst = false;

    const options = () => Array.from(results.querySelectorAll('[role="option"]'));
    const select = (option) => {
        options().forEach((other) => other.setAttribute('aria-selected', String(other === option)));
        if (option) {
            input.setAttribute('aria-activedescendant', option.id);
            option.scrollIntoView({ block: 'nearest' });
        } else {
            input.removeAttribute('aria-activedescendant');
        }
    };
    const selected = () => results.querySelector('[aria-selected="true"]');
    const showHint = (text) => {
        results.replaceChildren();
        results.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        select(null);
        hint.textContent = text;
        hint.hidden = false;
        status.textContent = text === hintText ? '' : text;
    };

    const load = async () => {
        request = new AbortController();
        const { signal } = request;
        try {
            const response = await fetch(`${dialog.dataset.url}?${new URLSearchParams({ search: input.value.trim() })}`, { headers: { Accept: 'application/json' }, signal });
            if (response.status === 401 || response.redirected) {
                showHint('You have been signed out. Copy anything you have not saved, then sign in again.');
                return;
            }
            if (!response.ok) {
                throw new Error(String(response.status));
            }
            const html = await response.text();
            if (signal.aborted) {
                return;
            }
            results.innerHTML = html;
            results.hidden = false;
            results.scrollTop = 0;
            hint.hidden = true;
            const found = options();
            input.setAttribute('aria-expanded', String(found.length > 0));
            status.textContent = found.length === 0 ? 'Nothing found' : `${found.length} ${found.length === 1 ? 'result' : 'results'}`;
            select(found[0] ?? null);
            if (opensFirst) {
                found[0]?.click();
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                showHint('The search did not work. Please try again.');
            }
        } finally {
            if (!signal.aborted) {
                isLoading = false;
                opensFirst = false;
            }
        }
    };

    const open = () => {
        // Leave a question that is waiting for an answer alone.
        if (document.querySelector('dialog:modal')) {
            return;
        }
        dialog.showModal();
        input.select();
    };

    document.querySelector('[data-quick-open]').addEventListener('click', open);
    dialog.querySelector('[data-quick-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => event.target === dialog && dialog.close());
    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && !event.shiftKey && !event.altKey && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            dialog.open ? dialog.close() : open();
        }
    });

    input.addEventListener('input', () => {
        clearTimeout(timer);
        request?.abort();
        opensFirst = false;
        isLoading = input.value.trim().length >= 2;
        if (isLoading) {
            timer = setTimeout(load, 200);
        } else {
            showHint(hintText);
        }
    });
    input.addEventListener('keydown', (event) => {
        if (event.isComposing) {
            return;
        }
        if (event.key === 'Enter') {
            event.preventDefault();
            // Enter can come before the results of the last letters do.
            if (isLoading) {
                opensFirst = true;
            } else {
                selected()?.click();
            }
        }
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            const found = options();
            const step = event.key === 'ArrowDown' ? 1 : -1;
            select(found[(found.indexOf(selected()) + step + found.length) % found.length] ?? null);
        }
    });
    results.addEventListener('pointermove', (event) => {
        const option = event.target.closest('[role="option"]');
        if (option && option !== selected()) {
            select(option);
        }
    });
}

/** Buttons that choose how much time a chart shows. The browser remembers the last choice. */
function initRanges() {
    document.querySelectorAll('[data-ranges]').forEach((chart) => {
        const buttons = Array.from(chart.querySelectorAll('[data-range]'));
        const show = (range) => {
            buttons.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.range === range)));
            chart.querySelectorAll('[data-range-panel]').forEach((panel) => (panel.hidden = panel.dataset.rangePanel !== range));
        };

        try {
            const saved = localStorage.getItem('admin-inquiry-range');
            if (buttons.some((button) => button.dataset.range === saved)) {
                show(saved);
            }
        } catch {}
        buttons.forEach((button) => button.addEventListener('click', () => {
            show(button.dataset.range);
            try {
                localStorage.setItem('admin-inquiry-range', button.dataset.range);
            } catch {}
        }));
    });
}

/** Menus built on <details> close on Escape and on a click elsewhere. */
function initMenus() {
    const menus = Array.from(document.querySelectorAll('details[data-menu]'));

    document.addEventListener('click', (event) => {
        menus.filter((menu) => !menu.contains(event.target)).forEach((menu) => (menu.open = false));
    });
    menus.forEach((menu) => menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.open) {
            menu.open = false;
            menu.querySelector('summary').focus();
        }
    }));
}

/** The same red message the server shows, for problems only the browser knows about. */
function showError(message) {
    const main = document.getElementById('main');
    main.querySelector('[data-browser-alert]')?.remove();
    const alert = document.createElement('p');
    alert.dataset.browserAlert = '';
    alert.setAttribute('role', 'alert');
    alert.className = 'panel sticky top-16 z-20 mb-5 border-red-300 bg-red-50 px-4 py-3 font-medium text-red-800';
    alert.textContent = message;
    main.prepend(alert);
    alert.scrollIntoView({ block: 'nearest' });
}

/** Forms with an inline confirm() or data-confirm ask in the shared dialog; every other form submits once. */
function initForms() {
    const dialog = document.querySelector('[data-confirm-dialog]');
    // Skips Recently deleted. It has to be ticked again every time.
    const permanent = dialog?.querySelector('[data-confirm-permanent] input');
    let pending = null;

    // Without internet the browser would replace the page, and what was typed would be gone.
    const isOffline = () => {
        if (!navigator.onLine) {
            showError('You are offline, so nothing was saved. Your changes are still on this page. Try again when the internet is back.');
        }
        return !navigator.onLine;
    };

    const submitOnce = (form) => {
        const button = form.querySelector('button[type="submit"]:not([form])');
        if (button) {
            button.disabled = true;
        }
    };

    document.querySelectorAll('form').forEach((form) => {
        if (form.method === 'get' || form.method === 'dialog' || form.matches('[data-gallery-upload]')) {
            return;
        }

        const inline = (form.getAttribute('onsubmit') ?? '').match(/confirm\((['"])(.+?)\1\)/);
        form.removeAttribute('onsubmit');

        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirm ?? inline?.[2];
            if (isOffline()) {
                event.preventDefault();
                event.stopImmediatePropagation();
                return;
            }
            if (!message) {
                submitOnce(form);
                return;
            }
            event.preventDefault();
            pending = form;
            dialog.querySelector('#confirm-title').textContent = form.dataset.confirmTitle ?? 'Delete permanently?';
            dialog.querySelector('[data-confirm-message]').textContent = message;
            const action = dialog.querySelector('[data-confirm-action]');
            action.textContent = form.dataset.confirmAction ?? 'Delete';
            action.classList.toggle('admin-btn-danger', form.dataset.confirmSafe === undefined);
            action.classList.toggle('admin-btn-primary', form.dataset.confirmSafe !== undefined);
            permanent.checked = false;
            permanent.parentElement.hidden = form.dataset.trash === undefined;
            dialog.returnValue = '';
            dialog.showModal();
        });
    });

    permanent?.addEventListener('change', () => {
        dialog.querySelector('[data-confirm-action]').textContent = permanent.checked ? 'Delete permanently' : 'Delete';
        dialog.querySelector('[data-confirm-message]').textContent = permanent.checked ? 'It is removed now, with any photos, and cannot be restored.' : pending.dataset.confirm;
    });

    dialog?.addEventListener('close', () => {
        if (dialog.returnValue === 'confirm' && pending && !isOffline()) {
            if (pending.dataset.trash !== undefined && permanent.checked) {
                const field = document.createElement('input');
                Object.assign(field, { type: 'hidden', name: 'permanently', value: '1' });
                pending.append(field);
            }
            submitOnce(pending);
            pending.submit();
        }
        pending = null;
    });

    // A page restored by the Back button keeps its disabled buttons otherwise.
    window.addEventListener('pageshow', (event) => event.persisted && window.location.reload());
}

/** Show or hide a password field; it is always hidden again before the form is sent. */
function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        const setVisible = (visible) => {
            input.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Hide' : 'Show';
            button.setAttribute('aria-pressed', String(visible));
        };

        button.addEventListener('click', () => setVisible(input.type === 'password'));
        input.form.addEventListener('submit', () => setVisible(false));
    });
}

/** Preview chosen photos before they are saved, and refuse files the server would reject. */
function initPhotoFields() {
    document.querySelectorAll('[data-photo]').forEach((field) => {
        const input = field.querySelector('[data-photo-input]');
        const previews = field.querySelectorAll('[data-photo-preview]');
        const hint = field.querySelector('[data-photo-hint]');
        const original = field.querySelector('[data-photo-original]');
        const limit = Number(field.dataset.photoLimit);
        const savedPhoto = previews[0].getAttribute('src');

        const show = (source) => previews.forEach((preview) => {
            preview.src = source;
            preview.hidden = !source;
        });
        const say = (message, isError = false) => {
            hint.textContent = message;
            hint.classList.toggle('text-red-700', isError);
            hint.classList.toggle('text-muted', !isError);
        };

        input.addEventListener('change', () => {
            const [file] = input.files;
            if (!file) {
                show(savedPhoto);
                return;
            }
            if (!input.accept.split(',').includes(file.type) || file.size > limit * 1024 * 1024) {
                input.value = '';
                show(savedPhoto);
                say(`Choose a JPG, PNG or WebP photo up to ${limit} MB.`, true);
                return;
            }
            if (original) {
                original.checked = false;
            }
            show(URL.createObjectURL(file));
            say('Save to keep this photo.');
        });

        const removes = original?.hasAttribute('data-photo-removes');
        const slider = removes ? field.querySelector('[data-photo-position]') : null;
        const savedPosition = slider?.value;

        original?.addEventListener('change', () => {
            input.value = '';
            show(original.checked ? original.dataset.photoOriginal : savedPhoto);
            say(original.checked ? (removes ? 'Save to remove this photo and show the generic picture.' : 'Save to go back to the original photo.') : '');
            if (slider) {
                slider.value = original.checked ? '50' : savedPosition;
                slider.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
    });
}

/** Name the chosen PDF, and refuse files the server would reject. */
function initFileFields() {
    document.querySelectorAll('[data-file]').forEach((field) => {
        const input = field.querySelector('[data-file-input]');
        const hint = field.querySelector('[data-file-hint]');
        const limit = Number(field.dataset.fileLimit);

        input.addEventListener('change', () => {
            const [file] = input.files;
            const isWrong = file && (file.type !== input.accept || file.size > limit * 1024 * 1024);
            if (isWrong) {
                input.value = '';
            }
            hint.textContent = file && !isWrong ? `${file.name}. Save to use this PDF.` : `${isWrong ? 'Choose a PDF' : 'PDF,'} up to ${limit} MB.`;
            hint.classList.toggle('text-red-700', Boolean(isWrong));
            hint.classList.toggle('text-muted', !isWrong);
        });
    });
}

/** Show live which part of a cropped photo stays in view. */
function initPhotoPositions() {
    document.querySelectorAll('[data-photo-position]').forEach((slider) => {
        const previews = document.querySelectorAll(`[data-photo-preview="${slider.name}"]`);
        slider.addEventListener('input', () => previews.forEach((preview) => {
            preview.style.objectPosition = `${slider.value}% ${preview.style.objectPosition.split(' ')[1] ?? '50%'}`;
        }));
    });
}

/** A page section is locked until Edit is used. Cancel brings back what is saved. */
function initEditableSection() {
    const form = document.querySelector('form[data-editable]');
    if (!form) {
        return;
    }

    const editButton = document.querySelector('[data-edit]');
    // A section that failed to save comes back open, with what was typed.
    let isChanged = !form.querySelector('fieldset').disabled;

    editButton.addEventListener('click', () => {
        form.querySelector('fieldset').disabled = false;
        form.querySelector('[data-edit-actions]').hidden = false;
        editButton.hidden = true;
        document.querySelector('[data-saved]')?.remove();
        form.querySelector('.admin-input, [data-photo-input]').focus();
    });
    form.addEventListener('input', () => (isChanged = true));
    form.addEventListener('submit', () => (isChanged = false));
    form.querySelector('[data-edit-cancel]').addEventListener('click', () => {
        isChanged = false;
        window.location.reload();
    });
    window.addEventListener('beforeunload', (event) => isChanged && event.preventDefault());
}

/** Shrink a large photo in the browser, so uploads stay quick and within the server's limit. */
async function shrinkPhoto(file) {
    const maxSide = 2000;
    const image = await createImageBitmap(file);
    const scale = Math.min(1, maxSide / Math.max(image.width, image.height));
    if (scale === 1 && file.size <= 1.5 * 1024 * 1024) {
        return file;
    }

    const canvas = document.createElement('canvas');
    canvas.width = Math.round(image.width * scale);
    canvas.height = Math.round(image.height * scale);
    const context = canvas.getContext('2d');
    context.fillStyle = '#fff';
    context.fillRect(0, 0, canvas.width, canvas.height);
    context.drawImage(image, 0, 0, canvas.width, canvas.height);

    return new Promise((resolve) => canvas.toBlob((blob) => resolve(new File([blob], 'photo.jpg', { type: 'image/jpeg' })), 'image/jpeg', 0.85));
}

/**
 * The page being edited, with what is typed now. The server puts the text in the real page, and photos that are not
 * uploaded yet are swapped in here. The box in use is outlined on the page.
 */
function initPagePreview() {
    const pane = document.querySelector('[data-page-preview]');
    const form = document.querySelector('form[data-editable]');
    if (!pane || !form) {
        return;
    }

    const editor = document.querySelector('[data-page-editor]');
    const toggle = form.querySelector('[data-preview-toggle]');
    const stage = pane.querySelector('[data-preview-stage]');
    const state = pane.querySelector('[data-preview-state]');
    const note = pane.querySelector('[data-preview-note]');
    const google = pane.querySelector('[data-preview-google]');
    const widths = pane.querySelectorAll('[data-preview-width]');
    const pages = JSON.parse(pane.dataset.pages);
    const isWide = window.matchMedia('(min-width: 80rem)');
    const photos = Array.from(form.querySelectorAll('[data-photo]'), (field) => ({ field, image: field.querySelector('[data-photo-preview]'), saved: field.querySelector('[data-photo-preview]').src }));
    let width = isWide.matches ? 1280 : 390;
    let frame = null;
    let shown = null;
    let current = null;
    let timer = null;
    let request = null;
    let ignored = [];

    const squish = (text) => text.replace(/\s+/g, ' ').trim().toLowerCase();
    const addressFor = (field) => pages[Object.keys(pages).filter((start) => (field?.name ?? '').startsWith(start)).sort((a, b) => b.length - a.length)[0]];
    const isOpen = () => pane.open;

    const fit = () => {
        widths.forEach((button) => button.setAttribute('aria-pressed', String(Number(button.dataset.previewWidth) === width)));
        const scale = Math.min(1, stage.clientWidth / width);
        stage.querySelectorAll('iframe').forEach((element) => Object.assign(element.style, {
            width: `${width}px`,
            height: `${stage.clientHeight / scale}px`,
            transform: `scale(${scale})`,
            left: `${(stage.clientWidth - width * scale) / 2}px`,
        }));
    };

    /** The words of a box to look for on the page: of a list, the line with the cursor. */
    const wordsOf = (field) => {
        const value = field.value.trim() ? field.value : field.placeholder;
        const before = field.tagName === 'TEXTAREA' && field.value.trim() ? field.value.slice(0, field.selectionStart).split('\n').length - 1 : 0;
        const lines = value.split('\n');
        const line = lines[before]?.trim() ? lines[before] : lines.find((other) => other.trim()) ?? '';
        const parts = line.split('|')[0].replace(/[*_#>`]/g, '').split(/:[a-z_]+/);
        return squish(parts.sort((a, b) => b.length - a.length)[0]).slice(0, 80).trim();
    };

    const isVisible = (element) => element.getClientRects().length > 0 && element.ownerDocument.defaultView.getComputedStyle(element).visibility === 'visible';

    /** The smallest visible elements with these words. */
    const holders = (element, words) => {
        if (['SCRIPT', 'STYLE', 'NOSCRIPT', 'TEMPLATE'].includes(element.tagName) || !squish(element.textContent).includes(words)) {
            return [];
        }
        const inside = Array.from(element.children).flatMap((child) => holders(child, words));
        return inside.length > 0 ? inside : isVisible(element) ? [element] : [];
    };

    const find = (page, field) => {
        const photo = photos.findIndex((other) => other.field.contains(field));
        const images = Array.from(page.images).filter(isVisible);
        if (photo >= 0) {
            return images.find((image) => image.dataset.previewPhoto === String(photo));
        }
        if (field.name.endsWith('_alt')) {
            return images.find((image) => squish(image.alt) === squish(field.value || field.placeholder));
        }
        const words = wordsOf(field);
        if (words.length < 2) {
            return undefined;
        }
        const found = holders(page.body, words);
        const isExact = (element) => squish(element.textContent) === words;
        const main = page.getElementById('main');
        // The same words can be in the menu too, so the page itself comes first.
        return found.sort((a, b) => isExact(b) - isExact(a) || main?.contains(b) - main?.contains(a))[0];
    };

    /** Outline the box in use on the page, and bring it into view. */
    const point = (behavior) => {
        const page = frame?.contentDocument;
        if (!page?.body || !current) {
            return;
        }
        page.querySelectorAll('[data-preview-target]').forEach((element) => element.removeAttribute('data-preview-target'));

        const isForGoogle = current.name.includes('seo_');
        google.hidden = !isForGoogle;
        let message = ignored.length > 0 ? `Not filled in correctly yet, so the saved one is shown: ${ignored.join(', ')}.` : '';
        if (isForGoogle) {
            google.querySelector('[data-google-title]').textContent = page.title;
            google.querySelector('[data-google-text]').textContent = page.querySelector('meta[name="description"]')?.content ?? '';
        } else {
            const target = find(page, current);
            if (target) {
                target.setAttribute('data-preview-target', '');
                const { top, bottom } = target.getBoundingClientRect();
                if (top < 110 || bottom > frame.contentWindow.innerHeight - 20) {
                    target.scrollIntoView({ block: bottom - top > frame.contentWindow.innerHeight * 0.7 ? 'start' : 'center', behavior });
                }
            } else {
                message ||= 'This box is not visible on this page right now. It may be in a menu, or only show in some cases.';
            }
        }
        note.textContent = message;
        note.hidden = !message;
        fit();
    };

    const prepare = (page) => {
        // Without this class nothing waits to be scrolled to before it appears.
        page.documentElement.classList.remove('ready');
        const style = page.createElement('style');
        style.textContent = '*, *::before, *::after { animation-duration: 0s !important; animation-delay: 0s !important; } [data-preview-target] { outline: 3px solid #f0a500 !important; outline-offset: 4px !important; }';
        page.head.append(style);
        photos.forEach(({ field, image, saved }, index) => {
            const { name } = field.querySelector('[data-photo-input]');
            const description = form.elements[`${name}_alt`];
            const same = Array.from(page.images).filter((other) => [saved, image.src].includes(other.src));
            // A slide or another section can use the same photo, with a description of its own.
            const described = description ? same.filter((other) => squish(other.alt) === squish(description.value || description.placeholder)) : [];
            (described.length > 0 ? described : same).forEach((other) => {
                other.dataset.previewPhoto = index;
                if (image.src.startsWith('blob:')) {
                    other.removeAttribute('srcset');
                    other.src = image.src;
                }
            });
        });
        // It is only for looking: links and forms do nothing.
        page.addEventListener('click', (event) => event.target.closest?.('a[href], button[type="submit"]') && event.preventDefault(), true);
        page.addEventListener('submit', (event) => event.preventDefault(), true);
    };

    const fail = (message) => {
        state.textContent = '';
        note.textContent = message;
        note.hidden = false;
        fit();
    };

    const load = (address, signal) => {
        const next = document.createElement('iframe');
        next.title = 'Preview of the page';
        next.style.visibility = 'hidden';
        next.src = address;
        next.addEventListener('load', () => {
            if (signal.aborted) {
                next.remove();
                return;
            }
            const page = next.contentDocument;
            if (!page?.getElementById('main')) {
                next.remove();
                fail('The preview did not load. What you typed is still here.');
                return;
            }
            prepare(page);
            if (frame && shown === address) {
                next.contentWindow.scrollTo({ top: frame.contentWindow.scrollY, behavior: 'instant' });
            }
            stage.querySelectorAll('iframe').forEach((other) => other !== next && other.remove());
            frame = next;
            shown = address;
            next.style.visibility = '';
            state.textContent = '';
            point('instant');
        }, { once: true });
        stage.append(next);
        fit();
    };

    const refresh = async () => {
        clearTimeout(timer);
        request?.abort();
        if (!isOpen()) {
            return;
        }
        request = new AbortController();
        const { signal } = request;
        const data = new FormData(form);
        ['_method', '_token', ...Array.from(form.querySelectorAll('input[type="file"]'), (input) => input.name)].forEach((name) => data.delete(name));
        state.textContent = 'Updating…';
        try {
            const response = await fetch(pane.dataset.url, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': pane.dataset.token }, body: data, signal });
            if (response.status === 401 || response.status === 419 || response.redirected) {
                fail('You have been signed out. Copy anything you have not saved, then sign in again.');
                return;
            }
            if (!response.ok) {
                throw new Error(String(response.status));
            }
            ({ ignored } = await response.json());
            load(addressFor(current), signal);
        } catch (error) {
            if (error.name !== 'AbortError') {
                fail('The preview did not load. What you typed is still here.');
            }
        }
    };

    const remember = (value) => {
        try {
            localStorage.setItem('admin-page-preview', value);
        } catch {}
    };
    const isWanted = () => {
        try {
            return localStorage.getItem('admin-page-preview') !== 'off';
        } catch {
            return true;
        }
    };

    const open = () => {
        if (isWide.matches) {
            // Unlike show(), this leaves the cursor in the box being typed in.
            pane.setAttribute('open', '');
            editor.dataset.previewing = 'true';
        } else {
            pane.showModal();
        }
        toggle.setAttribute('aria-pressed', 'true');
        current ??= form.querySelector('.admin-input');
        refresh();
    };
    const close = () => {
        if (pane.matches(':modal')) {
            pane.close();
        }
        pane.removeAttribute('open');
        delete editor.dataset.previewing;
        toggle.setAttribute('aria-pressed', 'false');
    };
    const start = () => {
        if (isWide.matches && isWanted()) {
            open();
        }
    };

    document.querySelector('[data-edit]').addEventListener('click', start);
    toggle.addEventListener('click', () => {
        if (isWide.matches) {
            remember(isOpen() ? 'off' : 'on');
        }
        isOpen() ? close() : open();
    });
    pane.querySelector('[data-preview-close]').addEventListener('click', () => {
        if (isWide.matches) {
            remember('off');
        }
        close();
        toggle.focus();
    });
    pane.addEventListener('close', close);
    isWide.addEventListener('change', () => isOpen() && close());
    widths.forEach((button) => button.addEventListener('click', () => {
        width = Number(button.dataset.previewWidth);
        fit();
        point('instant');
    }));
    new ResizeObserver(fit).observe(stage);

    form.addEventListener('focusin', ({ target }) => {
        if (!target.name || target === current) {
            return;
        }
        current = target;
        if (isOpen()) {
            addressFor(current) === shown ? point('smooth') : refresh();
        }
    });
    form.addEventListener('input', ({ target }) => {
        current = target.name ? target : current;
        clearTimeout(timer);
        timer = setTimeout(refresh, 600);
    });

    // A section that failed to save comes back open.
    if (!form.querySelector('fieldset').disabled) {
        start();
    }
}

/** Chosen gallery photos are previewed first. Save sends them one at a time, so any number can be added at once. */
function initGalleryUpload() {
    const form = document.querySelector('[data-gallery-upload]');
    if (!form) {
        return;
    }

    const input = form.querySelector('input[type="file"]');
    const status = form.querySelector('[data-upload-status]');
    const actions = form.querySelector('[data-upload-actions]');
    const previews = form.querySelector('[data-upload-previews]');
    const saveButton = form.querySelector('[type="submit"]');
    const cancelButton = form.querySelector('[data-upload-cancel]');
    const count = (total) => `${total} ${total === 1 ? 'photo' : 'photos'}`;
    let chosen = [];
    let savedCount = 0;

    const say = (message, isError = false) => {
        status.textContent = message;
        status.classList.toggle('text-red-700', isError);
        status.classList.toggle('text-muted', !isError);
    };
    const refresh = () => {
        actions.hidden = chosen.length === 0;
        saveButton.textContent = `Save ${count(chosen.length)}`;
    };
    const remove = (item) => {
        URL.revokeObjectURL(item.url);
        item.element.remove();
        chosen = chosen.filter((other) => other !== item);
        refresh();
    };
    const add = (file) => {
        const item = { file, url: URL.createObjectURL(file), element: document.createElement('li') };
        const image = document.createElement('img');
        image.src = item.url;
        image.alt = file.name;
        image.className = 'aspect-[4/3] w-full rounded-xl bg-canvas object-cover';
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = 'Remove';
        button.setAttribute('aria-label', `Remove ${file.name}`);
        button.className = 'mt-1 min-h-10 font-medium text-red-700 hover:underline';
        button.addEventListener('click', () => {
            remove(item);
            say(chosen.length ? `${count(chosen.length)} not saved yet.` : 'No photos chosen.');
            (chosen.length ? saveButton : input).focus();
        });
        item.element.append(image, button);
        previews.append(item.element);
        chosen.push(item);
    };

    const choose = (files) => {
        const accepted = files.filter((file) => input.accept.split(',').includes(file.type));
        const refused = files.filter((file) => !accepted.includes(file)).map((file) => file.name);
        accepted.forEach(add);
        refresh();
        const waiting = chosen.length ? `${count(chosen.length)} not saved yet.` : '';
        say(refused.length ? `Only JPG, PNG or WebP photos can be added, so these were left out: ${refused.join(', ')}. ${waiting}` : waiting, refused.length > 0);
    };

    input.addEventListener('change', () => {
        const files = Array.from(input.files);
        input.value = '';
        choose(files);
    });

    const dropZone = form.querySelector('[data-drop-zone]');
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach((type) => dropZone.addEventListener(type, (event) => {
        event.preventDefault();
        dropZone.toggleAttribute('data-dropping', ['dragenter', 'dragover'].includes(type) && !input.disabled);
        if (type === 'drop' && !input.disabled && event.dataTransfer.files.length) {
            choose(Array.from(event.dataTransfer.files));
        }
    }));

    cancelButton.addEventListener('click', () => {
        if (savedCount > 0) {
            chosen = [];
            window.location.reload();
            return;
        }
        [...chosen].forEach(remove);
        say('No photos were added.');
        input.focus();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const items = [...chosen];
        let sent = 0;
        let reason = '';
        const controls = [input, saveButton, cancelButton, ...previews.querySelectorAll('button')];
        controls.forEach((control) => (control.disabled = true));

        for (const [index, item] of items.entries()) {
            document.dispatchEvent(new Event('admin:active'));
            say(`Saving ${index + 1} of ${items.length}. Keep this page open.`);
            try {
                const body = new FormData();
                body.append('photo', await shrinkPhoto(item.file));
                if (index === items.length - 1) {
                    body.append('batch', sent + 1);
                }
                const response = await fetch(form.action, { method: 'POST', body, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value } });
                if (!response.ok) {
                    reason = { 401: 'You have been signed out. Sign in again in another tab first.', 413: 'The photos are too large.', 419: 'The page was open too long. Reload it, then choose the photos again.', 422: (await response.json().catch(() => ({}))).message }[response.status] ?? 'Something went wrong on the website.';
                    continue;
                }
                sent += 1;
                remove(item);
            } catch {
                // The photo stays in the list, so it can be tried again.
                reason = 'Check your internet connection.';
            }
        }

        savedCount += sent;
        if (chosen.length === 0) {
            window.location.reload();
            return;
        }
        controls.forEach((control) => (control.disabled = false));
        say(`${count(chosen.length)} could not be saved${sent ? `, but ${sent} ${sent === 1 ? 'was' : 'were'}` : ''}. ${reason} Try again, or remove the ones below.`, true);
    });

    window.addEventListener('beforeunload', (event) => chosen.length > 0 && event.preventDefault());
}

/** "Make cover" and the position control only change the preview. Nothing is stored until Save cover. */
function initCoverForm() {
    const form = document.querySelector('[data-cover-form]');
    if (!form) {
        return;
    }

    const preview = form.querySelector('[data-photo-preview]');
    const position = form.querySelector('[data-photo-position]');
    let isChanged = false;

    const markChanged = () => {
        isChanged = true;
        form.querySelector('[data-cover-actions]').hidden = false;
        form.querySelector('[data-cover-status]').textContent = 'This is a preview. Save the cover to use it on the website.';
    };

    position.addEventListener('input', markChanged);
    document.querySelectorAll('[data-make-cover]').forEach((button) => button.addEventListener('click', () => {
        const photo = form.querySelector('[name="photo"]');
        photo.disabled = false;
        photo.value = button.dataset.makeCover;
        preview.removeAttribute('srcset');
        preview.src = button.dataset.photoUrl;
        position.value = 50;
        preview.style.objectPosition = '50% 50%';
        markChanged();
        form.scrollIntoView({ block: 'start' });
        form.querySelector('[type="submit"]').focus({ preventScroll: true });
    }));
    form.querySelector('[data-cover-cancel]').addEventListener('click', () => {
        isChanged = false;
        window.location.reload();
    });
    form.addEventListener('submit', () => (isChanged = false));
    window.addEventListener('beforeunload', (event) => isChanged && event.preventDefault());
}

/** Ask before leaving a form with changes that were not saved. */
function initUnsavedWarnings() {
    document.querySelectorAll('form[data-warn-unsaved]').forEach((form) => {
        const status = form.querySelector('[data-unsaved]');
        let isChanged = false;
        form.addEventListener('input', () => {
            isChanged = true;
            if (status) {
                status.textContent = 'Changes not saved yet';
            }
        });
        form.addEventListener('submit', () => (isChanged = false));
        window.addEventListener('beforeunload', (event) => isChanged && event.preventDefault());
    });
}

/** Repeat what is typed in the preview beside the form. */
function initLivePreview() {
    document.querySelectorAll('form[data-live-preview]').forEach((form) => {
        form.addEventListener('input', ({ target }) => {
            document.querySelectorAll(`[data-preview-text="${target.name}"]`).forEach((text) => {
                const value = target.value.trim();
                text.textContent = value || (text.dataset.previewEmpty ?? '');
                if (text.dataset.previewEmpty === undefined) {
                    text.parentElement.hidden = !value;
                }
            });
            document.querySelectorAll(`[data-preview-date="${target.name}"]`).forEach((leaf) => {
                const date = target.valueAsDate;
                const show = (part, options, empty) => (leaf.querySelector(`[data-leaf="${part}"]`).textContent = date ? date.toLocaleDateString('en', { ...options, timeZone: 'UTC' }) : empty);
                show('month', { month: 'short' }, 'Month');
                show('day', { day: 'numeric' }, '?');
                show('year', { year: 'numeric' }, 'Year');
            });
            if (['type', 'kind'].includes(target.name)) {
                form.querySelectorAll('[data-preview-for]').forEach((preview) => (preview.hidden = preview.dataset.previewFor !== target.value));
            }
        });
    });
}

/** Tick boxes on the rows of a list, to show, hide, delete or restore several at once. */
function initSelection() {
    const start = document.querySelector('[data-select-start]');
    const form = document.querySelector('[data-select-form]');
    if (!start || !form) {
        return;
    }

    const group = form.closest('[data-order-group]');
    const rows = Array.from(group.querySelectorAll('.list-row'));
    const boxes = rows.map((row) => row.querySelector('.row-select input'));
    const all = form.querySelector('[data-select-all]');
    const orderForm = group.querySelector('[data-order-form]');
    const isSelecting = () => group.dataset.selecting !== undefined;

    const update = () => {
        const count = boxes.filter((box) => box.checked).length;
        form.querySelector('[data-select-count]').textContent = count ? `${count} selected` : 'Click the items you want';
        form.querySelectorAll('[data-select-action]').forEach((button) => (button.disabled = count === 0));
        all.textContent = count === boxes.length ? 'Select none' : 'Select all on this page';
    };
    const setSelecting = (isOn) => {
        group.toggleAttribute('data-selecting', isOn);
        start.setAttribute('aria-pressed', String(isOn));
        form.hidden = !isOn;
        boxes.forEach((box) => (box.checked = false));
        // A click anywhere on a row selects it, so its links and buttons rest.
        rows.forEach((row) => row.querySelectorAll('.row-main, .row-status, .row-actions').forEach((part) => (part.inert = isOn)));
        update();
    };

    start.addEventListener('click', () => {
        if (orderForm && !orderForm.hidden) {
            orderForm.querySelector('[data-order-status]').textContent = 'Save or cancel the new order first.';
            return;
        }
        setSelecting(!isSelecting());
    });
    form.querySelector('[data-select-cancel]').addEventListener('click', () => {
        setSelecting(false);
        start.focus();
    });
    all.addEventListener('click', () => {
        const isChecked = boxes.some((box) => !box.checked);
        boxes.forEach((box) => (box.checked = isChecked));
        update();
    });
    rows.forEach((row, index) => row.addEventListener('click', (event) => {
        if (isSelecting() && !event.target.closest('.row-select')) {
            boxes[index].checked = !boxes[index].checked;
            update();
        }
    }));
    boxes.forEach((box) => box.addEventListener('change', update));

    form.querySelectorAll('[data-select-action]').forEach((button) => button.addEventListener('click', () => {
        const { selectAction: action } = button.dataset;
        const chosen = rows.filter((row, index) => boxes[index].checked).map((row) => row.dataset.label);
        const names = chosen.slice(0, 5).map((name) => `“${name}”`).join(', ') + (chosen.length > 5 ? ` and ${chosen.length - 5} more` : '');
        const [verb, result] = {
            show: ['Show', 'Visitors will be able to see them on the website.'],
            hide: ['Hide', 'Visitors will no longer see them. Nothing is deleted.'],
            delete: ['Delete', 'They move to Recently deleted, where you can restore them for 30 days.'],
            restore: ['Restore', 'They go back to their lists. What was on the website stays hidden until you show it.'],
            in_progress: ['Mark as in progress', 'You can change the status again at any time.'],
            resolved: ['Mark as resolved', 'You can change the status again at any time.'],
            purge: ['Delete permanently', 'They are removed now, with any photos, and cannot be restored.'],
        }[action];
        form.elements.action.value = action;
        // "Mark as resolved" asks "Mark these 3 items as resolved?"
        const [first, ...rest] = verb.split(' ');
        form.dataset.confirmTitle = `${[first, chosen.length === 1 ? 'this item' : `these ${chosen.length} items`, ...rest].join(' ')}?`;
        form.dataset.confirm = `${names}. ${result}`;
        form.dataset.confirmAction = verb;
        form.toggleAttribute('data-confirm-safe', !['delete', 'purge'].includes(action));
        form.toggleAttribute('data-trash', action === 'delete');
        form.requestSubmit();
    }));
}

/** A list of photos is shown as cards or as a table. The choice is remembered, and is the same for every such list. */
function initListViews() {
    const buttons = Array.from(document.querySelectorAll('[data-view-button]'));
    const show = (view) => {
        buttons.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.viewButton === view)));
        document.querySelectorAll('[data-view]').forEach((list) => (list.dataset.view = view));
    };

    try {
        if (buttons.length && localStorage.getItem('admin-list-view') === 'table') {
            show('table');
        }
    } catch {}
    buttons.forEach((button) => button.addEventListener('click', () => {
        show(button.dataset.viewButton);
        try {
            localStorage.setItem('admin-list-view', button.dataset.viewButton);
        } catch {}
    }));
}

/** Rows are reordered by dragging the handle, or with the arrow keys on it. Nothing is stored until Save order. */
function initSortableList(list) {
    const form = list.closest('[data-order-group]').querySelector('[data-order-form]');
    const status = form.querySelector('[data-order-status]');
    const first = Number(list.dataset.first);
    const savedOrder = Array.from(list.children);
    let dragged = null;
    let pointerX = 0;
    let pointerY = 0;
    let isChanged = false;

    const refresh = (row) => {
        const rows = Array.from(list.children);
        rows.forEach((item, index) => (item.querySelector('[data-place]').textContent = first + index));
        isChanged = rows.some((item, index) => item !== savedOrder[index]);
        form.hidden = !isChanged;
        status.textContent = isChanged ? `“${row.dataset.label}” is now number ${first + rows.indexOf(row)}. The new order is not saved yet.` : '';
    };

    const follow = () => {
        // Cards are beside each other, so the card under the pointer gives up its place.
        const areCards = list.closest('[data-view="cards"]') !== null;
        const target = Array.from(list.children).find((row) => {
            const box = row.getBoundingClientRect();
            return row !== dragged && pointerY >= box.top && pointerY <= box.bottom && (!areCards || (pointerX >= box.left && pointerX <= box.right));
        });
        if (target) {
            const box = target.getBoundingClientRect();
            const isAbove = dragged.compareDocumentPosition(target) & Node.DOCUMENT_POSITION_PRECEDING;
            if (isAbove && (areCards || pointerY < box.top + box.height / 2)) {
                target.before(dragged);
            } else if (!isAbove && (areCards || pointerY > box.top + box.height / 2)) {
                target.after(dragged);
            }
        }
    };

    // Keep scrolling while a row is held near the top or bottom of the screen.
    const scrollAtEdges = () => {
        if (!dragged) {
            return;
        }
        const step = pointerY < 110 ? -8 : pointerY > window.innerHeight - 60 ? 8 : 0;
        if (step) {
            window.scrollBy(0, step);
            follow();
        }
        requestAnimationFrame(scrollAtEdges);
    };

    const drop = () => {
        if (!dragged) {
            return;
        }
        const row = dragged;
        dragged = null;
        delete row.dataset.dragging;
        document.body.style.userSelect = '';
        refresh(row);
    };

    list.addEventListener('pointerdown', (event) => {
        const handle = event.target.closest('[data-drag]');
        if (!handle || event.button !== 0) {
            return;
        }
        dragged = handle.closest('li');
        dragged.dataset.dragging = '';
        pointerX = event.clientX;
        pointerY = event.clientY;
        document.body.style.userSelect = 'none';
        requestAnimationFrame(scrollAtEdges);
    });
    window.addEventListener('pointermove', (event) => {
        if (dragged) {
            pointerX = event.clientX;
            pointerY = event.clientY;
            follow();
        }
    });
    window.addEventListener('pointerup', drop);
    window.addEventListener('pointercancel', drop);

    list.addEventListener('keydown', (event) => {
        const handle = event.target.closest('[data-drag]');
        if (!handle || !['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].includes(event.key)) {
            return;
        }
        event.preventDefault();
        const row = handle.closest('li');
        if (['ArrowUp', 'ArrowLeft'].includes(event.key)) {
            row.previousElementSibling?.before(row);
        } else {
            row.nextElementSibling?.after(row);
        }
        handle.focus();
        refresh(row);
    });

    form.querySelector('[data-order-cancel]').addEventListener('click', () => {
        list.append(...savedOrder);
        refresh(savedOrder[0]);
    });
    form.addEventListener('submit', () => {
        isChanged = false;
        Array.from(list.children).forEach((row) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = row.dataset.id;
            form.append(input);
        });
    });
    window.addEventListener('beforeunload', (event) => isChanged && event.preventDefault());
}

/** Settings that only matter for a graduate with a full story appear once there is one. */
function initStoryForm() {
    const form = document.querySelector('[data-story-form]');
    if (!form) {
        return;
    }

    const story = form.querySelector('[name="content"]');
    const refresh = () => {
        const hasStory = story.value.trim() !== '';
        form.querySelectorAll('[data-with-story]').forEach((part) => (part.hidden = !hasStory));
        form.querySelectorAll('[data-without-story]').forEach((part) => (part.hidden = hasStory));
    };

    story.addEventListener('input', refresh);
    form.addEventListener('submit', () => {
        if (story.value.trim() === '') {
            form.querySelector('[name="is_featured"]').checked = false;
        }
    });
    refresh();
}

/** Choosing a filter applies it straight away. */
function initListFilters() {
    document.querySelectorAll('[data-filter-form] select').forEach((select) => {
        select.addEventListener('change', () => {
            if (select.name === 'period' && select.value && select.form.elements.date) {
                select.form.elements.date.value = '';
            }
            select.form.requestSubmit();
        });
    });
    document.querySelectorAll('[data-filter-form] input[type="date"]').forEach((input) => {
        let isTyping = false;
        const apply = () => {
            if (input.value === input.defaultValue || !input.checkValidity()) {
                return;
            }
            // One day and a longer period would often have nothing in common.
            if (input.value && input.form.elements.period) {
                input.form.elements.period.value = '';
            }
            input.form.requestSubmit();
        };
        // A typed date is complete only after leaving the box, but one picked from the calendar is ready.
        input.addEventListener('keydown', () => (isTyping = true));
        input.addEventListener('pointerdown', () => (isTyping = false));
        input.addEventListener('change', () => isTyping || apply());
        input.addEventListener('blur', apply);
    });
}

/** Every minute, look for new inquiries. Pauses while the tab is hidden or unused, so it never keeps an unattended session alive. */
function initInquiryCheck() {
    const badge = document.querySelector('[data-inquiry-badge]');
    if (!badge) {
        return;
    }

    const notice = document.querySelector('[data-inquiry-notice]');
    const idleLimit = 30 * 60 * 1000;
    let lastUsed = Date.now();
    let timer = null;

    const check = async () => {
        if (document.hidden || Date.now() - lastUsed > idleLimit) {
            return;
        }

        try {
            const response = await fetch(badge.dataset.checkUrl, { headers: { Accept: 'application/json' } });
            if (response.status === 401 || response.redirected) {
                clearInterval(timer);
                showError('You have been signed out. Copy anything you have not saved, then sign in again.');
                return;
            }
            if (!response.ok) {
                return;
            }
            const { new: unanswered, arrived } = await response.json();
            badge.querySelector('[data-count]').textContent = unanswered;
            badge.hidden = unanswered === 0;
            if (notice && arrived > 0) {
                notice.textContent = `${arrived} new ${arrived === 1 ? 'message' : 'messages'}. Click to load.`;
                notice.hidden = false;
            }
        } catch {
            // Offline for a moment; the next check tries again.
        }
    };

    ['pointerdown', 'keydown', 'scroll'].forEach((type) => document.addEventListener(type, () => (lastUsed = Date.now()), { passive: true }));
    document.addEventListener('visibilitychange', check);
    timer = setInterval(check, 60 * 1000);
}

/**
 * Signs out after a while without typing, clicking or scrolling, with a warning first. Open tabs share one clock.
 * The server has the same limits; this only tells it that someone is there, and leaves the page when time is up.
 */
function initSessionLimits() {
    const dialog = document.querySelector('[data-session-limits]');
    if (!dialog) {
        return;
    }

    const minute = 60 * 1000;
    const idleLimit = Number(dialog.dataset.idleMinutes) * minute;
    const endsAt = Date.now() + Number(dialog.dataset.secondsLeft) * 1000;
    const storageKey = 'admin-last-used';
    let lastUsed = Date.now();
    let lastReported = Date.now();
    let warning = null;
    let isEndWarned = false;
    let isLeaving = false;

    // Private windows can refuse storage. Each tab then keeps its own clock.
    const share = () => {
        try {
            localStorage.setItem(storageKey, String(lastUsed));
        } catch {}
    };
    const idleTime = () => {
        try {
            lastUsed = Math.max(lastUsed, Math.min(Number(localStorage.getItem(storageKey)) || 0, Date.now()));
        } catch {}
        return Date.now() - lastUsed;
    };
    const post = (url, body = {}) => fetch(url, { method: 'POST', redirect: 'manual', headers: { 'X-CSRF-TOKEN': dialog.dataset.token }, body: new URLSearchParams(body) }).catch(() => {});

    const leave = async (reason) => {
        isLeaving = true;
        await post(dialog.dataset.logoutUrl, { reason });
        window.location.assign(dialog.dataset.loginUrl);
    };
    const warn = (kind, title, message, button) => {
        dialog.querySelector('#session-title').textContent = title;
        dialog.querySelector('#session-message').textContent = message;
        dialog.querySelector('[data-session-continue]').textContent = button;
        warning = kind;
        if (!dialog.open) {
            dialog.showModal();
        }
    };

    const check = () => {
        if (isLeaving) {
            return;
        }
        const idle = idleTime();
        const left = endsAt - Date.now();
        if (left <= 0 || idle >= idleLimit) {
            leave(left <= 0 ? 'max' : 'idle');
            return;
        }
        if (idle >= idleLimit - 2 * minute) {
            if (warning !== 'idle') {
                warn('idle', 'Are you still there?', 'You will be signed out in less than 2 minutes because nothing has happened for a while. Anything not saved will be lost.', 'Stay signed in');
            }
            return;
        }
        if (warning === 'idle') {
            // Someone carried on in another tab.
            dialog.close();
        }
        if (left <= 5 * minute && !isEndWarned) {
            isEndWarned = true;
            warn('end', 'Save your work now', 'You will be signed out in less than 5 minutes, because you signed in many hours ago. You can sign in again straight away.', 'OK');
        }
        if (lastUsed > lastReported && Date.now() - lastReported >= minute) {
            lastReported = Date.now();
            post(dialog.dataset.stillHereUrl);
        }
    };
    const used = () => {
        // Once the warning is due, only its button counts, so waking a sleeping computer doesn't revive an old session.
        if (isLeaving || idleTime() >= idleLimit - 2 * minute) {
            return;
        }
        if (Date.now() - lastUsed > 1000) {
            lastUsed = Date.now();
            share();
        }
    };

    share();
    ['pointerdown', 'keydown', 'scroll', 'admin:active'].forEach((type) => document.addEventListener(type, used, { passive: true }));
    dialog.addEventListener('close', () => {
        const wasIdle = warning === 'idle';
        warning = null;
        if (wasIdle && !isLeaving && idleTime() < idleLimit) {
            lastUsed = Date.now();
            lastReported = Date.now();
            share();
            post(dialog.dataset.stillHereUrl);
        }
    });
    document.addEventListener('visibilitychange', check);
    setInterval(check, 15 * 1000);
}

/** Charts further down the page wait to draw themselves until they are scrolled into view. The marked element is around the moving parts, as those are clipped away while they wait. */
function initCharts() {
    const observer = new IntersectionObserver((entries) => entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
        observer.unobserve(target);
        target.getAnimations({ subtree: true }).forEach((animation) => animation.play());
    }), { threshold: 0.3 });

    document.querySelectorAll('[data-chart]').forEach((chart) => {
        if (chart.getBoundingClientRect().top < window.innerHeight) {
            return;
        }
        chart.getAnimations({ subtree: true }).forEach((animation) => {
            animation.pause();
            animation.currentTime = 0;
        });
        observer.observe(chart);
    });
}

/** After a failed save, go straight to the first field that needs fixing. */
function focusFirstError() {
    document.querySelector('main [aria-invalid="true"]')?.focus();
}

initForms();
initSidebar();
initNavGroups();
initTheme();
initQuickSearch();
initInquiryCheck();
initSessionLimits();
initCharts();
initRanges();
initPhotoFields();
initPhotoPositions();
initFileFields();
initEditableSection();
initPagePreview();
initGalleryUpload();
initCoverForm();
initUnsavedWarnings();
initLivePreview();
initListFilters();
initListViews();
initSelection();
document.querySelectorAll('[data-sortable]').forEach(initSortableList);
initStoryForm();
focusFirstError();
document.querySelectorAll('[data-alert-close]').forEach((button) => button.addEventListener('click', () => button.closest('[data-alert]').remove()));
initPasswordToggles();
initMenus();
