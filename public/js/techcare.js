/**
 * TechCare — Client-side Interactivity & UI Enhancements
 */
document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const prefersReducedMotion = () => prefersReducedMotionQuery.matches;

    // 0. Color Scheme Override with Smooth View Transition & Fallback Crossfade
    const colorSchemeMeta = document.querySelector('meta[name="color-scheme"]');
    const themeToggleBtns = document.querySelectorAll('[data-theme-toggle]');
    let themeFallbackTimer = null;
    let themeIconTimer = null;

    const getStoredScheme = () => {
        try {
            const val = localStorage.getItem('color-scheme');
            return val === 'light' || val === 'dark' ? val : null;
        } catch {
            return null;
        }
    };

    const getSystemScheme = () =>
        window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';

    const applyMetaScheme = (scheme) => {
        if (colorSchemeMeta) {
            colorSchemeMeta.content = scheme === 'light' || scheme === 'dark' ? scheme : 'light dark';
        }
    };

    const triggerThemeIconPop = () => {
        if (prefersReducedMotion()) {
            return;
        }
        const root = document.documentElement;
        root.classList.remove('theme-icon-pop');
        void root.offsetWidth;
        root.classList.add('theme-icon-pop');
        if (themeIconTimer) {
            clearTimeout(themeIconTimer);
        }
        themeIconTimer = window.setTimeout(() => {
            root.classList.remove('theme-icon-pop');
        }, 360);
    };

    const applySchemeWithTransition = (commitFn, triggerEl = null) => {
        const root = document.documentElement;

        if (prefersReducedMotion()) {
            commitFn();
            return;
        }

        // Modern path: View Transitions API circular reveal from toggle button center
        if (typeof document.startViewTransition === 'function') {
            if (triggerEl && typeof triggerEl.getBoundingClientRect === 'function') {
                const rect = triggerEl.getBoundingClientRect();
                const hasBox = rect.width > 0 && rect.height > 0;
                const x = hasBox ? rect.left + rect.width / 2 : window.innerWidth / 2;
                const y = hasBox ? rect.top + rect.height / 2 : window.innerHeight / 2;
                const maxRadius = Math.hypot(
                    Math.max(x, window.innerWidth - x),
                    Math.max(y, window.innerHeight - y)
                );
                root.style.setProperty('--theme-transition-x', `${x}px`);
                root.style.setProperty('--theme-transition-y', `${y}px`);
                root.style.setProperty('--theme-transition-r', `${maxRadius}px`);
            } else {
                root.style.setProperty('--theme-transition-x', `${window.innerWidth / 2}px`);
                root.style.setProperty('--theme-transition-y', '0px');
                root.style.setProperty('--theme-transition-r', '150vmax');
            }

            root.classList.add('theme-transitioning');
            try {
                const transition = document.startViewTransition(() => {
                    commitFn();
                });
                transition.finished
                    .catch(() => {})
                    .finally(() => {
                        root.classList.remove('theme-transitioning');
                        triggerThemeIconPop();
                    });
                return;
            } catch {
                root.classList.remove('theme-transitioning');
            }
        }

        // Fallback path: Scoped surface color crossfade
        root.classList.add('theme-transition-fallback');
        commitFn();
        triggerThemeIconPop();
        if (themeFallbackTimer) {
            clearTimeout(themeFallbackTimer);
        }
        themeFallbackTimer = window.setTimeout(() => {
            root.classList.remove('theme-transition-fallback');
        }, 300);
    };

    themeToggleBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const systemScheme = getSystemScheme();
            const currentMeta = colorSchemeMeta ? colorSchemeMeta.content : 'light dark';
            const currentRendered =
                currentMeta === 'light' || currentMeta === 'dark'
                    ? currentMeta
                    : getStoredScheme() ?? systemScheme;

            const targetScheme = currentRendered === 'dark' ? 'light' : 'dark';

            applySchemeWithTransition(() => {
                if (targetScheme !== systemScheme) {
                    try {
                        localStorage.setItem('color-scheme', targetScheme);
                    } catch {}
                    applyMetaScheme(targetScheme);
                } else {
                    try {
                        localStorage.removeItem('color-scheme');
                    } catch {}
                    applyMetaScheme('light dark');
                }
            }, btn);
        });
    });

    window.addEventListener('storage', (event) => {
        if (event.key === 'color-scheme') {
            applySchemeWithTransition(() => {
                applyMetaScheme(event.newValue);
            });
        }
    });

    // 1. Sticky Navbar Scroll Effect
    const navbar = document.querySelector('.site-navbar');
    if (navbar) {
        const updateNavbar = () => {
            if (window.scrollY > 24) {
                navbar.classList.add('is-scrolled');
            } else {
                navbar.classList.remove('is-scrolled');
            }
        };
        updateNavbar();
        window.addEventListener('scroll', updateNavbar, { passive: true });
    }

    // 2. Mobile Navigation Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-toggle');
    const navLinks = document.getElementById('primary-nav-links');
    if (mobileMenuBtn && navLinks) {
        mobileMenuBtn.addEventListener('click', () => {
            const expanded = navLinks.classList.toggle('is-open');
            mobileMenuBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    }

    // 3. Animated <dialog> Helper & Search Dialog (<dialog> with backdrop light-dismiss & Escape handling)

    const closeDialogAnimated = (dialogEl) => {
        if (!dialogEl || !dialogEl.open) {
            return;
        }
        if (prefersReducedMotion()) {
            dialogEl.classList.remove('is-closing');
            dialogEl.close();
            return;
        }
        if (dialogEl.classList.contains('is-closing')) {
            return;
        }
        dialogEl.classList.add('is-closing');
        window.setTimeout(() => {
            dialogEl.classList.remove('is-closing');
            if (dialogEl.open) {
                dialogEl.close();
            }
        }, 160);
    };

    const searchDialog = document.getElementById('search-dialog');
    const openSearchBtns = document.querySelectorAll('[data-open-search]');
    const closeSearchBtns = document.querySelectorAll('[data-close-search]');

    if (searchDialog && typeof searchDialog.showModal === 'function') {
        openSearchBtns.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                searchDialog.classList.remove('is-closing');
                searchDialog.showModal();
                const input = searchDialog.querySelector('input[name="q"]');
                if (input) {
                    setTimeout(() => {
                        input.focus();
                        if (input.value.trim().length >= 2) {
                            input.dispatchEvent(new Event('input', { bubbles: true }));
                        }
                    }, 50);
                }
            });
        });

        closeSearchBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                closeDialogAnimated(searchDialog);
            });
        });

        // If autocomplete dropdown is open inside the dialog, Escape closes dropdown first; otherwise animated close
        searchDialog.addEventListener('cancel', (event) => {
            const openDropdown = searchDialog.querySelector('[data-autocomplete-dropdown]:not([hidden])');
            if (openDropdown) {
                event.preventDefault();
                openDropdown.hidden = true;
                const comboInput = searchDialog.querySelector('[data-autocomplete-input]');
                if (comboInput) {
                    comboInput.setAttribute('aria-expanded', 'false');
                    comboInput.removeAttribute('aria-activedescendant');
                }
                return;
            }
            if (!prefersReducedMotion()) {
                event.preventDefault();
                closeDialogAnimated(searchDialog);
            }
        });

        // Light-dismiss when clicking outside the modal box (on ::backdrop)
        searchDialog.addEventListener('click', (event) => {
            if (event.target !== searchDialog) {
                return;
            }
            const rect = searchDialog.getBoundingClientRect();
            const clickedInsideBox =
                rect.top <= event.clientY &&
                event.clientY <= rect.top + rect.height &&
                rect.left <= event.clientX &&
                event.clientX <= rect.left + rect.width;

            if (!clickedInsideBox) {
                closeDialogAnimated(searchDialog);
            }
        });
    }

    // 4. Autocomplete / Live Search Suggestions
    const DEBOUNCE_DELAY_MS = 280;
    const MIN_QUERY_LENGTH = 2;

    const escapeHtml = (str) =>
        String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');

    const escapeRegExp = (str) => String(str ?? '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

    const highlightMatch = (text, query) => {
        const rawText = String(text ?? '');
        const cleanQuery = String(query ?? '').trim();
        if (!cleanQuery) {
            return escapeHtml(rawText);
        }
        const pattern = new RegExp(`(${escapeRegExp(cleanQuery)})`, 'gi');
        const parts = rawText.split(pattern);
        return parts
            .map((part) =>
                part.toLowerCase() === cleanQuery.toLowerCase()
                    ? `<mark class="autocomplete-highlight">${escapeHtml(part)}</mark>`
                    : escapeHtml(part)
            )
            .join('');
    };

    const autocompleteContainers = document.querySelectorAll('[data-autocomplete]');

    autocompleteContainers.forEach((container, containerIndex) => {
        const input = container.querySelector('[data-autocomplete-input]');
        const dropdown = container.querySelector('[data-autocomplete-dropdown]');
        const spinner = container.querySelector('[data-autocomplete-spinner]');
        const endpoint = container.getAttribute('data-suggestions-url') || '/cari/saran';
        const parentForm = container.closest('form');
        const deviceSelect = parentForm ? parentForm.querySelector('select[name="perangkat"]') : null;

        if (!input || !dropdown) {
            return;
        }

        let debounceTimer = null;
        let abortController = null;
        let currentSuggestions = [];
        let activeIndex = -1;
        let lastFetchedKey = '';

        const setSpinner = (isLoading) => {
            if (spinner) {
                spinner.hidden = !isLoading;
            }
        };

        const openDropdown = () => {
            dropdown.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        };

        const closeDropdown = () => {
            dropdown.hidden = true;
            activeIndex = -1;
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
            const items = dropdown.querySelectorAll('.autocomplete-item');
            items.forEach((el) => {
                el.classList.remove('is-active');
                el.setAttribute('aria-selected', 'false');
            });
        };

        const cancelPending = () => {
            if (debounceTimer) {
                clearTimeout(debounceTimer);
                debounceTimer = null;
            }
            if (abortController) {
                abortController.abort();
                abortController = null;
            }
            setSpinner(false);
        };

        const updateActiveItem = (newIndex, shouldScroll = true) => {
            const items = dropdown.querySelectorAll('.autocomplete-item');
            if (!items.length) {
                activeIndex = -1;
                input.removeAttribute('aria-activedescendant');
                return;
            }

            activeIndex = newIndex;
            items.forEach((el, idx) => {
                const isSelected = idx === activeIndex;
                el.classList.toggle('is-active', isSelected);
                el.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                if (isSelected) {
                    input.setAttribute('aria-activedescendant', el.id);
                    if (shouldScroll && typeof el.scrollIntoView === 'function') {
                        el.scrollIntoView({ block: 'nearest' });
                    }
                }
            });

            if (activeIndex < 0) {
                input.removeAttribute('aria-activedescendant');
            }
        };

        const renderLoading = () => {
            currentSuggestions = [];
            activeIndex = -1;
            dropdown.innerHTML = `
                <div class="autocomplete-state" role="status" aria-live="polite">
                    <div class="autocomplete-state-title">Memuat saran layanan...</div>
                    <div class="autocomplete-state-sub">Mengambil data layanan dari TechCare</div>
                </div>
            `;
            openDropdown();
        };

        const renderEmpty = (query) => {
            currentSuggestions = [];
            activeIndex = -1;
            dropdown.innerHTML = `
                <div class="autocomplete-state" role="status" aria-live="polite">
                    <div class="autocomplete-state-title">Layanan tidak ditemukan</div>
                    <div class="autocomplete-state-sub">
                        Tidak ada layanan servis untuk "<strong>${escapeHtml(query)}</strong>". Tekan <strong>Enter</strong> atau tombol <strong>Cari</strong> untuk mencari pada portofolio atau kode booking.
                    </div>
                </div>
            `;
            openDropdown();
        };

        const renderSuggestions = (suggestions, query) => {
            currentSuggestions = Array.isArray(suggestions) ? suggestions : [];
            activeIndex = -1;

            if (currentSuggestions.length === 0) {
                renderEmpty(query);
                return;
            }

            const itemsHtml = currentSuggestions
                .map((item, idx) => {
                    const optionId = `ac-opt-${containerIndex}-${idx}`;
                    return `
                        <li role="presentation">
                            <a
                                id="${optionId}"
                                href="${escapeHtml(item.url)}"
                                class="autocomplete-item"
                                role="option"
                                aria-selected="false"
                                data-autocomplete-index="${idx}"
                            >
                                <div class="autocomplete-item-main">
                                    <div class="autocomplete-item-title">${highlightMatch(item.name, query)}</div>
                                    <div class="autocomplete-item-desc">${highlightMatch(item.short_description, query)}</div>
                                    <div class="autocomplete-item-meta">
                                        <span>${highlightMatch(item.category_name, query)}</span>
                                        <span>&bull;</span>
                                        <span class="badge badge-neutral" style="padding: 0.12rem 0.45rem; font-size: 0.68rem;">${escapeHtml(item.device_type)}</span>
                                        ${item.estimated_duration ? `<span>&bull; ${escapeHtml(item.estimated_duration)}</span>` : ''}
                                    </div>
                                </div>
                                <div class="autocomplete-item-side">
                                    <span class="autocomplete-item-price">${escapeHtml(item.formatted_price)}</span>
                                    <span style="font-size: 0.72rem; color: var(--text-muted);">Detail &rarr;</span>
                                </div>
                            </a>
                        </li>
                    `;
                })
                .join('');

            dropdown.innerHTML = `
                <div class="autocomplete-header">
                    <span>Saran Layanan Servis (${currentSuggestions.length})</span>
                    <span>Database TechCare</span>
                </div>
                <ul class="autocomplete-list">
                    ${itemsHtml}
                </ul>
                <div class="autocomplete-footer">
                    <span>
                        <kbd class="autocomplete-kbd">&uarr;</kbd>
                        <kbd class="autocomplete-kbd">&darr;</kbd> Navigasi &bull;
                        <kbd class="autocomplete-kbd">Enter</kbd> Pilih &bull;
                        <kbd class="autocomplete-kbd">Esc</kbd> Tutup
                    </span>
                    <span>Tekan Cari untuk semua hasil</span>
                </div>
            `;

            const optionLinks = dropdown.querySelectorAll('.autocomplete-item');
            optionLinks.forEach((link) => {
                link.addEventListener('mouseenter', () => {
                    const idx = Number(link.getAttribute('data-autocomplete-index'));
                    if (!Number.isNaN(idx)) {
                        updateActiveItem(idx, false);
                    }
                });
            });

            openDropdown();
        };

        const fetchSuggestions = async (query) => {
            const device = deviceSelect ? deviceSelect.value.trim() : '';
            const fetchKey = `${query.toLowerCase()}::${device}`;

            if (abortController) {
                abortController.abort();
            }
            abortController = new AbortController();

            setSpinner(true);
            renderLoading();

            try {
                const url = new URL(endpoint, window.location.origin);
                url.searchParams.set('q', query);
                if (device) {
                    url.searchParams.set('perangkat', device);
                }

                const response = await fetch(url.toString(), {
                    method: 'GET',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: abortController.signal,
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const data = await response.json();
                lastFetchedKey = fetchKey;
                setSpinner(false);
                renderSuggestions(data.suggestions || [], query);
            } catch (error) {
                if (error && error.name === 'AbortError') {
                    return;
                }
                setSpinner(false);
                closeDropdown();
            }
        };

        input.addEventListener('input', () => {
            const query = input.value.trim();

            if (query.length < MIN_QUERY_LENGTH) {
                lastFetchedKey = '';
                currentSuggestions = [];
                cancelPending();
                closeDropdown();
                return;
            }

            if (debounceTimer) {
                clearTimeout(debounceTimer);
            }

            debounceTimer = setTimeout(() => {
                fetchSuggestions(query);
            }, DEBOUNCE_DELAY_MS);
        });

        if (deviceSelect) {
            deviceSelect.addEventListener('change', () => {
                const query = input.value.trim();
                if (query.length >= MIN_QUERY_LENGTH) {
                    fetchSuggestions(query);
                }
            });
        }

        input.addEventListener('focus', () => {
            const query = input.value.trim();
            if (query.length >= MIN_QUERY_LENGTH && dropdown.hidden) {
                const device = deviceSelect ? deviceSelect.value.trim() : '';
                const fetchKey = `${query.toLowerCase()}::${device}`;
                if (fetchKey === lastFetchedKey && currentSuggestions.length > 0) {
                    openDropdown();
                }
            }
        });

        input.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                if (!dropdown.hidden) {
                    event.preventDefault();
                    event.stopPropagation();
                    cancelPending();
                    closeDropdown();
                }
                return;
            }

            if (event.key === 'ArrowDown') {
                if (dropdown.hidden) {
                    if (currentSuggestions.length > 0 && input.value.trim().length >= MIN_QUERY_LENGTH) {
                        event.preventDefault();
                        openDropdown();
                        updateActiveItem(0);
                    }
                    return;
                }
                if (currentSuggestions.length > 0) {
                    event.preventDefault();
                    const nextIdx = activeIndex < currentSuggestions.length - 1 ? activeIndex + 1 : 0;
                    updateActiveItem(nextIdx);
                }
                return;
            }

            if (event.key === 'ArrowUp') {
                if (!dropdown.hidden && currentSuggestions.length > 0) {
                    event.preventDefault();
                    const prevIdx = activeIndex > 0 ? activeIndex - 1 : currentSuggestions.length - 1;
                    updateActiveItem(prevIdx);
                }
                return;
            }

            if (event.key === 'Enter') {
                if (!dropdown.hidden && activeIndex >= 0 && currentSuggestions[activeIndex]) {
                    event.preventDefault();
                    const targetUrl = currentSuggestions[activeIndex].url;
                    closeDropdown();
                    if (targetUrl) {
                        window.location.href = targetUrl;
                    }
                } else {
                    // Biarkan form disubmit secara normal ke halaman pencarian utama
                    cancelPending();
                    closeDropdown();
                }
            }
        });

        // Klik di luar container autocomplete menutup dropdown
        document.addEventListener('click', (event) => {
            if (!container.contains(event.target)) {
                closeDropdown();
            }
        });
    });

    // 4. Copy Booking Code to Clipboard
    const copyButtons = document.querySelectorAll('[data-copy-code]');
    copyButtons.forEach((button) => {
        button.addEventListener('click', async () => {
            const code = button.getAttribute('data-copy-code');
            if (!code) return;
            try {
                await navigator.clipboard.writeText(code);
                const originalText = button.innerHTML;
                button.textContent = 'Kode Tersalin!';
                setTimeout(() => {
                    button.innerHTML = originalText;
                }, 2000);
            } catch {
                // Fallback selection
            }
        });
    });

    // 5. Dynamic Service Info Preview on Booking Form
    const serviceSelect = document.getElementById('service_id');
    const previewBox = document.getElementById('service-estimate-preview');
    if (serviceSelect && previewBox) {
        const updateEstimatePreview = () => {
            const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
            if (!selectedOption || !selectedOption.value) {
                previewBox.style.display = 'none';
                return;
            }
            const price = selectedOption.getAttribute('data-price') || '-';
            const duration = selectedOption.getAttribute('data-duration') || '-';
            const warranty = selectedOption.getAttribute('data-warranty') || '-';
            const device = selectedOption.getAttribute('data-device') || '-';

            const priceEl = document.getElementById('preview-price');
            const durationEl = document.getElementById('preview-duration');
            const warrantyEl = document.getElementById('preview-warranty');
            const deviceEl = document.getElementById('preview-device');

            if (priceEl) priceEl.textContent = price;
            if (durationEl) durationEl.textContent = duration;
            if (warrantyEl) warrantyEl.textContent = warranty;
            if (deviceEl) deviceEl.textContent = device;
            previewBox.style.display = 'block';
        };
        serviceSelect.addEventListener('change', updateEstimatePreview);
        updateEstimatePreview();
    }

    // 6. Delete Confirmation Forms (Accessible <dialog id="confirm-dialog"> with fallback)
    const confirmDialog = document.getElementById('confirm-dialog');
    const confirmMessageEl = confirmDialog ? confirmDialog.querySelector('[data-confirm-message]') : null;
    const confirmAcceptBtn = confirmDialog ? confirmDialog.querySelector('[data-confirm-accept]') : null;
    const confirmCancelBtn = confirmDialog ? confirmDialog.querySelector('[data-confirm-cancel]') : null;
    let pendingConfirmForm = null;

    if (confirmDialog && typeof confirmDialog.showModal === 'function') {
        if (confirmCancelBtn) {
            confirmCancelBtn.addEventListener('click', () => {
                pendingConfirmForm = null;
                closeDialogAnimated(confirmDialog);
            });
        }

        if (confirmAcceptBtn) {
            confirmAcceptBtn.addEventListener('click', () => {
                const formToSubmit = pendingConfirmForm;
                pendingConfirmForm = null;
                if (formToSubmit) {
                    formToSubmit.dataset.confirmed = 'true';
                    closeDialogAnimated(confirmDialog);
                    if (typeof formToSubmit.requestSubmit === 'function') {
                        formToSubmit.requestSubmit();
                    } else {
                        formToSubmit.submit();
                    }
                } else {
                    closeDialogAnimated(confirmDialog);
                }
            });
        }

        confirmDialog.addEventListener('cancel', (event) => {
            pendingConfirmForm = null;
            if (!prefersReducedMotion()) {
                event.preventDefault();
                closeDialogAnimated(confirmDialog);
            }
        });

        confirmDialog.addEventListener('click', (event) => {
            if (event.target !== confirmDialog) {
                return;
            }
            const rect = confirmDialog.getBoundingClientRect();
            const clickedInsideBox =
                rect.top <= event.clientY &&
                event.clientY <= rect.top + rect.height &&
                rect.left <= event.clientX &&
                event.clientX <= rect.left + rect.width;
            if (!clickedInsideBox) {
                pendingConfirmForm = null;
                closeDialogAnimated(confirmDialog);
            }
        });
    }

    const deleteForms = document.querySelectorAll('form[data-confirm]');
    deleteForms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }
            const message = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
            if (confirmDialog && typeof confirmDialog.showModal === 'function' && confirmMessageEl) {
                e.preventDefault();
                pendingConfirmForm = form;
                confirmMessageEl.textContent = message;
                confirmDialog.classList.remove('is-closing');
                confirmDialog.showModal();
                return;
            }
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // 7. Scroll Reveal & Staggered Entrance (IntersectionObserver)
    const initScrollReveal = () => {
        if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
            return;
        }

        document.documentElement.classList.add('js-motion-ready');

        const revealSelectors = [
            '[data-reveal]',
            '[data-reveal-item]',
            '.page-header',
            '.section-header',
            '.grid-2 > .card',
            '.grid-3 > .card',
            '.grid-4 > .card',
            '.bg-dark .container',
        ];

        const elements = Array.from(document.querySelectorAll(revealSelectors.join(', ')));
        if (!elements.length) {
            return;
        }

        // Assign subtle stagger delay to sibling items inside grid/stagger containers
        const staggerParents = new Map();
        elements.forEach((el) => {
            el.classList.add('reveal-ready');
            const parent = el.closest('[data-reveal-stagger], .stats-grid, .grid-2, .grid-3, .grid-4');
            if (parent) {
                const count = staggerParents.get(parent) || 0;
                const delayMs = Math.min(count, 5) * 55;
                el.style.setProperty('--reveal-delay', `${delayMs}ms`);
                staggerParents.set(parent, count + 1);
            }
        });

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                root: null,
                rootMargin: '0px 0px -36px 0px',
                threshold: 0.08,
            }
        );

        elements.forEach((el) => revealObserver.observe(el));
    };

    initScrollReveal();

    // 8. Real Database Statistics Count-Up Animation ([data-countup])
    const initCountUp = () => {
        const countElements = document.querySelectorAll('[data-countup]');
        if (!countElements.length) {
            return;
        }

        const formatter = new Intl.NumberFormat('id-ID');

        const animateValue = (el) => {
            if (el.dataset.counted === 'true') {
                return;
            }
            el.dataset.counted = 'true';

            const rawTarget = Number(el.getAttribute('data-countup'));
            if (Number.isNaN(rawTarget)) {
                return;
            }

            if (prefersReducedMotion() || rawTarget <= 0) {
                el.textContent = formatter.format(rawTarget);
                return;
            }

            const duration = 680;
            const startTime = performance.now();

            const step = (now) => {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                // easeOutQuart for natural deceleration
                const eased = 1 - Math.pow(1 - progress, 4);
                const current = Math.round(rawTarget * eased);
                el.textContent = formatter.format(current);

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = formatter.format(rawTarget);
                }
            };

            requestAnimationFrame(step);
        };

        if (typeof IntersectionObserver === 'undefined' || prefersReducedMotion()) {
            countElements.forEach(animateValue);
            return;
        }

        const countObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateValue(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.2 }
        );

        countElements.forEach((el) => countObserver.observe(el));
    };

    initCountUp();

    // 9. Admin Dashboard Chart Bar Entrance Animation ([data-chart-container] / [data-chart-bar])
    const initDashboardCharts = () => {
        const chartContainers = document.querySelectorAll('[data-chart-container]');
        if (!chartContainers.length) {
            return;
        }

        const activateCharts = (container) => {
            const bars = container.querySelectorAll('[data-chart-bar]');
            bars.forEach((bar, idx) => {
                bar.style.setProperty('--bar-delay', `${Math.min(idx, 8) * 50}ms`);
                bar.classList.add('is-animated');
            });
        };

        if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
            chartContainers.forEach(activateCharts);
            return;
        }

        const chartObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        activateCharts(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.15 }
        );

        chartContainers.forEach((container) => chartObserver.observe(container));
    };

    initDashboardCharts();

    // 10. Notifications / Flash Alerts Slide-In & Fade-Out Dismiss ([data-alert])
    const alerts = document.querySelectorAll('[data-alert]');
    alerts.forEach((alertEl) => {
        let autoDismissTimer = null;

        const dismissAlert = () => {
            if (alertEl.classList.contains('is-dismissing')) {
                return;
            }
            if (autoDismissTimer) {
                clearTimeout(autoDismissTimer);
            }
            if (prefersReducedMotion()) {
                alertEl.remove();
                return;
            }
            alertEl.classList.add('is-dismissing');
            window.setTimeout(() => {
                alertEl.remove();
            }, 170);
        };

        const closeBtn = alertEl.querySelector('[data-dismiss-alert]');
        if (closeBtn) {
            closeBtn.addEventListener('click', dismissAlert);
        }

        const autoDismissMs = Number(alertEl.getAttribute('data-auto-dismiss'));
        if (autoDismissMs > 0) {
            const startTimer = () => {
                autoDismissTimer = window.setTimeout(dismissAlert, autoDismissMs);
            };
            const pauseTimer = () => {
                if (autoDismissTimer) {
                    clearTimeout(autoDismissTimer);
                }
            };
            startTimer();
            alertEl.addEventListener('mouseenter', pauseTimer);
            alertEl.addEventListener('mouseleave', startTimer);
            alertEl.addEventListener('focusin', pauseTimer);
            alertEl.addEventListener('focusout', startTimer);
        }
    });

    // 11. Booking Status Visual Transition on Update / Selection ([data-status-select])
    const statusSelect = document.querySelector('[data-status-select]');
    const statusBadge = document.querySelector('[data-booking-status-badge]');
    const statusPreviewPill = document.querySelector('[data-status-preview-pill]');

    if (statusSelect) {
        const badgeClasses = [
            'badge-pending',
            'badge-confirmed',
            'badge-progress',
            'badge-completed',
            'badge-cancelled',
            'badge-neutral',
        ];

        const triggerBadgePulse = (el) => {
            if (!el || prefersReducedMotion()) {
                return;
            }
            el.classList.remove('is-status-transitioning');
            void el.offsetWidth;
            el.classList.add('is-status-transitioning');
        };

        // Pulse top badge once if a flash success alert is present right after saving
        if (statusBadge && document.querySelector('.alert-success[data-alert]')) {
            triggerBadgePulse(statusBadge);
        }

        const initialStatus = statusSelect.value;

        statusSelect.addEventListener('change', () => {
            const selectedOption = statusSelect.options[statusSelect.selectedIndex];
            if (!selectedOption) {
                return;
            }

            const newBadgeClass = selectedOption.getAttribute('data-badge-class') || 'badge-neutral';
            const newLabel = selectedOption.getAttribute('data-status-label') || selectedOption.textContent.trim();

            if (statusPreviewPill) {
                badgeClasses.forEach((cls) => statusPreviewPill.classList.remove(cls));
                statusPreviewPill.classList.add(newBadgeClass);

                if (statusSelect.value !== initialStatus) {
                    statusPreviewPill.textContent = `Akan diubah ke: ${newLabel}`;
                    statusPreviewPill.hidden = false;
                    triggerBadgePulse(statusPreviewPill);
                } else {
                    statusPreviewPill.hidden = true;
                }
            }

            if (statusBadge) {
                badgeClasses.forEach((cls) => statusBadge.classList.remove(cls));
                statusBadge.classList.add(newBadgeClass);
                statusBadge.textContent = newLabel;
                triggerBadgePulse(statusBadge);
            }
        });
    }

    // 12. Form Submit Button Loading Feedback (.is-loading)
    const allForms = document.querySelectorAll('form');
    allForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) {
                return;
            }
            const method = (form.getAttribute('method') || 'GET').toUpperCase();
            if (method === 'GET') {
                return;
            }
            const submitBtn = form.querySelector('button[type="submit"]:not(.is-loading)');
            if (!submitBtn) {
                return;
            }
            submitBtn.classList.add('is-loading');
            submitBtn.setAttribute('aria-busy', 'true');
            if (!submitBtn.querySelector('.btn-spinner')) {
                const spinner = document.createElement('span');
                spinner.className = 'btn-spinner';
                spinner.setAttribute('aria-hidden', 'true');
                submitBtn.prepend(spinner);
            }
        });
    });
});

