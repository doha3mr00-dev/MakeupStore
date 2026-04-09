<?php include('inc/header.php'); ?>

<style>
body {
    background-color: #fff;
}

.checkout-wrapper {
    max-width: 900px;
    margin: 60px auto;
}

.section-title {
    font-family: serif;
    font-size: 1.5rem;
    margin-bottom: 25px;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
    color: #111;
}


.form-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    color: #888;
}

.form-control {
    border: none;
    border-bottom: 1px solid #e0e0e0;
    border-radius: 0;
    padding: 12px 0;
    margin-bottom: 30px;
    transition: border-color 0.3s;
    background: transparent;
}

.form-control:focus {
    box-shadow: none;
    border-color: #000;
    outline: none;
}

/* Order Summary Sidebar (Mini) */
.order-mini-summary {
    background: #fcfcfc;
    padding: 30px;
    position: sticky;
    top: 100px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 0.9rem;
}

.btn-order {
    background: #000;
    color: #fff;
    width: 100%;
    padding: 20px;
    border: none;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.85rem;
    margin-top: 20px;
    transition: opacity 0.3s;
}

.btn-order:hover {
    opacity: 0.8;
    color: #fff;
}


#success-state {
    display: none;
    padding: 100px 0;
    text-align: center;
}
</style>

<div class="container checkout-wrapper">
    <div id="checkout-form-area" class="row g-5">

        <div class="col-lg-7">
            <h2 class="section-title">Shipping Details</h2>
            <form id="orderForm">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">First Name</label>
                        <input type="text" id="fname" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input type="text" id="lname" class="form-control" required>
                    </div>
                </div>

                <label class="form-label">Email Address</label>
                <input type="email" id="email" class="form-control" required>

                <label class="form-label">Shipping Address</label>
                <input type="text" id="address" class="form-control" placeholder="Street, Apartment, Suite" required>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" id="city" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="tel" id="phone" class="form-control" required>
                    </div>
                </div>

                <h2 class="section-title mt-4">Payment</h2>
                <p class="small text-muted mb-4">Payment is processed securely. All major cards accepted.</p>

                <button type="submit" class="btn btn-order">Complete Purchase</button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="order-mini-summary">
                <h5 class="mb-4">Order Review</h5>
                <div id="checkout-items-list">
                </div>
                <hr>
                <div class="summary-item">
                    <span>Shipping</span>
                    <span class="text-success">Complimentary</span>
                </div>
                <div class="summary-item fw-bold fs-5 mt-3">
                    <span>Total</span>
                    <span id="final-total">$0.00</span>
                </div>
            </div>
        </div>
    </div>

    <div id="success-state">
        <h1 style="font-family:serif;">Thank you for your order.</h1>
        <p class="text-muted mt-3">We've received your request and will notify you when it ships.</p>
        <a href="products.php" class="btn btn-order w-auto px-5 mt-4">Continue Shopping</a>
    </div>
</div>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];

function loadOrderSummary() {
    const list = document.getElementById('checkout-items-list');
    let total = 0;

    if (cart.length === 0) {
        window.location.href = "products.php";
        return;
    }

    list.innerHTML = "";
    cart.forEach(item => {
        total += (item.price * item.quantity);
        list.innerHTML += `
            <div class="summary-item text-muted">
                <span>${item.name} x${item.quantity}</span>
                <span>$${(item.price * item.quantity).toFixed(2)}</span>
            </div>
        `;
    });

    document.getElementById('final-total').innerText = `$${total.toFixed(2)}`;
}

document.getElementById('orderForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Simulate API Call
    document.getElementById('checkout-form-area').style.display = "none";
    document.getElementById('success-state').style.display = "block";

    // Clear Cart
    localStorage.removeItem("cart");
    if (typeof updateBadge === 'function') updateBadge();
});

document.addEventListener('DOMContentLoaded', loadOrderSummary);
</script>

<?php include('inc/footer.php'); ?>