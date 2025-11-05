// Define products for each category
const productsData = {
    man: [
        { name: "Running Shoes", price: 50, img: "man-shoes.jpg" },
        { name: "Men's Tracksuit", price: 40, img: "man-tracksuit.jpg" },
        { name: "Sports T-Shirts", price: 40, img: "man-tshirt.avif" },
        { name: "Hooded Jacket", price: 40, img: "jacket.jpg" },
        { name: "Gym Gloves", price: 40, img: "gloves.jpg" },
        { name: "Cycling Shorts", price: 40, img: "shorts.jfif" },
    ],
    women: [
        { name: "Yoga Pants", price: 30, img: "yoga.jpg" },
        { name: "Sports Bra", price: 25, img: "women-sports.jpg" },
        { name: "Running Shoes", price: 25, img: "women-shoes.jpg" },
        { name: "Leggings", price: 25, img: "leggings.jpg" },
        { name: "Track Jackets", price: 25, img: "woman-jacket.jpg" },
        { name: "Workout Gloves", price: 25, img: "women-gloves.jpg" },
    ],
    kids: [
        { name: "Kids' Sneakers", price: 20, img: "kids-sneaker.jpg" },
        { name: "Athletic Shorts", price: 15, img: "kids-shorts.jpg" },
        { name: "Sports Cap", price: 15, img: "kids-cap.jpg" },
        { name: "Running Tracksuit", price: 15, img: "kids-tracksuit.jpg" },
        { name: "Sweatshirts", price: 15, img: "kids-sweatshirt.jpg" },
        { name: "Sports Socks", price: 15, img: "kids-socks.jpg" },
    ],
};

// Cart data structure
let cart = [];

// Function to display products
function displayProducts(category) {
    const products = productsData[category] || [];
    const productTitle = document.getElementById('product-title');
    const productList = document.getElementById('product-list');
    const productsSection = document.getElementById('products');

    productTitle.textContent = `Products for ${category.charAt(0).toUpperCase() + category.slice(1)}`;
    productList.innerHTML = '';

    products.forEach(product => {
        const productDiv = document.createElement('div');
        productDiv.classList.add('product-item');
        productDiv.innerHTML = `
            <img src="${product.img}" alt="${product.name}">
            <h3>${product.name}</h3>
            <p>$${product.price}</p>
            <button class="btn add-to-cart" data-name="${product.name}" data-price="${product.price}" data-img="${product.img}">Add to Cart</button>
        `;
        productList.appendChild(productDiv);
    });

    productsSection.classList.remove('hidden');
}

// Event listeners for category selection
document.querySelectorAll('.category-item').forEach(item => {
    item.addEventListener('click', () => {
        const category = item.getAttribute('data-category');
        displayProducts(category);
    });
});

// Add product to cart
// Add product to cart only if logged in
function addToCart(name, price, img) {
    if (localStorage.getItem("userLoggedIn") !== "true") {
        alert("Please log in to add items to your cart.");
        return;
    }

    let existingProduct = cart.find(item => item.name === name);

    if (existingProduct) {
        existingProduct.quantity += 1;
    } else {
        cart.push({ name, price, img, quantity: 1 });
    }

    updateCart();
}

// Event listener for adding to cart
document.addEventListener('click', (event) => {
    if (event.target.classList.contains('add-to-cart')) {
        const { name, price, img } = event.target.dataset;
        addToCart(name, parseFloat(price), img);
    }
});


// Update cart display
function updateCart() {
    const cartList = document.getElementById('cart-list');
    const cartTotal = document.getElementById('cart-total');
    const cartLink = document.getElementById('cart-link');

    cartList.innerHTML = '';
    let total = 0;
    let totalItems = 0;

    cart.forEach(item => {
        total += item.price * item.quantity;
        totalItems += item.quantity;

        const cartItemDiv = document.createElement('div');
        cartItemDiv.classList.add('cart-item');
        cartItemDiv.innerHTML = `
            <img src="${item.img}" alt="${item.name}">
            <h3>${item.name}</h3>
            <p>$${item.price} x ${item.quantity}</p>
            <button class="btn" onclick="changeQuantity('${item.name}', 1)">+</button>
            <button class="btn" onclick="changeQuantity('${item.name}', -1)">-</button>
            <button class="btn remove-from-cart" onclick="removeFromCart('${item.name}')">Remove</button>
        `;
        cartList.appendChild(cartItemDiv);
    });

    cartTotal.textContent = total.toFixed(2);
    cartLink.textContent = `Cart (${totalItems})`;
}

// Change quantity of product in cart
function changeQuantity(name, amount) {
    let product = cart.find(item => item.name === name);
    
    if (product) {
        product.quantity += amount;
        if (product.quantity <= 0) {
            cart = cart.filter(item => item.name !== name); // Remove item if quantity is 0
        }
        updateCart();
    }
}

// Remove product from cart
function removeFromCart(name) {
    cart = cart.filter(item => item.name !== name);
    updateCart();
}


// Event listener for cart link to open the modal
document.getElementById('cart-link').addEventListener('click', () => {
    document.getElementById('cart-modal').style.display = 'block';
});

// Event listener for closing cart modal
document.querySelector('.close-btn').addEventListener('click', () => {
    document.getElementById('cart-modal').style.display = 'none';
});

// Close the modal if clicked outside
window.addEventListener('click', (event) => {
    if (event.target === document.getElementById('cart-modal')) {
        document.getElementById('cart-modal').style.display = 'none';
    }
});

// Event listener for checkout button
document.getElementById('checkout-button').addEventListener('click', () => {
    window.location.href = "payment.html";
});

// Handle Login Status
document.addEventListener("DOMContentLoaded", function () {
    const loginLink = document.querySelector('nav ul li a[href="login.php"]');

    if (localStorage.getItem("userLoggedIn") === "true") {
        loginLink.textContent = "Logout";
        loginLink.href = "#"; // Prevent navigation
        loginLink.addEventListener("click", function () {
            localStorage.removeItem("userLoggedIn");
            window.location.reload(); // Refresh to update UI
        });
    } else {
        loginLink.addEventListener("click", function () {
            localStorage.setItem("userLoggedIn", "true");
        });
    }
});
