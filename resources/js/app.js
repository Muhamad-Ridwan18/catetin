import './bootstrap';

import jquery from 'jquery';
import Alpine from 'alpinejs';
import { initMoneyInputs, normalizeMoneyInputsInForm } from './money-input';

window.$ = window.jQuery = jquery;
window.normalizeMoneyInputsInForm = normalizeMoneyInputsInForm;

const csrf = document.head.querySelector('meta[name="csrf-token"]');
if (csrf) {
    window.jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrf.content,
            Accept: 'application/json',
        },
    });
}

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => initMoneyInputs());
