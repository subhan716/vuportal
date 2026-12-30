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
        const message = form.dataset.confirm ?? inline?.[2];
        form.removeAttribute('onsubmit');

        form.addEventListener('submit', (event) => {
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
            dialog.returnValue = '';
            dialog.showModal();
        });
    });

    dialog?.addEventListener('close', () => {
        if (dialog.returnValue === 'confirm' && pending && !isOffline()) {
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
        image.className = 'aspect-[3/2] w-full rounded-md bg-canvas object-cover';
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

    input.addEventListener('change', () => {
        const files = Array.from(input.files);
        const accepted = files.filter((file) => input.accept.split(',').includes(file.type));
        const refused = files.filter((file) => !accepted.includes(file)).map((file) => file.name);
        input.value = '';
        accepted.forEach(add);
        refresh();
        const waiting = chosen.length ? `${count(chosen.length)} not saved yet.` : '';
        say(refused.length ? `Only JPG, PNG or WebP photos can be added, so these were left out: ${refused.join(', ')}. ${waiting}` : waiting, refused.length > 0);
    });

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
            const text = form.querySelector(`[data-preview-text="${target.name}"]`);
            if (text) {
                const value = target.value.trim();
                text.textContent = value || (text.dataset.previewEmpty ?? '');
                if (text.dataset.previewEmpty === undefined) {
                    text.parentElement.hidden = !value;
                }
            }
            if (target.name === 'type') {
                form.querySelectorAll('[data-preview-for]').forEach((preview) => (preview.hidden = preview.dataset.previewFor !== target.value));
            }
        });
    });
}

/** Rows are reordered by dragging the handle, or with the arrow keys on it. Nothing is stored until Save order. */
function initSortableList(list) {
    const form = list.closest('[data-order-group]').querySelector('[data-order-form]');
    const status = form.querySelector('[data-order-status]');
    const first = Number(list.dataset.first);
    const savedOrder = Array.from(list.children);
    let dragged = null;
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
        const target = Array.from(list.children).find((row) => {
            const box = row.getBoundingClientRect();
            return row !== dragged && pointerY >= box.top && pointerY <= box.bottom;
        });
        if (target) {
            const box = target.getBoundingClientRect();
            const isAbove = dragged.compareDocumentPosition(target) & Node.DOCUMENT_POSITION_PRECEDING;
            if (isAbove && pointerY < box.top + box.height / 2) {
                target.before(dragged);
            } else if (!isAbove && pointerY > box.top + box.height / 2) {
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
        pointerY = event.clientY;
        document.body.style.userSelect = 'none';
        requestAnimationFrame(scrollAtEdges);
    });
    window.addEventListener('pointermove', (event) => {
        if (dragged) {
            pointerY = event.clientY;
            follow();
        }
    });
    window.addEventListener('pointerup', drop);
    window.addEventListener('pointercancel', drop);

    list.addEventListener('keydown', (event) => {
        const handle = event.target.closest('[data-drag]');
        if (!handle || !['ArrowUp', 'ArrowDown'].includes(event.key)) {
            return;
        }
        event.preventDefault();
        const row = handle.closest('li');
        if (event.key === 'ArrowUp') {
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
        select.addEventListener('change', () => select.form.requestSubmit());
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
initInquiryCheck();
initSessionLimits();
initCharts();
initPhotoFields();
initPhotoPositions();
initFileFields();
initEditableSection();
initGalleryUpload();
initCoverForm();
initUnsavedWarnings();
initLivePreview();
initListFilters();
document.querySelectorAll('[data-sortable]').forEach(initSortableList);
initStoryForm();
focusFirstError();
document.querySelectorAll('[data-alert-close]').forEach((button) => button.addEventListener('click', () => button.closest('[data-alert]').remove()));
initPasswordToggles();
initMenus();
