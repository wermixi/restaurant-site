function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function showMessage(message, type = 'success') {
    const existingMsg = document.querySelector('.flash-message');
    if (existingMsg) existingMsg.remove();
    const msgDiv = document.createElement('div');
    msgDiv.className = `flash-message ${type}`;
    msgDiv.textContent = message;
    const container = document.querySelector('.dashboard-section .container') || document.querySelector('main .container');
    if (container && container.firstChild) container.insertBefore(msgDiv, container.firstChild);
    else document.body.prepend(msgDiv);
    setTimeout(() => { msgDiv.style.opacity = '0'; setTimeout(() => msgDiv.remove(), 500); }, 3000);
}

document.addEventListener('DOMContentLoaded', function() {
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        const dateInput = document.getElementById('date');
        if (dateInput) dateInput.setAttribute('min', new Date().toISOString().split('T')[0]);
    }
    
    document.querySelectorAll('.btn-order, .btn-order-wine').forEach(button => {
        button.addEventListener('click', function() {
            alert(`${this.classList.contains('btn-order-wine') ? 'Вино' : 'Блюдо'} "${this.dataset.name}" добавлено в корзину!`);
        });
    });
});