let maxQuantity = 1;

function initQuantity(soluongFromAPI) {
    maxQuantity = soluongFromAPI ?? 1;

    const quantityInput = document.getElementById("order-quantity");
    const increaseBtn = document.getElementById("increase");
    const decreaseBtn = document.getElementById("decrease");

    quantityInput.value = 0;
    quantityInput.setAttribute("min", 0);

    increaseBtn.onclick = () => {
        let val = parseInt(quantityInput.value);
        if (val < maxQuantity) quantityInput.value = val + 1;
        increaseBtn.disabled = parseInt(quantityInput.value) >= maxQuantity;
        decreaseBtn.disabled = parseInt(quantityInput.value) <= 0;
    };

    decreaseBtn.onclick = () => {
        let val = parseInt(quantityInput.value);
        if (val > 0) quantityInput.value = val - 1;
        decreaseBtn.disabled = parseInt(quantityInput.value) <= 0;
        increaseBtn.disabled = parseInt(quantityInput.value) >= maxQuantity;
    };

    increaseBtn.disabled = quantityInput.value >= maxQuantity;
    decreaseBtn.disabled = quantityInput.value <= 0;
}