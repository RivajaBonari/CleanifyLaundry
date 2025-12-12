document.addEventListener("DOMContentLoaded", function () {
    const checkbox   = document.getElementById('usePoints');
    const pointUser  = parseInt(document.getElementById('pointsValue').value);
    const finalTotal = parseInt(document.getElementById('finalTotal').value);
    
    const displayTotal      = document.getElementById('displayTotal');
    const pointDiscountText = document.getElementById('pointDiscountText');
    const pointDiscount     = document.getElementById('pointDiscount');

    checkbox.addEventListener("change", function () {
        if (checkbox.checked) {
            let newTotal = finalTotal - pointUser;

            if (newTotal < 0) newTotal = 0;

            pointDiscountText.style.display = "block";
            pointDiscount.innerText = pointUser.toLocaleString();

            displayTotal.innerText = newTotal.toLocaleString();
        } else {
            pointDiscountText.style.display = "none";
            displayTotal.innerText = finalTotal.toLocaleString();
        }
    });
});
