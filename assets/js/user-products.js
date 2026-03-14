document.addEventListener('DOMContentLoaded', function () {
    const searchBtn = document.getElementById('searchBtn');
    const searchInput = document.getElementById('searchInput');
    const noResults = document.getElementById('noResults');

    function searchProducts() {
        const searchValue = searchInput.value.toLowerCase().trim();
        const products = document.querySelectorAll('.product-card');

        let found = false;

        products.forEach(function (product) {
            const productName = product.querySelector('.product-name').textContent.toLowerCase();

            if (productName.includes(searchValue)) {
                product.style.display = 'block';
                found = true;
            } else {
                product.style.display = 'none';
            }
        });

        if (!found) {
            noResults.style.display = 'block';
        } else {
            noResults.style.display = 'none';
        }
    }

    if (searchBtn) {
        searchBtn.addEventListener('click', searchProducts);
    }

    if (searchInput) {
        searchInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchProducts();
            }
        });
    }
});