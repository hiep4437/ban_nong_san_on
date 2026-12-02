function showToast(message, isError = false) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const el = document.createElement('div');
    el.className = 'toast' + (isError ? ' toast-error' : '');
    el.textContent = message;
    container.appendChild(el);

    setTimeout(() => {
        el.remove();
    }, 3200);
}

document.addEventListener('submit', async (e) => {
    const form = e.target;
    if (!form.classList.contains('js-ajax-cart')) return;

    e.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    if (btn) btn.disabled = true;

    try {
        const res = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        const data = await res.json();
        showToast(data.message || 'Đã cập nhật giỏ hàng', !data.ok);

        const badge = document.getElementById('nav-cart-count');
        if (badge && typeof data.cart_count === 'number') {
            badge.textContent = String(data.cart_count);
        }
    } catch (err) {
        form.submit();
    } finally {
        if (btn) btn.disabled = false;
    }
});
