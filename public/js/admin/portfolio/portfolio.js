import { Massage } from "../../massage/massage.js";

// Assume 'csrf' is a global object set by the PHP script's 'getScriptTag()'.
const portfolioContainer = document.querySelector('.grid.cols-3');
const filterButtons = document.querySelectorAll('.toolbar .btn.ghost');

/**
 * Renders portfolio items into the container.
 * @param {Array} items - Array of portfolio objects.
 */
function renderPortfolio(items) {
    portfolioContainer.innerHTML = ''; // Clear existing content

    if (!items || items.length === 0) {
        portfolioContainer.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 20px;">No portfolio items found.</div>';
        return;
    }

    items.forEach(item => {
        const itemHtml = `
            <div class="card" data-category="${item.category.toLowerCase().replace(/\s/g, '-')}">
                <div class="section-title">${item.title}</div>
                <div class="muted" style="margin-bottom:10px">Category: ${item.category}</div>
                <div class="toolbar">
                    <a href="/admin/add_portfolio?id=${item.id}" class="btn">Edit</a>
                    <button class="btn danger" data-action="delete" data-id="${item.id}" data-name="portfolio item">Delete</button>
                </div>
            </div>
        `;
        portfolioContainer.insertAdjacentHTML('beforeend', itemHtml);
    });
}

/**
 * Fetches portfolio items from the server.
 * @param {string} category - The category to filter by (e.g., 'all', 'photography').
 */
function fetchPortfolioItems(category = 'all') {
    const action = '/admin/service/get-all'; // Re-using service endpoint name for now, should be a dedicated portfolio endpoint
    const method = 'POST';

    const data = new FormData();
    data.append(csrf.name, csrf.value);
    data.append('category', category); // Send category filter

    fetch(action, {
        method: method,
        body: data,
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(response => {
            if (response.status === 'success' && response.data) {
                renderPortfolio(response.data);
            } else {
                // Display error or "no items" message
                portfolioContainer.innerHTML = `<div style="grid-column: 1 / -1; text-align: center; padding: 20px;">${response.message || 'Failed to load portfolio items.'}</div>`;
            }
            // Massage(response); // Show API message if needed
        })
        .catch(error => {
            console.error('Server Error:', error);
            Massage({ status: 'error', message: 'An error occurred while fetching portfolio items.' });
        });
}

// --- Event Listeners ---

// 1. Filter Buttons
filterButtons.forEach(button => {
    button.addEventListener('click', function() {
        // Remove 'active' state from all buttons
        filterButtons.forEach(btn => btn.classList.remove('active'));
        // Add 'active' state to the clicked button
        this.classList.add('active');

        const filterText = this.textContent.trim().toLowerCase();
        fetchPortfolioItems(filterText === 'all' ? 'all' : filterText);
    });
});

// 2. Delete Action (Delegation)
portfolioContainer.addEventListener('click', function(e) {
    const deleteButton = e.target.closest('button[data-action="delete"]');

    if (deleteButton) {
        const itemId = deleteButton.dataset.id;
        if (!itemId) {
            console.error('Portfolio ID is missing for delete action.');
            Massage({ status: 'error', message: 'Cannot delete: Item ID missing.' });
            return;
        }

        // Confirmation prompt (simple native alert for quick implementation)
        if (!confirm(`Are you sure you want to delete this portfolio item (ID: ${itemId})?`)) {
            return;
        }

        const action = '/admin/portfolio/delete';
        const data = new FormData();
        data.append(csrf.name, csrf.value);
        data.append('id', itemId); // Assuming backend expects 'id'

        fetch(action, {
            method: 'POST',
            body: data,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(response => {
                Massage(response);
                if (response.status === 'success') {
                    // Remove the card from the DOM upon successful deletion
                    deleteButton.closest('.card').remove();
                }
            })
            .catch(error => {
                console.error('Server Error:', error);
                Massage({ status: 'error', message: 'An error occurred during deletion.' });
            });
    }
});

// 3. Initial Load
document.addEventListener('DOMContentLoaded', () => {
    // Set 'All' filter button as active on initial load
    const allButton = document.querySelector('.toolbar .btn.ghost:first-child');
    if (allButton) {
        allButton.classList.add('active');
    }
    fetchPortfolioItems('all');
});