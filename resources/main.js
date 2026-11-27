document.addEventListener('DOMContentLoaded', () => {
    const filterInput = document.getElementById('filter-books');
    const bookCards = document.querySelectorAll('.book-card');

    if (filterInput) {
        filterInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase().trim();
            bookCards.forEach((card) => {
                const haystack = card.getAttribute('data-search') || '';
                card.style.display = haystack.includes(term) ? 'block' : 'none';
            });
        });
    }

    const detailButtons = document.querySelectorAll('.btn-book-info');
    detailButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const title = btn.getAttribute('data-title');
            const author = btn.getAttribute('data-author');
            const isbn = btn.getAttribute('data-isbn');
            const description = btn.getAttribute('data-description');
            alert(`${title}
Autor: ${author}
ISBN: ${isbn}

${description}`);
        });
    });

    const deleteForms = document.querySelectorAll('.form-confirm-delete');
    deleteForms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm('¿Estás seguro de eliminar este registro?')) {
                e.preventDefault();
            }
        });
    });
});
