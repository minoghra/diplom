function openModal(id) {
    document.getElementById(id).classList.add('is-open');
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).classList.remove('is-open');
    document.body.style.overflow = '';
}
function saveAndClose(id) {
    closeModal(id);
}

document.querySelector('.btn-primary[type="button"]').addEventListener('click', () => openModal('modal-add'));

document.querySelectorAll('.action-btn').forEach(btn => {
    btn.addEventListener('click', e => {
        e.preventDefault();
        const icon = btn.querySelector('i');
        if (icon.classList.contains('fa-eye'))     openModal('modal-details');
        if (icon.classList.contains('fa-edit'))    openModal('modal-edit');
        if (icon.classList.contains('fa-history')) openModal('modal-history');
    });
});

document.querySelectorAll('[data-close]').forEach(btn => {
    btn.addEventListener('click', () => closeModal(btn.dataset.close));
});

document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
        if (e.target === overlay) closeModal(overlay.id);
    });
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.is-open').forEach(m => closeModal(m.id));
    }
});