(function () {
    "use strict";

    function bindPage() {
        var slides = document.querySelectorAll('.slide');
        var dots = document.querySelectorAll('[data-slide]');
        var current = 0;
        function showSlide(index) {
            current = (index + slides.length) % slides.length;
            slides.forEach(function (slide, position) {
                slide.hidden = current !== position;
                dots[position].setAttribute('aria-pressed', String(current === position));
            });
        }
        dots.forEach(function (dot, index) {
            dot.addEventListener('click', function () { showSlide(index); });
        });
        document.querySelectorAll('[data-step]').forEach(function (button) {
            button.addEventListener('click', function () {
                showSlide(current + Number(button.dataset.step));
            });
        });

        document.querySelectorAll("[data-confirm]").forEach(function (el) {
            el.addEventListener("click", function (event) {
                var message = el.getAttribute("data-confirm") || "确定执行该操作吗？";
                if (!window.confirm(message)) {
                    event.preventDefault();
                }
            });
        });

        document.querySelectorAll("[data-captcha]").forEach(function (img) {
            img.addEventListener("click", function () {
                const source = new URL(img.getAttribute("data-captcha"), location.href);
                source.searchParams.set("t", Date.now());
                img.src = source.href;
                const field = img.closest("form").querySelector('[name="captcha"]');
                field.value = "";
                field.focus();
            });
        });

        document.querySelectorAll("[data-preview]").forEach(function (input) {
            input.addEventListener("change", function () {
                var target = document.querySelector(input.getAttribute("data-preview"));
                if (!target || !input.files || !input.files[0]) {
                    return;
                }
                var reader = new FileReader();
                reader.onload = function (e) {
                    target.src = e.target.result;
                    target.style.display = "block";
                };
                reader.readAsDataURL(input.files[0]);
            });
        });

        var autoClose = document.querySelectorAll(".alert[data-auto-close]");
        autoClose.forEach(function (alert) {
            window.setTimeout(function () {
                alert.style.transition = "opacity .3s ease";
                alert.style.opacity = "0";
                window.setTimeout(function () {
                    alert.remove();
                }, 320);
            }, 4500);
        });
    }

    bindPage();
    const brand = document.querySelector('.site-header .brand');
    if (!brand || document.querySelector('main script') || !window.fetch || !window.AbortController) return;

    const home = new URL(brand.href).pathname;
    const routes = /^(?:events(?:\/\d+)?|announcements(?:\/\d+)?|student(?:\/tickets)?|organizer(?:\/events(?:\/\d+\/registrations)?)?|admin(?:\/(?:events|users|categories|venues|announcements|audit))?)?$/;
    if (!routes.test(location.pathname.slice(home.length))) return;
    let request;

    function remember() {
        history.replaceState({ticketPage: true, top: window.scrollY}, '', location.href);
    }

    async function navigate(destination, link, restore) {
        if (request) request.abort();
        const controller = new AbortController();
        request = controller;
        const discover = document.getElementById('discover');
        const filter = discover && destination.pathname === home && (restore || destination.hash === '#discover');
        const target = filter ? discover : document.querySelector('main.page');
        const headers = filter ? {'X-Ticket-Fragment': 'discover'} : {};
        const focused = link && link === document.activeElement;
        const timeout = setTimeout(function () { controller.abort(); }, 8000);
        target.setAttribute('aria-busy', 'true');
        if (link) link.setAttribute('data-loading', '');
        try {
            const response = await fetch(destination, {headers, signal: controller.signal, cache: 'no-store'});
            if (response.redirected || !response.ok) throw new Error('Full navigation required');
            const html = await response.text();
            if (request !== controller) return;
            const next = new DOMParser().parseFromString(html, 'text/html');
            if (filter) {
                if (response.headers.get('X-Ticket-Fragment') !== 'discover' || !next.querySelector('.browse-bar')) {
                    throw new Error('Missing activity list');
                }
            } else if (!next.querySelector('.site-header') || !next.querySelector('main.page') || next.querySelector('main script')) {
                throw new Error('Missing page');
            }
            if (!restore && destination.href !== location.href) {
                remember();
                history.pushState({ticketPage: true, top: 0}, '', destination.href);
            }
            if (filter) {
                discover.replaceChildren(...next.body.children);
                if (focused) {
                    const selected = discover.querySelector(link.matches('.upcoming') ? '.upcoming' : '.categories [aria-current]');
                    if (selected) selected.focus({preventScroll: true});
                }
                if (link && link.closest('.pagination')) discover.scrollIntoView();
            } else {
                const previousNav = document.querySelector('.subnav');
                const nextNav = next.querySelector('.subnav');
                const offset = previousNav ? previousNav.scrollLeft : 0;
                document.querySelector('.site-header').replaceWith(next.querySelector('.site-header'));
                if (nextNav) nextNav.scrollLeft = offset;
                const main = next.querySelector('main.page');
                target.replaceWith(main);
                document.title = next.title;
                bindPage();
                if (focused) main.focus({preventScroll: true});
                if (!restore) window.scrollTo(0, 0);
            }
            if (restore) window.scrollTo(0, restore.top);
        } catch (error) {
            if (request !== controller) return;
            if (restore || destination.href === location.href) location.reload();
            else location.assign(destination.href);
        } finally {
            clearTimeout(timeout);
            if (link) link.removeAttribute('data-loading');
            if (request === controller) {
                target.removeAttribute('aria-busy');
                request = null;
            }
        }
    }

    remember();
    document.addEventListener('click', function (event) {
        const link = event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey ||
            event.altKey || event.shiftKey || link.target || link.hasAttribute('download')) return;
        const destination = new URL(link.href);
        if (destination.origin !== location.origin || !destination.pathname.startsWith(home) ||
            !routes.test(destination.pathname.slice(home.length)) || (destination.hash && destination.hash !== '#discover')) return;
        event.preventDefault();
        navigate(destination, link, null);
    });
    window.addEventListener('popstate', function (event) {
        if (event.state && event.state.ticketPage) {
            navigate(new URL(location.href), null, event.state);
        }
    });
    function stopNavigation() {
        const active = request;
        request = null;
        if (active) active.abort();
        document.querySelectorAll('[aria-busy=true]').forEach(function (element) {
            element.removeAttribute('aria-busy');
        });
    }
    document.addEventListener('submit', stopNavigation);
    window.addEventListener('pagehide', stopNavigation);
})();
