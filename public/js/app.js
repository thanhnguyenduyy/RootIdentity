/**
 * Root Identity Manager - App JavaScript
 * Handles modals, dark mode toggle, and interactions
 */

// Initialize dark mode from localStorage
document.addEventListener('DOMContentLoaded', function () {
    const isDarkMode = localStorage.getItem('rim_dark_mode') === 'true';
    if (isDarkMode) {
        document.documentElement.classList.add('dark');
    }
});

/**
 * Toggle dark mode
 */
function toggleDarkMode() {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('rim_dark_mode', isDark.toString());
}

/**
 * Open a modal by ID
 */
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

/**
 * Close a modal by ID
 */
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

/**
 * Close modal when clicking outside
 */
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('modal') && !e.target.classList.contains('hidden')) {
        const modalId = e.target.id;
        closeModal(modalId);
    }
});

/**
 * Close modal on Escape key
 */
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        const openModals = document.querySelectorAll('.modal:not(.hidden)');
        openModals.forEach(modal => {
            closeModal(modal.id);
        });
    }
});

/**
 * CSRF Token for AJAX requests
 */
function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
}

/**
 * Confirm delete action
 */
function confirmDelete(message = 'Are you sure you want to delete this?') {
    return confirm(message);
}


/**
 * Custom Dropdown Logic
 */
document.addEventListener('click', function (e) {
    const trigger = e.target.closest('.custom-select-trigger');
    const container = e.target.closest('.custom-select-container');

    // Toggle dropdown
    if (trigger) {
        const dropdown = container.querySelector('.custom-select-dropdown');
        const icon = trigger.querySelector('.fa-chevron-down');

        // Close other dropdowns
        document.querySelectorAll('.custom-select-dropdown').forEach(d => {
            if (d !== dropdown) d.classList.add('hidden');
        });
        document.querySelectorAll('.custom-select-trigger .fa-chevron-down').forEach(i => {
            if (i !== icon) i.classList.remove('rotate-180');
        });

        dropdown.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
        return;
    }

    // Select option
    const option = e.target.closest('.custom-select-option');
    if (option) {
        const container = option.closest('.custom-select-container');
        const input = container.querySelector('.custom-select-input');
        const trigger = container.querySelector('.custom-select-trigger');
        const labelText = container.querySelector('.custom-select-label');
        const iconWrapper = trigger.querySelector('.flex.items-center.gap-2');

        const value = option.dataset.value;
        const label = option.dataset.label;
        const iconHtml = option.querySelector('div').innerHTML;

        // Update value
        input.value = value;
        labelText.textContent = label;

        // Update trigger icon
        const oldIcon = iconWrapper.querySelector(':first-child:not(span)');
        if (oldIcon) iconWrapper.removeChild(oldIcon);
        iconWrapper.insertAdjacentHTML('afterbegin', iconHtml);

        // Close dropdown
        container.querySelector('.custom-select-dropdown').classList.add('hidden');
        trigger.querySelector('.fa-chevron-down').classList.remove('rotate-180');

        // Trigger change event for reactive updates (like in edit modal)
        input.dispatchEvent(new Event('change', { bubbles: true }));
        return;
    }

    // Click outside to close
    if (!container) {
        document.querySelectorAll('.custom-select-dropdown').forEach(d => d.classList.add('hidden'));
        document.querySelectorAll('.custom-select-trigger .fa-chevron-down').forEach(i => i.classList.remove('rotate-180'));
    }
});

/**
 * Update custom select value and UI programmatically
 */
function updateCustomSelect(elementId, value) {
    const input = document.getElementById(elementId);
    if (!input) return;

    input.value = value;
    const container = input.closest('.custom-select-container');
    const option = container.querySelector(`.custom-select-option[data-value="${value}"]`);

    if (option) {
        const trigger = container.querySelector('.custom-select-trigger');
        const iconWrapper = trigger.querySelector('.flex.items-center.gap-2');
        const labelText = container.querySelector('.custom-select-label');

        labelText.textContent = option.dataset.label;
        const oldIcon = iconWrapper.querySelector(':first-child:not(span)');
        if (oldIcon) iconWrapper.removeChild(oldIcon);
        iconWrapper.insertAdjacentHTML('afterbegin', option.querySelector('div').innerHTML);
    }
}

console.log('Root Identity Manager - Laravel version loaded');
