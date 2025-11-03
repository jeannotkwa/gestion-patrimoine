// JavaScript principal pour l'application de gestion de patrimoine

document.addEventListener('DOMContentLoaded', function() {
    // Initialisation des composants
    initializeComponents();
    initializeCharts();
    initializeEventListeners();
});

/**
 * Initialise les composants de l'interface
 */
function initializeComponents() {
    // Initialisation des tooltips Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialisation des popovers Bootstrap
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Initialisation des toasts
    initializeToasts();
}

/**
 * Initialise les graphiques Chart.js
 */
function initializeCharts() {
    // Les graphiques sont initialisés dans les templates Twig
    // Cette fonction peut être étendue pour des graphiques dynamiques
}

/**
 * Initialise les écouteurs d'événements
 */
function initializeEventListeners() {
    // Gestion du menu mobile
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', toggleMobileMenu);
    }

    // Gestion des formulaires AJAX
    initializeAjaxForms();

    // Gestion des confirmations de suppression
    initializeDeleteConfirmations();

    // Gestion des filtres
    initializeFilters();
}

/**
 * Affiche/cache le menu mobile
 */
function toggleMobileMenu() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('show');
    }
}

/**
 * Initialise les formulaires AJAX
 */
function initializeAjaxForms() {
    const ajaxForms = document.querySelectorAll('.ajax-form');
    ajaxForms.forEach(form => {
        form.addEventListener('submit', handleAjaxFormSubmit);
    });
}

/**
 * Gère la soumission des formulaires AJAX
 */
function handleAjaxFormSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const submitButton = form.querySelector('button[type="submit"]');

    // Afficher le loader
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Chargement...';
    }

    const formData = new FormData(form);
    const url = form.getAttribute('action');
    const method = form.getAttribute('method') || 'POST';

    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Succès', data.message || 'Opération réussie', 'success');
            if (data.redirect) {
                window.location.href = data.redirect;
            }
        } else {
            showToast('Erreur', data.message || 'Une erreur est survenue', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Erreur', 'Une erreur technique est survenue', 'danger');
    })
    .finally(() => {
        // Masquer le loader
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.innerHTML = submitButton.getAttribute('data-original-text') || 'Envoyer';
        }
    });
}

/**
 * Initialise les confirmations de suppression
 */
function initializeDeleteConfirmations() {
    const deleteButtons = document.querySelectorAll('.delete-button');
    deleteButtons.forEach(button => {
        button.addEventListener('click', handleDeleteClick);
    });
}

/**
 * Gère le clic sur les boutons de suppression
 */
function handleDeleteClick(event) {
    event.preventDefault();
    const button = event.currentTarget;
    const itemName = button.getAttribute('data-item-name') || 'cet élément';
    const deleteUrl = button.getAttribute('data-delete-url');

    if (confirm(`Êtes-vous sûr de vouloir supprimer ${itemName} ?`)) {
        performDelete(deleteUrl, button);
    }
}

/**
 * Effectue la suppression
 */
function performDelete(url, button) {
    const originalContent = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    button.disabled = true;

    fetch(url, {
        method: 'DELETE',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (response.ok) {
            showToast('Succès', 'Suppression réussie', 'success');
            // Recharger la page ou supprimer la ligne
            const row = button.closest('tr');
            if (row) {
                row.remove();
            } else {
                window.location.reload();
            }
        } else {
            showToast('Erreur', 'Échec de la suppression', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Erreur', 'Une erreur technique est survenue', 'danger');
    })
    .finally(() => {
        button.innerHTML = originalContent;
        button.disabled = false;
    });
}

/**
 * Initialise les filtres
 */
function initializeFilters() {
    const filterForms = document.querySelectorAll('.filter-form');
    filterForms.forEach(form => {
        form.addEventListener('change', function() {
            form.submit();
        });
    });
}

/**
 * Initialise les toasts
 */
function initializeToasts() {
    // Les toasts sont gérés via la fonction showToast
}

/**
 * Affiche un toast
 */
function showToast(title, message, type = 'info') {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();

    const toastId = 'toast-' + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${title}</strong><br>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;

    toastContainer.insertAdjacentHTML('beforeend', toastHtml);

    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: 5000
    });

    toast.show();

    // Nettoyer après la fermeture
    toastElement.addEventListener('hidden.bs.toast', function() {
        toastElement.remove();
    });
}

/**
 * Crée le conteneur de toasts
 */
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

/**
 * Formate les nombres
 */
function formatNumber(number, decimals = 2) {
    return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    }).format(number);
}

/**
 * Formate les montants en euros
 */
function formatEuro(amount) {
    return formatNumber(amount, 2) + ' €';
}

/**
 * Formate les dates
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR');
}

/**
 * Exporte les données en CSV
 */
function exportToCSV(data, filename) {
    const csv = convertToCSV(data);
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);

    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

/**
 * Convertit les données en CSV
 */
function convertToCSV(data) {
    if (!data || data.length === 0) return '';

    const headers = Object.keys(data[0]);
    const csvHeaders = headers.join(',');

    const csvRows = data.map(row =>
        headers.map(header => {
            const value = row[header];
            return typeof value === 'string' && value.includes(',') ? `"${value}"` : value;
        }).join(',')
    );

    return csvHeaders + '\n' + csvRows.join('\n');
}

// Fonctions utilitaires globales
window.app = {
    showToast,
    formatNumber,
    formatEuro,
    formatDate,
    exportToCSV
};
