document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modal');
    const newsCards = document.querySelectorAll('.news__card');
    const modalCards = document.querySelectorAll('.modal__card');

    newsCards.forEach(card => {
        card.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal');
            
            modalCards.forEach(modalCard => {
                modalCard.classList.remove('active');
            });
            
            const targetModal = document.getElementById(modalId);
            if (targetModal) {
                targetModal.classList.add('active');
            }
            
            modal.classList.add('active');
        });
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.remove('active');
        }
    });
});