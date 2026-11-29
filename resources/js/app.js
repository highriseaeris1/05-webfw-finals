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
