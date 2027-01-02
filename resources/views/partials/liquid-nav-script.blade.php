<script>
    /* Enjin Indikator Liquid Glass Bersepadu (Pelajar & Pentadbir, Desktop & Mobile) — Capture-Phase Tracking + Post-DOMContentLoaded 60fps GPU Glide */
    window.initPubLiquidNav = window.initPubLiquidNav || function (nav, scope) {
        if (!nav) return null;
        var pill = nav.querySelector('[data-liquid-pill]');
        if (!pill) return null;

        var storageKey = 'pub_nav_transition_' + scope;
        var routeName = nav.getAttribute('data-route-name') || '';
        var target = nav.querySelector('[aria-current="page"]')
            || (nav.getAttribute('data-active-key') ? nav.querySelector('[data-nav-key="' + nav.getAttribute('data-active-key') + '"]') : null);

        if (!target) {
            console.warn('[PUB LiquidNav] Tiada item data-nav-key yang sepadan untuk laluan semasa:', {
                scope: scope,
                route: routeName,
                pathname: window.location.pathname,
                activeKey: nav.getAttribute('data-active-key') || ''
            });
            return null;
        }

        var toKey = target.getAttribute('data-nav-key') || '';
        var reduced = function () {
            return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        };

        var getRectRelativeToNav = function (el) {
            if (!el) return null;
            var navBox = nav.getBoundingClientRect();
            var elBox = el.getBoundingClientRect();
            if (elBox.height > 0 && navBox.height > 0) {
                return {
                    top: Math.round((elBox.top - navBox.top) * 100) / 100,
                    height: Math.round(elBox.height * 100) / 100
                };
            }
            if (el.offsetHeight > 0) {
                return { top: el.offsetTop, height: el.offsetHeight };
            }
            return null;
        };

        var saveLeavingState = function () {
            var rect = getRectRelativeToNav(target);
            if (!rect || rect.height <= 0) return;
            try {
                sessionStorage.setItem(storageKey, JSON.stringify({
                    fromKey: toKey,
                    fromTop: rect.top,
                    fromHeight: rect.height,
                    ts: Date.now()
                }));
            } catch (e) {}
        };

        var glideTimer = null;
        var isGlidingNow = false;

        var snapToTarget = function () {
            if (isGlidingNow) return;
            var rect = getRectRelativeToNav(target);
            if (!rect || rect.height <= 0) return;
            pill.classList.remove('is-animated', 'is-gliding');
            pill.style.top = rect.top + 'px';
            pill.style.height = rect.height + 'px';
            pill.style.transform = 'translate3d(0, 0, 0) scaleY(1)';
            nav.classList.add('pub-nav-ready');
            pill.classList.add('is-visible');
        };

        var runMount = function () {
            var toRect = getRectRelativeToNav(target);
            if (!toRect || toRect.height <= 0) return false;

            /* Baca & buang terus dari sessionStorage supaya refresh biasa tidak mengulang animasi */
            var saved = null;
            try {
                var raw = sessionStorage.getItem(storageKey);
                if (raw) {
                    sessionStorage.removeItem(storageKey);
                    var parsed = JSON.parse(raw);
                    if (parsed && parsed.fromKey && typeof parsed.fromTop === 'number' && typeof parsed.fromHeight === 'number' && parsed.fromHeight > 0) {
                        saved = parsed;
                    }
                }
            } catch (e) {}

            var fromKey = saved ? saved.fromKey : null;
            var shouldGlide = Boolean(saved && fromKey !== toKey && !reduced());
            var fromItem = shouldGlide ? nav.querySelector('[data-nav-key="' + fromKey + '"]') : null;
            var liveFromRect = fromItem ? getRectRelativeToNav(fromItem) : null;
            var fromRect = liveFromRect || (saved ? { top: saved.fromTop, height: saved.fromHeight } : null);

            /* Tetapkan posisi asas pill pada toRect (top kekal statik, hanya transform berubah 60fps!) */
            pill.classList.remove('is-animated', 'is-gliding');
            pill.style.top = toRect.top + 'px';
            pill.style.height = toRect.height + 'px';

            if (shouldGlide && fromRect) {
                var deltaY = Math.round((fromRect.top - toRect.top) * 100) / 100;
                var startScaleY = Math.max(0.75, Math.min(1.35, fromRect.height / toRect.height));

                /* Frame 0: letak pill tepat di posisi item lama dengan transition: none (tiada flash/jump) */
                pill.style.transform = 'translate3d(0, ' + deltaY + 'px, 0) scaleY(' + startScaleY.toFixed(4) + ')';

                target.classList.remove('is-active');
                target.classList.add('is-pending-active');
                if (fromItem) fromItem.classList.add('is-active');

                nav.classList.add('pub-nav-ready');
                pill.classList.add('is-visible');
                isGlidingNow = true;

                var triggerGlide = function () {
                    var freshToRect = getRectRelativeToNav(target) || toRect;
                    var freshFromRect = (fromItem && getRectRelativeToNav(fromItem)) || fromRect;
                    var freshDeltaY = Math.round((freshFromRect.top - freshToRect.top) * 100) / 100;
                    var freshScaleY = Math.max(0.75, Math.min(1.35, freshFromRect.height / freshToRect.height));

                    pill.style.top = freshToRect.top + 'px';
                    pill.style.height = freshToRect.height + 'px';
                    pill.style.transform = 'translate3d(0, ' + freshDeltaY + 'px, 0) scaleY(' + freshScaleY.toFixed(4) + ')';

                    /* Paksa reflow sebelum menghidupkan transisi GPU */
                    void pill.getBoundingClientRect();

                    console.debug('[PUB LiquidNav] Glide', {
                        scope: scope,
                        fromKey: fromKey,
                        toKey: toKey,
                        fromRect: freshFromRect,
                        toRect: freshToRect,
                        deltaY: freshDeltaY
                    });

                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            pill.classList.add('is-animated', 'is-gliding');
                            pill.style.transform = 'translate3d(0, 0, 0) scaleY(1)';

                            /* Selaraskan warna teks & ikon serentak dengan pergerakan pill */
                            if (fromItem) fromItem.classList.remove('is-active');
                            target.classList.remove('is-pending-active');
                            target.classList.add('is-active');

                            clearTimeout(glideTimer);
                            glideTimer = setTimeout(function () {
                                pill.classList.remove('is-gliding');
                                isGlidingNow = false;
                            }, 370);
                        });
                    });
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', triggerGlide, { once: true });
                } else {
                    triggerGlide();
                }
            } else {
                pill.style.transform = 'translate3d(0, 0, 0) scaleY(1)';
                nav.classList.add('pub-nav-ready');
                pill.classList.add('is-visible');
                if (!reduced()) {
                    requestAnimationFrame(function () {
                        pill.classList.add('is-animated');
                    });
                }
            }

            return true;
        };

        if (!nav.dataset.pubLiquidBound) {
            nav.dataset.pubLiquidBound = '1';

            var captureNavigation = function (event) {
                var link = event.target && event.target.closest ? event.target.closest('a[href]') : null;
                if (!link) return;
                if (link.target === '_blank' || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                var href = link.getAttribute('href') || '';
                if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0) return;
                saveLeavingState();
            };

            document.addEventListener('pointerdown', captureNavigation, true);
            document.addEventListener('click', captureNavigation, true);
            window.addEventListener('pagehide', saveLeavingState);
            window.addEventListener('beforeunload', saveLeavingState);
            window.addEventListener('pageshow', function (e) {
                if (e.persisted) snapToTarget();
            });

            if (typeof ResizeObserver !== 'undefined') {
                var ro = new ResizeObserver(function () {
                    if (!isGlidingNow && nav.classList.contains('pub-nav-ready')) {
                        snapToTarget();
                    }
                });
                ro.observe(nav);
            }

            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(function () {
                    if (!isGlidingNow && nav.classList.contains('pub-nav-ready')) {
                        snapToTarget();
                    }
                });
            }
        }

        runMount();

        return {
            sync: runMount,
            save: saveLeavingState
        };
    };
</script>
