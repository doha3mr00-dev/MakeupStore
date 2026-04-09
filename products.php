<?php include('inc/header.php'); ?>
<?php include('inc/data.php'); ?>



<style>
.filter-section {
    background: white;
    padding: 20px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255, 143, 171, 0.05);
    margin-bottom: 40px;
}

.category-pill {
    border: 1px solid #eee;
    padding: 8px 20px;
    border-radius: 50px;
    cursor: pointer;
    transition: 0.3s;
    background: white;
    margin-right: 10px;
    font-size: 0.9rem;
}

.category-pill.active,
.category-pill:hover {
    background: var(--hot-pink);
    color: white;
    border-color: var(--hot-pink);
}

.product-card {
    border: none;
    border-radius: 25px;
    background: #fff;
    transition: 0.4s;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(255, 143, 171, 0.15);
}

.img-container {
    height: 300px;
    overflow: hidden;
    border-radius: 25px 25px 0 0;
}

.img-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.5s;
}

.product-card:hover img {
    transform: scale(1.1);
}

.price-tag {
    font-weight: 600;
    color: var(--hot-pink);
    font-size: 1.2rem;
}

.btn-add {
    background: var(--dark-berry);
    color: white;
    border-radius: 12px;
    border: none;
    padding: 10px;
    width: 100%;
    transition: 0.3s;
}

.btn-add:hover {
    background: var(--hot-pink);
}
</style>

<div class="container my-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h1 class="display-4 fw-bold">The Aura Glow Collection</h1>
            <p class="text-muted">Effortless makeup for your everyday magical momentsز</p>
        </div>
        <div class="col-md-6 text-md-end">
            <input type="text" id="searchInput" class="form-control rounded-pill px-4" placeholder="Search products..."
                onkeyup="filterProducts()">
        </div>
    </div>

    <div class="filter-section d-flex flex-wrap align-items-center">
        <span class="fw-bold me-3 text-muted">Filter:</span>
        <button class="category-pill active" onclick="filterCategory('All', this)">All</button>
        <button class="category-pill" onclick="filterCategory('Face', this)">Face</button>
        <button class="category-pill" onclick="filterCategory('Lips', this)">Lips</button>
        <button class="category-pill" onclick="filterCategory('Eyes', this)">Eyes</button>
    </div>

    <div class="row g-4" id="productGrid">
        <?php foreach ($products as $id => $p): ?>
        <div class="col-lg-3 col-md-6 product-item" data-category="<?php echo $p['category']; ?>"
            data-name="<?php echo strtolower($p['name']); ?>">

            <div class="product-card h-100 shadow-sm">
                <div class="img-container">
                    <img src="images/<?php echo $p['image']; ?>" alt="<?php echo $p['name']; ?>"
                        onerror="this.src='https://via.placeholder.com/300x400?text=Product'">
                </div>

                <div class="card-body p-4 text-center">
                    <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">
                        <?php echo $p['category']; ?>
                    </small>

                    <h5 class="fw-bold mt-1 mb-2"><?php echo $p['name']; ?></h5>
                    <p class="price-tag mb-3">$<?php echo number_format($p['price'], 2); ?></p>

                    <a href="product_details.php?id=<?php echo $id; ?>"
                        class="btn-add text-decoration-none d-block text-center">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function filterCategory(category, btn) {
    // Update active button UI
    document.querySelectorAll('.category-pill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');

    // Filter Logic
    let items = document.querySelectorAll('.product-item');
    items.forEach(item => {
        if (category === 'All' || item.getAttribute('data-category') === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function filterProducts() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let items = document.querySelectorAll('.product-item');

    items.forEach(item => {
        let name = item.getAttribute('data-name');
        if (name.includes(input)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Function from your earlier logic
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
    if (typeof updateBadge === "function") updateBadge();
    alert(name + " added!");
}
</script>

<?php include('inc/footer.php'); ?>