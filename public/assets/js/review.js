document.addEventListener("DOMContentLoaded", function () {

    const reviewAddress = document.getElementById('review-address');
    const addressInput = document.getElementById('delivery_address');

    if (addressInput) {
        addressInput.addEventListener('input', function () {
            reviewAddress.innerText = this.value;
        });
    }

    const updateReview = (data) => {
        let list = '';
        data.items.forEach(i => {
            list += `
                <div class="d-flex justify-content-between mb-2">
                    <span>${i.name} x ${i.quantity}</span>
                    <span>Rp${i.total.toLocaleString()}</span>
                </div>`;
        });

        document.getElementById('review-items').innerHTML = list;

        if (data.voucher?.valid) {
            document.getElementById('voucher-info').innerHTML = `
                <div class="d-flex justify-content-between text-success fw-bold">
                    <span>Diskon (${data.voucher.voucher.code})</span>
                    <span>- Rp${data.voucher.discount.toLocaleString()}</span>
                </div>`;
            document.getElementById('voucher-message').innerHTML =
                `<span class="text-success">Voucher berhasil digunakan!</span>`;
        } else {
            document.getElementById('voucher-info').innerHTML = '';
            document.getElementById('voucher-message').innerHTML =
                data.voucher && !data.voucher.valid
                    ? `<span class="text-danger">Kode voucher tidak valid!</span>`
                    : '';
        }

        document.getElementById('review-total').innerText = 'Rp' + data.final_total.toLocaleString();
    };

    // Cek Voucher
    document.getElementById('btn-check-voucher')?.addEventListener('click', function () {
        let voucher = document.getElementById('voucher')?.value || "";
        fetch(`/cart/ajax/review?voucher=${voucher}`)
            .then(res => res.json())
            .then(data => updateReview(data));
    });

    // Checkout → buka Review Sidebar
    document.getElementById('checkout-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        let voucher = document.getElementById('voucher')?.value || "";

        fetch(`/cart/ajax/review?voucher=${voucher}`)
            .then(res => res.json())
            .then(data => {
                updateReview(data);
                reviewAddress.innerText = "";
                new bootstrap.Offcanvas('#reviewOrder').show();
            });
    });

});
