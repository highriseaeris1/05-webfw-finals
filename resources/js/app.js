// Konfirmasi terpusat agar tidak ada inline event handler yang diblokir CSP.
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const pesan = form.dataset.confirm;

    if (pesan && !window.confirm(pesan)) {
        event.preventDefault();
    }
});

const supportsDiscreteOverlay = () => {
    try {
        return (
            CSS.supports('overlay: revert')
            && CSS.supports('transition-behavior: allow-discrete')
            && CSS.supports('display: revert-layer')
        );
    } catch {
        return false;
    }
};

const supportsDiscrete = supportsDiscreteOverlay();

const waitForExit = (layer) => {
    if (!supportsDiscrete || typeof layer.getAnimations !== 'function') {
        return Promise.resolve();
    }

    return Promise.race([
        Promise.allSettled(layer.getAnimations().map((animation) => animation.finished.catch(() => undefined))),
        new Promise((resolve) => window.setTimeout(resolve, 2000)),
    ]);
};

const focusTarget = (element) => {
    const target = element.querySelector('[autofocus]')
        || element.querySelector('button, a[href], input, select, textarea, [tabindex]:not([tabindex="-1"])');

    if (target instanceof HTMLElement) {
        target.focus({ preventScroll: true });
    }
};

const closeTopLayer = async (layer, returnFocusTo) => {
    if (!(layer instanceof HTMLElement) || layer.dataset.closing !== undefined) {
        return;
    }

    layer.dataset.closing = '';

    const finish = () => {
        delete layer.dataset.closing;

        if (layer instanceof HTMLDialogElement && layer.open) {
            layer.close();
        } else if (typeof layer.hidePopover === 'function' && layer.matches(':popover-open')) {
            layer.hidePopover();
        } else {
            layer.classList.remove(':popover-open');
            layer.hidden = true;
        }

        if (returnFocusTo instanceof HTMLElement && returnFocusTo.isConnected) {
            returnFocusTo.focus({ preventScroll: true });
        }
    };

    if (!supportsDiscrete) {
        finish();
        return;
    }

    await waitForExit(layer);
    finish();
};

const openDialog = (dialog, opener) => {
    if (!(dialog instanceof HTMLDialogElement) || dialog.open) {
        return;
    }

    dialog.showModal();

    dialog.dataset.returnFocus = opener ? '1' : '';

    const stepper = dialog.querySelector('[data-guide-panel]');

    if (stepper) {
        resetGuideStepper(dialog);
    }

    focusTarget(dialog);
};

/* Stepper panduan pengajuan: satu langkah aktif per panel, [Sebelumnya] [Berikutnya]. */
const GUIDE_STEPS = 4;

const resetGuideStepper = (dialog) => {
    const setStep = (index) => {
        const clamped = Math.max(0, Math.min(GUIDE_STEPS - 1, index));

        dialog.querySelectorAll('[data-guide-panel]').forEach((panel) => {
            panel.hidden = panel.getAttribute('data-guide-panel') !== String(clamped);
        });

        dialog.querySelectorAll('[data-guide-dot]').forEach((dot) => {
            dot.classList.toggle('is-active', dot.getAttribute('data-guide-dot') === String(clamped));
        });

        const counter = dialog.querySelector('[data-guide-counter]');

        if (counter) {
            counter.textContent = `${clamped + 1}/${GUIDE_STEPS}`;
        }

        const prev = dialog.querySelector('[data-guide-prev]');

        if (prev instanceof HTMLButtonElement) {
            prev.disabled = clamped === 0;
        }

        const next = dialog.querySelector('[data-guide-next]');

        if (next) {
            next.hidden = clamped === GUIDE_STEPS - 1;
        }

        const browse = dialog.querySelector('[data-guide-browse]');

        if (browse) {
            browse.hidden = clamped !== GUIDE_STEPS - 1;
        }

        const track = dialog.querySelector('[data-guide-track]');

        if (track) {
            track.hidden = clamped !== GUIDE_STEPS - 1;
        }

        dialog.dataset.guideStep = String(clamped);
    };

    setStep(0);

    const prev = dialog.querySelector('[data-guide-prev]');
    const next = dialog.querySelector('[data-guide-next]');

    const current = () => Number.parseInt(dialog.dataset.guideStep ?? '0', 10) || 0;

    prev?.addEventListener('click', () => setStep(current() - 1));
    next?.addEventListener('click', () => setStep(current() + 1));
};

document.addEventListener('click', (event) => {
    const target = event.target;

    if (!(target instanceof Element)) {
        return;
    }

    const dialogOpener = target.closest('[data-dialog-open]');

    if (dialogOpener) {
        const id = dialogOpener.getAttribute('data-dialog-open');
        const dialog = id ? document.getElementById(id) : null;
        openDialog(dialog, dialogOpener);
        return;
    }

    const dialogCloser = target.closest('[data-dialog-close]');

    if (dialogCloser) {
        const dialog = dialogCloser.closest('dialog');
        closeTopLayer(dialog, dialogCloser);
        return;
    }

    const popoverCloser = target.closest('[data-popover-close]');

    if (popoverCloser) {
        const popover = popoverCloser.closest('[popover], .team-popover');
        const returnTo = popover?.id
            ? document.querySelector(`[popovertarget="${CSS.escape(popover.id)}"]`)
            : null;

        closeTopLayer(popover, returnTo instanceof HTMLElement ? returnTo : popoverCloser);
    }
});

document.addEventListener('click', (event) => {
    const target = event.target;

    if (!(target instanceof HTMLDialogElement)) {
        // Klik backdrop dialog dilaporkan sebagai klik pada elemen dialog itu sendiri.
        return;
    }

    const rect = target.getBoundingClientRect();
    const inside = event.clientX >= rect.left
        && event.clientX <= rect.right
        && event.clientY >= rect.top
        && event.clientY <= rect.bottom;

    if (!inside) {
        event.preventDefault();
        closeTopLayer(target, null);
    }
});

document.addEventListener('cancel', (event) => {
    const dialog = event.target;

    if (dialog instanceof HTMLDialogElement && dialog.open) {
        event.preventDefault();
        const returnTo = document.querySelector('[data-dialog-open]');
        closeTopLayer(dialog, returnTo instanceof HTMLElement ? returnTo : null);
    }
});

// Fallback popover untuk browser lama: tampilkan elemen sebagai kartu melayang.
const popoverFallback = () => {
    if ('popover' in HTMLElement.prototype) {
        return null;
    }

    const ensure = () => {
        document.querySelectorAll('[popovertarget]').forEach((trigger) => {
            if (trigger.dataset.popoverBound) {
                return;
            }

            trigger.dataset.popoverBound = '1';
            trigger.addEventListener('click', () => {
                const id = trigger.getAttribute('popovertarget');
                const popover = id ? document.getElementById(id) : null;

                if (!(popover instanceof HTMLElement)) {
                    return;
                }

                if (popover.classList.contains(':popover-open')) {
                    closeTopLayer(popover, trigger instanceof HTMLElement ? trigger : null);
                } else {
                    popover.hidden = false;
                    popover.classList.add(':popover-open');
                    popover.dataset.returnFocus = '1';
                    focusTarget(popover);
                }
            });
        });
    };

    ensure();
    const observer = new MutationObserver(ensure);
    observer.observe(document.documentElement, { childList: true, subtree: true });

    return observer;
};

popoverFallback();

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    const openPopover = document.querySelector('.team-popover.\\:popover-open');

    if (openPopover instanceof HTMLElement) {
        closeTopLayer(openPopover, null);
    }
});

const copyFallback = async (text) => {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.append(textarea);
    textarea.select();

    let berhasil = false;

    try {
        berhasil = document.execCommand('copy');
    } catch {
        berhasil = false;
    }

    textarea.remove();

    return berhasil;
};

const copyText = async (text) => {
    if (navigator.clipboard && window.isSecureContext) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch {
            return copyFallback(text);
        }
    }

    return copyFallback(text);
};

document.addEventListener('click', async (event) => {
    const target = event.target;

    if (!(target instanceof Element)) {
        return;
    }

    const button = target.closest('[data-copy-text]');

    if (!(button instanceof HTMLElement)) {
        return;
    }

    const text = button.getAttribute('data-copy-text') || '';
    const original = button.getAttribute('data-copy-label') || button.textContent;
    const label = button.getAttribute('data-copied-label') || original;
    const berhasil = text ? await copyText(text) : false;

    if (berhasil && label) {
        button.textContent = label;
        window.setTimeout(() => {
            button.textContent = original;
        }, 2000);
    }
});

// Simpan kode resi dari halaman berhasil tanpa inline script tambahan.
const bacaRiwayat = () => {
    try {
        const parsed = JSON.parse(window.localStorage.getItem('lf_riwayat') || '[]');

        return Array.isArray(parsed)
            ? parsed.filter((item) => typeof item === 'string' && item.length > 0)
            : [];
    } catch {
        return [];
    }
};

const simpanRiwayat = (kode) => {
    if (!kode) {
        return;
    }

    try {
        const unik = [...new Set([kode, ...bacaRiwayat()])].slice(0, 10);
        window.localStorage.setItem('lf_riwayat', JSON.stringify(unik));
    } catch {
        // Penyimpanan browser bisa diblokir; halaman tetap harus tampil normal.
    }
};

const renderRiwayat = () => {
    const container = document.getElementById('riwayat-permintaan');

    if (!container) {
        return;
    }

    const cekStatusUrl = container.getAttribute('data-cek-status-url') || container.dataset.cekStatusUrl || '';
    const badgeLabel = container.getAttribute('data-badge-label') || 'Cek status';
    const kosong = document.getElementById('riwayat-kosong');
    const riwayat = bacaRiwayat();

    container.replaceChildren();

    if (riwayat.length === 0) {
        if (kosong) {
            kosong.hidden = false;
        }
        return;
    }

    if (kosong) {
        kosong.hidden = true;
    }

    riwayat.forEach((kode) => {
        const item = document.createElement('div');
        item.className = 'lf-list-row lf-list-row--receipt taken-item';

        const link = document.createElement('a');
        link.href = `${cekStatusUrl}?kode_resi=${encodeURIComponent(kode)}`;
        link.textContent = kode;

        const badge = document.createElement('span');
        badge.className = 'lf-badge lf-badge-neutral badge badge-neutral';
        badge.textContent = badgeLabel;

        item.append(link, badge);
        container.append(item);
    });
};

document.querySelectorAll('[data-save-receipt]').forEach((element) => {
    simpanRiwayat(element.getAttribute('data-save-receipt'));
});

renderRiwayat();
window.addEventListener('storage', (event) => {
    if (event.key === 'lf_riwayat') {
        renderRiwayat();
    }
});

// Easter egg kecil pada avatar Team Watcher: animasi pop singkat tanpa menghalangi tautan GitHub.
document.addEventListener('click', (event) => {
    const target = event.target;

    if (!(target instanceof Element)) {
        return;
    }

    const link = target.closest('[data-avatar-pop]');

    if (!(link instanceof HTMLElement)) {
        return;
    }

    const avatar = link.querySelector('img');

    if (!(avatar instanceof HTMLElement)) {
        return;
    }

    avatar.classList.remove('lf-avatar-pop');

    // Paksa reflow agar animation restart tetap berjalan saat diklik berulang.
    void avatar.offsetWidth;

    avatar.classList.add('lf-avatar-pop');
});

document.addEventListener('animationend', (event) => {
    const target = event.target;

    if (target instanceof HTMLElement && target.classList.contains('lf-avatar-pop')) {
        target.classList.remove('lf-avatar-pop');
    }
});

// Sidebar panel bisa dilipat menjadi rel ikon sempit. Keadaan disimpan per
// perangkat agar pilihan pengguna bertahan antar halaman, dan gaya awal
// diterapkan sebelum repaint supaya tidak ada lompatan lebar.
(() => {
    const sidebar = document.querySelector('[data-sidebar]');
    const toggle = document.querySelector('[data-sidebar-toggle]');

    if (!(sidebar instanceof HTMLElement) || !(toggle instanceof HTMLButtonElement)) {
        return;
    }

    const kunci = 'lf-sidebar-collapsed';
    const ikon = toggle.querySelector('svg');
    const pemicuMobile = document.querySelector('[data-sidebar-toggle-mobile]');

    const baca = () => {
        try {
            return window.localStorage.getItem(kunci) === '1';
        } catch {
            return false;
        }
    };

    const terapkan = (terlipat) => {
        sidebar.dataset.collapsed = terlipat ? '1' : '0';
        toggle.setAttribute('aria-expanded', String(!terlipat));

        if (ikon instanceof SVGElement) {
            ikon.style.transform = terlipat ? 'rotate(180deg)' : '';
        }

        if (pemicuMobile instanceof HTMLButtonElement) {
            pemicuMobile.setAttribute('aria-expanded', String(!terlipat));
        }
    };

    const isMobile = () => window.matchMedia('(max-width: 47.99rem)').matches;

    // Di HP sidebar berupa bilah geser: mulai tertutup agar konten tidak tertimpa.
    if (isMobile()) {
        // Biarkan bilah tertutup di awal; state simpanan tetap berlaku di desktop.
        if (sidebar.dataset.collapsed === undefined) {
            terapkan(true);
        } else {
            terapkan(sidebar.dataset.collapsed === '1');
        }
    } else {
        terapkan(baca());
    }

    toggle.addEventListener('click', () => {
        const berikutnya = sidebar.dataset.collapsed !== '1';
        terapkan(berikutnya);

        try {
            window.localStorage.setItem(kunci, berikutnya ? '1' : '0');
        } catch {
            // Mode privat bisa memblokir localStorage; lipatan tetap berfungsi untuk sesi ini.
        }
    });

    // Tombol hamburger di bilah mobile membuka/menutup bilah yang sama.
    pemicuMobile?.addEventListener('click', () => {
        const berikutnya = sidebar.dataset.collapsed !== '1';
        terapkan(berikutnya);

        try {
            window.localStorage.setItem(kunci, berikutnya ? '1' : '0');
        } catch {
            // Diamkan kegagalan penyimpanan di mode privat.
        }
    });

    // Klik di luar bilah HP menutup bilah agar konten bisa dipakai lagi.
    document.addEventListener('click', (event) => {
        if (!isMobile() || sidebar.dataset.collapsed !== '0') {
            return;
        }
        const target = event.target;
        if (target instanceof Node && !sidebar.contains(target) && target !== toggle && !toggle.contains(target) && target !== pemicuMobile && !(pemicuMobile instanceof Node && pemicuMobile.contains(target))) {
            terapkan(true);
        }
    });
})();

// Tombol mata pada formulir kata sandi menampilkan atau menyembunyikan isian.
document.addEventListener('click', (event) => {
    const target = event.target;

    if (!(target instanceof Element)) {
        return;
    }

    const toggle = target.closest('[data-password-toggle]');

    if (toggle instanceof HTMLButtonElement) {
        const input = document.getElementById(toggle.dataset.passwordToggle || '');

        if (input instanceof HTMLInputElement) {
            input.type = input.type === 'password' ? 'text' : 'password';
            input.focus();
        }
    }
});
