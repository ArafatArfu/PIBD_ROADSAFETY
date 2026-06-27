import './bootstrap';
import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    const currentYearElements = document.querySelectorAll('[data-current-year]');

    currentYearElements.forEach((element) => {
        element.textContent = new Date().getFullYear();
    });
});