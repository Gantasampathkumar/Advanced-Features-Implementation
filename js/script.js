// js/script.js

function applyTheme(theme) {
    const body = document.body;
    const themeToggle = document.getElementById('themeToggle');

    if (theme === 'dark') {
        body.classList.add('dark-mode');
        if (themeToggle) {
            themeToggle.innerHTML = '<i class="bi bi-sun-fill"></i>';
            themeToggle.setAttribute('data-bs-original-title', 'Switch to light mode');
        }
    } else {
        body.classList.remove('dark-mode');
        if (themeToggle) {
            themeToggle.innerHTML = '<i class="bi bi-moon-stars"></i>';
            themeToggle.setAttribute('data-bs-original-title', 'Switch to dark mode');
        }
    }

    localStorage.setItem('preferredTheme', theme);
}

document.addEventListener('DOMContentLoaded', function () {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });

    const themeToggle = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('preferredTheme') || 'light';
    applyTheme(savedTheme);

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            const currentTheme = document.body.classList.contains('dark-mode') ? 'dark' : 'light';
            applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
    }

    const alertList = document.querySelectorAll('.alert-dismissible');
    alertList.forEach((alert) => {
        setTimeout(() => {
            const bootstrapAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bootstrapAlert.close();
        }, 6000);
    });

    const deleteModal = document.getElementById('deleteModal');
    const deleteModalTitle = document.getElementById('deleteModalTitle');
    const deletePostId = document.getElementById('deletePostId');
    const deleteButtons = document.querySelectorAll('.delete-button');

    if (deleteModal && deleteButtons.length > 0) {
        const bootstrapModal = new bootstrap.Modal(deleteModal);

        deleteButtons.forEach((button) => {
            button.addEventListener('click', function () {
                const postId = this.getAttribute('data-id');
                const postTitle = this.getAttribute('data-title');
                deletePostId.value = postId;
                deleteModalTitle.textContent = postTitle;
                bootstrapModal.show();
            });
        });
    }

    const loadingOverlay = document.getElementById('loadingOverlay');
    const loadingTriggers = document.querySelectorAll('.needs-loading');
    const searchForm = document.querySelector('.search-form');
    const clearSearchButton = document.querySelector('.clear-search');

    const showLoading = () => {
        if (loadingOverlay) {
            loadingOverlay.classList.remove('d-none');
        }
    };

    loadingTriggers.forEach((trigger) => {
        trigger.addEventListener('click', showLoading);
    });

    if (searchForm) {
        searchForm.addEventListener('submit', showLoading);
    }

    if (clearSearchButton && searchForm) {
        clearSearchButton.addEventListener('click', function () {
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.value = '';
                searchForm.submit();
            }
        });
    }

    if (window.chartStats) {
        const authorChartCanvas = document.getElementById('authorChart');
        const recentChartCanvas = document.getElementById('recentChart');

        if (authorChartCanvas && window.chartStats.authorLabels.length > 0) {
            new Chart(authorChartCanvas, {
                type: 'doughnut',
                data: {
                    labels: window.chartStats.authorLabels,
                    datasets: [{
                        label: 'Posts by Author',
                        data: window.chartStats.authorCounts,
                        backgroundColor: ['#0d6efd', '#6610f2', '#0dcaf0', '#198754', '#fd7e14'],
                        borderWidth: 1,
                    }],
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: document.body.classList.contains('dark-mode') ? '#e5e7eb' : '#495057' },
                        },
                    },
                },
            });
        }

        if (recentChartCanvas && window.chartStats.dateLabels.length > 0) {
            new Chart(recentChartCanvas, {
                type: 'bar',
                data: {
                    labels: window.chartStats.dateLabels,
                    datasets: [{
                        label: 'Posts Last 7 Days',
                        data: window.chartStats.dateCounts,
                        backgroundColor: '#0d6efd',
                    }],
                },
                options: {
                    responsive: true,
                    scales: {
                        x: { ticks: { color: document.body.classList.contains('dark-mode') ? '#e5e7eb' : '#495057' } },
                        y: { ticks: { color: document.body.classList.contains('dark-mode') ? '#e5e7eb' : '#495057' }, precision: 0 },
                    },
                },
            });
        }
    }
});
