<script nonce="{{ $cspNonce }}">
    (function () {
        const key = 'lf-theme';
        const root = document.documentElement;
        const media = window.matchMedia('(prefers-color-scheme: dark)');
        const labels = {
            system: 'Tema: sistem',
            light: 'Tema: terang',
            dark: 'Tema: gelap',
        };

        const baca = () => {
            try {
                const nilai = localStorage.getItem(key);

                return nilai === 'light' || nilai === 'dark' ? nilai : 'system';
            } catch (error) {
                return 'system';
            }
        };

        const terapkan = (tema) => {
            const gelap = tema === 'dark' || (tema === 'system' && media.matches);

            // Kelas dark dipasang sebelum CSS dimuat agar tidak ada kedipan tema.
            root.classList.toggle('dark', gelap);
            root.dataset.theme = tema;

            document.querySelectorAll('[data-theme-toggle]').forEach((tombol) => {
                tombol.setAttribute('aria-label', labels[tema]);
                tombol.setAttribute('title', labels[tema]);

                const label = tombol.querySelector('[data-theme-label]');

                if (label) {
                    label.textContent = labels[tema];
                }
            });
        };

        terapkan(baca());

        document.addEventListener('DOMContentLoaded', () => {
            terapkan(baca());

            document.querySelectorAll('[data-theme-toggle]').forEach((tombol) => {
                tombol.addEventListener('click', () => {
                    const sekarang = root.dataset.theme || 'system';
                    const berikutnya = sekarang === 'system'
                        ? 'light'
                        : (sekarang === 'light' ? 'dark' : 'system');

                    try {
                        localStorage.setItem(key, berikutnya);
                    } catch (error) {
                        // Mode privat bisa memblokir localStorage; tema tetap berfungsi untuk sesi ini.
                    }

                    terapkan(berikutnya);
                });
            });
        });

        const ikutiSistem = () => {
            if ((root.dataset.theme || 'system') === 'system') {
                terapkan('system');
            }
        };

        if (typeof media.addEventListener === 'function') {
            media.addEventListener('change', ikutiSistem);
        } else if (typeof media.addListener === 'function') {
            media.addListener(ikutiSistem);
        }
    })();
</script>
