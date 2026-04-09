<?php 
include('inc/header.php'); 
include('inc/data.php'); 

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = isset($products[$id]) ? $products[$id] : null;

if (!$product) {
    header("Location: products.php");
    exit;
}
?>

<style>
body {
    background-color: #fff;
}



.product-container {
    padding-top: 80px;
    padding-bottom: 80px;
}

.product-image {
    width: 100%;
    border-radius: 0;
   
    object-fit: cover;
}

.product-details-side {
    padding-left: 10%;
}

.category-label {
    font-size: 0.8rem;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #999;
    margin-bottom: 10px;
    display: block;
}

.product-name {
    font-family: serif;
    font-size: 2.5rem;
    margin-bottom: 20px;
    color: #111;
}

.product-price {
    font-size: 1.5rem;
    margin-bottom: 30px;
    color: #444;
}

.product-description {
    line-height: 1.8;
    color: #666;
    margin-bottom: 40px;
    max-width: 450px;
}


.btn-main {
    background: #000;
    color: #fff;
    border: none;
    padding: 15px 50px;
    font-size: 0.9rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: opacity 0.3s;
}

.btn-main:hover {
    opacity: 0.8;
    color: #fff;
}

.qty-box {
    border: 1px solid #ddd;
    padding: 14px;
    width: 70px;
    text-align: center;
    margin-right: 10px;
}
</style>

<div class="container product-container">
    <div class="row align-items-start">

        <div class="col-md-6">
            <img src="images/<?php echo $product['image']; ?>" class="product-image"
                alt="<?php echo $product['name']; ?>">
        </div>

        <div class="col-md-6 product-details-side">
            <span class="category-label"><?php echo $product['category']; ?></span>
            <h1 class="product-name"><?php echo $product['name']; ?></h1>
            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>

            <p class="product-description">
                <?php echo $product['desc']; ?>
            </p>

            <div class="d-flex">
                <input type="number" id="p_qty" class="qty-box" value="1" min="1">
                <button class="btn-main" onclick="addToBag()">
                    Add to Bag
                </button>
            </div>

            <div class="mt-5 pt-4 border-top">
                <small class="text-muted d-block mb-2">● Free shipping on all orders</small>
                <small class="text-muted d-block">● Secure checkout guaranteed</small>
            </div>
        </div>

    </div>
</div>

<script>
function addToBag() {
    const name = "<?php echo $product['name']; ?>";
    const price = <?php echo $product['price']; ?>;
    const qty = parseInt(document.getElementById('p_qty').value);

    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let existing = cart.find(item => item.name === name);

    if (existing) {
        existing.quantity += qty;
    } else {
        cart.push({
            name,
            price,
            quantity: qty
        });
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    if (typeof updateBadge === "function") updateBadge();

    alert(name + " added to bag.");
}
</script>

<?php include('inc/footer.php'); ?>