/**
 * Format uang Indonesia: titik pemisah ribuan, koma untuk desimal (opsional).
 * Nilai ke server: angka dengan titik desimal (contoh 1500000 atau 1500000.50).
 */

function splitMoneyParts(str) {
    let s = String(str ?? '')
        .replace(/\./g, '')
        .replace(/[^\d,]/g, '');
    const commaIdx = s.indexOf(',');
    if (commaIdx === -1) {
        const intDigits = s.replace(/^0+(?=\d)/, '') || (s === '0' ? '0' : s);
        return { intDigits: intDigits || '', decDigits: '' };
    }
    let intDigits = s
        .slice(0, commaIdx)
        .replace(/\D/g, '')
        .replace(/^0+(?=\d)/, '');
    const decDigits = s.slice(commaIdx + 1).replace(/\D/g, '').slice(0, 2);
    return { intDigits: intDigits || '', decDigits };
}

function partsToDisplay(intDigits, decDigits) {
    if (!intDigits && !decDigits) {
        return '';
    }
    const intRaw = intDigits || '0';
    const intFmt = intRaw.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    if (decDigits.length > 0) {
        return intFmt + ',' + decDigits;
    }
    return intFmt;
}

export function partsToServer(intDigits, decDigits) {
    if (!intDigits && !decDigits) {
        return '';
    }
    const i = intDigits || '0';
    if (decDigits.length > 0) {
        return i + '.' + decDigits;
    }
    return i;
}

export function parseDisplayToServer(str) {
    const { intDigits, decDigits } = splitMoneyParts(str);
    return partsToServer(intDigits, decDigits);
}

export function formatServerToDisplay(serverVal) {
    if (serverVal === null || serverVal === undefined || serverVal === '') {
        return '';
    }
    const s = String(serverVal).trim().replace(',', '.');
    const n = parseFloat(s);
    if (Number.isNaN(n)) {
        return '';
    }
    const str = String(n);
    const dot = str.indexOf('.');
    let intPart;
    let decPart = '';
    if (dot === -1) {
        intPart = str.split('.')[0];
    } else {
        intPart = str.slice(0, dot);
        decPart = str
            .slice(dot + 1)
            .replace(/[^\d]/g, '')
            .slice(0, 2);
    }
    intPart = intPart.replace(/\D/g, '').replace(/^0+(?=\d)/, '') || '0';
    return partsToDisplay(intPart, decPart);
}

function applyDisplayToInput(el) {
    const { intDigits, decDigits } = splitMoneyParts(el.value);
    const display = partsToDisplay(intDigits, decDigits);
    if (display !== el.value) {
        const len = display.length;
        el.value = display;
        try {
            el.setSelectionRange(len, len);
        } catch {
            /* ignore */
        }
    }
}

function normalizeInputForSubmit(el) {
    const { intDigits, decDigits } = splitMoneyParts(el.value);
    el.value = partsToServer(intDigits, decDigits);
}

/**
 * Dipanggil sebelum jQuery.serialize() jika submit tidak memicu event capture (jarang).
 */
export function normalizeMoneyInputsInForm(form) {
    if (!form || !form.querySelectorAll) {
        return;
    }
    form.querySelectorAll('.js-money-input').forEach((el) => normalizeInputForSubmit(el));
}

export function initMoneyInputs() {
    document.addEventListener(
        'input',
        (e) => {
            const el = e.target;
            if (!(el instanceof HTMLInputElement) || !el.classList.contains('js-money-input')) {
                return;
            }
            applyDisplayToInput(el);
        },
        true,
    );

    document.addEventListener(
        'blur',
        (e) => {
            const el = e.target;
            if (!(el instanceof HTMLInputElement) || !el.classList.contains('js-money-input')) {
                return;
            }
            applyDisplayToInput(el);
        },
        true,
    );

    document.addEventListener(
        'submit',
        (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) {
                return;
            }
            form.querySelectorAll('.js-money-input').forEach((el) => normalizeInputForSubmit(el));
        },
        true,
    );

    document.querySelectorAll('input.js-money-input').forEach((el) => {
        if (el.value && !String(el.value).includes(',') && /^\d+\.?\d*$/.test(String(el.value).trim())) {
            el.value = formatServerToDisplay(el.value);
        }
    });
}
