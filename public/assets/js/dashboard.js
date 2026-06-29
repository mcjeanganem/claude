/**
 * Dashboard JavaScript
 * Handles filters, search, and interactions
 */

document.addEventListener('DOMContentLoaded', function() {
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
