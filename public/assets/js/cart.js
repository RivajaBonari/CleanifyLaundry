document.addEventListener('DOMContentLoaded', function () {

    const updateCartTotal = (total) => {
        document.getElementById('cart-total').innerText = 'Rp' + total.toLocaleString();
    };

    document.querySelectorAll('.btn-increase, .btn-decrease').forEach(btn => {
        btn.addEventListener('click', function () {
            let id = this.dataset.id;
            let url = this.classList.contains('btn-increase')
                ? `/cart/ajax/increase/${id}`
                : `/cart/ajax/decrease/${id}`;

            fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.deleted) document.getElementById('cart-item-' + id).remove();
                    else document.getElementById('qty-' + id).innerText = data.quantity;

                    updateCartTotal(data.cart_total);
                });
        });
    });

});
