const query = document.getElementById('query');
const category = document.getElementById('category');
const reportTypeFilter = document.getElementById('reportTypeFilter');
const locationFilter = document.getElementById('locationFilter');
const searchButton = document.getElementById('search');

// Load available locations from item cards
function loadLocations() {
    const dropdown = document.getElementById('locationFilter');
    const cards = document.querySelectorAll('.cards article');

    if (!dropdown) return;

    const locations = new Set();

    cards.forEach(card => {
        const location = (card.dataset.location || '').trim();

        if (location) {
            locations.add(location);
        }
    });

    dropdown.innerHTML = '<option value="all">All Locations</option>';

    [...locations].sort().forEach(location => {
        const option = document.createElement('option');
        option.value = location;
        option.textContent = location;
        dropdown.appendChild(option);
    });

    console.log("Total item cards:", cards.length);
    console.log("Locations loaded:", [...locations]);
}

// Filter items
function filterItems() {
    const searchText = query.value.trim().toLowerCase();

    const selectedCategory = category.value;
    const selectedType = reportTypeFilter.value;

    const selectedLocation = locationFilter
        ? locationFilter.value.trim().toLowerCase()
        : 'all';

    document.querySelectorAll('.cards').forEach(container => {
        const cards = container.querySelectorAll('article');
        let visibleCount = 0;

        cards.forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();

            const cardCategory =
                (card.dataset.category || '').trim();

            const cardLocation =
                (card.dataset.location || '').trim().toLowerCase();

            const label = card.querySelector('.picture label');
            const type = label ? label.textContent.trim() : '';

            const matchesName = name.includes(searchText);

            const matchesCategory =
                selectedCategory === 'all' ||
                cardCategory === selectedCategory;

            const matchesType =
                selectedType === 'all' ||
                type === selectedType;

            const matchesLocation =
                selectedLocation === 'all' ||
                cardLocation === selectedLocation;

            const showCard =
                matchesName &&
                matchesCategory &&
                matchesType &&
                matchesLocation;

            card.style.display = showCard ? '' : 'none';

            if (showCard) {
                visibleCount++;
            }
        });

        let emptyMessage = container.querySelector('.filter-empty');

        if (!emptyMessage) {
            emptyMessage = document.createElement('p');
            emptyMessage.className = 'filter-empty';
            emptyMessage.textContent = 'No matching items found.';
            container.appendChild(emptyMessage);
        }

        emptyMessage.hidden = visibleCount !== 0;
    });
}

// Search button
if (searchButton) {
    searchButton.addEventListener('click', function () {
        filterItems();

        document.querySelector('.lists')?.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });
}

// Search and filter events
if (query) {
    query.addEventListener('input', filterItems);
}

if (category) {
    category.addEventListener('change', filterItems);
}

if (reportTypeFilter) {
    reportTypeFilter.addEventListener('change', filterItems);
}

if (locationFilter) {
    locationFilter.addEventListener('change', filterItems);
}

// Load locations when page is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', loadLocations);
} else {
    loadLocations();
}

// Mobile menu
const menu = document.getElementById('menu');

if (menu) {
    menu.addEventListener('click', () => {
        document.getElementById('nav')?.classList.toggle('open');
    });
}

console.log("APP JS IS WORKING");