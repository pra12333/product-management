function showSuccessModal() {
    const modalElement = document.getElementById('successModal');

    if (modalElement) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    }
}