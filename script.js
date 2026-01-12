let currentPrice = 0;

function showDetail(name, spec, price, img) {
    document.getElementById("modal").style.display = "flex";
    document.getElementById("modal-name").innerText = name;
    document.getElementById("modal-spec").innerText = spec;
    document.getElementById("modal-price").innerText = "Rp" + price.toLocaleString();
    document.getElementById("modal-img").src = img;

    document.getElementById("cart-name").value = name;
    document.getElementById("cart-price").value = price;
    document.getElementById("qty").value = 1;
    document.getElementById("cart-qty").value = 1;

    currentPrice = price;
}

function closeDetail() {
    document.getElementById("modal").style.display = "none";
}

function changeQty(val) {
    const qty = document.getElementById("qty");
    const newQty = Math.max(1, parseInt(qty.value) + val);
    qty.value = newQty;
    document.getElementById("cart-qty").value = newQty;
}
