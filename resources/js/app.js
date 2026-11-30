const menuToggle = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-menu]');

menuToggle?.addEventListener('click', () => {
    const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isOpen));
    menu?.classList.toggle('is-open', !isOpen);
});

document.querySelectorAll('[data-history-back]').forEach((button) => {
    button.addEventListener('click', () => {
        const fallback = button.dataset.historyFallback;
        const previousUrl = document.referrer;

        if (previousUrl && window.history.length > 1 && new URL(previousUrl).origin === window.location.origin) {
            window.history.back();
            return;
        }

        if (fallback) {
            window.location.assign(fallback);
        }
    });
});

document.querySelectorAll('[data-history-forward]').forEach((button) => {
    button.addEventListener('click', () => window.history.forward());
});

document.querySelectorAll('[data-sort-submit]').forEach((select) => {
    select.addEventListener('change', () => {
        const form = document.getElementById(select.getAttribute('form'));
        form?.requestSubmit();
    });
});

const safeExternalUrl = (value) => {
    try {
        const url = new URL(value.trim());

        return ['http:', 'https:'].includes(url.protocol) ? url.href : null;
    } catch {
        return null;
    }
};

document.querySelectorAll('[data-url-preview-input]').forEach((input) => {
    const preview = document.getElementById(input.dataset.urlPreviewInput);
    const link = preview?.querySelector('[data-preview-link]');
    const image = preview?.querySelector('[data-preview-image]');
    const status = preview?.querySelector('[data-preview-status]');

    if (!preview || !link || !status) {
        return;
    }

    const updatePreview = () => {
        const url = safeExternalUrl(input.value);

        link.hidden = !url;
        link.href = url ?? '#';
        status.hidden = Boolean(url);
        status.textContent = input.value.trim()
            ? 'Tautan tidak valid. Gunakan URL yang diawali http:// atau https://.'
            : preview.dataset.urlPreview === 'image'
                ? 'Tempel tautan foto untuk melihat pratinjau.'
                : preview.id === 'map_url_preview'
                    ? 'Tempel tautan Google Maps untuk membuka lokasinya.'
                    : 'Tempel tautan website untuk membukanya.';

        if (image) {
            image.hidden = !url;
            image.alt = 'Pratinjau foto destinasi';
            image.onerror = () => {
                image.hidden = true;
                status.hidden = false;
                status.textContent = 'Foto tidak dapat dimuat. Periksa tautan atau format gambar.';
            };
            image.src = url ?? '';
        }
    };

    input.addEventListener('input', updatePreview);
    updatePreview();
});

document.querySelectorAll('[data-gallery-preview-input]').forEach((input) => {
    const preview = document.getElementById(input.dataset.galleryPreviewInput);
    const links = preview?.querySelector('[data-preview-links]');
    const status = preview?.querySelector('[data-preview-status]');

    if (!preview || !links || !status) {
        return;
    }

    const updatePreview = () => {
        links.replaceChildren();

        const urls = input.value.split(/\r?\n/).map((value) => value.trim()).filter(Boolean);
        let invalidCount = 0;

        urls.forEach((value, index) => {
            const url = safeExternalUrl(value);

            if (!url) {
                invalidCount += 1;
                return;
            }

            const item = document.createElement('li');
            const link = document.createElement('a');

            link.href = url;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            link.textContent = `Buka foto ${index + 1} ↗`;
            item.append(link);
            links.append(item);
        });

        status.hidden = urls.length > 0 && invalidCount === 0;
        status.textContent = urls.length === 0
            ? 'Tempel satu atau beberapa tautan foto, satu per baris.'
            : `${invalidCount} tautan tidak valid. Gunakan URL yang diawali http:// atau https://.`;
    };

    input.addEventListener('input', updatePreview);
    updatePreview();
});

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const passwordField = button.closest('.password-field');
        const input = passwordField?.querySelector('input');

        if (!input) {
            return;
        }

        const isVisible = input.type === 'password';
        input.type = isVisible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(isVisible));
        button.setAttribute('aria-label', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.setAttribute('title', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
});

document.querySelectorAll('[data-rating]').forEach((button) => {
    button.addEventListener('click', () => {
        const rating = Number(button.dataset.rating);
        const picker = button.closest('.rating-picker');
        const value = picker?.querySelector('[data-rating-value]');

        if (value) {
            value.value = String(rating);
        }

        picker?.querySelectorAll('[data-rating]').forEach((star) => {
            const isSelected = Number(star.dataset.rating) <= rating;
            star.classList.toggle('selected', isSelected);
            star.setAttribute('aria-pressed', String(isSelected));
        });
    });
});

document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
