<?php include('inc/header.php'); ?>

<style>
body {
    background-color: #fff;
    font-family: 'Inter', sans-serif;
}

.cart-header {
    border-bottom: 1px solid #eee;
    padding-bottom: 20px;
    margin-bottom: 40px;
}

.cart-title {
    font-family: serif;
    font-size: 2rem;
    color: #111;
}


.table {
    --bs-table-bg: transparent;
    margin-bottom: 50px;
}

.table thead th {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    color: #999;
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
}

.cart-item-name {
    font-weight: 500;
    color: #111;
    text-decoration: none;
}


.qty-control {
    display: inline-flex;
    align-items: center;
    border: 1px solid #e2e2e2;
}

.qty-btn {
    background: none;
    border: none;
    padding: 5px 12px;
    font-size: 1rem;
    cursor: pointer;
}

.qty-number {
    padding: 0 10px;
    font-size: 0.9rem;
    min-width: 30px;
    text-align: center;
}

.btn-remove {
    background: none;
    border: none;
    color: #999;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 0;
    transition: color 0.2s;
}

.btn-remove:hover {
    color: #000;
}

/* Summary Sidebar */
.cart-summary {
    padding: 30px;
    background: #fdfdfd;
    border: 1px solid #f2f2f2;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.total-row {
    border-top: 1px solid #eee;
    padding-top: 20px;
    margin-top: 20px;
    font-weight: 700;
    font-size: 1.2rem;
}

.btn-checkout {
    background: #000;
    color: #fff;
    width: 100%;
    padding: 18px;
    border: none;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.85rem;
    margin-top: 25px;
    transition: opacity 0.3s;
}

.btn-checkout:hover {
    opacity: 0.8;
    color: #fff;
}
</style>

<div class="container py-5">
    <div class="cart-header">
        <h1 class="cart-title">Your Cart</h1>
    </div>

    <div class="row g-5">
        <div class="col-lg-8">
            <div id="cart-content">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="cartItems">
                    </tbody>
                </table>
            </div>

            <div id="empty-cart" style="display:none;" class="py-5 text-center">
                <p class="text-muted">Your cart is currently empty.</p>
                <a href="products.php" class="text-dark fw-bold text-decoration-none">← Continue Shopping</a>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="cart-summary" id="summary-card">
                <h5 class="mb-4 fw-bold">Order Summary</h5>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal-price">$0.00</span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span class="text-success">Free</span>
                </div>
                <div class="total-row summary-row">
                    <span>Total</span>
                    <span id="total-price">$0.00</span>
                </div>
                <a href="checkout.php" class="btn btn-checkout text-decoration-none d-block text-center">
                    Checkout Now
                </a>
            </div>
        </div>
    </div>
</div>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];

function renderCart() {
    const tableBody = document.getElementById('cartItems');
    const emptyMsg = document.getElementById('empty-cart');
    const cartContent = document.getElementById('cart-content');
    const summaryCard = document.getElementById('summary-card');

    tableBody.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        cartContent.style.display = "none";
        summaryCard.style.display = "none";
        emptyMsg.style.display = "block";
        return;
    }

    cart.forEach((item, i) => {
        let itemTotal = item.price * item.quantity;
        total += itemTotal;

        tableBody.innerHTML += `
        <tr>
            <td>
                <div class="cart-item-name">${item.name}</div>
                <button class="btn-remove mt-2" onclick="removeItem(${i})">Remove</button>
            </td>
            <td>
                <div class="qty-control">
                    <button class="qty-btn" onclick="updateQty(${i}, -1)">-</button>
                    <span class="qty-number">${item.quantity}</span>
                    <button class="qty-btn" onclick="updateQty(${i}, 1)">+</button>
                </div>
            </td>
            <td class="text-end fw-bold">$${itemTotal.toFixed(2)}</td>
        </tr>`;
    });

    document.getElementById('subtotal-price').innerText = `$${total.toFixed(2)}`;
    document.getElementById('total-price').innerText = `$${total.toFixed(2)}`;

    if (typeof updateBadge === 'function') updateBadge();
}

function updateQty(index, change) {
    if (cart[index].quantity + change > 0) {
        cart[index].quantity += change;
    } else {
        cart.splice(index, 1);
    }
    saveCart();
}

function removeItem(index) {
    cart.splice(index, 1);
    saveCart();
}

function saveCart() {
    localStorage.setItem("cart", JSON.stringify(cart));
    renderCart();
}

document.addEventListener('DOMContentLoaded', renderCart);
</script>

<?php include('inc/footer.php'); ?>