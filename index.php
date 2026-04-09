<?php

$products = [
    ["name" => "Velvet Lip Matte", "price" => 80.00, "image" => "img1.jpeg"],
    ["name" => "Silk Touch Foundation", "price" => 100.00, "image" => "img2.jpeg"],
    ["name" => "Volume Mascara", "price" => 120.00, "image" => "img3.jpeg"],
    ["name" => "Precision Trace Liner", "price" => 60.00, "image" => "img4.jpeg"],
    ["name" => "Hydra Mist Fixer", "price" => 150.00, "image" => "img5.jpeg"],
    ["name" => "Golden Hour Curler", "price" => 200.00, "image" => "img6.jpeg"],
    ["name" => "Daily Defense Sun", "price" => 400.00, "image" => "img7.jpeg"],
    ["name" => "Golden Hour Glow", "price" => 220.00, "image" => "img8.jpeg"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura | Beauty Rituals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --main-pink: #ff8fa3;
            --soft-overlay: rgba(255, 255, 255, 0.85); 
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff0f6; 
        }

        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: var(--soft-overlay);
            backdrop-filter: blur(5px);
            z-index: -1;
        }

        .navbar { 
            background: #ffffff; 
            box-shadow: 0 2px 15px rgba(255, 143, 163, 0.1); 
            padding: 15px 0;
        }
        .navbar-brand { 
            font-family: 'Playfair Display', serif; 
            color: var(--main-pink) !important; 
            font-size: 2.2rem; 
            font-weight: 700; 
        }
        .nav-link {
            font-weight: 500;
            color: #555 !important;
            margin: 0 10px;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        .nav-link:hover { color: var(--main-pink) !important; }

        /* Hero Section */
        .hero { 
            text-align: center; 
            padding: 100px 0 60px; 
        }
        .hero h1 { font-family: 'Playfair Display', serif; font-size: 4.5rem; font-weight: 700; color: #1a1a1a; }
        .hero p { letter-spacing: 4px; color: #888; text-transform: uppercase; font-size: 0.8rem; }

      
        .card {
            border: none;
            border-radius: 25px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.4s ease;
        }
        .card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(255, 143, 163, 0.2); }
        .card-img-top { height: 350px; object-fit: cover; }

        .price-label { color: var(--main-pink); font-weight: 600; font-size: 1.2rem; }
        
        .btn-buy {
            background: var(--main-pink);
            color: white;
            border-radius: 50px;
            padding: 10px 20px;
            text-transform: uppercase;
            font-weight: 600;
            font-size: 0.8rem;
            border: none;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-buy:hover { background: #ff5e7e; color: white; transform: scale(1.05); }

        .cart-count-badge {
            background: var(--main-pink);
            color: white;
            padding: 2px 8px;
            border-radius: 50px;
            font-size: 0.75rem;
            margin-left: 5px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">Aura</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
           
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="products.php">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="checkout.php">Checkout</a></li>
        </ul>
            <div class="d-flex">
                <a href="cart.php" class="nav-link fw-bold">
                    Bag <span id="cart-count" class="cart-count-badge">0</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<header class="hero">
    <div class="container">
        <p>Pure. Organic. Radiance.</p>
        <h1>Define Your Aura</h1>
    </div>
</header>

<main class="container mb-5 pb-5">
    <div class="text-center mb-5">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 2.8rem;">The New Collection</h2>
    </div>

    <div class="row g-4" id="product-list">
        <?php foreach ($products as $id => $p): ?>
        <div class="col-lg-3 col-md-6">
            <div class="card h-100 shadow-sm">
                <img src="images/<?php echo $p['image']; ?>" class="card-img-top" alt="<?php echo $p['name']; ?>" 
                     onerror="this.src='https://via.placeholder.com/400x550?text=Aura+Beauty'">
                
                <div class="card-body text-center p-4">
                    <h5 class="fw-bold mb-1"><?php echo $p['name']; ?></h5>
                    <p class="price-label mb-3">$<?php echo number_format($p['price'], 2); ?></p>
                    <a href="product_details.php?id=<?php echo $id; ?>" class="btn-buy">Discover Now</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

function updateBadge() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let count = cart.reduce((total, item) => total + item.quantity, 0);
    document.getElementById("cart-count").innerText = count;
}

window.onload = () => {
    updateBadge();
};
</script>

<?php include('inc/footer.php'); ?>
</body>
</html>