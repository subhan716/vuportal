document.addEventListener('DOMContentLoaded', () => {
    // 1. #cssmenu mobile toggle + #menu-line sliding indicator
    const cssmenu = document.getElementById('cssmenu');
    if (cssmenu) {
        const mainUl = cssmenu.querySelector(':scope > ul');
        const menuBtn = document.getElementById('menu-button');
        const menuLine = document.getElementById('menu-line');

        if (menuBtn && mainUl) {
            menuBtn.addEventListener('click', () => {
                menuBtn.classList.toggle('menu-opened');
                mainUl.classList.toggle('open');
            });
        }

        cssmenu.querySelectorAll('.has-sub > .submenu-button').forEach((btn) => {
            btn.addEventListener('click', () => {
                btn.classList.toggle('submenu-opened');
                const sub = btn.parentElement.querySelector(':scope > ul');
                if (sub) {
                    sub.style.display = sub.style.display === 'block' ? 'none' : 'block';
                }
            });
        });

        if (menuLine && mainUl) {
            const topItems = Array.from(mainUl.children).filter((el) => el.tagName === 'LI');
            const activeEl = topItems.find((li) => li.classList.contains('active')) || topItems[0];
            if (activeEl) {
                const setLine = (el) => {
                    menuLine.style.width = `${el.offsetWidth}px`;
                    menuLine.style.left = `${el.offsetLeft}px`;
                };
                setLine(activeEl);
                topItems.forEach((li) => {
                    li.addEventListener('mouseenter', () => setLine(li));
                    li.addEventListener('mouseleave', () => setLine(activeEl));
                });
            }
        }
    }

    // 2. WOWSlider-compatible Hero Slider
    const slider = document.getElementById('wowslider-container1');
    if (slider) {
        const slides = slider.querySelectorAll('.ws-slide');
        const bullets = slider.querySelectorAll('.ws-bullet');
        const titleEl = slider.querySelector('.ws-title-text');
        let current = 0;
        let timer = null;

        const goTo = (index) => {
            slides.forEach((s, i) => {
                s.style.opacity = i === index ? '1' : '0';
                s.style.zIndex = i === index ? '2' : '1';
            });
            bullets.forEach((b, i) => {
                b.classList.toggle('bg-[#38bdf8]', i === index);
                b.classList.toggle('scale-110', i === index);
                b.classList.toggle('bg-white/60', i !== index);
            });
            if (titleEl && slides[index]) {
                titleEl.textContent = slides[index].dataset.title || '';
            }
            current = index;
        };

        const next = () => goTo((current + 1) % slides.length);
        const start = () => {
            stop();
            timer = setInterval(next, 4500);
        };
        const stop = () => {
            if (timer) clearInterval(timer);
        };

        bullets.forEach((b, i) => {
            b.addEventListener('click', (e) => {
                e.preventDefault();
                goTo(i);
                start();
            });
        });

        document.getElementById('ws-prev')?.addEventListener('click', () => {
            goTo((current - 1 + slides.length) % slides.length);
            start();
        });
        document.getElementById('ws-next')?.addEventListener('click', () => {
            next();
            start();
        });

        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', start);

        if (slides.length > 0) {
            goTo(0);
            start();
        }
    }

    // 3. Scroll-up button
    const scrollBtn = document.querySelector('.scrollup');
    if (scrollBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                scrollBtn.classList.remove('hidden');
            } else {
                scrollBtn.classList.add('hidden');
            }
        });
        scrollBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 4. Scroll-reveal IntersectionObserver
    const revealEls = document.querySelectorAll('.reveal-on-scroll');
    if (revealEls.length > 0 && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        revealEls.forEach((el) => io.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 5. Animated Stat Counters
    const counters = document.querySelectorAll('.stat-counter');
    if (counters.length > 0) {
        const animateCounter = (el) => {
            const target = parseInt(el.dataset.target || '0', 10);
            const suffix = el.dataset.suffix || '';
            const duration = 1200;
            const startTime = performance.now();
            const step = (now) => {
                const progress = Math.min((now - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(eased * target) + suffix;
                if (progress < 1) requestAnimationFrame(step);
                else el.textContent = target + suffix;
            };
            requestAnimationFrame(step);
        };

        if ('IntersectionObserver' in window) {
            const counterIo = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterIo.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            counters.forEach((c) => counterIo.observe(c));
        } else {
            counters.forEach(animateCounter);
        }
    }

    // 6. Mobile / Tablet Drawer Toggle
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-menu-drawer');
    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', () => {
            mobileDrawer.classList.toggle('hidden');
        });
    }
});
