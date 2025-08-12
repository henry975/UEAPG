// /portal_uepag/js/main.js (CÓDIGO CONFIRMADO)
document.addEventListener('DOMContentLoaded', function() {
    const galleryItems = document.querySelectorAll('.item-galeria');
    const modalOverlay = document.getElementById('galleryModal');
    const modalImage = document.getElementById('modalImage');
    const closeModal = document.getElementById('closeModal');

    if (galleryItems.length > 0 && modalOverlay) {
        galleryItems.forEach(item => {
            item.addEventListener('click', function() {
                const imgSrc = this.querySelector('img').getAttribute('src');
                modalImage.setAttribute('src', imgSrc);
                modalOverlay.style.display = 'flex';
            });
        });

        const hideModal = function() {
            modalOverlay.style.display = 'none';
        };

        closeModal.addEventListener('click', hideModal);
        modalOverlay.addEventListener('click', function(e) {
            if (e.target === modalOverlay) {
                hideModal();
            }
        });
    }
});