<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Flash Sale</title>
    <link rel="stylesheet" href="flash-sale.css">
    <style>
        body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f5f5;
}

/* Flash Banner */
.flash-banner {
    background-color: wheat;
    color: #fff;
    text-align: center;
    padding: 40px 20px;
}

.flash-banner h1 {
    font-size: 40px;
    margin-bottom: 10px;
}

#countdown {
    font-size: 28px;
    font-weight: bold;
    margin-top: 15px;
}

/* Products Section */
.flash-products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 40px;
}

.product-card {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    position: relative;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.product-card img {
    width: 100%;
    height: 200px;
    object-fit: contain;
}

.discount {
    position: absolute;
    top: 10px;
    left: 10px;
    background: red;
    color: #fff;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 14px;
}

.price {
    margin: 10px 0;
}

.old-price {
    text-decoration: line-through;
    color: #999;
    margin-right: 5px;
}

.new-price {
    color: #f19a8bff;
    font-size: 20px;
    font-weight: bold;
}

button {
    background: #ff4b2b;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #e63e1f;
}

    </style>
</head>
<body>

<!-- Flash Sale Banner -->
<section class="flash-banner">
    <h1>🔥 Flash Sale 🔥</h1>
    <p>Hurry Up! Limited Time Offers</p>
    <div id="countdown">00 : 00 : 00</div>
</section>

<!-- Flash Sale Products -->
<section class="flash-products">
    <div class="product-card">
        <span class="discount">-50%</span>
        <img src="https://via.placeholder.com/200" alt="Product">
        <h3>Wireless Headphones</h3>
        <p class="price">
            <span class="old-price">₹2,999</span>
            <span class="new-price">₹1,499</span>
        </p>
        <button>Buy Now</button>
    </div>

    <div class="product-card">
        <span class="discount">-40%</span>
        <img src="https://via.placeholder.com/200" alt="Product">
        <h3>Smart Watch</h3>
        <p class="price">
            <span class="old-price">₹4,999</span>
            <span class="new-price">₹2,999</span>
        </p>
        <button>Buy Now</button>
    </div>

    <div class="product-card">
        <span class="discount">-60%</span>
        <img src="https://via.placeholder.com/200" alt="Product">
        <h3>Bluetooth Speaker</h3>
        <p class="price">
            <span class="old-price">₹3,499</span>
            <span class="new-price">₹1,399</span>
        </p>
        <button>Buy Now</button>
    </div>

<div class="product-card">
        <span class="discount">-50%</span>
        <img src="https://via.placeholder.com/200" alt="Product">
        <h3>Wireless Headphones</h3>
        <p class="price">
            <span class="old-price">₹2,999</span>
            <span class="new-price">₹1,499</span>
        </p>
        <button>Buy Now</button>
    </div>

    <div class="product-card">
        <span class="discount">-40%</span>
        <img src="https://via.placeholder.com/200" alt="Product">
        <h3>Smart Watch</h3>
        <p class="price">
            <span class="old-price">₹4,999</span>
            <span class="new-price">₹2,999</span>
        </p>
        <button>Buy Now</button>
    </div>

    <div class="product-card">
        <span class="discount">-60%</span>
        <img src="https://via.placeholder.com/200" alt="Product">
        <h3>Bluetooth Speaker</h3>
        <p class="price">
            <span class="old-price">₹3,499</span>
            <span class="new-price">₹1,399</span>
        </p>
        <button>Buy Now</button>
    </div>

    <div class="product-card">
        <span class="discount">-40%</span>
        <img src="https://via.placeholder.com/200" alt="Product">
        <h3>Smart Watch</h3>
        <p class="price">
            <span class="old-price">₹4,999</span>
            <span class="new-price">₹2,999</span>
        </p>
        <button>Buy Now</button>
    </div>

    <div class="product-card">
        <span class="discount">-40%</span>
        <img src="https://via.placeholder.com/200" alt="Product">
        <h3>Smart Watch</h3>
        <p class="price">
            <span class="old-price">₹4,999</span>
            <span class="new-price">₹2,999</span>
        </p>
        <button>Buy Now</button>
    </div>

</section>

<script src="flash-sale.js"></script>
</body>
</html>
