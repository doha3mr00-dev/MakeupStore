<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura | Beauty Essentials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
    :root {
        
        --hot-pink: #ff5e7e;
        --dark-berry: #d90429;
        --soft-pink: #ffccd5;
        --background-overlay: rgba(255, 240, 246, 0.85);
        --text-color: #333;
    }

    body {
        font-family: 'Poppins', sans-serif;
        color: var(--text-color);
        margin: 0;
       
        background-image: url('images/banner.jpeg'); 
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: var(--background-overlay);
        z-index: -1;
    }

    .navbar {
        background: #fff;
        box-shadow: 0 2px 10px rgba(255, 94, 126, 0.1); 
        border-bottom: 2px solid var(--soft-pink); 
    }

    .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--hot-pink) !important; 
        font-weight: 700;
        letter-spacing: -1px;
    }

    .nav-link {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 500;
        color: #555 !important;
        margin: 0 15px;
        transition: 0.3s;
    }

    .nav-link:hover {
        color: var(--hot-pink) !important; 
    }

    .cart-badge-container {
        position: relative;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #333;
        text-decoration: none;
        font-weight: 600;
    }

    #cart-count {
        background: var(--hot-pink); 
        color: white;
        border-radius: 50%;
        padding: 2px 7px;
        font-size: 0.7rem;
        position: relative;
        top: -2px;
        margin-left: 5px;
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container">
            <a class="navbar-brand" href="index.html">Aura</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="checkout.php">Checkout</a>
                    </li>
                </ul>

                <div class="ms-auto">
                    <a href="cart.php" class="cart-badge-container">
                        Bag <span id="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <script>
    function updateBadge() {
        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        let count = 0;
        cart.forEach(item => {
            count += item.quantity;
        });
        document.getElementById("cart-count").innerText = count;
    }

    window.onload = updateBadge;
    </script>
</body>
</html>