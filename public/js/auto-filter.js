/* Filter otomatis: dipakai di Daftar Tiket (todo) dan Tiket Saya (pengguna).

   - Form diberi atribut data-auto-filter.
   - Bagian yang ikut berubah (total, tabel, halaman) diberi id + data-filter-region.
   - Tombol reset (opsional) diberi data-filter-reset.

   Dropdown langsung memfilter saat dipilih, kolom teks menunggu sebentar setelah
   selesai mengetik. Halaman tidak dimuat ulang, jadi kursor di kolom cari tidak hilang. */
(function () {
    const SEARCH_DELAY = 400;

    document.querySelectorAll('form[data-auto-filter]').forEach(function (form) {
        const regions = document.querySelectorAll('[data-filter-region]');
        const reset = form.querySelector('[data-filter-reset]');
        let timer = null;
        let request = null;

        // Parameter kosong tidak ikut ditulis, biar URL tetap pendek.
        // "page" juga tidak ikut, jadi ganti filter selalu mulai dari halaman 1.
        function buildUrl() {
            const url = new URL(form.action);
            new FormData(form).forEach(function (value, key) {
                value = value.trim();
                if (value !== '') url.searchParams.set(key, value);
            });
            return url;
        }

        function setLoading(loading) {
            regions.forEach(function (region) {
                region.setAttribute('aria-busy', loading ? 'true' : 'false');
                region.style.opacity = loading ? '.5' : '';
            });
        }

        async function apply() {
            clearTimeout(timer);
            if (request) request.abort(); // hasil lama tidak boleh menimpa hasil terbaru

            const current = new AbortController();
            request = current;

            const url = buildUrl();
            if (reset) reset.style.display = url.search ? '' : 'none';
            setLoading(true);

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'text/html' },
                    cache: 'no-store',
                    signal: current.signal,
                });
                if (!response.ok || response.redirected) throw new Error('Gagal memuat hasil filter');

                const page = new DOMParser().parseFromString(await response.text(), 'text/html');

                regions.forEach(function (region) {
                    const fresh = page.getElementById(region.id);
                    if (!fresh) throw new Error('Bagian hasil tidak ditemukan');
                    region.innerHTML = fresh.innerHTML;
                });

                // URL ikut berubah, jadi refresh dan tombol Edit/Hapus tetap di filter yang sama
                history.replaceState(history.state, '', url);
                setLoading(false);
            } catch (error) {
                if (error.name === 'AbortError') return;
                window.location.assign(url); // cadangan: muat halaman biasa (misal sesi habis)
            }
        }

        form.addEventListener('change', function (e) {
            if (e.target.matches('select')) apply();
        });

        form.addEventListener('input', function (e) {
            if (!e.target.matches('input')) return;
            clearTimeout(timer);
            timer = setTimeout(apply, SEARCH_DELAY);
        });

        // Tekan Enter di kolom cari
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            apply();
        });

        if (reset) {
            reset.addEventListener('click', function (e) {
                e.preventDefault();
                form.querySelectorAll('select, input').forEach(function (field) { field.value = ''; });
                apply();
            });
        }
    });
})();
