/**
 * Dashboard JavaScript
 * Handles filters, search, and interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    // Mobile sidebar toggle
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function openSidebar() {
        sidebar.classList.add('mobile-open');
        overlay.classList.add('active');
        hamburgerBtn.classList.add('open');
    }
    function closeSidebar() {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('active');
        hamburgerBtn.classList.remove('open');
    }

    if (hamburgerBtn) {
        hamburgerBtn.addEventListener('click', function() {
            sidebar.classList.contains('mobile-open') ? closeSidebar() : openSidebar();
        });
    }
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    // Filter pills
    const filterPills = document.querySelectorAll('.filter-pill');
    filterPills.forEach(pill => {
        pill.addEventListener('click', function() {
            filterPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            // Apply filter
            applyFilters();
        });
    });

    // Search input
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            applyFilters();
        });
    }
});

function applyFilters() {
    const activeFilter = document.querySelector('.filter-pill.active')?.dataset.filter || 'all';
    const searchTerm = document.querySelector('.search-input')?.value.toLowerCase() || '';

    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const zone = row.dataset.zone || '';
        const text = row.textContent.toLowerCase();

        const matchesFilter = activeFilter === 'all' || zone === activeFilter;
        const matchesSearch = searchTerm === '' || text.includes(searchTerm);

        row.style.display = (matchesFilter && matchesSearch) ? '' : 'none';
    });
}
