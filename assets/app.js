const toggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('.main-nav');
if (toggle && nav) {
    toggle.addEventListener('click', () => {
        const open = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(open));
    });
}

document.querySelectorAll('form[data-validate]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
        }
    });
});

const vendorSearch = document.querySelector('#vendor-search');
const vendorResults = document.querySelector('#vendor-results');
const searchStatus = document.querySelector('#search-status');
let searchTimer;
if (vendorSearch && vendorResults) {
    vendorSearch.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(async () => {
            const q = vendorSearch.value.trim();
            searchStatus.textContent = 'Searching...';
            try {
                const response = await fetch(`api/vendors_search.php?q=${encodeURIComponent(q)}`);
                if (!response.ok) throw new Error('Search failed');
                const data = await response.json();
                if (!data.success) throw new Error(data.message);
                vendorResults.innerHTML = data.vendors.map((vendor) => `
                    <article>
                        <p class="vendor-category">${escapeHtml(vendor.service_type)}</p>
                        <h2>${escapeHtml(vendor.name)}</h2>
                        <p>${escapeHtml(vendor.contact_email)}</p>
                        <strong>$${Number(vendor.price).toFixed(2)}</strong>
                    </article>
                `).join('') || '<p class="empty">No vendors match your search.</p>';
                searchStatus.textContent = `${data.vendors.length} result${data.vendors.length === 1 ? '' : 's'}`;
            } catch (error) {
                searchStatus.textContent = 'Search unavailable';
            }
        }, 250);
    });
}

function escapeHtml(value) {
    const node = document.createElement('div');
    node.textContent = value ?? '';
    return node.innerHTML;
}
