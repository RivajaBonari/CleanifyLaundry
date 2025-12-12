document.addEventListener("DOMContentLoaded", function () {
    const payBtn = document.getElementById("btn-pay-now");
    if (!payBtn) return;

    // AMBIL NILAI POIN USER
    let userPoints = parseInt(
        document.getElementById("pointUser")?.innerText.replace(/\./g, "") || 0
    );

    function getUsedPoints() {
        const checkbox = document.getElementById("usePoints");
        return checkbox?.checked ? userPoints : 0;
    }

    // ================================
    // HITUNG ONGKIR REALTIME
    // ================================
    function calculateShipping() {
        const lat = document.getElementById("latitude").value;
        const lon = document.getElementById("longitude").value;
        const voucher = document.getElementById("voucher")?.value || null;

        if (!lat || !lon) return;

        fetch(calcShippingUrl, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                latitude: lat,
                longitude: lon,
                voucher: voucher,
            }),
        })
            .then((res) => res.json())
            .then((data) => {
                if (data.status !== "success") return;

                // UPDATE ONGKIR
                document.getElementById("ongkir-display").innerText =
                    "Rp " + new Intl.NumberFormat("id-ID").format(data.ongkir);

                // TOTAL DARI SERVER (SUBTOTAL + ONGKIR – VOUCHER)
                let totalDariServer = data.final_total;

                // KURANGI POIN
                let usedPoints = getUsedPoints();
                let finalTotal = totalDariServer - usedPoints;
                if (finalTotal < 0) finalTotal = 0;

                // UPDATE DISPLAY TOTAL
                document.getElementById("total-display").innerText =
                    "Rp " + new Intl.NumberFormat("id-ID").format(finalTotal);

                // TAMPILKAN DISKON VOUCHER
                if (data.discount > 0) {
                    document.getElementById("discount-row").style.display =
                        "flex";
                    document.getElementById("discount-display").innerText =
                        "- Rp " +
                        new Intl.NumberFormat("id-ID").format(data.discount);
                }

                // TAMPILKAN POTONGAN POIN
                if (usedPoints > 0) {
                    document.getElementById("pointDiscountText").style.display =
                        "block";
                    document.getElementById("pointDiscount").innerText =
                        usedPoints.toLocaleString("id-ID");
                } else {
                    document.getElementById("pointDiscountText").style.display =
                        "none";
                }
            })
            .catch((err) => console.error(err));
    }

    // ==================================================
    // BUTTON BAYAR — KIRIM TOTAL SETELAH DISKON POIN
    // ==================================================
    payBtn.addEventListener("click", function () {
        const address = document.getElementById("delivery_address").value;
        const voucher = document.getElementById("voucher")?.value || null;
        const note = document.getElementById("note").value;
        const lat = document.getElementById("latitude").value;
        const lon = document.getElementById("longitude").value;
        const usedPoints = getUsedPoints();

        if (!address) {
            Swal.fire("Perhatian", "Alamat pengiriman harus diisi!", "warning");
            return;
        }
        if (!note || note.length < 5) {
            Swal.fire("Perhatian", "Catatan minimal 5 karakter!", "warning");
            return;
        }
        if (!lat || !lon) {
            Swal.fire("Perhatian", "Silakan pilih lokasi di peta!", "warning");
            return;
        }

        // KIRIM KE BACKEND
        fetch(checkoutUrl, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                address,
                voucher,
                note,
                latitude: lat,
                longitude: lon,
                use_points: usedPoints > 0 ? 1 : 0,
                point_value: usedPoints,
            }),
        })
            .then((res) => res.json())
            .then((data) => {
                if (data.status === "error") {
                    Swal.fire("Gagal", data.message, "error");
                    return;
                }

                snap.pay(data.snap_token, {
                    onSuccess: () =>
                        (window.location.href = "/customer/dashboard"),
                    onPending: () =>
                        (window.location.href = "/customer/dashboard"),
                    onError: () => Swal.fire("Pembayaran Gagal!", "", "error"),
                });
            })
            .catch((err) => {
                console.error(err);
                Swal.fire("Error", "Terjadi kesalahan saat checkout", "error");
            });
    });

    // EXPOSE FOR MAP
    window.calculateShipping = calculateShipping;
});
// Jika user mencentang poin → hitung ulang total dari server
document.addEventListener("DOMContentLoaded", function () {
    const checkbox = document.getElementById("usePoints");
    if (checkbox) {
        checkbox.addEventListener("change", function () {
            window.calculateShipping();
        });
    }
});
