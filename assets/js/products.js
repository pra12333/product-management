document.addEventListener('DOMContentLoaded', function () {

    const deleteButtons = document.querySelectorAll('.deleteBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const productNameText = document.getElementById('productNameText');
    const deleteModalElement = document.getElementById('deleteModal');

    if (deleteButtons.length && confirmDeleteBtn && productNameText && deleteModalElement) {

        const deleteModal = new bootstrap.Modal(deleteModalElement);

        deleteButtons.forEach(function (button) {

            button.addEventListener('click', function (e) {

                e.preventDefault();

                const productId = this.getAttribute('data-id');
                const productName = this.getAttribute('data-name');

                productNameText.textContent = productName;

                confirmDeleteBtn.href = 'delete_product.php?id=' + productId;

                deleteModal.show();

            });

        });

    }

});