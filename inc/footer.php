<footer class="mt-5 py-5 text-center" style="background: ; border-top: 1px solid #eee;">
    <div class="container">
        <h2 style="font-family: 'Playfair Display', serif; color: #ff5e7e;">Aura</h2>
        
        <p class="text-muted mb-4" style="font-style: italic; font-size: 1.1rem;">
            "Let your inner radiance shine. Your Aura, your rules."
        </p>
        
        <hr style="width: 100px; margin: 20px auto; border-top: 2px solid #ff5e7e;">

        <p class="small text-secondary" style="letter-spacing: 1px;">
            &Copy 2026 Aura Beauty. All rights reserved.
        </p>
    </div>
</footer>
<script>

document.addEventListener('DOMContentLoaded', updateBadge);

function updateBadge() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let total = cart.reduce((acc, item) => acc + item.quantity, 0);
    document.getElementById('cart-count').innerText = total;
}

function addToCart(name, price) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let existing = cart.find(item => item.name === name);

    if (existing) {
        existing.quantity++;
    } else {
        cart.push({
            name,
            price,
            quantity: 1
        });
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    updateBadge();

    // Simple success feedback
    alert(name + " added to your bag!");
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>