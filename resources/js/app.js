// Konfirmasi terpusat memakai dialog bergaya aplikasi (bukan alert browser bawaan).
let pendingConfirm = null;

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const pesan = form.dataset.confirm;

    if (!pesan) {
        return;
    }

    if (form.dataset.confirmAccepted === '1') {
        delete form.dataset.confirmAccepted;

        return;
    }

    const dialog = document.querySelector('[data-confirm-dialog]');
    const messageEl = dialog?.querySelector('[data-confirm-message]');

    if (!(dialog instanceof HTMLDialogElement) || !(messageEl instanceof HTMLElement)) {
        if (!window.confirm(pesan)) {
            event.preventDefault();
        }

        return;
    }

    event.preventDefault();
    messageEl.textContent = pesan;
    pendingConfirm = {
        form,
        submitter: event.submitter instanceof HTMLElement ? event.submitter : null,
    };

    dialog.showModal();
});

document.addEventListener('click', (event) => {
    const target = event.target;

    if (!(target instanceof Element)) {
        return;
    }

    const acceptBtn = target.closest('[data-confirm-accept]');

    if (acceptBtn) {
        const dialog = document.querySelector('[data-confirm-dialog]');

        if (!pendingConfirm) {
            if (dialog instanceof HTMLDialogElement && dialog.open) {
                dialog.close();
            }

            return;
        }

        const { form, submitter } = pendingConfirm;
        pendingConfirm = null;

        if (dialog instanceof HTMLDialogElement && dialog.open) {
            dialog.close();
        }

        form.dataset.confirmAccepted = '1';

        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit(submitter && form.contains(submitter) ? submitter : undefined);
        } else {
            form.submit();
        }
    }
});

document.querySelector('[data-confirm-dialog]')?.addEventListener('close', () => {
    pendingConfirm = null;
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
        if (layer.dataset.closing === undefined) {
            return;
        }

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
    if (!(dialog instanceof HTMLDialogElement)) {
        return;
    }

    const reopeningClosing = dialog.open && dialog.dataset.closing !== undefined;

    if (dialog.open && !reopeningClosing) {
        return;
    }

    delete dialog.dataset.closing;

    if (!dialog.open) {
        dialog.showModal();
    }

    dialog.dataset.returnFocus = opener ? '1' : '';

    const stepper = dialog.querySelector('[data-guide-panel]');

    if (stepper) {
        resetGuideStepper(dialog);
    }

    focusTarget(dialog);
};

/* Stepper panduan pengajuan: satu langkah aktif per panel, [Sebelumnya] [Berikutnya]. */
const GUIDE_STEPS = 4;

const setGuideStep = (dialog, index) => {
    const panels = dialog.querySelectorAll('[data-guide-panel]');
    const total = panels.length || GUIDE_STEPS;
    const clamped = Math.max(0, Math.min(total - 1, index));
    const stepChanged = dialog.dataset.guideStep !== String(clamped);

    panels.forEach((panel) => {
        panel.hidden = panel.getAttribute('data-guide-panel') !== String(clamped);
    });

    dialog.querySelectorAll('[data-guide-dot]').forEach((dot) => {
        dot.classList.toggle('is-active', dot.getAttribute('data-guide-dot') === String(clamped));
    });

    const counter = dialog.querySelector('[data-guide-counter]');

    if (counter) {
        counter.textContent = `${clamped + 1}/${total}`;
    }

    const heading = dialog.querySelector('[data-guide-heading]');
    const panelAktif = dialog.querySelector(`[data-guide-panel="${clamped}"] h3`);

    if (heading && panelAktif) {
        heading.textContent = panelAktif.textContent || heading.textContent;
    }

    const prev = dialog.querySelector('[data-guide-prev]');

    if (prev instanceof HTMLButtonElement) {
        prev.disabled = clamped === 0;
    }

    const next = dialog.querySelector('[data-guide-next]');

    if (next instanceof HTMLElement) {
        next.hidden = clamped === total - 1;
    }

    const track = dialog.querySelector('[data-guide-track]');

    if (track instanceof HTMLElement) {
        track.hidden = clamped !== total - 1;
    }

    if (stepChanged) {
        const body = dialog.querySelector('.guide-dialog__body');
        if (body instanceof HTMLElement) {
            body.scrollTop = 0;
        }
    }

    if (next instanceof HTMLElement && document.activeElement === next && next.hidden && track instanceof HTMLElement && !track.hidden) {
        track.focus({ preventScroll: true });
    } else if (prev instanceof HTMLButtonElement && document.activeElement === prev && prev.disabled && next instanceof HTMLElement && !next.hidden) {
        next.focus({ preventScroll: true });
    }

    dialog.dataset.guideStep = String(clamped);
};

const resetGuideStepper = (dialog) => {
    // Pasang listener tombol langkah satu kali per elemen dialog agar tidak melompat ganda saat dibuka ulang.
    if (dialog.dataset.guideBound !== '1') {
        dialog.dataset.guideBound = '1';

        const prev = dialog.querySelector('[data-guide-prev]');
        const next = dialog.querySelector('[data-guide-next]');
        const current = () => Number.parseInt(dialog.dataset.guideStep ?? '0', 10) || 0;

        prev?.addEventListener('click', () => setGuideStep(dialog, current() - 1));
        next?.addEventListener('click', () => setGuideStep(dialog, current() + 1));
    }

    setGuideStep(dialog, 0);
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

// Easter egg halus pada baris kredit pemelihara: sheen pointer mikro, pantulan avatar, dan catatan singkat saat hover diam atau diklik.
(() => {
    const creditRow = document.querySelector('[data-credit-easter]');

    if (!(creditRow instanceof HTMLElement)) {
        return;
    }

    const avatar = creditRow.querySelector('.lf-team-row__avatar-img');
    const meta = creditRow.querySelector('[data-credit-meta]');
    const defaultMeta = creditRow.dataset.defaultMeta || (meta ? meta.textContent : '');
    let notes = [];

    try {
        const parsed = JSON.parse(creditRow.dataset.easterNotes || '[]');
        if (Array.isArray(parsed)) {
            notes = parsed.filter((item) => typeof item === 'string' && item.trim() !== '');
        }
    } catch {
        notes = [];
    }

    let step = 0;
    let dwellTimer = 0;
    let resetTimer = 0;
    let hoverTriggered = false;

    const triggerAvatarPop = () => {
        if (!(avatar instanceof HTMLElement)) {
            return;
        }
        avatar.classList.remove('lf-avatar-pop');
        void avatar.offsetWidth;
        avatar.classList.add('lf-avatar-pop');
    };

    const showNextNote = (durationMs = 3200) => {
        if (!(meta instanceof HTMLElement) || notes.length === 0) {
            return;
        }
        window.clearTimeout(resetTimer);
        meta.textContent = notes[step % notes.length];
        step += 1;
        creditRow.setAttribute('data-easter-active', '1');
        resetTimer = window.setTimeout(() => {
            meta.textContent = defaultMeta;
            creditRow.removeAttribute('data-easter-active');
        }, durationMs);
    };

    creditRow.addEventListener('pointermove', (event) => {
        const rect = creditRow.getBoundingClientRect();
        creditRow.style.setProperty('--easter-x', `${Math.round(event.clientX - rect.left)}px`);
        creditRow.style.setProperty('--easter-y', `${Math.round(event.clientY - rect.top)}px`);
    });

    creditRow.addEventListener('mouseenter', () => {
        hoverTriggered = false;
        window.clearTimeout(dwellTimer);
        dwellTimer = window.setTimeout(() => {
            hoverTriggered = true;
            triggerAvatarPop();
            showNextNote(2800);
        }, 1100);
    });

    creditRow.addEventListener('mouseleave', () => {
        window.clearTimeout(dwellTimer);
        creditRow.style.removeProperty('--easter-x');
        creditRow.style.removeProperty('--easter-y');
        if (hoverTriggered && meta instanceof HTMLElement) {
            window.clearTimeout(resetTimer);
            meta.textContent = defaultMeta;
            creditRow.removeAttribute('data-easter-active');
            hoverTriggered = false;
        }
    });

    creditRow.addEventListener('click', () => {
        window.clearTimeout(dwellTimer);
        hoverTriggered = false;
        triggerAvatarPop();
        showNextNote(3600);
    });

    creditRow.addEventListener('animationend', (event) => {
        const target = event.target;
        if (target instanceof HTMLElement && target.classList.contains('lf-avatar-pop')) {
            target.classList.remove('lf-avatar-pop');
        }
    });
})();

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
            toggle.setAttribute('aria-pressed', input.type === 'text' ? 'true' : 'false');
            input.focus();
        }
    }
});

// Popup kata sandi impor arsip: deteksi enkripsi dari isi ZIP yang dipilih
// (entri tunggal arsip.lock) lalu minta kata sandi sebelum form terkirim.
(() => {
    const form = document.querySelector('[data-arsip-impor]');
    const dialog = document.querySelector('[data-arsip-password-dialog]');

    if (!(form instanceof HTMLFormElement) || !(dialog instanceof HTMLDialogElement)) {
        return;
    }

    const pemilihBerkas = form.querySelector('input[type="file"][name="arsip"]');
    const penampungSandi = form.querySelector('#kata_sandi_impor');
    const statusBerkas = form.querySelector('[data-arsip-file-status]');
    const formSandi = dialog.querySelector('[data-arsip-password-form]');
    const inputSandi = dialog.querySelector('#arsip_password_input');

    if (!(pemilihBerkas instanceof HTMLInputElement) || !(penampungSandi instanceof HTMLInputElement)
        || !(formSandi instanceof HTMLFormElement) || !(inputSandi instanceof HTMLInputElement)) {
        return;
    }

    const formatUkuran = (bytes) => {
        if (bytes >= 1024 * 1024) {
            return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
        }

        return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    };

    let menungguKataSandi = false;
    let kirimLangsung = false;
    let statusArsip = 'unknown';

    const bacaPotongan = async (blob) => new Uint8Array(await blob.arrayBuffer());

    // Cukup baca ekor ZIP (maks 65557 byte) dan entri pertama Central Directory agar berkas besar tidak dimuat utuh ke RAM.
    const adalahArsipTerenkripsi = async (berkas) => {
        try {
            if (berkas.size < 22) {
                return false;
            }

            const awalEkor = Math.max(0, berkas.size - 65557);
            const ekor = await bacaPotongan(berkas.slice(awalEkor));
            const viewEkor = new DataView(ekor.buffer, ekor.byteOffset, ekor.byteLength);
            let eocd = -1;

            for (let i = ekor.byteLength - 22; i >= 0; i -= 1) {
                if (viewEkor.getUint32(i, true) === 0x06054b50) {
                    eocd = i;
                    break;
                }
            }

            if (eocd < 0) {
                return false;
            }

            const jumlah = viewEkor.getUint16(eocd + 10, true);
            const cdOffset = viewEkor.getUint32(eocd + 16, true);
            const cdSize = viewEkor.getUint32(eocd + 12, true);

            if (jumlah !== 1 || cdSize < 46 || cdOffset + 46 > berkas.size) {
                return false;
            }

            const headerBytes = await bacaPotongan(berkas.slice(cdOffset, Math.min(berkas.size, cdOffset + 1024)));
            const viewCd = new DataView(headerBytes.buffer, headerBytes.byteOffset, headerBytes.byteLength);

            if (headerBytes.byteLength < 46 || viewCd.getUint32(0, true) !== 0x02014b50) {
                return false;
            }

            const panjangNama = viewCd.getUint16(28, true);

            if (46 + panjangNama > headerBytes.byteLength) {
                return false;
            }

            const nama = new TextDecoder().decode(headerBytes.subarray(46, 46 + panjangNama));

            return nama === 'arsip.lock';
        } catch {
            return false;
        }
    };

    pemilihBerkas.addEventListener('change', async () => {
        const berkas = pemilihBerkas.files && pemilihBerkas.files[0];
        statusArsip = 'unknown';
        penampungSandi.value = '';

        if (!berkas) {
            if (statusBerkas instanceof HTMLElement) {
                statusBerkas.hidden = true;
                statusBerkas.textContent = '';
                delete statusBerkas.dataset.state;
            }

            return;
        }

        const terenkripsi = await adalahArsipTerenkripsi(berkas);

        if (!pemilihBerkas.files || pemilihBerkas.files[0] !== berkas) {
            return;
        }

        statusArsip = terenkripsi ? 'encrypted' : 'plain';

        if (!(statusBerkas instanceof HTMLElement)) {
            return;
        }

        const hint = terenkripsi
            ? statusBerkas.getAttribute('data-encrypted-hint') || ''
            : statusBerkas.getAttribute('data-plain-hint') || '';

        statusBerkas.dataset.state = terenkripsi ? 'encrypted' : 'ready';
        statusBerkas.textContent = `${berkas.name} (${formatUkuran(berkas.size)}) · ${hint}`;
        statusBerkas.hidden = false;
    });

    form.addEventListener('submit', (event) => {
        if (kirimLangsung) {
            kirimLangsung = false;
            return;
        }

        const berkas = pemilihBerkas.files && pemilihBerkas.files[0];

        if (!berkas) {
            return;
        }

        if (statusArsip === 'plain') {
            penampungSandi.value = '';
            return;
        }

        // Batalkan submit secara sinkron sebelum pemeriksaan async atau dialog sandi.
        event.preventDefault();

        const bukaDialogSandi = () => {
            menungguKataSandi = true;
            inputSandi.value = '';
            openDialog(dialog, null);
        };

        if (statusArsip === 'encrypted') {
            bukaDialogSandi();
            return;
        }

        void adalahArsipTerenkripsi(berkas).then((terenkripsi) => {
            if (!pemilihBerkas.files || pemilihBerkas.files[0] !== berkas) {
                return;
            }

            statusArsip = terenkripsi ? 'encrypted' : 'plain';

            if (!terenkripsi) {
                penampungSandi.value = '';
                kirimLangsung = true;
                form.requestSubmit();
                return;
            }

            bukaDialogSandi();
        });
    });

    formSandi.addEventListener('submit', (event) => {
        event.preventDefault();
        const sandi = inputSandi.value.trim();

        if (!sandi) {
            inputSandi.focus();
            return;
        }

        penampungSandi.value = sandi;
        menungguKataSandi = false;
        kirimLangsung = true;
        closeTopLayer(dialog, null);
        form.requestSubmit();
    });

    dialog.addEventListener('close', () => {
        if (menungguKataSandi) {
            menungguKataSandi = false;
            penampungSandi.value = '';
        }
    });
})();

// Buka dialog pemberitahuan sesi secara otomatis bila sesi sebelumnya digantikan perangkat lain.
document.querySelectorAll('dialog[data-auto-open="true"]').forEach((dialog) => {
    openDialog(dialog, null);
});

// Pengalih tampilan bantuan akun (daftar akun / lupa kata sandi) pada kartu login.
(() => {
    const container = document.querySelector('[data-auth-container]');

    if (!(container instanceof HTMLElement)) {
        return;
    }

    const panels = Array.from(container.querySelectorAll('[data-auth-panel]'));

    const switchPanel = (targetName) => {
        let activePanel = null;

        panels.forEach((panel) => {
            const match = panel.getAttribute('data-auth-panel') === targetName;
            panel.hidden = !match;

            if (match) {
                activePanel = panel;
            }
        });

        if (activePanel instanceof HTMLElement) {
            const targetFocus = activePanel.querySelector('input, [data-auth-focus]');

            if (targetFocus instanceof HTMLElement) {
                targetFocus.focus({ preventScroll: true });
            }
        }
    };

    container.addEventListener('click', (event) => {
        const target = event.target;

        if (!(target instanceof Element)) {
            return;
        }

        const trigger = target.closest('[data-auth-switch]');

        if (!(trigger instanceof HTMLElement)) {
            return;
        }

        const nextPanel = trigger.getAttribute('data-auth-switch');

        if (!nextPanel) {
            return;
        }

        event.preventDefault();
        switchPanel(nextPanel);
    });
})();

// Latar kabur bergerak perlahan khusus halaman Tim Pengembang setelah pengunjung berdiam beberapa saat.
(() => {
    const ambience = document.querySelector('[data-team-ambience]');

    if (!(ambience instanceof HTMLElement)) {
        return;
    }

    window.setTimeout(() => {
        ambience.classList.add('is-active');
    }, 6000);
})();

// Tampilkan foto avatar saat dimensi nyata > 1px agar fallback inisial tampil bersih tanpa 404 console.
(() => {
    const syncAvatar = (img) => {
        if (!(img instanceof HTMLImageElement)) {
            return;
        }
        const loaded = img.complete && img.naturalWidth > 1 && img.naturalHeight > 1;
        img.classList.toggle('is-loaded', loaded);
    };

    document.querySelectorAll('img[data-avatar-img]').forEach(syncAvatar);

    document.addEventListener('load', (event) => {
        const target = event.target;
        if (target instanceof HTMLImageElement && target.hasAttribute('data-avatar-img')) {
            syncAvatar(target);
        }
    }, true);

    document.addEventListener('error', (event) => {
        const target = event.target;
        if (target instanceof HTMLImageElement && target.hasAttribute('data-avatar-img')) {
            target.classList.remove('is-loaded');
        }
    }, true);
})();

// Popup pratinjau foto barang global saat pengunjung atau staf mengklik foto barang.
(() => {
    const lightbox = document.querySelector('[data-image-lightbox]');

    if (!(lightbox instanceof HTMLDialogElement)) {
        return;
    }

    const imgEl = lightbox.querySelector('[data-lightbox-image]');
    const titleEl = lightbox.querySelector('[data-lightbox-title]');

    if (!(imgEl instanceof HTMLImageElement) || !(titleEl instanceof HTMLElement)) {
        return;
    }

    let lastTrigger = null;

    const urlAman = (rawSrc) => {
        try {
            const parsed = new URL(rawSrc, window.location.origin);

            return parsed.origin === window.location.origin ? parsed.href : null;
        } catch {
            return null;
        }
    };

    document.addEventListener('click', (event) => {
        const target = event.target;

        if (!(target instanceof Element)) {
            return;
        }

        const trigger = target.closest('[data-lightbox-src]');

        if (!(trigger instanceof HTMLElement)) {
            return;
        }

        const rawSrc = trigger.getAttribute('data-lightbox-src') || '';
        const safeSrc = urlAman(rawSrc);

        if (!safeSrc) {
            return;
        }

        event.preventDefault();
        lastTrigger = trigger;

        const title = trigger.getAttribute('data-lightbox-title') || '';
        const alt = trigger.getAttribute('data-lightbox-alt') || title;

        imgEl.src = safeSrc;
        imgEl.alt = alt;
        titleEl.textContent = title;
        openDialog(lightbox, trigger);
    });

    lightbox.addEventListener('close', () => {
        imgEl.removeAttribute('src');
        imgEl.alt = '';
        titleEl.textContent = '';

        if (lastTrigger instanceof HTMLElement && lastTrigger.isConnected) {
            lastTrigger.focus({ preventScroll: true });
        }

        lastTrigger = null;
    });
})();
