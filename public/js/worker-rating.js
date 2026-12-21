
(() => {
    'use strict';

    const form = document.getElementById('wr-filter-form');
    const results = document.getElementById('wr-results');
    const status = document.getElementById('wr-live-status');

    if (!form || !results || !status) return;

    let activeRequest = null;

    // Membuat URL berdasarkan filter yang dipilih
    const buildUrl = () => {
        const url = new URL(form.action, window.location.origin);
        const params = new URLSearchParams(new FormData(form));

        for (const [key, value] of [...params.entries()]) {
            if (!value) params.delete(key);
        }

        params.delete('page');

        url.search = params.toString();

        return url;
    };

    // Indikator loading
    const setLoading = (loading) => {
        status.hidden = !loading;

        results.classList.toggle(
            'wr-is-loading',
            loading
        );

        results.setAttribute(
            'aria-busy',
            loading ? 'true' : 'false'
        );
    };

    // Mengambil hasil filter tanpa reload halaman
    const updateFromUrl = async (url, pushHistory = true) => {
        if (activeRequest) {
            activeRequest.abort();
        }

        const controller = new AbortController();
        activeRequest = controller;

        setLoading(true);

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Gagal memuat ulasan.');
            }

            const html = await response.text();

            const parsed = new DOMParser().parseFromString(
                html,
                'text/html'
            );

            const nextResults = parsed.querySelector('#wr-results');

            const nextForm = parsed.querySelector(
                '#wr-filter-form'
            );

            if (!nextResults || !nextForm) {
                throw new Error('Respons halaman tidak sesuai.');
            }

            // Update daftar ulasan
            results.innerHTML = nextResults.innerHTML;

            // Sinkronisasi pilihan filter
            ['rating', 'service_type', 'sort'].forEach(name => {
                const current = form.elements.namedItem(name);
                const next = nextForm.elements.namedItem(name);

                if (current && next) {
                    current.value = next.value;
                }
            });

            // Update URL browser
            if (pushHistory) {
                window.history.pushState({}, '', url);
            }

        } catch (error) {
            if (error.name !== 'AbortError') {
                window.location.href = url.toString();
            }

        } finally {
            if (activeRequest === controller) {
                setLoading(false);
                activeRequest = null;
            }
        }
    };

    // Live filtering ketika dropdown berubah
    form.addEventListener('change', event => {
        if (event.target.matches('select')) {
            updateFromUrl(buildUrl());
        }
    });

    // Fallback tombol Terapkan
    form.addEventListener('submit', event => {
        event.preventDefault();

        updateFromUrl(buildUrl());
    });

    // Reset filter
    form.addEventListener('click', event => {
        const reset = event.target.closest('#wr-filter-reset');

        if (!reset) return;

        event.preventDefault();

        form.reset();

        updateFromUrl(
            new URL(reset.href, window.location.origin)
        );
    });

    // Live pagination
    results.addEventListener('click', event => {
        const link = event.target.closest('.wr-pagination a');

        if (!link || link.classList.contains('wr-disabled')) {
            return;
        }

        event.preventDefault();

        updateFromUrl(new URL(link.href));
    });

    // Browser Back / Forward
    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);

        ['rating', 'service_type', 'sort'].forEach(name => {
            const field = form.elements.namedItem(name);

            if (field) {
                field.value =
                    url.searchParams.get(name) ||
                    (name === 'sort' ? 'latest' : '');
            }
        });

        updateFromUrl(url, false);
    });

})();
